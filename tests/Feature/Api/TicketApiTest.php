<?php

namespace Tests\Feature\Api;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    private array $validPayload;

    protected function setUp(): void
    {
        parent::setUp();

        $this->validPayload = [
            'name'    => 'John Doe',
            'phone'   => '+79001234567',
            'email'   => 'john@example.com',
            'subject' => 'Test ticket',
            'text'    => 'This is a test message body.',
        ];
    }

    public function test_creates_ticket_with_valid_data(): void
    {
        $response = $this->postJson('/api/tickets', $this->validPayload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.subject', 'Test ticket')
                 ->assertJsonPath('data.status', 'new')
                 ->assertJsonStructure(['data' => ['id', 'subject', 'status', 'customer']]);

        $this->assertDatabaseHas('tickets', ['subject' => 'Test ticket']);
        $this->assertDatabaseHas('customers', ['email' => 'john@example.com', 'phone' => '+79001234567']);
    }

    public function test_validation_requires_e164_phone(): void
    {
        $response = $this->postJson('/api/tickets', array_merge($this->validPayload, ['phone' => '89001234567']));

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['phone']);
    }

    public function test_validation_requires_all_fields(): void
    {
        $this->postJson('/api/tickets', [])
             ->assertStatus(422)
             ->assertJsonValidationErrors(['name', 'phone', 'email', 'subject', 'text']);
    }

    public function test_rate_limit_one_ticket_per_day(): void
    {
        // First ticket should succeed
        $this->postJson('/api/tickets', $this->validPayload)->assertStatus(201);

        // Second ticket same day same email — should fail
        $this->postJson('/api/tickets', $this->validPayload)->assertStatus(422);
    }

    public function test_rate_limit_same_phone_different_email(): void
    {
        $this->postJson('/api/tickets', $this->validPayload)->assertStatus(201);

        $samePhone = array_merge($this->validPayload, ['email' => 'other@example.com']);
        $this->postJson('/api/tickets', $samePhone)->assertStatus(422);
    }

    public function test_creates_new_customer_on_first_ticket(): void
    {
        $this->assertDatabaseEmpty('customers');

        $this->postJson('/api/tickets', $this->validPayload)->assertStatus(201);

        $this->assertDatabaseCount('customers', 1);
    }

    public function test_reuses_existing_customer(): void
    {
        Customer::factory()->create([
            'email' => 'john@example.com',
            'phone' => '+79001234567',
            'name'  => 'John Doe',
        ]);

        $this->postJson('/api/tickets', $this->validPayload)->assertStatus(201);

        $this->assertDatabaseCount('customers', 1);
    }

    public function test_statistics_returns_counts(): void
    {
        Ticket::factory()->create(['created_at' => now()]);

        $response = $this->getJson('/api/tickets/statistics');

        $response->assertStatus(200)
                 ->assertJsonStructure(['data' => ['daily', 'weekly', 'monthly']])
                 ->assertJsonPath('data.daily', 1);
    }

    public function test_can_upload_files_with_ticket(): void
    {
        Storage::fake('public');

        $payload = array_merge($this->validPayload, [
            'files' => [
                UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ],
        ]);

        $response = $this->postJson('/api/tickets', $payload);

        $response->assertStatus(201);
    }
}
