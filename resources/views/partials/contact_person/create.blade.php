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
        <table class="col-md-12 table table-borderless align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 40%; text-align: left !important;" class="text-start border-0 ps-1 pb-1">
                        <label class="form-label mb-0 fw-bold text-dark">Contact Name</label>
                    </th>
                    <th style="width: 40%; text-align: left !important;" class="text-start border-0 ps-1 pb-1">
                        <label class="form-label mb-0 fw-bold text-dark">Mobile Number</label>
                    </th>
                    <th style="width: 20%; text-align: left !important;" class="text-start border-0 ps-1 pb-1">
                        <label class="form-label mb-0 fw-bold text-dark">Email</label>
                    </th>
                    <th class="table_heading_action border-0 ps-1 pb-1 text-start"
                        style="text-align: left !important; width: 4% !important;">
                        <label class="form-label mb-0 fw-bold text-dark">Action</label>
                    </th>
                </tr>
            </thead>
            <tbody id="contact_person_table"></tbody>
        </table>

        <script>
            var contact_lastItemId = 1;

            function contact_add_Row(event = null, name = '', mobile = '', email = '') {
                if (event) event.preventDefault();
                var table = document.getElementById("contact_person_table");
                var newRow = table.insertRow(table.rows.length);

                newRow.insertCell(0).innerHTML =
                    `<input type="text" placeholder="Enter full name" name="contact_name[]" class="form-control contact-input" id="contactname_${contact_lastItemId}" value="${name}">`;
                newRow.insertCell(1).innerHTML =
                    `<input type="text" placeholder="Enter mobile" name="contact_mobile[]" class="form-control contact-mobile" id="contactmobile_${contact_lastItemId}"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);check_same_data(${contact_lastItemId});" value="${mobile}">`;
                newRow.insertCell(2).innerHTML =
                    `<input type="email" placeholder="Enter Email" name="contact_email[]" class="form-control contact-department" id="contactdepartment_${contact_lastItemId}" value="${email}">`;

                newRow.insertCell(3).innerHTML =
                    `<button type="button" onclick="contact_add_Row(event)" class="btn btn-success"><i class="fas fa-plus-circle"></i></button>`;
                if (contact_lastItemId !== 1) {
                    newRow.insertCell(4).innerHTML =
                        `<button type="button" class="btn btn-danger" onclick="contact_deleteRow(this)"><i class="fas fa-minus-circle"></i></button>`;
                }

                contact_lastItemId++;
            }

            function contact_initializeTable() {
                @if (old('contact_name') && is_array(old('contact_name')) && count(old('contact_name')) > 0)
                    @foreach (old('contact_name') as $index => $name)
                        contact_add_Row(null, "{!! addslashes($name) !!}", "{!! addslashes(old('contact_mobile')[$index] ?? '') !!}", "{!! addslashes(old('contact_email')[$index] ?? '') !!}");
                    @endforeach
                @else
                    contact_add_Row();
                @endif
            }
            document.addEventListener('DOMContentLoaded', contact_initializeTable);

            function contact_deleteRow(button) {
                var row = button.closest("tr");
                row.remove();
                contact_lastItemId--;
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
                $('[id^="contactname_"]').each(function() {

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
