<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminTicketTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create();
        $this->admin->assignRole($role);
    }

    public function test_guest_cannot_access_admin(): void
    {
        $response = $this->get('/admin/tickets');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_tickets(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/tickets');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_ticket_details(): void
    {
        $customer = Customer::create([
            'name' => 'Тест',
            'email' => 'test@example.com',
        ]);

        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'subject' => 'Тема',
            'message' => 'Сообщение',
            'status' => 'new',
        ]);

        $response = $this->actingAs($this->admin)
            ->get("/admin/tickets/{$ticket->id}");

        $response->assertStatus(200)
            ->assertSee('Тема');
    }

    public function test_admin_can_update_ticket_status(): void
    {
        $customer = Customer::create([
            'name' => 'Тест',
            'email' => 'test@example.com',
        ]);

        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'subject' => 'Тема',
            'message' => 'Сообщение',
            'status' => 'new',
        ]);

        $response = $this->actingAs($this->admin)
            ->patch("/admin/tickets/{$ticket->id}/status", [
                'status' => 'in_progress',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'in_progress',
        ]);
    }
}
