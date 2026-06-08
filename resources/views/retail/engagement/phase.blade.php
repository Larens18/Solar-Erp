@extends('layouts.main')
@section('title', 'Manage Phase')

@php
    $phaseStatuses = ['Pending', 'In Progress', 'Completed', 'On Hold'];
    $taskStatuses  = ['Pending', 'In Progress', 'Completed', 'Skipped'];
@endphp

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Manage Phase',
            'breadcrumbs' => [
                'Projects' => route('retail.engagements.index'),
                $engagement->name => route('retail.engagements.show', $engagement->id),
                optional($phase->phaseMaster)->name ?? 'Phase' => null,
            ],
            'back_url' => route('retail.engagements.show', $engagement->id),
        ])

        @include('partials.alert.index')

        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-start">
                <i class="bi bi-exclamation-triangle-fill me-2 mt-1"></i>
                <div>
                    <strong>We couldn't save your changes:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section class="section">
            <form action="{{ route('retail.engagements.phases.update', [$engagement->id, $phase->id]) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Phase block --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <div>
                            <h5 class="card-title mb-0 text-primary fw-bold">
                                <i class="bi bi-diagram-3 me-1"></i>
                                {{ optional($phase->phaseMaster)->name ?? 'Phase' }}
                            </h5>
                            <small class="text-muted">
                                Project: <strong>{{ $engagement->name }}</strong>
                                &middot; Customer: <strong>{{ optional($engagement->contact)->full_name ?? '-' }}</strong>
                            </small>
                        </div>
                        <div class="d-flex align-items-center flex-wrap gap-1">
                            @include('retail.partials.assign_badges', [
                                'type' => 'phase',
                                'id' => $phase->id,
                                'label' => optional($phase->phaseMaster)->name ?? 'Phase',
                                'employee' => $phase->assignedEmployee,
                                'contractor' => $phase->assignedContractor,
                            ])
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">PHASE STATUS</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach ($phaseStatuses as $s)
                                        <option value="{{ $s }}"
                                            {{ old('status', $phase->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Started On</label>
                                <input type="date" name="started_at"
                                    class="form-control @error('started_at') is-invalid @enderror"
                                    value="{{ old('started_at', optional($phase->started_at)->format('Y-m-d')) }}">
                                @error('started_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Ended On</label>
                                <input type="date" name="ended_at"
                                    class="form-control @error('ended_at') is-invalid @enderror"
                                    value="{{ old('ended_at', optional($phase->ended_at)->format('Y-m-d')) }}">
                                @error('ended_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Running Remarks</label>
                                <textarea name="running_remarks" rows="2"
                                    class="form-control @error('running_remarks') is-invalid @enderror"
                                    placeholder="Day-to-day notes while the phase is in progress">{{ old('running_remarks', $phase->running_remarks) }}</textarea>
                                @error('running_remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Final Remarks</label>
                                <textarea name="remarks" rows="2"
                                    class="form-control @error('remarks') is-invalid @enderror"
                                    placeholder="Conclusion / final notes when the phase is closed">{{ old('remarks', $phase->remarks) }}</textarea>
                                @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tasks --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 text-secondary fw-bold">
                            <i class="bi bi-check2-square me-1"></i> Tasks ({{ $phase->tasks->count() }})
                        </h5>
                        <small class="text-muted">Click <i class="bi bi-chat-dots"></i> on a task to open its history &amp; chat.</small>
                    </div>
                    <div class="card-body p-4">
                        @if ($phase->tasks->isEmpty())
                            <p class="text-muted text-center py-4 mb-0">No tasks under this phase.</p>
                        @else
                            @foreach ($phase->tasks as $idx => $task)
                                @php
                                    $taskIsBom      = (bool) $task->is_bom;
                                    $taskIsDispatch = (bool) $task->is_dispatch;
                                    // BOM task has a fixed BOM-builder form; dispatch task has
                                    // no fillable form (it uses the Dispatch pick-list instead).
                                    $taskHasForm = $taskIsDispatch
                                        ? false
                                        : ($taskIsBom || optional(optional($task->taskMaster)->form)->hasFields() === true);
                                    $hasSubmission = (bool) $task->submission;
                                    $formBtnLabel  = $taskIsBom
                                        ? ($hasSubmission ? 'View / Edit BOM' : 'Fill BOM')
                                        : ($hasSubmission ? 'View / Edit Form' : 'Fill Form');
                                @endphp
                                <div class="task-block border rounded p-3 mb-3 bg-light"
                                    data-task-id="{{ $task->id }}"
                                    data-task-name="{{ optional($task->taskMaster)->name ?? 'Task' }}"
                                    data-has-form="{{ $taskHasForm ? '1' : '0' }}"
                                    data-has-submission="{{ $hasSubmission ? '1' : '0' }}">
                                    <input type="hidden" name="tasks[{{ $idx }}][id]" value="{{ $task->id }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                        <span class="fw-bold text-primary">
                                            <i class="bi bi-check2-square me-1"></i>
                                            {{ optional($task->taskMaster)->name ?? 'Task' }}
                                            @if ($taskIsBom)
                                                <span class="badge bg-warning-light text-warning border border-warning ms-2">
                                                    <i class="bi bi-stack"></i> BOM Task
                                                </span>
                                            @endif
                                            @if ($taskIsDispatch)
                                                <span class="badge bg-primary-light text-primary border border-primary ms-2">
                                                    <i class="bi bi-truck"></i> Dispatch Task
                                                </span>
                                            @endif
                                            @if ($taskHasForm)
                                                @if ($hasSubmission)
                                                    <span class="badge bg-success-light text-success border border-success ms-2">
                                                        <i class="bi bi-check-circle"></i> Form filled
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-light text-warning border border-warning ms-2">
                                                        <i class="bi bi-exclamation-triangle"></i> Form pending
                                                    </span>
                                                @endif
                                            @endif
                                        </span>
                                        <div class="d-flex gap-2">
                                            @if ($taskHasForm)
                                                <button type="button" class="btn btn-sm btn-outline-{{ $hasSubmission ? 'success' : 'warning' }} task-form-fill"
                                                    data-task-id="{{ $task->id }}"
                                                    data-task-name="{{ optional($task->taskMaster)->name ?? 'Task' }}">
                                                    <i class="bi bi-{{ $taskIsBom ? 'stack' : 'list-check' }}"></i>
                                                    {{ $formBtnLabel }}
                                                </button>
                                            @endif
                                            @if ($task->is_dispatch)
                                                <button type="button" class="btn btn-sm btn-primary task-dispatch-open"
                                                    data-task-id="{{ $task->id }}"
                                                    data-task-name="{{ optional($task->taskMaster)->name ?? 'Task' }}">
                                                    <i class="bi bi-truck"></i> Dispatch
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-primary task-chat-toggle"
                                                data-task-id="{{ $task->id }}"
                                                data-task-name="{{ optional($task->taskMaster)->name ?? 'Task' }}"
                                                title="Open history & chat">
                                                <i class="bi bi-chat-dots"></i> History &amp; Chat
                                            </button>
                                            @include('retail.partials.assign_badges', [
                                                'type' => 'task',
                                                'id' => $task->id,
                                                'label' => optional($task->taskMaster)->name ?? 'Task',
                                                'employee' => $task->assignedEmployee,
                                                'contractor' => $task->assignedContractor,
                                            ])
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label small fw-bold">Status</label>
                                            <select name="tasks[{{ $idx }}][status]"
                                                class="form-select form-select-sm" required>
                                                @foreach ($taskStatuses as $s)
                                                    <option value="{{ $s }}"
                                                        {{ old("tasks.$idx.status", $task->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-bold">Started On</label>
                                            <input type="date" name="tasks[{{ $idx }}][started_at]"
                                                class="form-control form-control-sm"
                                                value="{{ old("tasks.$idx.started_at", optional($task->started_at)->format('Y-m-d')) }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-bold">Ended On</label>
                                            <input type="date" name="tasks[{{ $idx }}][ended_at]"
                                                class="form-control form-control-sm"
                                                value="{{ old("tasks.$idx.ended_at", optional($task->ended_at)->format('Y-m-d')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Running Remarks</label>
                                            <textarea name="tasks[{{ $idx }}][running_remarks]" rows="2"
                                                class="form-control form-control-sm"
                                                placeholder="In-progress notes">{{ old("tasks.$idx.running_remarks", $task->running_remarks) }}</textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Final Remarks</label>
                                            <textarea name="tasks[{{ $idx }}][remarks]" rows="2"
                                                class="form-control form-control-sm"
                                                placeholder="Closing notes">{{ old("tasks.$idx.remarks", $task->remarks) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="text-center mb-4">
                    <a href="{{ route('retail.engagements.show', $engagement->id) }}"
                        class="btn btn-white border border-dark px-5 py-2 fw-bold me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary text-white px-5 py-2 fw-bold shadow">
                        <i class="bi bi-check-circle me-1"></i> SAVE PHASE
                    </button>
                </div>
            </form>
        </section>

        {{-- ========== Task Form Modal ========== --}}
        <div class="modal fade" id="taskFormModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-list-check me-1 text-primary"></i>
                            Task Form — <span id="taskFormModalTitle">—</span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="taskFormSubmissionMeta" class="alert alert-light small d-none mb-3"></div>
                        <div id="taskFormBody">
                            <div class="text-center text-muted py-4">Loading form…</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="taskFormSaveBtn">
                            <i class="bi bi-check-circle me-1"></i> Save Submission
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== Dispatch Modal ========== --}}
        <div class="modal fade" id="dispatchModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-truck me-1 text-primary"></i>
                            Dispatch — <span id="dispatchModalTitle">—</span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="dispatchAlert" class="alert d-none mb-3"></div>
                        <input type="hidden" id="dispatchEditId" value="">

                        <div class="alert alert-warning d-none mb-3" id="dispatchNoBom">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <strong>No dispatch without BOM creation.</strong>
                            This project has no BOM yet — fill the BOM task first. You can still
                            review the form fields below, but dispatch is disabled.
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Dispatch Date</label>
                                <input type="date" id="dispatchDate" class="form-control form-control-sm"
                                    value="{{ now()->toDateString() }}">
                            </div>
                            <div class="col-md-9">
                                <label class="form-label small fw-bold">Notes</label>
                                <input type="text" id="dispatchNotes" class="form-control form-control-sm"
                                    placeholder="e.g. transporter, partial shipment reason">
                            </div>
                        </div>

                        {{-- Editable custom fields configured on the dispatch task master --}}
                        <div id="dispatchFormFieldsWrap" class="d-none">
                            <h6 class="fw-bold text-secondary small border-bottom pb-2">DISPATCH DETAILS</h6>
                            <div class="row g-3 mb-3" id="dispatchFormFields"></div>
                        </div>

                        <h6 class="fw-bold text-secondary small border-bottom pb-2">
                            BOM PICK-LIST <span class="text-muted">(enter quantity to dispatch now — limited to pending)</span>
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-2">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="4%" class="text-center">#</th>
                                        <th>Item</th>
                                        <th>From Kit</th>
                                        <th width="10%" class="text-end">BOM Qty</th>
                                        <th width="10%" class="text-end">Dispatched</th>
                                        <th width="10%" class="text-end">Pending</th>
                                        <th width="13%">Dispatch Now</th>
                                        <th width="16%">Remark</th>
                                    </tr>
                                </thead>
                                <tbody id="dispatchPicklistBody">
                                    <tr><td colspan="8" class="text-center text-muted py-3">Loading…</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="fw-bold text-secondary small border-bottom pb-2 mt-4">
                            DISPATCHES
                        </h6>
                        <div id="dispatchHistoryWrap" class="small text-muted">—</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary d-none" id="dispatchCancelEditBtn">
                            <i class="bi bi-x-lg me-1"></i> Cancel Edit
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="dispatchSaveBtn">
                            <i class="bi bi-truck me-1"></i> Save Dispatch (Pending)
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== Task History & Chat Side Panel ========== --}}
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

            {{-- Top half: history --}}
            <div class="task-panel-section">
                <div class="task-panel-section-header">
                    <strong><i class="bi bi-clock-history me-1"></i> History</strong>
                    <span class="text-muted small" id="taskHistoryCount"></span>
                </div>
                <div class="task-panel-history" id="taskHistoryList">
                    <div class="text-center text-muted small py-3">Select a task to load history.</div>
                </div>
            </div>

            {{-- Bottom half: chat --}}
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
                        <textarea id="taskChatInput" class="form-control" rows="2"
                            placeholder="Type a message... use @ to mention" disabled></textarea>
                        <button class="btn btn-primary" id="taskChatSend" disabled>
                            <i class="bi bi-send"></i>
                        </button>
                    </div>
                    <div class="small text-muted mt-1">
                        Tip: type <kbd>@</kbd> to mention someone.
                    </div>
                </div>
            </div>
        </aside>

        {{-- ========== Employee / Contractor Assignment Side Panel ========== --}}
        @include('retail.partials.assignment_panel')
    </main>
@endsection

@push('styles')
    <style>
        .task-panel-backdrop {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.35);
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
            top: 0; right: 0; bottom: 0;
            width: 420px; max-width: 95vw;
            background: #fff;
            box-shadow: -4px 0 20px rgba(0,0,0,.1);
            z-index: 1050;
            transform: translateX(100%);
            transition: transform .25s ease;
            display: flex; flex-direction: column;
        }
        .task-panel.show { transform: translateX(0); }

        .task-panel-header {
            padding: 16px;
            border-bottom: 1px solid #e9ecef;
            display: flex; align-items: center; gap: 10px;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%);
        }

        .task-panel-section { display: flex; flex-direction: column; min-height: 0; }
        .task-panel-section:not(.task-panel-chat-section) {
            flex: 1 1 50%;
            border-bottom: 1px solid #e9ecef;
        }
        .task-panel-chat-section { flex: 1 1 50%; }

        .task-panel-section-header {
            padding: 10px 16px; background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            display: flex; justify-content: space-between; align-items: center;
        }

        .task-panel-history,
        .task-panel-chat {
            flex: 1 1 auto; overflow-y: auto; padding: 12px 16px;
        }

        .history-item {
            border-left: 3px solid #0d6efd;
            background: #f8f9ff;
            padding: 8px 10px;
            margin-bottom: 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        .history-item .small { color: #6c757d; }

        .chat-message { margin-bottom: 12px; }
        .chat-row {
            display: flex; align-items: flex-end; gap: 8px;
        }
        .chat-message.is-me .chat-row { flex-direction: row-reverse; }
        .chat-avatar {
            flex-shrink: 0;
            width: 32px; height: 32px; border-radius: 50%;
            background: #0d6efd; color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 600;
            overflow: hidden;
        }
        .chat-avatar img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .chat-message.is-me .chat-avatar { background: #198754; }
        .chat-body { min-width: 0; max-width: calc(100% - 44px); }
        .chat-message .bubble {
            display: inline-block; padding: 6px 10px;
            border-radius: 12px;
            background: #e9ecef; word-wrap: break-word;
        }
        .chat-message.is-me { text-align: right; }
        .chat-message.is-me .bubble {
            background: #0d6efd; color: #fff;
        }
        .chat-message .meta {
            font-size: 0.7rem; color: #6c757d; margin-top: 2px;
        }
        .mention-tag {
            background: rgba(13,110,253,.15); color: #0d6efd;
            padding: 0 3px; border-radius: 3px; font-weight: 600;
        }

        .task-panel-composer {
            padding: 10px 16px; border-top: 1px solid #e9ecef; background: #fff;
        }
        .mention-popup {
            position: absolute;
            bottom: 100%; left: 16px; right: 16px;
            background: #fff; border: 1px solid #dee2e6;
            border-radius: 6px; box-shadow: 0 4px 14px rgba(0,0,0,.1);
            max-height: 220px; overflow-y: auto; z-index: 10;
        }
        .mention-popup .mention-item {
            padding: 8px 10px; cursor: pointer;
            display: flex; align-items: center; gap: 8px;
            font-size: 0.85rem;
        }
        .mention-popup .mention-item:hover,
        .mention-popup .mention-item.active {
            background: #e9f2ff;
        }
        .mention-popup .mention-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: #0d6efd; color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 600;
        }
        .mention-popup .mention-empty {
            padding: 10px; text-align: center; color: #6c757d; font-size: 0.85rem;
        }
    </style>
@endpush

@push('scripts')
    {{-- Pusher JS from CDN (only on this page) --}}
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    <script>
    (function () {
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        const routes = {
            history:  (id) => `{{ url('retail/engagement-tasks') }}/${id}/history`,
            messages: (id) => `{{ url('retail/engagement-tasks') }}/${id}/messages`,
            send:     (id) => `{{ url('retail/engagement-tasks') }}/${id}/messages`,
            mentionable: `{{ route('mentionables.search') }}`,
        };

        // ---- Pusher (lazy init; only if keys configured) ----
        const PUSHER_KEY     = (@json(config('broadcasting.connections.pusher.key') ?? '') || '').toString().trim();
        const PUSHER_CLUSTER = (@json(config('broadcasting.connections.pusher.options.cluster') ?? '') || '').toString().trim();
        let pusher = null, pusherChannel = null, pusherWarned = false;

        function ensurePusher() {
            if (!PUSHER_KEY) {
                if (!pusherWarned) {
                    console.warn('[task-chat] Pusher key not configured. Real-time updates disabled. ' +
                        'Set PUSHER_APP_KEY/PUSHER_APP_CLUSTER in .env and run "php artisan config:clear".');
                    pusherWarned = true;
                }
                return null;
            }
            if (typeof Pusher === 'undefined') {
                if (!pusherWarned) {
                    console.warn('[task-chat] Pusher JS SDK not loaded.');
                    pusherWarned = true;
                }
                return null;
            }
            if (pusher) return pusher;
            try {
                pusher = new Pusher(PUSHER_KEY, {
                    cluster: PUSHER_CLUSTER || 'mt1',
                    forceTLS: true,
                });
            } catch (e) {
                console.warn('[task-chat] Pusher init failed:', e);
                pusher = null;
            }
            return pusher;
        }

        function subscribeToTask(taskId) {
            const ps = ensurePusher();
            if (!ps) return; // gracefully no-op when not configured
            if (pusherChannel) {
                ps.unsubscribe(pusherChannel.name);
                pusherChannel = null;
            }
            pusherChannel = ps.subscribe('retail-task.' + taskId);
            pusherChannel.bind('task.message.sent', function (data) {
                if (!currentTaskId || Number(data.task_id) !== Number(currentTaskId)) return;
                appendChatMessage(normalizeIncoming(data), false);
            });
        }

        function normalizeIncoming(data) {
            return {
                id: data.id,
                body: data.body,
                mentions: data.mentions || [],
                sender: {
                    id: data.sender?.id,
                    name: (data.sender?.name || '').trim() || data.sender?.email || 'User',
                    is_me: false,
                },
                created_at: data.created_at,
                created_for_humans: 'just now',
            };
        }

        // ---- Panel state ----
        let currentTaskId = null;
        let activeMentionsBuffer = []; // mentions selected for the message currently being typed
        let mentionAbort = null;
        let mentionItems = [];
        let mentionActiveIdx = 0;
        let mentionStart = -1; // text index where '@' starts in textarea

        function escapeHtml(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
            }[c]));
        }

        function renderHistory(items) {
            const $list = $('#taskHistoryList');
            $list.empty();
            $('#taskHistoryCount').text(items.length + ' entr' + (items.length === 1 ? 'y' : 'ies'));
            if (!items.length) {
                $list.html('<div class="text-center text-muted small py-3">No history yet.</div>');
                return;
            }
            items.forEach(function (h) {
                const actor = h.actor ? escapeHtml(h.actor.name) : 'System';
                const html = `
                    <div class="history-item">
                        <div>${escapeHtml(h.description)}</div>
                        <div class="small mt-1">
                            <i class="bi bi-person me-1"></i>${actor}
                            &middot; ${escapeHtml(h.created_for_humans || '')}
                        </div>
                    </div>`;
                $list.append(html);
            });
        }

        function renderChatBody(body, mentions) {
            // Highlight @Name occurrences. Uses cached list of mention objects (id+label) if available.
            let safe = escapeHtml(body);
            (window._mentionLabelCache || []).forEach(function (m) {
                if ((mentions || []).indexOf(m.id) === -1) return;
                const tag = '@' + escapeHtml(m.label);
                const re  = new RegExp(tag.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'g');
                safe = safe.replace(re, '<span class="mention-tag">' + tag + '</span>');
            });
            return safe;
        }

        function avatarHtml(sender) {
            if (sender?.avatar_url) {
                return `<span class="chat-avatar"><img src="${escapeHtml(sender.avatar_url)}" alt=""></span>`;
            }
            const name = sender?.name || '?';
            const initials = name.trim().split(/\s+/).map(s => s[0] || '').join('').slice(0, 2).toUpperCase() || '?';
            return `<span class="chat-avatar">${escapeHtml(initials)}</span>`;
        }

        function appendChatMessage(m, prepend) {
            const $list = $('#taskChatList');
            // Guard against the sender receiving its own broadcast (Pusher
            // ->toOthers() can't exclude us without a socket id) — never show
            // the same message twice.
            if (m.id != null && $list.find('.chat-message[data-id="' + m.id + '"]').length) {
                return;
            }
            const cls = m.sender?.is_me ? 'is-me' : '';
            const senderName = escapeHtml(m.sender?.name || 'Unknown');
            const html = `
                <div class="chat-message ${cls}" data-id="${m.id}">
                    <div class="chat-row">
                        ${avatarHtml(m.sender)}
                        <div class="chat-body">
                            <div class="bubble">${renderChatBody(m.body, m.mentions || [])}</div>
                            <div class="meta">${senderName} &middot; ${escapeHtml(m.created_for_humans || '')}</div>
                        </div>
                    </div>
                </div>`;
            if (prepend) $list.prepend(html); else $list.append(html);
            $list.scrollTop($list[0].scrollHeight);
        }

        function renderChat(items) {
            const $list = $('#taskChatList');
            $list.empty();
            if (!items.length) {
                $list.html('<div class="text-center text-muted small py-3">No messages yet. Say hi.</div>');
                return;
            }
            items.forEach(function (m) { appendChatMessage(m, false); });
        }

        function loadTaskPanel(taskId, taskName) {
            currentTaskId = taskId;
            activeMentionsBuffer = [];
            $('#taskPanelTitle').text(taskName || 'Task');
            $('#taskHistoryList').html('<div class="text-center text-muted small py-3">Loading…</div>');
            $('#taskChatList').html('<div class="text-center text-muted small py-3">Loading…</div>');
            $('#taskChatInput').val('').prop('disabled', false);
            $('#taskChatSend').prop('disabled', false);

            $.get(routes.history(taskId)).done(function (resp) {
                renderHistory(resp.data || []);
            }).fail(function () {
                $('#taskHistoryList').html('<div class="text-center text-danger small py-3">Could not load history.</div>');
            });

            $.get(routes.messages(taskId)).done(function (resp) {
                renderChat(resp.data || []);
            }).fail(function () {
                $('#taskChatList').html('<div class="text-center text-danger small py-3">Could not load chat.</div>');
            });

            subscribeToTask(taskId);
        }

        function openPanel(taskId, taskName) {
            $('#taskPanel').addClass('show');
            $('#taskPanelBackdrop').addClass('show');
            loadTaskPanel(taskId, taskName);
        }

        function closePanel() {
            $('#taskPanel').removeClass('show');
            $('#taskPanelBackdrop').removeClass('show');
            currentTaskId = null;
            $('#taskChatInput').val('').prop('disabled', true);
            $('#taskChatSend').prop('disabled', true);
            hideMentionPopup();
        }

        // ---- Triggers ----
        // Only the explicit button opens the panel.
        $(document).on('click', '.task-chat-toggle', function (e) {
            e.stopPropagation();
            const id = $(this).data('task-id');
            const name = $(this).data('task-name');
            openPanel(id, name);
        });

        $('#taskPanelClose').on('click', closePanel);

        // Click anywhere outside the panel (and outside the toggle button) closes it.
        $(document).on('mousedown', function (e) {
            if (!$('#taskPanel').hasClass('show')) return;
            const $t = $(e.target);
            if ($t.closest('#taskPanel').length) return;
            if ($t.closest('.task-chat-toggle').length) return;
            closePanel();
        });

        // ---- Send message ----
        $('#taskChatSend').on('click', function () {
            sendMessage();
        });
        $('#taskChatInput').on('keydown', function (e) {
            // Mention popup nav
            if (!$('#mentionPopup').hasClass('d-none')) {
                if (e.key === 'ArrowDown') { e.preventDefault(); moveMentionActive(1); return; }
                if (e.key === 'ArrowUp')   { e.preventDefault(); moveMentionActive(-1); return; }
                if (e.key === 'Enter')     { e.preventDefault(); pickMentionByIndex(mentionActiveIdx); return; }
                if (e.key === 'Escape')    { hideMentionPopup(); return; }
            }
            // Enter sends; Shift+Enter inserts a newline.
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        function sendMessage() {
            if (!currentTaskId) return;
            const $input = $('#taskChatInput');
            const body = ($input.val() || '').trim();
            if (!body) return;

            const mentions = activeMentionsBuffer.slice();

            $input.prop('disabled', true);
            $('#taskChatSend').prop('disabled', true);

            $.ajax({
                url: routes.send(currentTaskId),
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: { body: body, mentions: mentions },
                dataType: 'json',
            }).done(function (resp) {
                if (resp.data) appendChatMessage(resp.data, false);
                $input.val('');
                activeMentionsBuffer = [];
            }).fail(function (xhr) {
                let msg = 'Could not send the message.';
                if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;
                alert(msg);
            }).always(function () {
                $input.prop('disabled', false);
                $('#taskChatSend').prop('disabled', false);
                $input.focus();
            });
        }

        // ---- Mention autocomplete ----
        const $input = $('#taskChatInput');

        $input.on('input keyup click', function () {
            const val = $(this).val();
            const caret = this.selectionStart;
            const before = val.substring(0, caret);
            const atIdx = before.lastIndexOf('@');

            if (atIdx === -1) { hideMentionPopup(); return; }
            // The mention term is everything after the @ that's not whitespace
            const after = before.substring(atIdx + 1);
            if (/\s/.test(after)) { hideMentionPopup(); return; }

            mentionStart = atIdx;
            fetchMentionables(after);
        });

        function fetchMentionables(q) {
            if (mentionAbort) mentionAbort.abort();
            mentionAbort = $.get(routes.mentionable, { q: q }).done(function (resp) {
                mentionItems = resp.data || [];
                mentionActiveIdx = 0;
                showMentionPopup(mentionItems);
                cacheMentionLabels(mentionItems);
            });
        }

        function cacheMentionLabels(items) {
            window._mentionLabelCache = window._mentionLabelCache || [];
            const seen = new Set(window._mentionLabelCache.map(x => x.id));
            items.forEach(function (it) {
                if (!seen.has(it.id)) window._mentionLabelCache.push({ id: it.id, label: it.label });
            });
        }

        function showMentionPopup(items) {
            const $popup = $('#mentionPopup');
            if (!items.length) {
                $popup.html('<div class="mention-empty">No matches</div>').removeClass('d-none');
                return;
            }
            const html = items.map(function (it, i) {
                const initials = (it.label || '?').split(' ').map(s => s[0]).join('').slice(0, 2).toUpperCase();
                const sub = it.subtitle ? `<div class="small text-muted">${escapeHtml(it.subtitle)}</div>` : '';
                return `
                    <div class="mention-item ${i === mentionActiveIdx ? 'active' : ''}" data-idx="${i}">
                        <span class="mention-avatar">${escapeHtml(initials)}</span>
                        <div>
                            <div>${escapeHtml(it.label)}</div>
                            ${sub}
                        </div>
                    </div>`;
            }).join('');
            $popup.html(html).removeClass('d-none');
        }

        function hideMentionPopup() {
            $('#mentionPopup').addClass('d-none').empty();
            mentionItems = [];
            mentionStart = -1;
        }

        function moveMentionActive(dir) {
            if (!mentionItems.length) return;
            mentionActiveIdx = (mentionActiveIdx + dir + mentionItems.length) % mentionItems.length;
            $('#mentionPopup .mention-item').removeClass('active')
                .filter('[data-idx="' + mentionActiveIdx + '"]').addClass('active');
        }

        function pickMentionByIndex(idx) {
            const item = mentionItems[idx];
            if (!item) return;
            insertMention(item);
        }

        $(document).on('click', '#mentionPopup .mention-item', function () {
            const idx = parseInt($(this).data('idx'), 10);
            pickMentionByIndex(idx);
        });

        // ============================================================
        // Task Form (per-task dynamic form rendered in a Bootstrap modal)
        // ============================================================
        const formRoutes = {
            schema: (id) => `{{ url('retail/engagement-tasks') }}/${id}/form`,
            submit: (id) => `{{ url('retail/engagement-tasks') }}/${id}/form`,
        };
        let formCurrentTaskId = null;
        let formCurrentSchema = [];
        let formCurrentBom    = null; // { masters:[], selection:{...} } when schema has a BOM field
        let formBomState      = {};   // map of field-key -> { masterId, items: [...] }
        let formModalInstance = null;

        const BOM_SOURCE_URL = {
            item: '{{ url('retail/form-data-sources/item_masters') }}',
            kit:  '{{ url('retail/form-data-sources/kit_masters') }}',
        };
        const BOM_ITEMS_URL = (id) => `{{ url('retail/bom-master') }}/${id}/items`;

        function ensureFormModal() {
            if (!formModalInstance) {
                formModalInstance = new bootstrap.Modal(document.getElementById('taskFormModal'));
            }
            return formModalInstance;
        }

        $(document).on('click', '.task-form-fill', function () {
            const id   = $(this).data('task-id');
            const name = $(this).data('task-name');
            openTaskFormModal(id, name);
        });

        function openTaskFormModal(taskId, taskName) {
            formCurrentTaskId = taskId;
            formCurrentSchema = [];
            formCurrentBom    = null;
            formBomState      = {};
            $('#taskFormModalTitle').text(taskName || 'Task');
            $('#taskFormBody').html('<div class="text-center text-muted py-4">Loading form…</div>');
            $('#taskFormSubmissionMeta').addClass('d-none').text('');
            ensureFormModal().show();

            $.get(formRoutes.schema(taskId)).done(function (resp) {
                formCurrentSchema = resp.schema || [];
                formCurrentBom    = resp.bom || null;
                renderTaskForm(formCurrentSchema, resp.submission);
                if (resp.submission) {
                    const sub = resp.submission;
                    const who = sub.submitter ? sub.submitter.name : 'someone';
                    $('#taskFormSubmissionMeta')
                        .removeClass('d-none')
                        .html('<i class="bi bi-info-circle me-1"></i> Last submitted by <strong>' +
                            escapeHtml(who) + '</strong> · ' + escapeHtml(sub.submitted_for_humans || ''));
                }
            }).fail(function () {
                $('#taskFormBody').html('<div class="text-danger text-center py-3">Could not load form.</div>');
            });
        }

        function renderTaskForm(schema, submission) {
            const $body = $('#taskFormBody');
            if (!schema || !schema.length) {
                $body.html('<div class="text-muted text-center py-3">No form attached to this task.</div>');
                $('#taskFormSaveBtn').prop('disabled', true);
                return;
            }
            $('#taskFormSaveBtn').prop('disabled', false);

            const data     = (submission && submission.data)     ? submission.data     : {};
            const resolved = (submission && submission.resolved) ? submission.resolved : {};

            const html = schema.map(function (f) {
                const k = f.key;
                const label = escapeHtml(f.label || k);
                const req   = f.required ? '<span class="text-danger">*</span>' : '';
                const ph    = escapeHtml(f.placeholder || '');
                const val   = data[k];

                let input = '';
                switch (f.type) {
                    case 'textarea':
                        input = `<textarea class="form-control" rows="3" name="data[${k}]" placeholder="${ph}">${escapeHtml(val ?? '')}</textarea>`;
                        break;
                    case 'number':
                        input = `<input type="number" class="form-control" name="data[${k}]" placeholder="${ph}" value="${escapeHtml(val ?? '')}">`;
                        break;
                    case 'date':
                        input = `<input type="date" class="form-control" name="data[${k}]" value="${escapeHtml(val ?? '')}">`;
                        break;
                    case 'select': {
                        const opts = (f.options || []).map(o =>
                            `<option value="${escapeHtml(o)}" ${val === o ? 'selected' : ''}>${escapeHtml(o)}</option>`
                        ).join('');
                        input = `<select class="form-select" name="data[${k}]"><option value="">Select…</option>${opts}</select>`;
                        break;
                    }
                    case 'radio': {
                        input = (f.options || []).map((o, i) =>
                            `<div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="data[${k}]" id="${k}_${i}"
                                    value="${escapeHtml(o)}" ${val === o ? 'checked' : ''}>
                                <label class="form-check-label small" for="${k}_${i}">${escapeHtml(o)}</label>
                            </div>`).join('');
                        break;
                    }
                    case 'multiselect': {
                        const arr = Array.isArray(val) ? val : [];
                        input = (f.options || []).map((o, i) =>
                            `<div class="form-check">
                                <input class="form-check-input" type="checkbox" name="data[${k}][]" id="${k}_${i}"
                                    value="${escapeHtml(o)}" ${arr.indexOf(o) !== -1 ? 'checked' : ''}>
                                <label class="form-check-label small" for="${k}_${i}">${escapeHtml(o)}</label>
                            </div>`).join('');
                        break;
                    }
                    case 'boolean':
                        input = `<select class="form-select" name="data[${k}]">
                            <option value="">—</option>
                            <option value="1" ${val === true || val === '1' || val === 'yes' ? 'selected' : ''}>Yes</option>
                            <option value="0" ${val === false || val === '0' || val === 'no' ? 'selected' : ''}>No</option>
                        </select>`;
                        break;
                    case 'lookup': {
                        // Pre-populated option list from resolved labels (server-side)
                        let preOpts = '<option value="">Select…</option>';
                        (resolved[k] || []).forEach(function (r) {
                            preOpts += `<option value="${escapeHtml(r.value)}" selected>${escapeHtml(r.label)}</option>`;
                        });
                        input = `<select class="form-select task-form-lookup" name="data[${k}]"
                            data-source="${escapeHtml(f.source || '')}" data-multi="0">${preOpts}</select>`;
                        break;
                    }
                    case 'lookup_multi': {
                        let preOpts = '';
                        (resolved[k] || []).forEach(function (r) {
                            preOpts += `<option value="${escapeHtml(r.value)}" selected>${escapeHtml(r.label)}</option>`;
                        });
                        input = `<select class="form-select task-form-lookup" name="data[${k}][]"
                            data-source="${escapeHtml(f.source || '')}" data-multi="1" multiple>${preOpts}</select>`;
                        break;
                    }
                    case 'bom': {
                        input = renderBomField(k);
                        break;
                    }
                    case 'text':
                    default:
                        input = `<input type="text" class="form-control" name="data[${k}]" placeholder="${ph}" value="${escapeHtml(val ?? '')}">`;
                }

                return `<div class="mb-3">
                    <label class="form-label fw-bold">${label} ${req}</label>
                    ${input}
                    <div class="invalid-feedback d-block text-danger small mt-1" data-error-for="${k}"></div>
                </div>`;
            }).join('');

            $body.html(html);

            // Wire up BOM field(s) — master dropdown + line-items grid.
            $body.find('.bom-field-wrap').each(function () {
                wireBomField(this);
            });

            // Wire up Select2 AJAX for any lookup fields rendered above
            $body.find('.task-form-lookup').each(function () {
                const $sel = $(this);
                const source = $sel.data('source');
                if (!source) return;
                $sel.select2({
                    width: '100%',
                    placeholder: 'Search…',
                    allowClear: true,
                    dropdownParent: $('#taskFormModal'),
                    ajax: {
                        url: `{{ url('retail/form-data-sources') }}/${source}`,
                        dataType: 'json',
                        delay: 200,
                        data: function (params) { return { q: params.term || '' }; },
                        processResults: function (resp) {
                            return {
                                results: (resp.data || []).map(o => ({ id: o.value, text: o.label }))
                            };
                        },
                    },
                });
            });
        }

        // ---- BOM field rendering ----
        function renderBomField(key) {
            const bomInfo = formCurrentBom || { masters: [], selection: null };
            const masters = bomInfo.masters || [];
            const sel     = bomInfo.selection || { bom_master_id: null, notes: '', items: [] };

            // Initialise client-side BOM state for this field
            formBomState[key] = {
                masterId: sel.bom_master_id || null,
                notes:    sel.notes || '',
                items:    Array.isArray(sel.items) ? sel.items.slice() : [],
            };

            const masterOptions = masters.map(function (m) {
                const selected = (sel.bom_master_id && Number(sel.bom_master_id) === Number(m.id)) ? 'selected' : '';
                return `<option value="${m.id}" ${selected}>${escapeHtml(m.name)}</option>`;
            }).join('');

            return `
                <div class="bom-field-wrap card border" data-key="${key}">
                    <div class="card-body p-3">
                        <div class="row g-2 align-items-end mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold mb-1">Pre-defined BOM (optional)</label>
                                <select class="form-select bom-master-select">
                                    <option value="">— Build from scratch / no template —</option>
                                    ${masterOptions}
                                </select>
                                <div class="form-text small">
                                    Pick a BOM to seed the items list below, or leave blank to build it manually.
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <button type="button" class="btn btn-sm btn-outline-primary bom-add-row">
                                    <i class="bi bi-plus-lg"></i> Add Item / Kit
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger bom-clear-rows ms-1"
                                    title="Remove all items">
                                    <i class="bi bi-x-circle"></i> Clear
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-2 bom-grid">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width:38px;" class="text-center">#</th>
                                        <th style="width:110px;">Type</th>
                                        <th>Item / Kit</th>
                                        <th style="width:160px;">Source</th>
                                        <th style="width:110px;">Qty</th>
                                        <th>Remark</th>
                                        <th style="width:50px;" class="text-center">—</th>
                                    </tr>
                                </thead>
                                <tbody class="bom-rows"></tbody>
                            </table>
                        </div>

                        <div class="bom-empty text-center text-muted small py-2" style="display:none;">
                            No items yet. Choose a BOM above or click <strong>Add Item / Kit</strong>.
                        </div>

                        <div class="mt-2">
                            <label class="form-label small fw-bold mb-1">Notes (optional)</label>
                            <textarea class="form-control form-control-sm bom-notes" rows="2"
                                placeholder="Site-specific note about this BOM">${escapeHtml(sel.notes || '')}</textarea>
                        </div>
                    </div>
                </div>`;
        }

        function wireBomField(rootEl) {
            const $root = $(rootEl);
            const key = $root.data('key');

            function renderRows() {
                const state = formBomState[key] || { items: [] };
                const $body = $root.find('.bom-rows');
                $body.find('select.bom-row-ref').each(function () {
                    if ($(this).data('select2')) $(this).select2('destroy');
                });
                $body.empty();

                let lastBomGroup = '__none__';
                (state.items || []).forEach(function (row, idx) {
                    const srcText = row.source || '';

                    // Kit grouping header — kit items stay segregated and
                    // keep their kit/child-kit path; never merged.
                    const groupToken = row.source_kit_id
                        ? ('kit-' + row.source_kit_id)
                        : (srcText ? ('src-' + srcText) : 'direct');
                    if (groupToken !== lastBomGroup) {
                        lastBomGroup = groupToken;
                        if (groupToken === 'direct') {
                            $body.append(`
                                <tr class="bom-kit-head table-light">
                                    <td colspan="7" class="fw-bold small">
                                        <i class="bi bi-box me-1"></i> Direct Items
                                    </td>
                                </tr>`);
                        } else {
                            const kitName = srcText ? srcText.split('›')[0].trim() : ('Kit #' + row.source_kit_id);
                            $body.append(`
                                <tr class="bom-kit-head table-warning">
                                    <td colspan="7" class="fw-bold small">
                                        <i class="bi bi-stack me-1"></i> Kit: ${escapeHtml(kitName)}
                                        ${srcText && srcText.indexOf('›') !== -1
                                            ? '<span class="text-muted ms-2">(' + escapeHtml(srcText) + ')</span>' : ''}
                                    </td>
                                </tr>`);
                        }
                    }

                    const srcCell = srcText
                        ? `<span class="badge bg-info-subtle text-info border border-info-subtle" title="${escapeHtml(srcText)}">
                               <i class="bi bi-diagram-3 me-1"></i>${escapeHtml(srcText)}
                           </span>`
                        : `<span class="text-muted small">—</span>`;
                    const $tr = $(`
                        <tr class="bom-row-tr" data-idx="${idx}" data-source="${escapeHtml(srcText)}" data-source-kit-id="${row.source_kit_id != null ? row.source_kit_id : ''}">
                            <td class="text-center small text-muted">${idx + 1}</td>
                            <td>
                                <select class="form-select form-select-sm bom-row-type">
                                    <option value="item" ${row.ref_type === 'item' ? 'selected' : ''}>Item</option>
                                    <option value="kit"  ${row.ref_type === 'kit'  ? 'selected' : ''}>Kit</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-select form-select-sm bom-row-ref"></select>
                            </td>
                            <td class="bom-row-source">${srcCell}</td>
                            <td>
                                <input type="number" min="0" step="0.01" class="form-control form-control-sm bom-row-qty"
                                    value="${row.qty != null ? row.qty : 1}">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm bom-row-remark"
                                    value="${escapeHtml(row.remark || '')}">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger bom-row-del">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`);
                    $body.append($tr);
                    initRefSelect($tr, row);
                });

                $root.find('.bom-empty').toggle((state.items || []).length === 0);
            }

            function initRefSelect($tr, row) {
                const $type = $tr.find('.bom-row-type');
                const $sel  = $tr.find('.bom-row-ref');

                function buildSelect(typeVal, prefill) {
                    if ($sel.data('select2')) $sel.select2('destroy');
                    $sel.empty();
                    if (prefill && prefill.value) {
                        $sel.append(new Option(prefill.label, prefill.value, true, true));
                    }
                    $sel.select2({
                        width: '100%',
                        placeholder: 'Search ' + (typeVal === 'kit' ? 'kits' : 'items') + '…',
                        allowClear: true,
                        dropdownParent: $('#taskFormModal'),
                        ajax: {
                            url: BOM_SOURCE_URL[typeVal],
                            dataType: 'json',
                            delay: 200,
                            data: function (params) { return { q: params.term || '' }; },
                            processResults: function (resp) {
                                return { results: (resp.data || []).map(o => ({ id: o.value, text: o.label })) };
                            },
                        },
                    });
                }

                buildSelect($type.val(), row && row.ref_id ? { value: row.ref_id, label: row.label || ('#' + row.ref_id) } : null);

                $type.on('change.bom', function () {
                    buildSelect($(this).val(), null);
                });
            }

            // Sync the latest DOM values back into formBomState[key].items.
            function captureRows() {
                const items = [];
                $root.find('.bom-row-tr').each(function () {
                    const $tr = $(this);
                    const type  = $tr.find('.bom-row-type').val();
                    const refId = parseInt($tr.find('.bom-row-ref').val(), 10);
                    if (!type || !refId) return;
                    const data = $tr.find('.bom-row-ref').select2('data');
                    const label = (data && data[0]) ? data[0].text : ('#' + refId);
                    items.push({
                        ref_type:      type,
                        ref_id:        refId,
                        label:         label,
                        source:        $tr.attr('data-source') || '',
                        source_kit_id: $tr.attr('data-source-kit-id') || null,
                        qty:           parseFloat($tr.find('.bom-row-qty').val() || '1'),
                        remark:        $tr.find('.bom-row-remark').val() || '',
                    });
                });
                formBomState[key].items = items;
                formBomState[key].notes = $root.find('.bom-notes').val() || '';
                formBomState[key].masterId = $root.find('.bom-master-select').val() || null;
            }

            // Adding / removing / clearing rows
            $root.on('click', '.bom-add-row', function () {
                captureRows();
                formBomState[key].items.push({ ref_type: 'item', ref_id: null, label: '', source: '', qty: 1, remark: '' });
                renderRows();
            });
            $root.on('click', '.bom-row-del', function () {
                captureRows();
                const idx = $(this).closest('.bom-row-tr').data('idx');
                formBomState[key].items.splice(idx, 1);
                renderRows();
            });
            $root.on('click', '.bom-clear-rows', function () {
                if (!formBomState[key].items.length) return;
                if (!confirm('Remove all line items?')) return;
                formBomState[key].items = [];
                renderRows();
            });

            // Selecting a BOM master loads its template items into the grid.
            $root.on('change', '.bom-master-select', function () {
                const masterId = $(this).val();
                formBomState[key].masterId = masterId || null;
                if (!masterId) return;

                const proceed = !formBomState[key].items.length ||
                    confirm('Replace current items with the selected BOM template?');
                if (!proceed) return;

                $root.find('.bom-empty').text('Loading BOM…').show();
                $.get(BOM_ITEMS_URL(masterId)).done(function (resp) {
                    formBomState[key].items = (resp.items || []).map(function (r) {
                        return {
                            ref_type:      r.ref_type,
                            ref_id:        r.ref_id,
                            label:         r.label,
                            source:        r.source || '',
                            source_kit_id: r.source_kit_id != null ? r.source_kit_id : null,
                            qty:           r.qty != null ? r.qty : 1,
                            remark:        r.remark || '',
                        };
                    });
                    renderRows();
                }).fail(function () {
                    alert('Could not load the BOM template.');
                    $root.find('.bom-empty').text('No items yet. Choose a BOM above or click Add Item / Kit.');
                });
            });

            renderRows();
        }

        function collectFormData() {
            const out = {};
            formCurrentSchema.forEach(function (f) {
                const k = f.key;
                if (f.type === 'bom') {
                    // Stored separately, not inside the `data` JSON.
                    return;
                }
                if (f.type === 'multiselect') {
                    const vals = $(`#taskFormBody [name="data[${k}][]"]:checked`).map(function () { return this.value; }).get();
                    out[k] = vals;
                } else if (f.type === 'lookup_multi') {
                    const vals = $(`#taskFormBody [name="data[${k}][]"]`).val() || [];
                    out[k] = vals;
                } else if (f.type === 'radio') {
                    const v = $(`#taskFormBody [name="data[${k}]"]:checked`).val();
                    out[k] = v ?? null;
                } else {
                    const v = $(`#taskFormBody [name="data[${k}]"]`).val();
                    out[k] = v ?? null;
                }
            });
            return out;
        }

        // Snapshot the currently-rendered BOM grid for the request. There is
        // at most one BOM field per task in practice, so we take the first.
        function collectBomPayload() {
            const bomField = (formCurrentSchema || []).find(f => f.type === 'bom');
            if (!bomField) return null;

            // Capture latest DOM values into state before reading them.
            const $wrap = $(`#taskFormBody .bom-field-wrap[data-key="${bomField.key}"]`);
            if (!$wrap.length) return null;

            const items = [];
            $wrap.find('.bom-row-tr').each(function () {
                const $tr = $(this);
                const type  = $tr.find('.bom-row-type').val();
                const refId = parseInt($tr.find('.bom-row-ref').val(), 10);
                if (!type || !refId) return;
                items.push({
                    ref_type:      type,
                    ref_id:        refId,
                    source_kit_id: $tr.attr('data-source-kit-id') || null,
                    source_path:   $tr.attr('data-source') || null,
                    qty:           parseFloat($tr.find('.bom-row-qty').val() || '1'),
                    remark:        $tr.find('.bom-row-remark').val() || '',
                });
            });

            return {
                bom_master_id: $wrap.find('.bom-master-select').val() || null,
                notes:         $wrap.find('.bom-notes').val() || '',
                items:         items,
            };
        }

        $('#taskFormSaveBtn').on('click', function () {
            if (!formCurrentTaskId) return;
            const $btn = $(this);
            $('#taskFormBody [data-error-for]').text('');
            $btn.prop('disabled', true);

            const payload = { data: collectFormData() };
            const bom = collectBomPayload();
            if (bom) payload.bom = bom;

            $.ajax({
                url: formRoutes.submit(formCurrentTaskId),
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: payload,
                dataType: 'json',
            }).done(function () {
                ensureFormModal().hide();
                // Update the task badge + button label to reflect submission
                const $block = $('.task-block[data-task-id="' + formCurrentTaskId + '"]');
                $block.attr('data-has-submission', '1');
                const $hdr = $block.find('.fw-bold.text-primary').first();
                $hdr.find('.badge').remove();
                $hdr.append(' <span class="badge bg-success-light text-success border border-success ms-2"><i class="bi bi-check-circle"></i> Form filled</span>');
                const $btnFill = $block.find('.task-form-fill');
                $btnFill.removeClass('btn-outline-warning').addClass('btn-outline-success');
                $btnFill.html('<i class="bi bi-list-check"></i> View / Edit Form');
            }).fail(function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    Object.keys(xhr.responseJSON.errors).forEach(function (full) {
                        const k = full.replace(/^data\./, '').replace(/\.\d+$/, '').replace(/\.\*$/, '');
                        $(`#taskFormBody [data-error-for="${k}"]`).text(xhr.responseJSON.errors[full][0] || '');
                    });
                } else {
                    alert(xhr.responseJSON?.message || 'Could not save the form.');
                }
            }).always(function () {
                $btn.prop('disabled', false);
            });
        });

        // Auto-open the side panel if ?task=ID is in the URL (deep-link from Inbox)
        $(function () {
            const params = new URLSearchParams(window.location.search);
            const wantTaskId = params.get('task');
            if (!wantTaskId) return;
            const $btn = $('.task-chat-toggle[data-task-id="' + wantTaskId + '"]');
            if ($btn.length) {
                $btn.trigger('click');
                // Scroll the matching task block into view
                const $block = $('.task-block[data-task-id="' + wantTaskId + '"]');
                if ($block.length) {
                    $('html, body').animate({ scrollTop: $block.offset().top - 100 }, 200);
                }
            }
        });

        function insertMention(item) {
            const el = document.getElementById('taskChatInput');
            const val = el.value;
            const caret = el.selectionStart;
            if (mentionStart < 0) return;
            const before = val.substring(0, mentionStart);
            const after  = val.substring(caret);
            const tag = '@' + item.label + ' ';
            el.value = before + tag + after;
            const newCaret = (before + tag).length;
            el.setSelectionRange(newCaret, newCaret);
            el.focus();

            if (activeMentionsBuffer.indexOf(item.id) === -1) {
                activeMentionsBuffer.push(item.id);
            }
            hideMentionPopup();
        }

        // ============================================================
        // Dispatch (partial dispatches against the project BOM)
        // ============================================================
        const dispatchRoutes = {
            picklist: (id) => `{{ url('retail/engagement-tasks') }}/${id}/dispatch/picklist`,
            store:    (id) => `{{ url('retail/engagement-tasks') }}/${id}/dispatch`,
            show:     (id) => `{{ url('retail/dispatches') }}/${id}`,
            update:   (id) => `{{ url('retail/dispatches') }}/${id}`,
            approve:  (id) => `{{ url('retail/dispatches') }}/${id}/approve`,
            pdf:      (id) => `{{ url('retail/dispatches') }}/${id}/pdf`,
        };
        let dispatchSchema = [];
        let dispatchHasBom = false;
        let dispatchTaskId = null;

        // Build the editable custom-field inputs for the dispatch task.
        function renderDispatchFields(schema, data) {
            data = data || {};
            const $wrap = $('#dispatchFormFields');
            if (!schema || !schema.length) {
                $('#dispatchFormFieldsWrap').addClass('d-none');
                $wrap.empty();
                return;
            }
            $('#dispatchFormFieldsWrap').removeClass('d-none');
            let html = '';
            schema.forEach(function (f) {
                const k = f.key, t = f.type || 'text';
                const v = data[k] != null ? data[k] : '';
                const lbl = `<label class="form-label small fw-bold">${escapeHtml(f.label || k)}${f.required ? ' <span class="text-danger">*</span>' : ''}</label>`;
                let input = '';
                if (t === 'textarea') {
                    input = `<textarea class="form-control form-control-sm disp-field" data-key="${k}" rows="2">${escapeHtml(v)}</textarea>`;
                } else if (t === 'number') {
                    input = `<input type="number" step="any" class="form-control form-control-sm disp-field" data-key="${k}" value="${escapeHtml(v)}">`;
                } else if (t === 'date') {
                    input = `<input type="date" class="form-control form-control-sm disp-field" data-key="${k}" value="${escapeHtml(v)}">`;
                } else if (t === 'boolean') {
                    input = `<select class="form-select form-select-sm disp-field" data-key="${k}">
                        <option value="">—</option>
                        <option value="1" ${v === true || v === '1' || v === 1 ? 'selected' : ''}>Yes</option>
                        <option value="0" ${v === false || v === '0' || v === 0 ? 'selected' : ''}>No</option></select>`;
                } else if (t === 'select' || t === 'radio') {
                    let opts = '<option value="">Select…</option>';
                    (f.options || []).forEach(o => {
                        opts += `<option value="${escapeHtml(o)}" ${String(v) === String(o) ? 'selected' : ''}>${escapeHtml(o)}</option>`;
                    });
                    input = `<select class="form-select form-select-sm disp-field" data-key="${k}">${opts}</select>`;
                } else {
                    input = `<input type="text" class="form-control form-control-sm disp-field" data-key="${k}" value="${escapeHtml(v)}">`;
                }
                html += `<div class="col-md-4">${lbl}${input}</div>`;
            });
            $wrap.html(html);
        }

        function collectDispatchFields() {
            const out = {};
            $('#dispatchFormFields .disp-field').each(function () {
                out[$(this).data('key')] = $(this).val();
            });
            return out;
        }

        function dispatchStatusBadge(s) {
            const map = {
                Pending:  'bg-warning text-dark',
                Approved: 'bg-success text-white',
                Cancelled:'bg-danger text-white',
            };
            return `<span class="badge ${map[s] || 'bg-secondary text-white'}">${escapeHtml(s)}</span>`;
        }

        function exitDispatchEdit() {
            $('#dispatchEditId').val('');
            $('#dispatchCancelEditBtn').addClass('d-none');
            $('#dispatchSaveBtn').html('<i class="bi bi-truck me-1"></i> Save Dispatch (Pending)');
        }
        let dispatchModalInstance = null;

        function ensureDispatchModal() {
            if (!dispatchModalInstance) {
                dispatchModalInstance = new bootstrap.Modal(document.getElementById('dispatchModal'));
            }
            return dispatchModalInstance;
        }

        function dispatchAlert(type, msg) {
            const $a = $('#dispatchAlert');
            $a.removeClass('d-none alert-success alert-danger alert-info')
              .addClass('alert-' + type).html(msg);
            // The Save button lives in the (always-visible) modal footer, but
            // this alert sits at the top of the scrollable body — scroll it
            // into view so submit feedback is never hidden above the fold.
            const $body = $('#dispatchModal .modal-body');
            if ($body.length) {
                $body.stop().animate({ scrollTop: 0 }, 200);
            }
        }

        // Mark the dispatch custom fields that failed server-side validation
        // (error keys look like "data.<field_key>") so the user can see which
        // required fields still need filling.
        function highlightDispatchFieldErrors(errors) {
            $('#dispatchFormFields .disp-field').removeClass('is-invalid');
            if (!errors) return;
            Object.keys(errors).forEach(function (full) {
                const m = full.match(/^data\.([^.]+)/);
                if (!m) return;
                $('#dispatchFormFields .disp-field[data-key="' + $.escapeSelector(m[1]) + '"]')
                    .addClass('is-invalid');
            });
        }

        function fmtQty(n) {
            n = parseFloat(n || 0);
            return (Math.round(n * 100) / 100).toString();
        }

        function renderPicklist(rows) {
            const $body = $('#dispatchPicklistBody');
            if (!rows || !rows.length) {
                $body.html('<tr><td colspan="8" class="text-center text-muted py-3">No BOM selected for this project yet. Fill the BOM task first.</td></tr>');
                return;
            }
            let html = '';
            let lastGroup = '__none__';
            let lineNo = 0;
            rows.forEach(function (r) {
                const groupToken = r.source_kit_id ? ('kit-' + r.source_kit_id) : 'direct';
                if (groupToken !== lastGroup) {
                    lastGroup = groupToken;
                    if (groupToken === 'direct') {
                        html += `
                            <tr class="table-light disp-group-head" data-group="${groupToken}">
                                <td colspan="2" class="fw-bold">
                                    <input type="checkbox" class="form-check-input me-2 disp-group-check"
                                        data-group="${groupToken}">
                                    <i class="bi bi-box me-1"></i> Direct Items
                                </td>
                                <td colspan="6" class="small text-muted">Items not part of any kit</td>
                            </tr>`;
                    } else {
                        html += `
                            <tr class="table-warning disp-group-head" data-group="${groupToken}">
                                <td colspan="2" class="fw-bold">
                                    <input type="checkbox" class="form-check-input me-2 disp-group-check"
                                        data-group="${groupToken}">
                                    <i class="bi bi-stack me-1"></i> Kit: ${escapeHtml(r.kit_name || ('Kit #' + r.source_kit_id))}
                                </td>
                                <td colspan="6" class="small text-muted">
                                    Check the kit to dispatch all its pending items
                                </td>
                            </tr>`;
                    }
                }
                lineNo += 1;
                const pending = parseFloat(r.pending || 0);
                const disabled = pending <= 0 ? 'disabled' : '';
                html += `
                    <tr class="disp-row" data-key="${escapeHtml(r.key)}" data-group="${groupToken}"
                        data-pending="${pending}">
                        <td class="text-center text-muted small">${lineNo}</td>
                        <td>${r.source_kit_id ? '<span class="ms-3"></span>' : ''}${escapeHtml(r.label || '')}</td>
                        <td class="small text-muted">
                            ${r.source_path
                                ? '<span class="badge bg-info-subtle text-info border border-info-subtle"><i class="bi bi-diagram-3 me-1"></i>' + escapeHtml(r.source_path) + '</span>'
                                : '<span class="text-muted">—</span>'}
                        </td>
                        <td class="text-end">${fmtQty(r.bom_qty)}</td>
                        <td class="text-end">${fmtQty(r.dispatched)}</td>
                        <td class="text-end fw-bold ${pending <= 0 ? 'text-success' : 'text-danger'}">${fmtQty(pending)}</td>
                        <td>
                            <input type="number" min="0" step="0.01" max="${pending}"
                                class="form-control form-control-sm disp-qty" ${disabled}
                                placeholder="0">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm disp-remark"
                                placeholder="optional" ${disabled}>
                        </td>
                    </tr>`;
            });
            $body.html(html);
        }

        // Kit / Direct-Items header checkbox → fill (or clear) every pending
        // row in that group with its full pending quantity.
        $(document).on('change', '.disp-group-check', function () {
            const group = $(this).data('group');
            const on = this.checked;
            $(`#dispatchPicklistBody .disp-row[data-group="${group}"]`).each(function () {
                const $tr = $(this);
                const pending = parseFloat($tr.data('pending') || 0);
                if (pending > 0) {
                    $tr.find('.disp-qty').val(on ? pending : '');
                }
            });
        });

        let dispatchList = [];

        function renderDispatchHistory(list) {
            dispatchList = list || [];
            const $w = $('#dispatchHistoryWrap');
            if (!dispatchList.length) {
                $w.html('<span class="text-muted">No dispatches recorded yet.</span>');
                return;
            }
            let html = '<div class="table-responsive"><table class="table table-sm table-bordered mb-0"><thead class="bg-light"><tr>' +
                '<th>#</th><th>Date</th><th>Items</th><th>Status</th><th>Notes</th><th class="text-end">Actions</th></tr></thead><tbody>';
            dispatchList.forEach(function (d) {
                let actions = `<a href="${dispatchRoutes.show(d.id)}" target="_blank" class="btn btn-sm btn-outline-info py-0">View</a>
                    <a href="${dispatchRoutes.pdf(d.id)}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 ms-1"><i class="bi bi-file-earmark-pdf"></i> PDF</a>`;
                if (d.can_edit) {
                    actions += ` <button type="button" class="btn btn-sm btn-outline-primary py-0 ms-1 disp-edit-btn" data-id="${d.id}"><i class="bi bi-pencil"></i> Edit</button>`;
                }
                if (d.can_approve) {
                    actions += ` <button type="button" class="btn btn-sm btn-success py-0 ms-1 disp-approve-btn" data-id="${d.id}"><i class="bi bi-check2-circle"></i> Approve</button>`;
                }
                html += `<tr>
                    <td>#${d.dispatch_no}</td>
                    <td>${escapeHtml(d.dispatched_at_h || '—')}</td>
                    <td>${d.items_count}</td>
                    <td>${dispatchStatusBadge(d.status)}</td>
                    <td class="small text-muted">${escapeHtml(d.notes || '')}</td>
                    <td class="text-end text-nowrap">${actions}</td>
                </tr>`;
            });
            html += '</tbody></table></div>';
            $w.html(html);
        }

        function loadPicklist(cb, excludeId) {
            $('#dispatchPicklistBody').html('<tr><td colspan="8" class="text-center text-muted py-3">Loading…</td></tr>');
            const url = dispatchRoutes.picklist(dispatchTaskId) + (excludeId ? ('?exclude=' + excludeId) : '');
            $.get(url).done(function (resp) {
                dispatchSchema = resp.schema || [];
                dispatchHasBom = !!resp.has_bom;
                renderDispatchFields(dispatchSchema, {});
                renderPicklist(resp.rows || []);
                renderDispatchHistory(resp.dispatches || []);

                $('#dispatchNoBom').toggleClass('d-none', dispatchHasBom);
                $('#dispatchSaveBtn').prop('disabled', !dispatchHasBom);
                if (typeof cb === 'function') cb(resp);
            }).fail(function () {
                $('#dispatchPicklistBody').html('<tr><td colspan="8" class="text-center text-danger py-3">Could not load the pick-list.</td></tr>');
            });
        }

        $(document).on('click', '.task-dispatch-open', function () {
            dispatchTaskId = $(this).data('task-id');
            $('#dispatchModalTitle').text($(this).data('task-name') || 'Dispatch');
            $('#dispatchAlert').addClass('d-none');
            $('#dispatchNotes').val('');
            $('#dispatchDate').val('{{ now()->toDateString() }}');
            exitDispatchEdit();
            ensureDispatchModal().show();
            loadPicklist();
        });

        // ----- Edit a Pending dispatch -----
        $(document).on('click', '.disp-edit-btn', function () {
            const id = $(this).data('id');
            const d = dispatchList.find(x => x.id === id);
            if (!d) return;
            $('#dispatchEditId').val(d.id);
            $('#dispatchDate').val(d.dispatched_at || '');
            $('#dispatchNotes').val(d.notes || '');
            $('#dispatchSaveBtn').html('<i class="bi bi-save me-1"></i> Update Dispatch #' + d.dispatch_no);
            $('#dispatchCancelEditBtn').removeClass('d-none');
            dispatchAlert('info', 'Editing Dispatch #' + d.dispatch_no + ' — change quantities / fields and Update.');

            // Reload the pick-list EXCLUDING this dispatch, so its own lines are
            // editable (their pending no longer counts this dispatch — otherwise
            // a fully-dispatched line shows 0 pending and a disabled input), then
            // pre-fill the saved quantities / fields.
            loadPicklist(function () {
                renderDispatchFields(dispatchSchema, d.data || {});
                (d.items || []).forEach(function (it) {
                    const $tr = $(`#dispatchPicklistBody tr.disp-row[data-key="${$.escapeSelector(it.key)}"]`);
                    if ($tr.length) {
                        $tr.find('.disp-qty').prop('disabled', false).val(it.qty);
                        $tr.find('.disp-remark').prop('disabled', false).val(it.remark || '');
                    }
                });
                $('#dispatchModal').animate({ scrollTop: 0 }, 150);
            }, d.id);
        });

        $('#dispatchCancelEditBtn').on('click', function () {
            exitDispatchEdit();
            loadPicklist();
            $('#dispatchAlert').addClass('d-none');
        });

        // ----- Approve a Pending dispatch (stock check) -----
        $(document).on('click', '.disp-approve-btn', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Approve this dispatch?',
                text: 'Stock will be checked and inventory deducted for the dispatched items.',
                icon: 'question', showCancelButton: true,
                confirmButtonColor: '#198754', confirmButtonText: 'Yes, approve'
            }).then(function (r) {
                if (!r.isConfirmed) return;
                $.ajax({
                    url: dispatchRoutes.approve(id),
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    dataType: 'json',
                }).done(function (resp) {
                    Swal.fire({ title: 'Approved', text: resp.message, icon: 'success' });
                    loadPicklist();
                }).fail(function (xhr) {
                    const j = xhr.responseJSON || {};
                    if (j.shortages && j.shortages.length) {
                        let rows = j.shortages.map(s =>
                            `<tr><td class="text-start">${escapeHtml(s.item)}</td>
                                 <td class="text-end">${s.required}</td>
                                 <td class="text-end text-danger">${s.available}</td></tr>`).join('');
                        Swal.fire({
                            title: 'Insufficient Stock',
                            icon: 'error',
                            html: `<p>This dispatch can't be approved — not enough stock:</p>
                                <table class="table table-sm table-bordered"><thead>
                                <tr><th>Item</th><th>Required</th><th>Available</th></tr></thead>
                                <tbody>${rows}</tbody></table>`,
                        });
                    } else {
                        Swal.fire({ title: 'Could not approve', text: j.message || 'Error', icon: 'error' });
                    }
                });
            });
        });

        $('#dispatchSaveBtn').on('click', function () {
            if (!dispatchHasBom) {
                dispatchAlert('danger', 'No dispatch without BOM creation — create the project BOM first.');
                return;
            }
            const items = [];
            $('#dispatchPicklistBody tr.disp-row').each(function () {
                const $tr = $(this);
                const qty = parseFloat($tr.find('.disp-qty').val() || '0');
                if (qty > 0) {
                    items.push({
                        key: $tr.attr('data-key'),
                        qty: qty,
                        remark: $tr.find('.disp-remark').val() || '',
                    });
                }
            });
            if (!items.length) {
                dispatchAlert('danger', 'Enter a quantity for at least one item.');
                return;
            }

            const editId = $('#dispatchEditId').val();
            const $btn = $(this).prop('disabled', true);
            $.ajax({
                url: editId ? dispatchRoutes.update(editId) : dispatchRoutes.store(dispatchTaskId),
                method: editId ? 'PUT' : 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: {
                    dispatched_at: $('#dispatchDate').val() || null,
                    notes: $('#dispatchNotes').val() || null,
                    data: collectDispatchFields(),
                    items: items,
                },
                dataType: 'json',
            }).done(function (resp) {
                highlightDispatchFieldErrors(null);
                dispatchAlert('success', resp.message || 'Saved.');
                exitDispatchEdit();
                $('#dispatchNotes').val('');
                loadPicklist();
            }).fail(function (xhr) {
                let msg = 'Could not save the dispatch.';
                const j = xhr.responseJSON;
                if (j && j.errors) {
                    highlightDispatchFieldErrors(j.errors);
                    msg = Object.values(j.errors).flat().join('<br>');
                } else if (j && j.message) {
                    msg = j.message;
                } else if (xhr.status === 419) {
                    msg = 'Your session expired — please refresh the page and try again.';
                }
                dispatchAlert('danger', msg);
            }).always(function () {
                $btn.prop('disabled', false);
            });
        });
    })();
    </script>
@endpush
