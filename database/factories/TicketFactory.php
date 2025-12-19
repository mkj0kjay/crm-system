<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'manager_id' => null,
            'subject' => fake()->sentence(4),
            'message' => fake()->paragraphs(2, true),
            'status' => fake()->randomElement(['new', 'in_progress', 'processed']),
            'responded_at' => null,
        ];
    }

    public function statusNew(): static
    {
        return $this->state(['status' => 'new']);
    }

    public function inProgress(): static
    {
        return $this->state(['status' => 'in_progress']);
    }

    public function processed(): static
    {
        return $this->state([
            'status' => 'processed',
            'responded_at' => now(),
        ]);
    }

    public function assignedTo(User $manager): static
    {
        return $this->state([
            'manager_id' => $manager->id,
        ]);
    }
}
