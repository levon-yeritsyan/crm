<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для генерации тестовых данных модели Ticket.
 * Поддерживает состояния newStatus() и processed() для управления статусом.
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    /**
     * Возвращает набор атрибутов по умолчанию для модели Ticket.
     *
     * Статус выбирается случайно из допустимых значений.
     * Поле answered_at заполняется только для статуса 'processed'.
     * Дата создания — случайная за последние 90 дней.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['new', 'in_progress', 'processed'];
        $status   = $this->faker->randomElement($statuses);

        return [
            'customer_id' => Customer::factory(),
            'subject'     => $this->faker->sentence(4),
            'text'        => $this->faker->paragraphs(2, true),
            'status'      => $status,
            'answered_at' => $status === 'processed' ? $this->faker->dateTimeBetween('-30 days', 'now') : null,
            'created_at'  => $this->faker->dateTimeBetween('-90 days', 'now'),
        ];
    }

    /**
     * Переводит заявку в статус 'new' с пустым answered_at.
     *
     * @return static
     */
    public function newStatus(): static
    {
        return $this->state(['status' => 'new', 'answered_at' => null]);
    }

    /**
     * Переводит заявку в статус 'processed' с текущим временем ответа.
     *
     * @return static
     */
    public function processed(): static
    {
        return $this->state([
            'status'      => 'processed',
            'answered_at' => now(),
        ]);
    }
}
