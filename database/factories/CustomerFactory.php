<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для генерации тестовых данных модели Customer.
 * Генерирует уникальные email и телефон в формате E.164 (+7XXXXXXXXXX).
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    /**
     * Возвращает набор атрибутов по умолчанию для модели Customer.
     *
     * Телефон генерируется в формате E.164: +7 и 10 случайных цифр.
     * Email и телефон гарантированно уникальны в рамках одного прогона.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // E.164 format: +7XXXXXXXXXX
        $phone = '+7' . $this->faker->unique()->numerify('##########');

        return [
            'name'  => $this->faker->name(),
            'phone' => $phone,
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
