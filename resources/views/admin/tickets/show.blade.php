@extends('layouts.admin')

@section('title', 'Заявка #' . $ticket->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Заявка #{{ $ticket->id }}</h2>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">← Назад к списку</a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ $ticket->subject }}</h5>
                </div>
                <div class="card-body">
                    <p style="white-space: pre-wrap;">{{ $ticket->message }}</p>
                </div>
            </div>

            @if($ticket->media->count())
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Вложения ({{ $ticket->media->count() }})</h6>
                    </div>
                    <div class="card-body">
                        <ul class="attachment-list">
                            @foreach($ticket->media as $media)
                                <li>
                                    <a href="{{ $media->getUrl() }}" target="_blank" class="text-decoration-none">
                                        📎 {{ $media->file_name }}
                                    </a>
                                    <span class="text-muted small ms-2">
                                        {{ number_format($media->size / 1024, 1) }} КБ
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Клиент</h6>
                </div>
                <div class="card-body">
                    <p><strong>Имя:</strong> {{ $ticket->customer->name }}</p>
                    <p><strong>Email:</strong> {{ $ticket->customer->email }}</p>
                    @if($ticket->customer->phone)
                        <p><strong>Телефон:</strong> {{ $ticket->customer->phone }}</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Статус</h6>
                </div>
                <div class="card-body">
                    <p>
                        <span class="badge badge-{{ $ticket->status }} fs-6">
                            @switch($ticket->status)
                                @case('new') Новая @break
                                @case('in_progress') В работе @break
                                @case('processed') Обработана @break
                            @endswitch
                        </span>
                    </p>
                    <p class="text-muted small mb-1">
                        Создана: {{ $ticket->created_at->format('d.m.Y H:i') }}
                    </p>
                    @if($ticket->responded_at)
                        <p class="text-muted small mb-1">
                            Ответ: {{ $ticket->responded_at->format('d.m.Y H:i') }}
                        </p>
                    @endif
                    @if($ticket->manager)
                        <p class="text-muted small mb-0">
                            Менеджер: {{ $ticket->manager->name }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Изменить статус</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.tickets.update-status', $ticket) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <select name="status" class="form-select">
                                <option value="new" @selected($ticket->status === 'new')>Новая</option>
                                <option value="in_progress" @selected($ticket->status === 'in_progress')>В работе</option>
                                <option value="processed" @selected($ticket->status === 'processed')>Обработана</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Обновить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
