<footer class="footer text-center py-3">
    <span>
        Developed by :
        <a href="https://yashams.com/" target="_blank" class="d-inline-flex align-items-center">
            <img src="{{ asset('assets/img/yasham-logo.png') }}" alt="Yasham Software Services" height="20"
                class="me-1">
            Yasham Software Services
        </a>
    </span>
</footer>

<!-- Select2 JS File -->
<script src="{{ asset('select2/select2.min.js') }}"></script>
<script>
    var $dropdownMenu;
    $(document).on('show.bs.dropdown', '.table-responsive', function(e) {
        $dropdownMenu = $(e.target).closest('.dropdown').find('.dropdown-menu');
        $('body').append($dropdownMenu.detach());
        var eOffset = $(e.target).offset();
        $dropdownMenu.css({
            'display': 'block',
            'top': eOffset.top + $(e.target).outerHeight(),
            'left': eOffset.left - $dropdownMenu.outerWidth() + $(e.target).outerWidth(),
            'right': 'auto',
            'position': 'absolute',
            'z-index': 9999,
            'min-width': '150px'
        });
    });

    $(document).on('hide.bs.dropdown', '.table-responsive', function(e) {
        if ($dropdownMenu) {
            $(e.target).closest('.dropdown').append($dropdownMenu.detach());
            $dropdownMenu.hide();
        }
    });

    $(window).on('resize', function() {
        $('.dropdown-menu.show').removeClass('show').hide();
    });
    // Build Select2 options, adding dropdownParent when inside a Bootstrap modal
    // so the dropdown renders inside the modal instead of behind its backdrop.
    function buildSelect2Opts(el) {
        var opts = {
            width: '100%',
            // minimumResultsForSearch: 6
        };
        var $modal = $(el).closest('.modal');
        if ($modal.length) opts.dropdownParent = $modal;
        return opts;
    }

    $(document).ready(function() {
        // Apply Select2 to all selects inside forms.
        // Dropdowns with fewer than 6 options hide the search box automatically.
        $('form select').each(function() {
            if (!$(this).hasClass('no-select2') && !$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2(buildSelect2Opts(this));
            }
        });
    });

    // Re-init Select2 on any select that gets dynamically populated via AJAX.
    // Pass a DOM element, jQuery object, or CSS selector string.
    window.reinitSelect2 = function(selector) {
        var $el = $(selector);
        $el.each(function() {
            if (!$(this).hasClass('no-select2')) {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2('destroy');
                }
                $(this).select2(buildSelect2Opts(this));
            }
        });
    };

    $(document).ready(function() {

        $('#summernote').summernote({
            placeholder: 'Enter your text here',
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                // ['insert', ['link', 'picture', 'video']],
                // ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

    });
</script>


<!-- Template Main JS File -->
<script src="{{ asset('assets/js/main.js') }}"></script>

<!-- datatable JS File -->
<script src="{{ asset('assets/js/datatable.js') }}"></script>



<!-- Vendor JS Files -->
<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
{{--
<script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script> --}}
<script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

<!-- DataTable JS Files -->
<script src="https://cdn.datatables.net/2.1.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/searchpanes/2.3.1/js/dataTables.searchPanes.js"></script>
<script src="https://cdn.datatables.net/searchpanes/2.3.1/js/searchPanes.dataTables.js"></script>
<script src="https://cdn.datatables.net/select/2.0.3/js/dataTables.select.js"></script>
<script src="https://cdn.datatables.net/select/2.0.3/js/select.dataTables.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/5.0.1/js/dataTables.fixedColumns.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/5.0.1/js/fixedColumns.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.1.0/js/buttons.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.1.0/js/dataTables.buttons.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.1.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.1.0/js/buttons.print.min.js"></script>
<script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

@stack('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ── Reload on bfcache restore (back button) so AJAX dropdowns re-initialise ──
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });


        // ── Password eye toggle ──
        document.querySelectorAll('input[type="password"]').forEach(function(input) {
            const parent = input.parentElement;
            const inInputGroup = parent.classList.contains('input-group');

            // Build the toggle button
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.tabIndex = -1;
            btn.setAttribute('aria-label', 'Toggle password visibility');
            btn.innerHTML = '<i class="bi bi-eye"></i>';

            btn.addEventListener('click', function() {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' :
                    '<i class="bi bi-eye"></i>';
                input.focus();
            });

            if (inInputGroup) {
                // Append as a standard input-group-text span after the input
                btn.className = 'btn btn-outline-secondary border-start-0 px-3';
                const span = document.createElement('span');
                span.className = 'input-group-text p-0';
                span.appendChild(btn);
                input.after(span);
            } else {
                // Wrap the input in a position-relative div and overlay the button
                const wrapper = document.createElement('div');
                wrapper.className = 'password-wrapper';
                input.parentNode.insertBefore(wrapper, input);
                wrapper.appendChild(input);

                btn.className = 'password-eye-btn';
                wrapper.appendChild(btn);

                // Give the input enough right-padding so text isn't hidden under button
                input.style.paddingRight = '2.5rem';
            }
        });

    });



    // ==================== for input validation ====================================

    function for_pincode(input) {
        input.value = input.value.replace(/[^0-9]/g, '').slice(0, 6);
    }

    function for_mobile_no(input) {
        input.value = input.value.replace(/[^0-9]/g, '').slice(0, 10);
    }

    function without_decimal(input) {
        input.value = input.value
            .replace(/[^0-9]/g, "")
            .replace(/(\..*?)\..*/g, "$1")
            .replace(/^0+(\d)/, "$1")
            .match(/^\d*(\.\d{0})?/)[0];
    }

    function one_decimal(input) {
        input.value = input.value
            .replace(/[^0-9.]/g, "")
            .replace(/(\..*?)\..*/g, "$1")
            .replace(/^0+(\d)/, "$1") // Ek se zyada dot allow nahi
            .match(/^\d*(\.\d{0,1})?/)[0]; // Sirf 1 decimal
    }

    function two_decimal(input) {
        input.value = input.value
            .replace(/[^0-9.]/g, "")
            .replace(/(\..*?)\..*/g, "$1")
            .replace(/^0+(\d)/, "$1") // Ek se zyada dot allow nahi
            .match(/^\d*(\.\d{0,2})?/)[0]; // Sirf 1 decimal
    }

    function three_decimal(input) {
        input.value = input.value
            .replace(/[^0-9.]/g, "")
            .replace(/(\..*?)\..*/g, "$1")
            .replace(/^0+(\d)/, "$1") // Ek se zyada dot allow nahi
            .match(/^\d*(\.\d{0,3})?/)[0]; // Sirf 1 decimal
    }

    function clearZero(input) {
        // 1. Check karein agar input readonly hai toh kuch mat karo
        if (input.readOnly) {
            return;
        }
        // Agar value strictly 0 ya 0.00 hai toh clear karein
        if (parseFloat(input.value) === 0) {
            input.value = "";
        }
    }

    function gst_value(input) {
        input.value = input.value
            .replace(/[^0-9.]/g, '') // only number and dot
            .replace(/(\..*?)\..*/g, '$1') // only one dot
            .match(/^\d*(\.\d{0,2})?/)[0]; // max 2 decimal

        // max value 100
        if (parseFloat(input.value) > 100) {
            input.value = 100;
        }
    }
</script>
