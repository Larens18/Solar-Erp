<div class="task-card prio-{{ $task->priority }}" data-task-id="{{ $task->id }}"
    data-title="{{ $task->title }}"
    data-description="{{ $task->description }}"
    data-priority="{{ $task->priority }}"
    data-scheduled="{{ optional($task->scheduled_date)->format('Y-m-d') }}"
    data-due="{{ optional($task->due_date)->format('Y-m-d') }}">
    <div class="d-flex justify-content-between align-items-start gap-2">
        <div class="t-title flex-grow-1">{{ $task->title }}</div>
        <div class="d-flex gap-1 flex-shrink-0">
            <button type="button" class="task-chat-btn" title="Open chat"
                data-task-id="{{ $task->id }}" data-task-title="{{ $task->title }}">
                <i class="bi bi-chat-dots"></i>
            </button>
            @can('EmployeeTaskMgmt-Edit')
                <button type="button" class="task-act-btn task-edit-btn" title="Edit task" data-task-id="{{ $task->id }}">
                    <i class="bi bi-pencil"></i>
                </button>
            @endcan
            @can('EmployeeTaskMgmt-Delete')
                <button type="button" class="task-act-btn task-del-btn" title="Delete task"
                    data-task-id="{{ $task->id }}" data-task-title="{{ $task->title }}">
                    <i class="bi bi-trash"></i>
                </button>
            @endcan
        </div>
    </div>
    @if ($task->description)
        <div class="text-muted small mt-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
            {{ $task->description }}
        </div>
    @endif
    <div class="t-meta">
        <span class="t-pill prio-{{ $task->priority }}">{{ $task->priority }}</span>
        @if ($task->due_date)
            <span class="t-pill"><i class="bi bi-flag"></i> Due {{ \Carbon\Carbon::parse($task->due_date)->format('d M') }}</span>
        @endif
        @if ($task->assignedBy)
            <span class="t-pill"><i class="bi bi-person"></i> {{ $task->assignedBy->first_name }}</span>
        @endif
    </div>
</div>
