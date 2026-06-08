var csrfToken = "{{ csrf_token() }}";

// Hide sidebar on page load
// window.addEventListener('DOMContentLoaded', function () {
//     document.body.classList.add('toggle-sidebar');
// });

// for datatale column resize after toggle button clicked
$(document).ready(function () {
    $(".toggle-sidebar-btn").on("click", function () {
        setTimeout(function () {
            $.fn.dataTable.tables({ api: true }).columns.adjust();
        }, 200);
    });

    //------------------------------------------------------------------------------------//
    //-------------------------side bar hide on create/edit pages------------------------//
    //------------------------------------------------------------------------------------//

    // Auto collapse sidebar on Create/Edit pages
    if (window.location.pathname.includes('/create') || window.location.pathname.includes('/edit') )  {
        $('body').addClass('toggle-sidebar');
        collapseSidebarMenus();
        setTimeout(function () {
            $.fn.dataTable.tables({ api: true }).columns.adjust();
        }, 200);
    }

    // Expand sidebar when clicking on the mini sidebar
    $(document).on('click', '#sidebar', function (e) {
        if ($('body').hasClass('toggle-sidebar')) {
            // Check if we clicked a link or just the sidebar
            if (!$(e.target).closest('a').length || $(e.target).closest('.nav-link').length) {
                $('body').removeClass('toggle-sidebar');
                $('#sidebar .nav-link.active-parent').removeClass('collapsed');
                $('#sidebar .nav-link').removeClass('active-parent');
                setTimeout(function () {
                    $.fn.dataTable.tables({ api: true }).columns.adjust();
                }, 200);
            }
        }
    });

    // Helper to collapse all menus
    function collapseSidebarMenus() {
        $('#sidebar .nav-link').each(function () {
            if (!$(this).hasClass('collapsed')) {
                $(this).addClass('active-parent');
            }
        });
        $('#sidebar .nav-content').removeClass('show');
        $('#sidebar .nav-link').addClass('collapsed');
        $('#sidebar .nav-link').attr('aria-expanded', 'false');
    }

    // When clicking the toggle button, manage highlights and collapse state
    $(".toggle-sidebar-btn").on("click", function () {
        if ($('body').hasClass('toggle-sidebar')) {
            // About to expand
            $('#sidebar .nav-link.active-parent').removeClass('collapsed');
            $('#sidebar .nav-link').removeClass('active-parent');
        } else {
            // About to collapse
            collapseSidebarMenus();
        }
    });
});

//-----------------------------------------------------------------------------------------------------------//
//-----------------------------------------------------------------------------------------------------------//


$(document).ready(function () {
    $(".stock__nav_tab").on("click", function () {
        setTimeout(function () {
            $.fn.dataTable.tables({ api: true }).columns.adjust();
        }, 200);
    });
});

    document.addEventListener("click", function(event) {

        const btn = event.target.closest(".new-rejected-button");
        if (!btn) return;

        event.preventDefault();

        const url = btn.getAttribute("data-url");

        Swal.fire({
            title: "Quotation  rejected ?",
            text: "This will be Quotation  rejected calling.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "rgba(113, 221, 51, 1)",
            confirmButtonText: "Yes, Rejected it!",
            cancelButtonText: "No, Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
    document.addEventListener("click", function(event) {

        const btn = event.target.closest(".new_Confirmed-button");
        if (!btn) return;

        event.preventDefault();

        const url = btn.getAttribute("data-url");

        Swal.fire({
            title: "Convert ?",
            text: "This will be Convert calling..",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Convert it!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("delete-button")) {
        Swal.fire({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this record!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.closest("form").submit();
            }
        });
    }
});
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("Approve-button")) {
        Swal.fire({
            title: "Are you sure?",
            // text: "Once deactivate, this action cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Approved it!",
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.closest("form").submit();
            }
        });
    }
});
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("activate-button")) {
        Swal.fire({
            title: "Are you sure?",
            // text: "Once deactivate, this action cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, activate it!",
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.closest("form").submit();
            }
        });
    }
});
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("inactive-button")) {
        Swal.fire({
            title: "Are you sure?",
            // text: "Once deactivate, this action cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, inactive it!",
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.closest("form").submit();
            }
        });
    }
});
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("rejected-button")) {
        Swal.fire({
            title: "Are you sure?",
            // text: "Once deactivate, this action cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, rejected it!",
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.closest("form").submit();
            }
        });
    }
});
// ==================== for notification status UI ====================================
document.addEventListener("DOMContentLoaded", () => {
    const toast = document.querySelector(".tt");
    const closeIcon = document.querySelector(".close");
    const progress = document.querySelector(".pg");

    let timer1, timer2;

    if (toast) {
        // Display the toast message and progress bar
        toast.classList.add("active");
        progress.classList.add("active");

        // Set timeout to automatically close the toast message
        timer1 = setTimeout(() => {
            toast.classList.remove("active");
        }, 5000); // 1s = 1000 milliseconds

        // Set timeout to automatically remove the progress bar
        timer2 = setTimeout(() => {
            progress.classList.remove("active");
        }, 5300);

        // Add event listener to the close icon to manually close the toast message
        closeIcon.addEventListener("click", () => {
            toast.classList.remove("active");

            setTimeout(() => {
                progress.classList.remove("active");
            }, 300);

            clearTimeout(timer1);
            clearTimeout(timer2);
        });
    }
});
setTimeout(function () {
    var element = document.querySelector(".tt");
    if (element) {
        element.style.display = "none";
    }
}, 5100);

// ==================== for enquiry module ====================================
$(document).ready(function () {
    //click add row button
    $("#addRowBtn").click();
    $("#addRowBtn").hide();

    $("#addRowInternal_1").click();
    $("#addRowInternal_1").hide();

    $("#addRowBtn_for_img").click();
    $("#addRowBtn_for_img").hide();

    $("#addRowClient_1").click();
    $("#addRowClient_1").hide();
});

// ==================== for all select2 options ====================================
$(document).ready(function () {
    $("#item_name_input").select2();
    $("#invoice_state").select2();
    $("#delivery_state").select2({ width: '100%' });
    $("#invoice_city").select2();
    $("#delivery_city").select2({ width: '100%' });
    $("#lead_by").select2();
    $("#warehouse_input").select2();
    $("#item_size_input").select2();
    $("#stk_user_id").select2();

    $(".js-example-basic-multiple").select2();
});

// ==================== for required error ====================================

document.addEventListener("DOMContentLoaded", function () {
    const inputFields = document.querySelectorAll("input[required]");
    const submitButton = document.querySelector("[type=submit]");

    inputFields.forEach(function (input) {
        input.addEventListener("input", function () {
            validateField(input);
        });
        input.addEventListener("blur", function () {
            validateField(input);
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        let submitButton = document.getElementById("submitButton");
        // Ensure submitButton is not null
        if (submitButton) {
            submitButton.addEventListener("click", function (event) {
                let allValid = true;
                inputFields.forEach(function (input) {
                    validateField(input);
                    if (!input.value.trim()) {
                        allValid = false;
                    }
                });

                if (!allValid) {
                    event.preventDefault();
                }
            });
        }
    });

    function validateField(input) {
        let errorDiv = input.nextElementSibling;

        if (!input.value.trim()) {
            input.style.border = "1px solid red";

            if (!errorDiv || !errorDiv.classList.contains("error-message")) {
                errorDiv = document.createElement("div");
                errorDiv.classList.add("error-message");
                errorDiv.style.color = "red";
                errorDiv.textContent = "Required field";
                input.parentNode.insertBefore(errorDiv, input.nextSibling);
            }
            errorDiv.style.display = "block";
        } else {
            input.style.border = "";
            if (errorDiv && errorDiv.classList.contains("error-message")) {
                errorDiv.style.display = "none";
            }
        }
    }
});
