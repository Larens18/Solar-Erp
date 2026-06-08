@extends('layouts.main')
@section('title', 'My Task Inbox')

@section('content')
    <main id="main" class="main">

        <div class="dashboard-header pagetitle">
            <h1>My Task Inbox</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}">Employee Management</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employee.tasks.index') }}">Task Management</a></li>
                    <li class="breadcrumb-item active">Inbox</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-inbox me-2 text-primary"></i> Tasks I'm part of
                        </h5>
                        @if ($totalUnread > 0)
                            <span class="badge rounded-pill bg-danger px-3 py-2">
                                {{ $totalUnread }} unread
                            </span>
                        @endif
                    </div>

                    @if ($rows->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-chat-square-dots display-4 d-block mb-2 text-secondary"></i>
                            You haven't been added to any task chats yet.
                            <div class="small mt-1">When someone <code>@mention</code>s you in a task chat,
                                assigns a task to you, or you join a chat, it will appear here.</div>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach ($rows as $row)
                                @php
                                    $task     = $row['task'];
                                    $employee = $row['employee'];
                                    $latest   = $row['latest'];
                                    $unread   = $row['unread_count'];
                                    $url      = $employee
                                        ? route('employee.tasks.board', $employee->id)
                                            . '?date=' . optional($task->scheduled_date)->format('Y-m-d')
                                            . '&task=' . $task->id
                                            . '&chat=1'
                                        : '#';
                                @endphp
                                <a href="{{ $url }}"
                                    class="list-group-item list-group-item-action d-flex align-items-start gap-3 py-3
                                        {{ $unread > 0 ? 'bg-light-warning' : '' }}">
                                    <div class="flex-shrink-0">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center
                                                    {{ $unread > 0 ? 'bg-warning text-dark' : 'bg-light text-secondary' }}"
                                                style="width: 42px; height: 42px;">
                                            <i class="bi bi-{{ $unread > 0 ? 'chat-left-dots-fill' : 'chat-left-text' }}"></i>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div>
                                                <span class="fw-bold text-primary">{{ $task->title }}</span>
                                                <span class="badge ms-1
                                                    {{ $task->status === 'Completed' ? 'bg-success'
                                                        : ($task->status === 'In Progress' ? 'bg-info text-dark'
                                                        : ($task->status === 'Skipped' ? 'bg-secondary' : 'bg-warning text-dark')) }}">
                                                    {{ $task->status }}
                                                </span>
                                            </div>
                                            @if ($unread > 0)
                                                <span class="badge bg-danger rounded-pill">{{ $unread }} new</span>
                                            @elseif ($latest)
                                                <span class="text-muted small">{{ $latest->created_at->diffForHumans() }}</span>
                                            @endif
                                        </div>

                                        <div class="small text-muted mb-1">
                                            @if ($employee)
                                                <i class="bi bi-person me-1"></i>
                                                {{ $employee->first_name }} {{ $employee->last_name }}
                                                @if ($employee->department)
                                                    &middot; {{ $employee->department->name }}
                                                @endif
                                            @endif
                                            @if ($task->scheduled_date)
                                                &middot; <i class="bi bi-calendar-event me-1"></i>
                                                {{ \Carbon\Carbon::parse($task->scheduled_date)->format('d M Y') }}
                                            @endif
                                        </div>

                                        @if ($latest)
                                            <div class="text-dark text-truncate" style="max-width: 800px;">
                                                <span class="text-muted small">
                                                    {{ optional($latest->user)->first_name ?? 'Someone' }}:
                                                </span>
                                                {{ \Illuminate\Support\Str::limit(strip_tags(preg_replace('/@\[([^\]]+)\]\(\d+\)/', '@$1', $latest->body)), 140, '...') }}
                                            </div>
                                        @else
                                            <div class="text-muted small fst-italic">No messages yet — click to open the task.</div>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>
@endsection

@push('styles')
    <style>
        .bg-light-warning { background-color: #fff8e1 !important; }
    </style>
@endpush
