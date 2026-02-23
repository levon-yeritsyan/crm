<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTicketStatusRequest;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Контроллер административной панели для управления заявками.
 * Доступен только пользователям с ролью manager или admin.
 */
class TicketController extends Controller
{
    /**
     * @param  TicketRepository $ticketRepository  Репозиторий для чтения заявок
     * @param  TicketService    $ticketService     Сервис для изменения статуса
     */
    public function __construct(
        private readonly TicketRepository $ticketRepository,
        private readonly TicketService    $ticketService,
    ) {}

    /**
     * Отображает постраничный список заявок с возможностью фильтрации.
     *
     * Поддерживаемые фильтры из query-параметров:
     * - status    — фильтр по статусу (new | in_progress | processed)
     * - email     — частичный поиск по email клиента
     * - phone     — частичный поиск по телефону клиента
     * - date_from — начало диапазона дат (Y-m-d)
     * - date_to   — конец диапазона дат (Y-m-d)
     *
     * @param  Request $request  HTTP-запрос с опциональными параметрами фильтрации
     * @return View              Вид admin.tickets.index с переменными tickets и filters
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['status', 'email', 'phone', 'date_from', 'date_to']);
        $tickets = $this->ticketRepository->getFilteredPaginated($filters);

        return view('admin.tickets.index', compact('tickets', 'filters'));
    }

    /**
     * Отображает детальную страницу заявки с информацией о клиенте и вложениями.
     *
     * @param  int  $id  Идентификатор заявки
     * @return View      Вид admin.tickets.show с переменной ticket
     *
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException  404 если не найдена
     */
    public function show(int $id): View
    {
        $ticket = $this->ticketRepository->findById($id);

        if (!$ticket) {
            abort(404);
        }

        return view('admin.tickets.show', compact('ticket'));
    }

    /**
     * Обновляет статус заявки по запросу менеджера.
     * После успешного обновления перенаправляет на страницу детали заявки.
     *
     * @param  UpdateTicketStatusRequest $request  Валидированный запрос со статусом
     * @param  int                       $id       Идентификатор заявки
     * @return RedirectResponse
     */
    public function updateStatus(UpdateTicketStatusRequest $request, int $id): RedirectResponse
    {
        $this->ticketService->updateStatus($id, $request->validated('status'));

        return redirect()
            ->route('admin.tickets.show', $id)
            ->with('success', 'Ticket status updated successfully.');
    }
}
