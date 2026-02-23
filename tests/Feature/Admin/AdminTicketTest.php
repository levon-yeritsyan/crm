<?php

namespace Tests\Feature\Admin;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminTicketTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        // CSRF is irrelevant for backend form logic tests
        $this->withoutMiddleware(ValidateCsrfToken::class);

        Role::create(['name' => 'manager']);
        Role::create(['name' => 'admin']);

        $this->manager = User::factory()->create();
        $this->manager->assignRole('manager');
    }

    public function test_unauthenticated_redirected_to_login(): void
    {
        $this->get(route('admin.tickets.index'))->assertRedirect(route('admin.login'));
    }

    public function test_manager_can_access_ticket_list(): void
    {
        $this->actingAs($this->manager)
             ->get(route('admin.tickets.index'))
             ->assertOk()
             ->assertViewIs('admin.tickets.index');
    }

    public function test_manager_can_view_ticket_details(): void
    {
        $ticket = Ticket::factory()->create();

        $this->actingAs($this->manager)
             ->get(route('admin.tickets.show', $ticket->id))
             ->assertOk()
             ->assertViewIs('admin.tickets.show');
    }

    public function test_manager_can_change_ticket_status(): void
    {
        $ticket = Ticket::factory()->newStatus()->create();

        $this->actingAs($this->manager)
             ->patch(route('admin.tickets.status', $ticket->id), ['status' => 'processed'])
             ->assertRedirect(route('admin.tickets.show', $ticket->id));

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'processed']);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $ticket = Ticket::factory()->create();

        $this->actingAs($this->manager)
             ->patch(route('admin.tickets.status', $ticket->id), ['status' => 'invalid'])
             ->assertSessionHasErrors('status');
    }

    public function test_manager_can_filter_tickets_by_status(): void
    {
        Ticket::factory()->newStatus()->create();
        Ticket::factory()->processed()->create();

        $response = $this->actingAs($this->manager)
                         ->get(route('admin.tickets.index', ['status' => 'new']));

        $response->assertOk();
        $tickets = $response->viewData('tickets');
        $this->assertTrue($tickets->every(fn ($t) => $t->status === 'new'));
    }
}
