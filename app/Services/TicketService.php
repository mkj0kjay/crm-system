<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Ticket;
use App\Repositories\CustomerRepository;
use App\Repositories\TicketRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function __construct(
        private TicketRepository $ticketRepo,
        private CustomerRepository $customerRepo,
    ) {}

    public function create(array $data, array $files = []): Ticket
    {
        return DB::transaction(function () use ($data, $files) {
            $customer = $this->customerRepo->firstOrCreate(
                $data['email'],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'] ?? null,
                ]
            );

            $ticket = $this->ticketRepo->create([
                'customer_id' => $customer->id,
                'subject' => $data['subject'],
                'message' => $data['message'],
                'status' => 'new',
            ]);

            foreach ($files as $file) {
                if ($file instanceof UploadedFile) {
                    $ticket->addMedia($file)->toMediaCollection('attachments');
                }
            }

            return $ticket->load('customer');
        });
    }

    public function getStatistics(): array
    {
        return $this->ticketRepo->getStatistics();
    }

    public function updateStatus(Ticket $ticket, string $status, ?int $managerId = null): Ticket
    {
        return $this->ticketRepo->updateStatus($ticket, $status, $managerId);
    }
}
