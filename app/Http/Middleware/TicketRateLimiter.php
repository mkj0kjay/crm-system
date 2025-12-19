<?php

namespace App\Http\Middleware;

use App\Models\Ticket;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TicketRateLimiter
{
    public function handle(Request $request, Closure $next): Response
    {
        $email = $request->input('email');
        $phone = $request->input('phone');

        $recentTicket = Ticket::where('created_at', '>=', now()->subDay())
            ->whereHas('customer', function ($query) use ($email, $phone) {
                $query->where('email', $email);
                if ($phone) {
                    $query->orWhere('phone', $phone);
                }
            })
            ->exists();

        if ($recentTicket) {
            return response()->json([
                'success' => false,
                'message' => 'Вы уже отправляли заявку за последние 24 часа. Попробуйте позже.',
            ], 429);
        }

        return $next($request);
    }
}
