<style>
    tbody>tr {
        border-color: aliceblue !important;
        border-style: solid;
        border-width: 0;
    }

    .task-input,
    .task-description {
        min-width: 200px;
        width: 100%;
    }
</style>

<div class="card mb-0 overflow-auto" style="max-height: 600px;">
    <div class="card-body">
        <p class="text-muted mt-3">Note: If the page is refreshed, unsaved data will be cleared.</p>

        <table class="col-md-12 table">
            <thead>
                <tr>
                    <th style="width: 40%">Task Name <span class="text-danger">*</span></th>
                    <th style="width: 45%">Description</th>
                    <th style="width: 15%; min-width: 100px;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody id="task_detail_table"></tbody>
        </table>
    </div>
</div>

<script>
    let task_lastItemId = 0;

    document.addEventListener('DOMContentLoaded', function() {
        // Check if $tasks variable exists (for Edit) or default to empty (for Create)
        @if (isset($tasks) && $tasks->isNotEmpty())
            @foreach ($tasks as $task)
                addTaskRow({
                    task_name: "{{ $task->task_name }}",
                    task_description: "{{ $task->description }}",
                });
            @endforeach
        @else
            addTaskRow(); // Add one empty row for Create
        @endif
    });

    function addTaskRow(data = {}) {
        const table = document.getElementById("task_detail_table");
        const newRow = table.insertRow();

        // Task Name Input
        newRow.insertCell(0).innerHTML =
            `<input type="text" placeholder="Enter task name" name="contact_name[]" 
                value="${data.task_name ?? ''}" class="form-control task-input" 
                id="taskname_${task_lastItemId}" required onchange="check_duplicate_task(${task_lastItemId}, event)">`;

        // Description Textarea/Input
        newRow.insertCell(1).innerHTML =
            `<input type="text" placeholder="Enter description" name="contact_description[]" 
                value="${data.task_description ?? ''}" class="form-control task-description" 
                id="taskdesc_${task_lastItemId}">`;

        // Action Buttons
        const actionCell = newRow.insertCell(2);
        actionCell.className = "text-center";
        actionCell.style.whiteSpace = "nowrap";
        
        const isFirstRow = table.rows.length === 1;
        actionCell.innerHTML = `
            <div class="d-flex justify-content-center">
                <button type="button" onclick="addTaskRow();" class="btn btn-success btn-sm me-1">
                    +
                </button>
                <button type="button" class="btn btn-danger btn-sm" onclick="deleteTaskRow(this)" ${isFirstRow ? 'disabled' : ''}>
                    -
                </button>
            </div>`;

        task_lastItemId++;
    }

    function deleteTaskRow(button) {
        const table = document.getElementById("task_detail_table");
        if (table.rows.length > 1) {
            button.closest("tr").remove();
        }
    }

    // Duplicate Check Logic
    function check_duplicate_task(currentId, event) {
        const currentVal = document.getElementById(`taskname_${currentId}`).value.trim().toLowerCase();
        if (!currentVal) return;

        let isDuplicate = false;
        document.querySelectorAll('.task-input').forEach(input => {
            if (input.id !== `taskname_${currentId}` && input.value.trim().toLowerCase() === currentVal) {
                isDuplicate = true;
            }
        });

        if (isDuplicate) {
            alert('This task name is already added in the list.');
            document.getElementById(`taskname_${currentId}`).value = '';
        }
    }
</script>
