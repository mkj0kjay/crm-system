<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_ticket(): void
    {
        $response = $this->postJson('/api/tickets', [
            'name' => 'Тест',
            'email' => 'test@example.com',
            'phone' => '+79991234567',
            'subject' => 'Тестовая тема',
            'message' => 'Тестовое сообщение',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Ваша заявка успешно отправлена.',
            ]);

        $this->assertDatabaseHas('tickets', [
            'subject' => 'Тестовая тема',
        ]);

        $this->assertDatabaseHas('customers', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_validation_fails_without_required_fields(): void
    {
        $response = $this->postJson('/api/tickets', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_rate_limit_blocks_duplicate_tickets(): void
    {
        $customer = Customer::create([
            'name' => 'Тест',
            'email' => 'test@example.com',
            'phone' => '+79991234567',
        ]);

        Ticket::create([
            'customer_id' => $customer->id,
            'subject' => 'Первая заявка',
            'message' => 'Тест',
            'status' => 'new',
        ]);

        $response = $this->postJson('/api/tickets', [
            'name' => 'Тест',
            'email' => 'test@example.com',
            'subject' => 'Вторая заявка',
            'message' => 'Тест',
        ]);

        $response->assertStatus(429);
    }

    public function test_can_get_statistics(): void
    {
        $response = $this->getJson('/api/tickets/statistics');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'today',
                    'this_week',
                    'this_month',
                    'by_status',
                    'total',
                ],
            ]);
    }
}
