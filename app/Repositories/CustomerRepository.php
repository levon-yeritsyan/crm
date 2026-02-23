<?php

namespace App\Repositories;

use App\Models\Customer;

/**
 * Репозиторий для работы с моделью Customer.
 * Отвечает за все операции доступа к данным клиентов.
 */
class CustomerRepository
{
    /**
     * Ищет клиента по email или номеру телефона.
     * Используется для проверки существования клиента перед созданием.
     *
     * @param  string       $email  Электронная почта клиента
     * @param  string       $phone  Телефон клиента в формате E.164
     * @return Customer|null        Найденный клиент или null
     */
    public function findByEmailOrPhone(string $email, string $phone): ?Customer
    {
        return Customer::where('email', $email)
                       ->orWhere('phone', $phone)
                       ->first();
    }

    /**
     * Возвращает существующего клиента по email или создаёт нового.
     * Поиск ведётся только по email — он является уникальным ключом.
     *
     * @param  array{name: string, phone: string, email: string} $attributes
     * @return Customer
     */
    public function firstOrCreate(array $attributes): Customer
    {
        return Customer::firstOrCreate(
            ['email' => $attributes['email']],
            $attributes
        );
    }
}
