<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Репозиторий для работы с моделью Ticket.
 * Инкапсулирует все SQL-запросы и фильтрацию заявок.
 */
class TicketRepository
{
    /**
     * Создаёт новую заявку в базе данных.
     *
     * @param  array<string, mixed> $data  Данные заявки (customer_id, subject, text, status)
     * @return Ticket                      Созданная заявка
     */
    public function create(array $data): Ticket
    {
        return Ticket::create($data);
    }

    /**
     * Находит заявку по идентификатору вместе со связанными клиентом и медиафайлами.
     *
     * @param  int          $id  Идентификатор заявки
     * @return Ticket|null       Заявка с загруженными отношениями или null
     */
    public function findById(int $id): ?Ticket
    {
        return Ticket::with(['customer', 'media'])->find($id);
    }

    /**
     * Обновляет статус заявки.
     * Если новый статус — processed, автоматически устанавливает answered_at = now().
     *
     * @param  Ticket $ticket  Заявка для обновления
     * @param  string $status  Новый статус: new | in_progress | processed
     * @return Ticket          Обновлённая заявка из базы
     */
    public function updateStatus(Ticket $ticket, string $status): Ticket
    {
        $ticket->update([
            'status'      => $status,
            'answered_at' => $status === 'processed' ? now() : $ticket->answered_at,
        ]);

        return $ticket->fresh();
    }

    /**
     * Возвращает постраничный список заявок с применением фильтров.
     *
     * @param  array{
     *     status?: string|null,
     *     email?: string|null,
     *     phone?: string|null,
     *     date_from?: string|null,
     *     date_to?: string|null
     * } $filters   Набор фильтров из запроса
     * @param  int $perPage   Количество записей на страницу (по умолчанию 20)
     * @return LengthAwarePaginator<Ticket>
     */
    public function getFilteredPaginated(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return Ticket::with('customer')
            ->filterByStatus($filters['status'] ?? null)
            ->filterByEmail($filters['email'] ?? null)
            ->filterByPhone($filters['phone'] ?? null)
            ->filterByDate($filters['date_from'] ?? null, $filters['date_to'] ?? null)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Проверяет, была ли уже отправлена заявка сегодня
     * с данного email или номера телефона (rate limiting).
     *
     * @param  string $email  Email для проверки
     * @param  string $phone  Телефон для проверки
     * @return bool           true — заявка уже существует, false — нет
     */
    public function hasRecentTicket(string $email, string $phone): bool
    {
        return Ticket::whereHas('customer', function ($q) use ($email, $phone) {
            $q->where('email', $email)->orWhere('phone', $phone);
        })->whereDate('created_at', today())->exists();
    }

    /**
     * Возвращает количество заявок, созданных сегодня.
     *
     * @return int
     */
    public function getDailyCount(): int
    {
        return Ticket::daily()->count();
    }

    /**
     * Возвращает количество заявок, созданных на текущей неделе.
     *
     * @return int
     */
    public function getWeeklyCount(): int
    {
        return Ticket::weekly()->count();
    }

    /**
     * Возвращает количество заявок, созданных в текущем месяце.
     *
     * @return int
     */
    public function getMonthlyCount(): int
    {
        return Ticket::monthly()->count();
    }
}
