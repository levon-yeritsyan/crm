<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\Ticket;
use App\Repositories\CustomerRepository;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TicketServiceTest extends TestCase
{
    use RefreshDatabase;

    private TicketService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new TicketService(
            new TicketRepository(),
            new CustomerRepository(),
        );
    }

    public function test_get_statistics_returns_correct_structure(): void
    {
        $stats = $this->service->getStatistics();

        $this->assertArrayHasKey('daily', $stats);
        $this->assertArrayHasKey('weekly', $stats);
        $this->assertArrayHasKey('monthly', $stats);
    }

    public function test_create_ticket_throws_on_rate_limit(): void
    {
        $data = [
            'name'    => 'Test User',
            'phone'   => '+79001234567',
            'email'   => 'test@example.com',
            'subject' => 'First',
            'text'    => 'Body',
        ];

        $this->service->createTicket($data);

        $this->expectException(ValidationException::class);
        $this->service->createTicket($data);
    }

    public function test_update_status_changes_status(): void
    {
        $ticket = Ticket::factory()->newStatus()->create();

        $updated = $this->service->updateStatus($ticket->id, 'processed');

        $this->assertEquals('processed', $updated->status);
        $this->assertNotNull($updated->answered_at);
    }
}
