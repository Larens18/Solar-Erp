@extends('layouts.main')
@section('title', 'Task Board — ' . $employee->first_name . ' ' . $employee->last_name)

@php
    $statuses = \App\Models\EmployeeTask::STATUSES;
    $statusMeta = [
        'Pending' => ['icon' => 'bi-hourglass-split', 'class' => 'col-pending', 'badge' => 'bg-warning text-dark'],
        'In Progress' => ['icon' => 'bi-arrow-repeat', 'class' => 'col-progress', 'badge' => 'bg-info text-dark'],
        'Completed' => ['icon' => 'bi-check2-circle', 'class' => 'col-done', 'badge' => 'bg-success'],
        'Skipped' => ['icon' => 'bi-slash-circle', 'class' => 'col-skip', 'badge' => 'bg-secondary'],
    ];
@endphp

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => $employee->first_name . ' ' . $employee->last_name . ' — Task Board',
            'breadcrumbs' => [
                'Employee Management' => route('employee.dashboard'),
                'Task Management' => route('employee.tasks.index'),
                'Board' => null,
            ],
            'back_url' => route('employee.tasks.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            {{-- ===== Employee Strip ===== --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body d-flex flex-wrap align-items-center gap-3">
                    <div class="emp-avatar-lg">
                        {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name ?? '', 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-0 fw-bold">{{ $employee->first_name }} {{ $employee->last_name }}</h5>
                        <small class="text-muted">
                            <span class="badge bg-light text-dark border">{{ $employee->employee_id }}</span>
                            {{ $employee->designation ?? '-' }}
                            @if ($employee->department)
                                &middot; {{ $employee->department->name }}
                            @endif
                        </small>
                    </div>
                    <div>
                        @can('EmployeeTaskMgmt-Create')
                            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal"
                                data-bs-target="#addTaskModal">
                                <i class="bi bi-plus-circle me-1"></i> Add Task
                            </button>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- ===== Timeline Date Picker ===== --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <h6 class="mb-0 fw-bold text-secondary">
                            <i class="bi bi-calendar3 me-1"></i> Showing tasks for
                            <span class="text-primary">{{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}</span>
                        </h6>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('employee.tasks.board', [$employee->id, 'date' => \Carbon\Carbon::parse($date)->subDay()->toDateString()]) }}"
                                class="btn btn-sm btn-light"><i class="bi bi-chevron-left"></i></a>
                            <input type="date" id="datePicker" value="{{ $date }}"
                                class="form-control form-control-sm" style="max-width: 170px;">
                            <a href="{{ route('employee.tasks.board', [$employee->id, 'date' => \Carbon\Carbon::today()->toDateString()]) }}"
                                class="btn btn-sm btn-outline-primary">Today</a>
                            <a href="{{ route('employee.tasks.board', [$employee->id, 'date' => \Carbon\Carbon::parse($date)->addDay()->toDateString()]) }}"
                                class="btn btn-sm btn-light"><i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>

                    <div class="timeline-strip">
                        @foreach ($timeline as $d)
                            @php $isActive = $d->toDateString() === $date; @endphp
                            <a href="{{ route('employee.tasks.board', [$employee->id, 'date' => $d->toDateString()]) }}"
                                class="timeline-day {{ $isActive ? 'active' : '' }} {{ $d->isToday() ? 'is-today' : '' }}">
                                <div class="t-day">{{ $d->format('D') }}</div>
                                <div class="t-date">{{ $d->format('d') }}</div>
                                <div class="t-mon">{{ $d->format('M') }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ===== Kanban Board ===== --}}
            <div class="kanban">
                @foreach ($statuses as $status)
                    @php $meta = $statusMeta[$status]; @endphp
                    <div class="kanban-col {{ $meta['class'] }}">
                        <div class="kanban-col-header">
                            <div>
                                <i class="bi {{ $meta['icon'] }} me-1"></i>
                                <span class="fw-bold">{{ $status }}</span>
                            </div>
                            <span class="badge {{ $meta['badge'] }} rounded-pill"
                                data-col-count>{{ $grouped[$status]->count() }}</span>
                        </div>

                        <div class="kanban-list" data-status="{{ $status }}">
                            @foreach ($grouped[$status] as $task)
                                @include('employee.tasks.partials.card', ['task' => $task])
                            @endforeach
                        </div>

                        <button type="button" class="kanban-add-btn" data-bs-toggle="modal" data-bs-target="#addTaskModal"
                            data-default-status="{{ $status }}">
                            <i class="bi bi-plus"></i> Add task to {{ $status }}
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- ===== Deleted Tasks ===== --}}
            @if ($deletedTasks->isNotEmpty())
                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center" role="button"
                        data-bs-toggle="collapse" data-bs-target="#deletedTasksBody">
                        <h6 class="mb-0 fw-bold text-danger">
                            <i class="bi bi-trash me-1"></i> Deleted Tasks
                            <span class="badge bg-danger-subtle text-danger border ms-1">{{ $deletedTasks->count() }}</span>
                        </h6>
                        <i class="bi bi-chevron-down text-muted"></i>
                    </div>
                    <div class="collapse show" id="deletedTasksBody">
                        <div class="card-body">
                            <div class="row g-2">
                                @foreach ($deletedTasks as $task)
                                    <div class="col-12 col-md-6 col-xl-4">
                                        <div class="border rounded p-2 h-100 bg-light position-relative">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <div class="fw-semibold text-decoration-line-through text-muted">{{ $task->title }}</div>
                                                <span class="badge {{ $statusMeta[$task->status]['badge'] ?? 'bg-secondary' }}">{{ $task->status }}</span>
                                            </div>
                                            <div class="small text-danger mt-1"><i class="bi bi-chat-left-quote me-1"></i>{{ $task->deletion_remark ?: '—' }}</div>
                                            <div class="small text-muted mt-1">
                                                Deleted by
                                                <strong>{{ $task->deletedBy ? trim(($task->deletedBy->first_name ?? '').' '.($task->deletedBy->last_name ?? '')) : 'Unknown' }}</strong>
                                                · {{ optional($task->deleted_at)->format('d M Y, h:i A') }}
                                            </div>
                                            @can('EmployeeTaskMgmt-Delete')
                                                <button type="button" class="btn btn-sm btn-outline-success mt-2 task-restore-btn"
                                                    data-task-id="{{ $task->id }}" data-task-title="{{ $task->title }}">
                                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                                </button>
                                            @endcan
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        {{-- ===== Edit Task Modal ===== --}}
        <div class="modal fade" id="editTaskModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="editTaskForm" autocomplete="off">
                        @csrf
                        <input type="hidden" name="task_id" id="editTaskId" value="">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-pencil-square me-1"></i> Edit Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="editTaskTitle" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea name="description" id="editTaskDesc" rows="3" class="form-control"></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Priority</label>
                                    <select name="priority" id="editTaskPriority" class="form-select">
                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Scheduled</label>
                                    <input type="date" name="scheduled_date" id="editTaskScheduled" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Due</label>
                                    <input type="date" name="due_date" id="editTaskDue" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== Delete Task Modal ===== --}}
        <div class="modal fade" id="deleteTaskModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="deleteTaskForm" autocomplete="off">
                        @csrf
                        <input type="hidden" name="task_id" id="deleteTaskId" value="">
                        <div class="modal-header">
                            <h5 class="modal-title text-danger"><i class="bi bi-trash me-1"></i> Delete Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-2">You are about to delete <strong id="deleteTaskTitle">this task</strong>. It will be moved to <em>Deleted Tasks</em> and can be restored.</p>
                            <label class="form-label fw-bold">Reason for deletion <span class="text-danger">*</span></label>
                            <textarea name="deletion_remark" id="deleteTaskRemark" rows="3" class="form-control" required
                                placeholder="Why is this task being deleted?"></textarea>
                            <div class="invalid-feedback" id="deleteRemarkError">Please provide a reason.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Delete Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== Add Task Modal ===== --}}
        <div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="addTaskForm" autocomplete="off">
                        @csrf
                        <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                        <input type="hidden" name="status" id="addTaskStatus" value="Pending">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-plus-circle me-1"></i> New Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" required autocomplete="off"
                                        placeholder="What needs to be done?">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea name="description" rows="3" class="form-control" placeholder="Optional details"></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Priority</label>
                                    <select name="priority" class="form-select">
                                        <option value="Low">Low</option>
                                        <option value="Medium" selected>Medium</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Scheduled</label>
                                    <input type="date" name="scheduled_date" class="form-control"
                                        value="{{ $date }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Due</label>
                                    <input type="date" name="due_date" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Save
                                Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== Task Side Panel (Details + History + Chat) ===== --}}
        <div id="taskPanelBackdrop" class="task-panel-backdrop"></div>
        <aside id="taskPanel" class="task-panel">
            <div class="task-panel-header">
                <div class="flex-grow-1">
                    <div class="small text-muted">Task</div>
                    <h6 class="mb-0 fw-bold text-primary" id="taskPanelTitle">—</h6>
                </div>
                <button type="button" class="btn btn-sm btn-light" id="taskPanelClose">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="task-panel-section task-panel-details">
                <div class="task-panel-section-header">
                    <strong><i class="bi bi-info-circle me-1"></i> Details</strong>
                    <span id="taskDetailsStatus" class="badge bg-secondary">—</span>
                </div>
                <div class="task-panel-details-body" id="taskDetailsBody">
                    <div class="text-center text-muted small py-3">Select a task to load details.</div>
                </div>
            </div>

            <div class="task-panel-section" id="taskHistorySection">
                <div class="task-panel-section-header">
                    <strong><i class="bi bi-clock-history me-1"></i> History</strong>
                    <span class="text-muted small" id="taskHistoryCount"></span>
                </div>
                <div class="task-panel-history" id="taskHistoryList">
                    <div class="text-center text-muted small py-3">Select a task to load history.</div>
                </div>
            </div>

            <div class="task-panel-section task-panel-chat-section">
                <div class="task-panel-section-header">
                    <strong><i class="bi bi-chat-left-text me-1"></i> Chat</strong>
                    <span class="text-muted small" id="taskChatStatus"></span>
                </div>
                <div class="task-panel-chat" id="taskChatList">
                    <div class="text-center text-muted small py-3">Select a task to load chat.</div>
                </div>

                <div class="task-panel-composer position-relative">
                    <div id="mentionPopup" class="mention-popup d-none"></div>
                    <div class="input-group">
                        <textarea id="taskChatInput" class="form-control" rows="2" placeholder="Type a message... use @ to mention"
                            disabled></textarea>
                        <button class="btn btn-primary" id="taskChatSend" disabled>
                            <i class="bi bi-send"></i>
                        </button>
                    </div>
                    <div class="small text-muted mt-1">
                        Tip: type <kbd>@</kbd> to mention an employee.
                    </div>
                </div>
            </div>
        </aside>

    </main>
@endsection

@push('styles')
    <style>
        .emp-avatar-lg {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6f7df8, #3075ba);
            color: #fff;
            font-weight: 700;
            font-size: 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Timeline strip */
        .timeline-strip {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 6px 0 2px;
        }

        .timeline-day {
            flex: 0 0 auto;
            min-width: 76px;
            text-align: center;
            border-radius: 10px;
            padding: 8px 6px;
            border: 1px solid #e7eaf0;
            background: #f8f9fc;
            color: #4a5568;
            text-decoration: none;
            transition: all .15s ease;
        }

        .timeline-day:hover {
            background: #eef5ff;
            color: #3075ba;
        }

        .timeline-day.active {
            background: linear-gradient(135deg, #3075ba, #4a8fd1);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 4px 10px rgba(48, 117, 186, .25);
        }

        .timeline-day.is-today:not(.active) {
            border-color: #3075ba;
            color: #3075ba;
        }

        .timeline-day .t-day {
            font-size: .68rem;
            text-transform: uppercase;
            opacity: .8;
            letter-spacing: .04em;
        }

        .timeline-day .t-date {
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1;
        }

        .timeline-day .t-mon {
            font-size: .68rem;
            text-transform: uppercase;
            opacity: .8;
            letter-spacing: .04em;
        }

        /* Kanban */
        .kanban {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(4, minmax(220px, 1fr));
        }

        @media (max-width: 1199px) {
            .kanban {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575px) {
            .kanban {
                grid-template-columns: 1fr;
            }
        }

        .kanban-col {
            background: #f4f6fb;
            border-radius: 12px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            min-height: 320px;
        }

        .col-pending {
            background: #fff7e8;
        }

        .col-progress {
            background: #eef4ff;
        }

        .col-done {
            background: #e9f7ef;
        }

        .col-skip {
            background: #f1f2f4;
        }

        .kanban-col-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 6px 10px;
            font-size: .9rem;
            color: #364152;
        }

        .kanban-list {
            min-height: 60px;
            flex: 1;
        }

        .kanban-list.drop-target {
            outline: 2px dashed #3075ba;
            outline-offset: -6px;
            border-radius: 10px;
        }

        .task-card {
            background: #fff;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, .05);
            cursor: grab;
            transition: box-shadow .15s ease, transform .1s ease;
            border-left: 4px solid #cbd5e1;
        }

        .task-card:hover {
            box-shadow: 0 6px 14px rgba(0, 0, 0, .08);
        }

        .task-card.dragging {
            opacity: .5;
            transform: rotate(1deg);
            cursor: grabbing;
        }

        .task-card.prio-Low {
            border-left-color: #6c757d;
        }

        .task-card.prio-Medium {
            border-left-color: #ffc107;
        }

        .task-card.prio-High {
            border-left-color: #dc3545;
        }

        .task-card .t-title {
            font-weight: 600;
            color: #1f2937;
            font-size: .92rem;
            line-height: 1.25;
        }

        .task-card .t-meta {
            margin-top: 6px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            font-size: .72rem;
            color: #6c757d;
        }

        .task-card .t-pill {
            background: #eef0f4;
            padding: 2px 7px;
            border-radius: 999px;
        }

        .task-card .t-pill.prio-Low {
            background: #e9ecef;
            color: #495057;
        }

        .task-card .t-pill.prio-Medium {
            background: #fff3cd;
            color: #856404;
        }

        .task-card .t-pill.prio-High {
            background: #f8d7da;
            color: #842029;
        }

        .kanban-add-btn {
            background: transparent;
            border: 1px dashed #c5cee0;
            color: #6c757d;
            border-radius: 10px;
            padding: 8px;
            margin-top: 6px;
            font-size: .82rem;
            cursor: pointer;
            transition: all .15s ease;
        }

        .kanban-add-btn:hover {
            background: #fff;
            color: #3075ba;
            border-color: #3075ba;
        }

        /* ===== Side Panel ===== */
        .task-panel-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .35);
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
            z-index: 1040;
        }

        .task-panel-backdrop.show {
            opacity: 1;
            pointer-events: auto;
        }

        .task-panel {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 440px;
            max-width: 95vw;
            background: #fff;
            box-shadow: -4px 0 20px rgba(0, 0, 0, .1);
            z-index: 1050;
            transform: translateX(100%);
            transition: transform .25s ease;
            display: flex;
            flex-direction: column;
        }

        .task-panel.show {
            transform: translateX(0);
        }

        .task-panel-header {
            padding: 16px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%);
        }

        .task-panel-section {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .task-panel-details {
            flex: 0 0 auto;
            max-height: 32%;
        }

        .task-panel-section:not(.task-panel-chat-section):not(.task-panel-details) {
            flex: 1 1 34%;
            border-bottom: 1px solid #e9ecef;
        }

        .task-panel-details {
            border-bottom: 1px solid #e9ecef;
        }

        .task-panel-chat-section {
            flex: 1 1 34%;
        }

        /* Chat-only mode: hide details + history, let chat fill the panel */
        #taskPanel.chat-only .task-panel-details,
        #taskPanel.chat-only #taskHistorySection {
            display: none !important;
        }

        #taskPanel.chat-only .task-panel-chat-section {
            flex: 1 1 100%;
        }

        /* Chat icon on each task card */
        .task-chat-btn {
            flex-shrink: 0;
            border: none;
            background: #eef5ff;
            color: #3075ba;
            width: 26px;
            height: 26px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            cursor: pointer;
            transition: background .15s ease, color .15s ease;
        }

        .task-chat-btn:hover {
            background: #3075ba;
            color: #fff;
        }

        /* Edit / delete icon buttons on each card */
        .task-act-btn {
            flex-shrink: 0;
            border: none;
            background: #f1f3f5;
            color: #6c757d;
            width: 26px;
            height: 26px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            cursor: pointer;
            transition: background .15s ease, color .15s ease;
        }

        .task-act-btn.task-edit-btn:hover {
            background: #3075ba;
            color: #fff;
        }

        .task-act-btn.task-del-btn:hover {
            background: #dc3545;
            color: #fff;
        }

        .task-panel-section-header {
            padding: 10px 16px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-panel-details-body,
        .task-panel-history,
        .task-panel-chat {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 12px 16px;
        }

        .detail-row {
            display: flex;
            gap: 8px;
            margin-bottom: 6px;
            font-size: .85rem;
        }

        .detail-row .lbl {
            color: #6c757d;
            min-width: 100px;
        }

        .detail-row .val {
            color: #1f2937;
            font-weight: 500;
            flex: 1;
        }

        .history-item {
            border-left: 3px solid #0d6efd;
            background: #f8f9ff;
            padding: 8px 10px;
            margin-bottom: 8px;
            border-radius: 4px;
            font-size: .85rem;
        }

        .history-item.status_changed {
            border-left-color: #6f42c1;
        }

        .history-item.created {
            border-left-color: #198754;
        }

        .history-item .small {
            color: #6c757d;
        }

        .chat-message {
            margin-bottom: 12px;
        }

        .chat-row {
            display: flex;
            align-items: flex-end;
            gap: 8px;
        }

        .chat-message.is-me .chat-row {
            flex-direction: row-reverse;
        }

        .chat-avatar {
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #0d6efd;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .75rem;
            font-weight: 600;
        }

        .chat-message.is-me .chat-avatar {
            background: #198754;
        }

        .chat-body {
            min-width: 0;
            max-width: calc(100% - 44px);
        }

        .chat-message .bubble {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 12px;
            background: #e9ecef;
            word-wrap: break-word;
        }

        .chat-message.is-me {
            text-align: right;
        }

        .chat-message.is-me .bubble {
            background: #0d6efd;
            color: #fff;
        }

        .chat-message .meta {
            font-size: .7rem;
            color: #6c757d;
            margin-top: 2px;
        }

        .mention-tag {
            background: rgba(13, 110, 253, .15);
            color: #0d6efd;
            padding: 0 3px;
            border-radius: 3px;
            font-weight: 600;
        }

        .chat-message.is-me .bubble .mention-tag {
            background: rgba(255, 255, 255, .28);
            color: #fff;
        }

        .task-panel-composer {
            padding: 10px 16px;
            border-top: 1px solid #e9ecef;
            background: #fff;
        }

        .mention-popup {
            position: absolute;
            bottom: 100%;
            left: 16px;
            right: 16px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .1);
            max-height: 220px;
            overflow-y: auto;
            z-index: 10;
        }

        .mention-popup .mention-item {
            padding: 8px 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .85rem;
        }

        .mention-popup .mention-item:hover,
        .mention-popup .mention-item.active {
            background: #e9f2ff;
        }

        .mention-popup .mention-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #0d6efd;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .75rem;
            font-weight: 600;
        }

        .mention-popup .mention-empty {
            padding: 10px;
            text-align: center;
            color: #6c757d;
            font-size: .85rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        (function() {
            const csrf = $('meta[name="csrf-token"]').attr('content');

            const routes = {
                store: `{{ route('employee.tasks.store') }}`,
                update: (id) => `{{ url('employee-management/tasks') }}/${id}`,
                delete: (id) => `{{ url('employee-management/tasks') }}/${id}`,
                restore: (id) => `{{ url('employee-management/tasks') }}/${id}/restore`,
                updateStatus: (id) => `{{ url('employee-management/tasks') }}/${id}/status`,
                show: (id) => `{{ url('employee-management/tasks') }}/${id}`,
                history: (id) => `{{ url('employee-management/tasks') }}/${id}/history`,
                messages: (id) => `{{ url('employee-management/tasks') }}/${id}/messages`,
                sendMessage: (id) => `{{ url('employee-management/tasks') }}/${id}/messages`,
                markRead: (id) => `{{ url('employee-management/tasks') }}/${id}/mark-read`,
                mentionable: `{{ route('mentionables.search') }}`,
            };

            // ===== Date picker jump =====
            document.getElementById('datePicker').addEventListener('change', function() {
                const d = this.value;
                if (d) {
                    window.location.href =
                        `{{ url('employee-management/tasks/employee/' . $employee->id) }}?date=${encodeURIComponent(d)}`;
                }
            });

            // ===== Add Task button — remember which column to default to =====
            document.querySelectorAll('.kanban-add-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('addTaskStatus').value = this.dataset.defaultStatus ||
                        'Pending';
                });
            });
            document.querySelectorAll('[data-bs-target="#addTaskModal"]').forEach(btn => {
                if (!btn.classList.contains('kanban-add-btn')) {
                    btn.addEventListener('click', () => document.getElementById('addTaskStatus').value =
                        'Pending');
                }
            });

            // ===== Add Task submit =====
            document.getElementById('addTaskForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const form = e.target;
                const fd = new FormData(form);
                fetch(routes.store, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: fd
                }).then(r => r.json()).then(resp => {
                    if (resp.ok) {
                        // simple reload to keep things consistent
                        window.location.reload();
                    } else {
                        alert('Could not save task.');
                    }
                }).catch(() => alert('Could not save task.'));
            });

            // ===== Edit task =====
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.task-edit-btn');
                if (!btn) return;
                e.stopPropagation();
                const card = btn.closest('.task-card');
                document.getElementById('editTaskId').value = card.dataset.taskId;
                document.getElementById('editTaskTitle').value = card.dataset.title || '';
                document.getElementById('editTaskDesc').value = card.dataset.description || '';
                document.getElementById('editTaskPriority').value = card.dataset.priority || 'Medium';
                document.getElementById('editTaskScheduled').value = card.dataset.scheduled || '';
                document.getElementById('editTaskDue').value = card.dataset.due || '';
                new bootstrap.Modal(document.getElementById('editTaskModal')).show();
            });

            document.getElementById('editTaskForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const id = document.getElementById('editTaskId').value;
                const fd = new FormData(e.target);
                fd.append('_method', 'PUT');
                fetch(routes.update(id), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: fd
                }).then(r => r.json()).then(resp => {
                    if (resp.ok) window.location.reload();
                    else alert('Could not update task.');
                }).catch(() => alert('Could not update task.'));
            });

            // ===== Delete task (with required remark) =====
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.task-del-btn');
                if (!btn) return;
                e.stopPropagation();
                document.getElementById('deleteTaskId').value = btn.dataset.taskId;
                document.getElementById('deleteTaskTitle').textContent = btn.dataset.taskTitle || 'this task';
                const remark = document.getElementById('deleteTaskRemark');
                remark.value = '';
                remark.classList.remove('is-invalid');
                new bootstrap.Modal(document.getElementById('deleteTaskModal')).show();
            });

            document.getElementById('deleteTaskForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const id = document.getElementById('deleteTaskId').value;
                const remark = document.getElementById('deleteTaskRemark');
                if (!remark.value.trim()) { remark.classList.add('is-invalid'); return; }
                const fd = new FormData(e.target);
                fd.append('_method', 'DELETE');
                fetch(routes.delete(id), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: fd
                }).then(r => r.json()).then(resp => {
                    if (resp.ok) window.location.reload();
                    else alert('Could not delete task.');
                }).catch(() => alert('Could not delete task.'));
            });

            // ===== Restore a deleted task =====
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.task-restore-btn');
                if (!btn) return;
                e.stopPropagation();
                const id = btn.dataset.taskId;
                const doRestore = () => fetch(routes.restore(id), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                }).then(r => r.json()).then(resp => {
                    if (resp.ok) window.location.reload();
                    else alert('Could not restore task.');
                }).catch(() => alert('Could not restore task.'));

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Restore this task?',
                        text: btn.dataset.taskTitle || '',
                        icon: 'question', showCancelButton: true,
                        confirmButtonColor: '#198754', confirmButtonText: 'Yes, restore'
                    }).then(r => { if (r.isConfirmed) doRestore(); });
                } else if (confirm('Restore this task?')) {
                    doRestore();
                }
            });

            // ===== Drag & Drop =====
            document.querySelectorAll('.kanban-list').forEach(list => {
                Sortable.create(list, {
                    group: 'tasks',
                    animation: 150,
                    ghostClass: 'dragging',
                    onAdd: function(evt) {
                        const card = evt.item;
                        const newStatus = evt.to.dataset.status;
                        const taskId = card.dataset.taskId;
                        fetch(routes.updateStatus(taskId), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                status: newStatus
                            })
                        }).then(r => r.json()).then(resp => {
                            if (!resp.ok) {
                                window.location.reload();
                            } else {
                                recountColumns();
                            }
                        }).catch(() => window.location.reload());
                    },
                    onEnd: function(evt) {
                        recountColumns();
                    }
                });
            });

            function recountColumns() {
                document.querySelectorAll('.kanban-col').forEach(col => {
                    const n = col.querySelector('.kanban-list').children.length;
                    col.querySelector('[data-col-count]').textContent = n;
                });
            }

            // ===== Chat icon => open chat-only panel =====
            document.addEventListener('click', function(e) {
                const chatBtn = e.target.closest('.task-chat-btn');
                if (!chatBtn) return;
                e.stopPropagation();
                openPanel(chatBtn.dataset.taskId, chatBtn.dataset.taskTitle || 'Task', true);
            });

            // ===== Click card body => open full side panel =====
            document.addEventListener('click', function(e) {
                const card = e.target.closest('.task-card');
                if (!card) return;
                if (e.target.closest('button, a')) return;
                openPanel(card.dataset.taskId, card.querySelector('.t-title').textContent.trim(), false);
            });

            // ===== Side panel =====
            const $panel = $('#taskPanel');
            const $backdrop = $('#taskPanelBackdrop');
            let currentTaskId = null;

            function openPanel(taskId, title, chatOnly) {
                currentTaskId = taskId;
                $('#taskPanelTitle').text(title || '—');
                $panel.toggleClass('chat-only', !!chatOnly);
                $panel.addClass('show');
                $backdrop.addClass('show');
                if (!chatOnly) {
                    loadDetails(taskId);
                    loadHistory(taskId);
                }
                loadMessages(taskId);
                $('#taskChatInput').prop('disabled', false);
                $('#taskChatSend').prop('disabled', false);
                // Mark task as read for the current user (clears unread badge)
                $.ajax({
                    url: routes.markRead(taskId),
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    }
                });
            }

            function closePanel() {
                currentTaskId = null;
                $panel.removeClass('show');
                $backdrop.removeClass('show');
                $('#taskChatInput').prop('disabled', true).val('');
                $('#taskChatSend').prop('disabled', true);
            }

            $('#taskPanelClose').on('click', closePanel);
            $backdrop.on('click', closePanel);
            $(document).on('keydown', e => {
                if (e.key === 'Escape') closePanel();
            });

            function loadDetails(id) {
                $('#taskDetailsBody').html('<div class="text-center text-muted small py-3">Loading...</div>');
                $.get(routes.show(id)).done(resp => {
                    const t = resp.task;
                    $('#taskDetailsStatus').text(t.status).removeClass().addClass('badge ' + statusBadgeClass(t
                        .status));
                    const html = `
                <div class="detail-row"><div class="lbl">Title</div><div class="val">${escapeHtml(t.title)}</div></div>
                <div class="detail-row"><div class="lbl">Description</div><div class="val">${t.description ? escapeHtml(t.description) : '<span class="text-muted">—</span>'}</div></div>
                <div class="detail-row"><div class="lbl">Priority</div><div class="val">${escapeHtml(t.priority || '-')}</div></div>
                <div class="detail-row"><div class="lbl">Scheduled</div><div class="val">${t.scheduled_date || '-'}</div></div>
                <div class="detail-row"><div class="lbl">Due</div><div class="val">${t.due_date || '-'}</div></div>
                <div class="detail-row"><div class="lbl">Completed</div><div class="val">${t.completed_at || '-'}</div></div>
                <hr class="my-2">
                <div class="detail-row"><div class="lbl">Assigned to</div><div class="val">${escapeHtml(t.employee_name || '-')}</div></div>
                <div class="detail-row"><div class="lbl">Department</div><div class="val">${escapeHtml(t.department || '-')}</div></div>
                <div class="detail-row"><div class="lbl">Assigned by</div><div class="val">${escapeHtml(t.assigned_by || '-')}</div></div>
                <div class="detail-row"><div class="lbl">Created by</div><div class="val">${escapeHtml(t.created_by || '-')}</div></div>
                <div class="detail-row"><div class="lbl">Created at</div><div class="val">${t.created_at || '-'}</div></div>
            `;
                    $('#taskDetailsBody').html(html);
                }).fail(() => $('#taskDetailsBody').html(
                    '<div class="text-center text-danger small py-3">Could not load details.</div>'));
            }

            function loadHistory(id) {
                const $list = $('#taskHistoryList');
                $list.html('<div class="text-center text-muted small py-3">Loading...</div>');
                $.get(routes.history(id)).done(resp => {
                    const items = resp.data || [];
                    $('#taskHistoryCount').text(items.length + ' event' + (items.length === 1 ? '' : 's'));
                    if (!items.length) {
                        $list.html('<div class="text-center text-muted small py-3">No history yet.</div>');
                        return;
                    }
                    $list.html(items.map(h => `
                <div class="history-item ${h.action}">
                    <div>${escapeHtml(h.note || h.action)}</div>
                    <div class="small">${escapeHtml(h.user_name)} &middot; ${escapeHtml(h.created_diff || h.created_at)}</div>
                </div>
            `).join(''));
                }).fail(() => $list.html(
                    '<div class="text-center text-danger small py-3">Could not load history.</div>'));
            }

            function loadMessages(id) {
                const $list = $('#taskChatList');
                $list.html('<div class="text-center text-muted small py-3">Loading...</div>');
                $.get(routes.messages(id)).done(resp => {
                    const items = resp.data || [];
                    if (!items.length) {
                        $list.html(
                            '<div class="text-center text-muted small py-3">No messages yet. Say hi.</div>');
                        return;
                    }
                    renderMessages(items);
                }).fail(() => $list.html(
                    '<div class="text-center text-danger small py-3">Could not load chat.</div>'));
            }

            function renderMessages(items) {
                const $list = $('#taskChatList');
                $list.html(items.map(m => messageHtml(m)).join(''));
                $list.scrollTop($list[0].scrollHeight);
            }

            function appendMessage(m) {
                const $list = $('#taskChatList');
                if ($list.find('.chat-message').length === 0) $list.empty();
                $list.append(messageHtml(m));
                $list.scrollTop($list[0].scrollHeight);
            }

            function messageHtml(m) {
                const initials = (m.user_name || '?').split(/\s+/).map(p => p[0]).slice(0, 2).join('').toUpperCase();
                const safeBody = renderMentions(m.body || '');
                return `
            <div class="chat-message ${m.is_me ? 'is-me' : ''}">
                <div class="chat-row">
                    <div class="chat-avatar">${escapeHtml(initials)}</div>
                    <div class="chat-body">
                        <div class="bubble">${safeBody}</div>
                        <div class="meta">${escapeHtml(m.user_name || '')} &middot; ${escapeHtml(m.created_diff || m.created_at || '')}</div>
                    </div>
                </div>
            </div>
        `;
            }

            function renderMentions(body) {
                let s = escapeHtml(body);
                s = s.replace(/@\[([^\]]+)\]\(\d+\)/g, '<span class="mention-tag">@$1</span>');
                return s.replace(/\n/g, '<br>');
            }

            function escapeHtml(s) {
                return (s == null ? '' : String(s)).replace(/[&<>"']/g, c => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [c]));
            }

            function statusBadgeClass(s) {
                return ({
                    'Pending': 'bg-warning text-dark',
                    'In Progress': 'bg-info text-dark',
                    'Completed': 'bg-success',
                    'Skipped': 'bg-secondary'
                })[s] || 'bg-secondary';
            }

            // ===== Chat send + mentions =====
            const $input = $('#taskChatInput');
            let mentions = []; // collected {id, label}

            $('#taskChatSend').on('click', function() {
                const body = $input.val().trim();
                if (!body || !currentTaskId) return;
                $.ajax({
                    url: routes.sendMessage(currentTaskId),
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    data: {
                        body: body,
                        mentions: mentions
                    },
                }).done(resp => {
                    if (resp.ok) {
                        appendMessage(resp.message);
                        $input.val('');
                        mentions = [];
                    }
                }).fail(() => alert('Could not send message.'));
            });

            $input.on('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey && !$('#mentionPopup').hasClass('d-none') ===
                    false /* popup open? */ ) {
                    // if popup open we want enter to insert mention
                }
                if (e.key === 'Enter' && !e.shiftKey) {
                    if (!$('#mentionPopup').hasClass('d-none')) {
                        e.preventDefault();
                        const $active = $('#mentionPopup .mention-item.active').first();
                        if ($active.length) $active.trigger('click');
                        return;
                    }
                    e.preventDefault();
                    $('#taskChatSend').trigger('click');
                }
            });

            // Mention autocomplete
            let mentionQueryStart = -1;
            $input.on('input keyup', function() {
                const val = this.value;
                const pos = this.selectionStart;
                const before = val.slice(0, pos);
                const m = before.match(/@(\w*)$/);
                if (m) {
                    mentionQueryStart = pos - m[1].length - 1;
                    showMentionPopup(m[1]);
                } else {
                    hideMentionPopup();
                }
            });

            function showMentionPopup(q) {
                $.get(routes.mentionable, {
                    q: q
                }).done(resp => {
                    const items = resp.data || [];
                    const $popup = $('#mentionPopup');
                    if (!items.length) {
                        $popup.html('<div class="mention-empty">No matches</div>').removeClass('d-none');
                        return;
                    }
                    $popup.html(items.map((it, idx) => {
                        const initials = (it.label || '?').split(/\s+/).map(p => p[0]).slice(0, 2)
                            .join('').toUpperCase();
                        return `<div class="mention-item ${idx===0?'active':''}" data-id="${it.id}" data-label="${escapeHtml(it.label)}">
                    <div class="mention-avatar">${escapeHtml(initials)}</div>
                    <div>
                        <div><strong>${escapeHtml(it.label || '')}</strong></div>
                        <div class="text-muted small">${escapeHtml(it.subtitle || '')}</div>
                    </div>
                </div>`;
                    }).join('')).removeClass('d-none');
                });
            }

            function hideMentionPopup() {
                $('#mentionPopup').addClass('d-none');
                mentionQueryStart = -1;
            }

            $(document).on('click', '#mentionPopup .mention-item', function() {
                const id = $(this).data('id');
                const label = $(this).data('label');
                const input = $input[0];
                const val = input.value;
                const pos = input.selectionStart;
                if (mentionQueryStart < 0) return hideMentionPopup();
                const before = val.slice(0, mentionQueryStart);
                const after = val.slice(pos);
                const insert = `@[${label}](${id}) `;
                input.value = before + insert + after;
                input.focus();
                const newPos = (before + insert).length;
                input.setSelectionRange(newPos, newPos);
                mentions.push({
                    id,
                    label
                });
                hideMentionPopup();
            });

            // Arrow keys in mention popup
            $input.on('keydown', function(e) {
                if ($('#mentionPopup').hasClass('d-none')) return;
                const $items = $('#mentionPopup .mention-item');
                let idx = $items.index($items.filter('.active'));
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    idx = (idx + 1) % $items.length;
                    $items.removeClass('active').eq(idx).addClass('active');
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    idx = (idx - 1 + $items.length) % $items.length;
                    $items.removeClass('active').eq(idx).addClass('active');
                } else if (e.key === 'Escape') {
                    hideMentionPopup();
                }
            });

            // Auto-open side panel if deep-linked via ?task=ID (e.g. from Inbox).
            // ?chat=1 opens the chat-only panel (used by the Task Inbox).
            (function() {
                const params = new URLSearchParams(window.location.search);
                const taskId = params.get('task');
                if (!taskId) return;
                const chatOnly = params.get('chat') === '1';
                const card = document.querySelector(`.task-card[data-task-id="${taskId}"]`);
                const title = card ? card.querySelector('.t-title').textContent.trim() : 'Task';
                openPanel(taskId, title, chatOnly);
            })();

        })();
    </script>
@endpush
