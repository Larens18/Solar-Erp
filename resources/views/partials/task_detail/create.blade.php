<style>
    tbody>tr {
        border-color: aliceblue !important;
        border-style: solid;
        border-width: 0;
    }

    .contact-input,
    .contact-department,
    .contact-mobile {
        min-width: 200px;
        /* Ensures it doesn’t get too small */
        width: 100%;
        /* Fills available cell space */
        /* max-width: 300px; */
        /* Prevents being too large */
    }
</style>

<div class="card mb-0 overflow-auto">
    <div class="card-body">
        <p class="text-muted mt-2">Note: If the page is refreshed, this data will be cleared.</p>
        <table class="col-md-12 table">
            <thead>
                <tr>
                    <th style="width: 40%">Task Name</th>
                    <th style="width: 45%">Description</th>
                    <th style="width: 15%; min-width: 100px;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody id="contact_person_table"></tbody>
        </table>

        <script>
            var contact_lastItemId = 1;

            function contact_add_Row(event, name = '', description = '') {
                if (event) event.preventDefault();
                var table = document.getElementById("contact_person_table");
                var newRow = table.insertRow(table.rows.length);

                newRow.insertCell(0).innerHTML =
                    `<input type="text" placeholder="Enter task name" name="contact_name[]" class="form-control contact-input" id="contactname_${contact_lastItemId}" value="${name}">`;
                newRow.insertCell(1).innerHTML =
                    `<textarea placeholder="Enter description" name="contact_description[]" class="form-control contact-department" id="contactdepartment_${contact_lastItemId}" rows="1">${description}</textarea>`;

                var actionCell = newRow.insertCell(2);
                actionCell.className = "text-center";
                actionCell.style.whiteSpace = "nowrap";
                
                var isFirstRow = table.rows.length === 1;
                var buttonsHtml = `
                    <button type="button" onclick="contact_add_Row(event)" class="btn btn-success btn-sm me-1">+</button>
                    <button type="button" class="btn btn-danger btn-sm remove-row" onclick="contact_deleteRow(this)" ${isFirstRow ? 'disabled' : ''}>-</button>
                `;
                actionCell.innerHTML = buttonsHtml;

                contact_lastItemId++;
            }

            function contact_initializeTable() {
                @if(old('contact_name') && is_array(old('contact_name')) && count(old('contact_name')) > 0)
                    @foreach(old('contact_name') as $index => $oldName)
                        contact_add_Row(null, {!! json_encode($oldName) !!}, {!! json_encode(old('contact_description.'.$index)) !!});
                    @endforeach
                @elseif(isset($tasks) && count($tasks) > 0)
                    @foreach($tasks as $task)
                        contact_add_Row(null, {!! json_encode($task->task_name) !!}, {!! json_encode($task->description) !!});
                    @endforeach
                @else
                    contact_add_Row();
                @endif
            }
            document.addEventListener('DOMContentLoaded', contact_initializeTable);

            function contact_deleteRow(button) {
                var table = document.getElementById("contact_person_table");
                if (table.rows.length > 1) {
                    var row = button.closest("tr");
                    row.remove();
                    contact_lastItemId--;
                }
            }




            // ✅ Function to check for duplicate item rows
            function check_same_data(lastItemId, event) {

                const contactnameEl = document.getElementById(`contactname_${lastItemId}`);
                const contactdepartmentEl = document.getElementById(`contactdepartment_${lastItemId}`);
                const contactmobileEl = document.getElementById(`contactmobile_${lastItemId}`);

                const value_contactname = contactnameEl?.value?.trim();
                const value_contactdepartment = contactdepartmentEl?.value?.trim();
                const value_contactmobile = contactmobileEl?.value?.replace(/\s+/g, '').toLowerCase();

                if (!value_contactname || !value_contactdepartment || !value_contactmobile) return;

                let isDuplicate = false;

                // 🔁 Loop through all rows except the current one
                $('[id^="contactname_"]').each(function () {

                    const thisId = $(this).attr('id'); // contactname_1, contactname_2, etc.
                    const rowId = thisId.replace('contactname_', '');

                    if (parseInt(rowId) === parseInt(lastItemId)) return; // skip current row

                    const other_name = $(`#contactname_${rowId}`).val()?.trim();
                    const other_dept = $(`#contactdepartment_${rowId}`).val()?.trim();
                    const other_mobile = $(`#contactmobile_${rowId}`).val()?.replace(/\s+/g, '').toLowerCase();


                    if (
                        other_name &&
                        other_dept &&
                        other_mobile &&
                        other_name === value_contactname &&
                        other_dept === value_contactdepartment &&
                        other_mobile === value_contactmobile
                    ) {
                        isDuplicate = true;
                        return false; // break loop
                    }
                });

                // ⚠️ If duplicate found, show alert and reset the row
                if (isDuplicate) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Duplicate Entry',
                        text: 'This contact is already added.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        resetRow_in_same_data(event, lastItemId);
                    });
                }
            }

            // ✅ Function to reset a row
            function resetRow_in_same_data(event, lastItemId) {
                event?.preventDefault();
                $(`#contactname_${lastItemId}`).val('');
                $(`#contactdepartment_${lastItemId}`).val('');
                $(`#contactmobile_${lastItemId}`).val('');
            }
        </script>

    </div>

</div>