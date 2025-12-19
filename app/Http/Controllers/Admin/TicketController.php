<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketFilterRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private TicketRepository $ticketRepo,
        private TicketService $ticketService,
    ) {}

    public function index(TicketFilterRequest $request): View
    {
        $tickets = $this->ticketRepo->getFiltered(
            $request->validated(),
            $request->integer('per_page', 15)
        );

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'filters' => $request->validated(),
        ]);
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load(['customer', 'manager', 'media']);

        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->ticketService->updateStatus(
            $ticket,
            $request->validated('status'),
            auth()->id()
        );

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('success', 'Статус заявки обновлён.');
    }
}
