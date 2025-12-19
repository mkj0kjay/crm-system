<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TicketRepository
{
    public function create(array $data): Ticket
    {
        return Ticket::create($data);
    }

    public function find(int $id): ?Ticket
    {
        return Ticket::with(['customer', 'manager', 'media'])->find($id);
    }

    public function getFiltered(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Ticket::with(['customer', 'manager'])
            ->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['email'])) {
            $query->whereHas('customer', function (Builder $q) use ($filters) {
                $q->where('email', 'like', '%' . $filters['email'] . '%');
            });
        }

        if (!empty($filters['phone'])) {
            $query->whereHas('customer', function (Builder $q) use ($filters) {
                $q->where('phone', 'like', '%' . $filters['phone'] . '%');
            });
        }

        return $query->paginate($perPage);
    }

    public function updateStatus(Ticket $ticket, string $status, ?int $managerId = null): Ticket
    {
        $data = ['status' => $status];

        if ($managerId) {
            $data['manager_id'] = $managerId;
        }

        if ($status === 'processed') {
            $data['responded_at'] = now();
        }

        $ticket->update($data);

        return $ticket->fresh();
    }

    public function getStatistics(): array
    {
        return [
            'today' => Ticket::today()->count(),
            'this_week' => Ticket::thisWeek()->count(),
            'this_month' => Ticket::thisMonth()->count(),
            'by_status' => [
                'new' => Ticket::byStatus('new')->count(),
                'in_progress' => Ticket::byStatus('in_progress')->count(),
                'processed' => Ticket::byStatus('processed')->count(),
            ],
            'total' => Ticket::count(),
        ];
    }
}
