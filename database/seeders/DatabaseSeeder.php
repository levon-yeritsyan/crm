<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

/**
 * Основной сидер базы данных.
 *
 * Создаёт роли, тестовых пользователей (admin, manager),
 * 10 случайных клиентов с заявками и дополнительного клиента
 * с заявками за сегодня и текущую неделю для демонстрации статистики.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Заполняет базу данных начальными тестовыми данными.
     *
     * Порядок выполнения:
     * 1. Создание ролей manager и admin (идемпотентно через firstOrCreate).
     * 2. Создание пользователя admin@crm.test с ролью admin.
     * 3. Создание пользователя manager@crm.test с ролью manager.
     * 4. Создание 10 клиентов с 1–5 заявками каждый.
     * 5. Создание клиента с заявками за сегодня и текущую неделю.
     *
     * @return void
     */
    public function run(): void
    {
        // Create roles
        Role::firstOrCreate(['name' => 'manager']);
        Role::firstOrCreate(['name' => 'admin']);

        // Create admin user
        $admin = User::factory()->create([
            'name'     => 'Admin User',
            'email'    => 'admin@crm.test',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        // Create manager user
        $manager = User::factory()->create([
            'name'     => 'Manager User',
            'email'    => 'manager@crm.test',
            'password' => bcrypt('password'),
        ]);
        $manager->assignRole('manager');

        // Create customers and tickets
        $customers = Customer::factory(10)->create();

        foreach ($customers as $customer) {
            Ticket::factory(rand(1, 5))->create(['customer_id' => $customer->id]);
        }

        // Ensure tickets for today/week/month for statistics demo
        $recentCustomer = Customer::factory()->create([
            'name'  => 'Recent Client',
            'phone' => '+79001234567',
            'email' => 'recent@example.com',
        ]);

        Ticket::factory()->newStatus()->create([
            'customer_id' => $recentCustomer->id,
            'subject'     => 'Urgent issue today',
            'created_at'  => now(),
        ]);

        Ticket::factory()->create([
            'customer_id' => $recentCustomer->id,
            'subject'     => 'Issue from this week',
            'created_at'  => now()->startOfWeek()->addDay(),
        ]);
    }
}
