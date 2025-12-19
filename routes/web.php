<?php

use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::get('/' , function () {
    if (auth()->check()) {
        return redirect('/admin/tickets');
    }
    return redirect('/login');
});

Route::get('/widget', [WidgetController::class, 'show'])->name('widget');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
    Route::patch('/tickets/{ticket}/status', [AdminTicketController::class, 'updateStatus'])->name('tickets.update-status');
});

Route::get('/login', function () {
    if (auth()->check()) {
        return redirect('/admin/tickets');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->only('email', 'password');

    if (auth()->attempt($credentials)) {
        request()->session()->regenerate();
        return redirect()->intended('/admin/tickets');
    }

    return back()->withErrors(['email' => 'Неверный email или пароль.']);
});

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
