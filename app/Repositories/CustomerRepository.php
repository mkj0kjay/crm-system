<?php

namespace App\Repositories;

use App\Models\Customer;

class CustomerRepository
{
    public function firstOrCreate(string $email, array $attributes): Customer
    {
        return Customer::firstOrCreate(
            ['email' => $email],
            $attributes
        );
    }

    public function findByEmail(string $email): ?Customer
    {
        return Customer::where('email', $email)->first();
    }
}
