@extends('layouts.main')
@section('title', ' WhatsApp Setting')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('update'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Success</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($errors->any())
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-xmark-circle error"></i>
                    <div class="message">
                        <span class="text text-1">Error</span>
                        <span class="text text-2">WhatsApp Setting Update UnSuccessfully</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        <div class="dashboard-header pagetitle">
            <h1>WhatsApp Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">WhatsApp Setting</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->
        <section class="section">
            <form class="row g-3" method="post" action="{{ route('whatsapp-setting.update') }}"
                onsubmit="return validateForm()" id="noteForm_2">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card mt-3">
                            <div class="card-body ">
                                <br>
                                <h5 class="card-title">WhatsApp Setting</h5>
                                <div class="row pt-4">
                                    <div class="col-md-6">
                                        <label for="inputName5" class="form-label">API Key</label><span
                                            class="required-classes">*</span>
                                        <input type="text" id="edit-input" name="api_key" class="form-control"
                                            value="{{ $data->api_key ?? '' }}" required readonly>
                                        @if ($errors->has('api_key'))
                                            <p class="error">{{ $errors->first('api_key') }}</p>
                                        @endif
                                    </div><br>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">
                                            Message Sending Time
                                        </label>
                                        <span class="required-classes">*</span>

                                        <div class="card border-0 shadow-sm p-3 bg-light rounded-3">
                                            <div class="row align-items-end">

                                                <!-- FROM TIME -->
                                                <div class="col-md-5">
                                                    <label class="form-label text-muted">
                                                        From Time
                                                    </label>

                                                    <input type="time" id="from_time" name="from_time"
                                                        class="form-control" value="{{ $data->from_time ?? '06:00' }}"
                                                        required>
                                                </div>

                                                <!-- ARROW -->
                                                <div class="col-md-2 text-center">
                                                    <div class="fs-4 mt-4">
                                                        →
                                                    </div>
                                                </div>

                                                <!-- TO TIME -->
                                                <div class="col-md-5">
                                                    <label class="form-label text-muted">
                                                        To Time
                                                    </label>

                                                    <input type="time" id="to_time" name="to_time" class="form-control"
                                                        value="{{ $data->to_time ?? '21:00' }}" required>
                                                </div>

                                            </div>

                                            <small class="text-muted mt-3 d-block">
                                                Allowed timing: 06:00 AM to 09:00 PM
                                            </small>

                                            <div id="time-error" class="text-danger mt-2" style="display:none;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label class="form-label fw-bold d-block">
                                            Enable WhatsApp API
                                        </label>

                                        <div class="form-check form-switch fs-5">
                                            <input class="form-check-input" type="checkbox" id="enable_api"
                                                name="enable_api" value="1"
                                                {{ isset($data->enable_api) && $data->enable_api ? 'checked' : '' }}>

                                            <label class="form-check-label" for="enable_api">
                                                Active
                                            </label>
                                        </div>
                                    </div>
                                    <div class="text-center mt-3" style="height: ;">
                                        @can('CompanySetting-Update')
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        @endcan
                                        <a class="btn btn-secondary" href="/dashboard">Back</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="card" style="display: none;">
                            <div class="card-body">
                                <br>

                                {{-- <h5 class="card-title">Account Details</h5> --}}
                                <div class="row">






                                    <div class="col-md-6  mt-4">

                                    </div>
                                    <br>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
            </div>
        </section>
    </main><!-- End #main -->
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('#edit-input').forEach(function(input) {
            input.style.backgroundColor = '#e9ecef';
            input.addEventListener('click', function() {
                this.removeAttribute('readonly');
                this.style.backgroundColor = 'white';
            });

            input.addEventListener('blur', function() {
                this.setAttribute('readonly', '');
                this.style.backgroundColor = '#e9ecef';


            });
        });
    });
</script>
<script>
    function validateForm() {

        const fromTime = document.getElementById('from_time').value;
        const toTime = document.getElementById('to_time').value;

        const errorDiv = document.getElementById('time-error');

        // Allowed range
        const minTime = "06:00";
        const maxTime = "21:00";

        errorDiv.style.display = "none";
        errorDiv.innerHTML = "";

        // Validate range
        if (fromTime < minTime || fromTime > maxTime) {

            errorDiv.style.display = "block";
            errorDiv.innerHTML =
                "From Time must be between 06:00 AM and 09:00 PM";

            return false;
        }

        if (toTime < minTime || toTime > maxTime) {

            errorDiv.style.display = "block";
            errorDiv.innerHTML =
                "To Time must be between 06:00 AM and 09:00 PM";

            return false;
        }

        // Validate sequence
        if (fromTime >= toTime) {

            errorDiv.style.display = "block";
            errorDiv.innerHTML =
                "From Time must be smaller than To Time";

            return false;
        }

        return true;
    }
</script>



<script>
    function validateForm() {
        var gstNo = document.getElementById("gst_no").value;
        var pan = document.getElementById("pan").value;
        var tan = document.getElementById("tan").value;

        if (gstNo === pan || gstNo === tan || pan === tan) {
            document.getElementById("error-message").style.display = "block";
            return false;
        } else {
            return true;
        }
    }
</script>
