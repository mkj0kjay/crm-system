@extends('layouts.admin')

@section('title', 'Заявки')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Заявки</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.tickets.index') }}">
                <div class="filters-bar mb-3">
                    <div class="form-group">
                        <label class="form-label">Статус</label>
                        <select name="status" class="form-select" style="width: 150px;">
                            <option value="">Все</option>
                            <option value="new" @selected(($filters['status'] ?? '') === 'new')>Новая</option>
                            <option value="in_progress" @selected(($filters['status'] ?? '') === 'in_progress')>В работе</option>
                            <option value="processed" @selected(($filters['status'] ?? '') === 'processed')>Обработана</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">С</label>
                        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">По</label>
                        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" value="{{ $filters['email'] ?? '' }}" class="form-control" placeholder="Поиск по email...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Телефон</label>
                        <input type="text" name="phone" value="{{ $filters['phone'] ?? '' }}" class="form-control" placeholder="Поиск по телефону...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">Фильтр</button>
                            <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">Сбросить</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Тема</th>
                        <th>Клиент</th>
                        <th>Статус</th>
                        <th>Создана</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>#{{ $ticket->id }}</td>
                            <td>{{ Str::limit($ticket->subject, 40) }}</td>
                            <td>
                                {{ $ticket->customer->name }}<br>
                                <small class="text-muted">{{ $ticket->customer->email }}</small>
                            </td>
                            <td>
                                <span class="badge badge-{{ $ticket->status }}">
                                    @switch($ticket->status)
                                        @case('new') Новая @break
                                        @case('in_progress') В работе @break
                                        @case('processed') Обработана @break
                                    @endswitch
                                </span>
                            </td>
                            <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-primary btn-sm">Открыть</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Заявки не найдены.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($tickets->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $tickets->withQueryString()->links() }}
        </div>
    @endif
@endsection
