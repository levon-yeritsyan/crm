<?php

namespace App\Services;

use App\Models\Ticket;
use App\Repositories\CustomerRepository;
use App\Repositories\TicketRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

/**
 * Сервис для управления заявками (тикетами).
 * Содержит всю бизнес-логику: создание, обновление статуса,
 * прикрепление файлов, ограничение частоты отправки и статистику.
 */
class TicketService
{
    /**
     * @param  TicketRepository   $ticketRepository    Репозиторий заявок
     * @param  CustomerRepository $customerRepository  Репозиторий клиентов
     */
    public function __construct(
        private readonly TicketRepository   $ticketRepository,
        private readonly CustomerRepository $customerRepository,
    ) {}

    /**
     * Создаёт новую заявку с необязательными вложениями.
     *
     * Алгоритм:
     * 1. Проверяет rate limit — не более одной заявки в сутки с одного email/телефона.
     * 2. Находит существующего клиента по email или создаёт нового.
     * 3. Сохраняет заявку со статусом «new».
     * 4. Прикрепляет загруженные файлы через MediaLibrary.
     *
     * @param  array{name: string, phone: string, email: string, subject: string, text: string} $data
     * @param  UploadedFile[] $files  Массив загруженных файлов (может быть пустым)
     * @return Ticket                 Созданная заявка с загруженным отношением customer
     *
     * @throws ValidationException   Если клиент уже отправлял заявку сегодня
     */
    public function createTicket(array $data, array $files = []): Ticket
    {
        if ($this->ticketRepository->hasRecentTicket($data['email'], $data['phone'])) {
            throw ValidationException::withMessages([
                'email' => ['You can only submit one ticket per day from the same email or phone number.'],
            ]);
        }

        $customer = $this->customerRepository->firstOrCreate([
            'name'  => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
        ]);

        $ticket = $this->ticketRepository->create([
            'customer_id' => $customer->id,
            'subject'     => $data['subject'],
            'text'        => $data['text'],
            'status'      => 'new',
        ]);

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $ticket->addMedia($file)->toMediaCollection('attachments');
            }
        }

        return $ticket->load('customer');
    }

    /**
     * Обновляет статус существующей заявки.
     * При переводе в статус «processed» автоматически фиксируется дата ответа.
     *
     * @param  int    $ticketId  Идентификатор заявки
     * @param  string $status    Новый статус: new | in_progress | processed
     * @return Ticket            Обновлённая заявка
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException  404 если заявка не найдена
     */
    public function updateStatus(int $ticketId, string $status): Ticket
    {
        $ticket = $this->ticketRepository->findById($ticketId);

        if (!$ticket) {
            abort(404, 'Ticket not found.');
        }

        return $this->ticketRepository->updateStatus($ticket, $status);
    }

    /**
     * Возвращает статистику заявок за три периода.
     *
     * @return array{daily: int, weekly: int, monthly: int}
     */
    public function getStatistics(): array
    {
        return [
            'daily'   => $this->ticketRepository->getDailyCount(),
            'weekly'  => $this->ticketRepository->getWeeklyCount(),
            'monthly' => $this->ticketRepository->getMonthlyCount(),
        ];
    }
}
