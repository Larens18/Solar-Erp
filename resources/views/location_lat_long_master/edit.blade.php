@extends('layouts.main')
@section('title', 'Edit Office Location')
@section('content')
    <main id="main" class="main">
        @include('partials.card_header', [
            'title' => 'Edit Office Location',
            'breadcrumbs' => [
                'Location Master' => route('location-lat-long-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('location-lat-long-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form class="row g-3" method="post" action="{{ route('location-lat-long-master.update', $location->id) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="shadow-sm card mt-3">
                            <div class="card-header bg-light d-flex align-items-center justify-content-between">
                                <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-geo-alt-fill me-2 fs-5"></i>Location Details</h5>
                                <button type="button" class="btn btn-outline-primary btn-sm fw-bold shadow-sm" id="get-location-btn">
                                    <i class="bi bi-geo-alt"></i> Fetch Current Lat/Long
                                </button>
                            </div>
                            <div class="card-body pt-4">
                                <div class="row pt-2">
                                    <div class="col-md-12 mb-4">
                                        <label for="office_name" class="form-label fw-bold">Office Name <span class="required-classes text-danger">*</span></label>
                                        <input type="text" name="office_name" class="form-control"
                                            value="{{ old('office_name', $location->office_name) }}" required
                                            placeholder="Enter Office Name">
                                        @if ($errors->has('office_name'))
                                            <p class="text-danger mt-1">{{ $errors->first('office_name') }}</p>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="latitude" class="form-label fw-bold">Latitude <span class="required-classes text-danger">*</span></label>
                                        <input type="text" name="latitude" class="form-control"
                                            value="{{ old('latitude', $location->latitude) }}" required
                                            placeholder="Enter latitude"
                                            oninput="this.value = this.value.replace(/[^0-9.-]/g, '')">
                                        @if ($errors->has('latitude'))
                                            <p class="text-danger mt-1">{{ $errors->first('latitude') }}</p>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="longitude" class="form-label fw-bold">Longitude <span class="required-classes text-danger">*</span></label>
                                        <input type="text" name="longitude" class="form-control"
                                            value="{{ old('longitude', $location->longitude) }}" required
                                            placeholder="Enter longitude"
                                            oninput="this.value = this.value.replace(/[^0-9.-]/g, '')">
                                        @if ($errors->has('longitude'))
                                            <p class="text-danger mt-1">{{ $errors->first('longitude') }}</p>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="radius" class="form-label fw-bold">Radius (in meters) <span class="required-classes text-danger">*</span></label>
                                        <input type="text" name="radius" class="form-control"
                                            value="{{ old('radius', (int) $location->radius) }}" required
                                            placeholder="Enter radius"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        @if ($errors->has('radius'))
                                            <p class="text-danger mt-1">{{ $errors->first('radius') }}</p>
                                        @endif
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="description" class="form-label fw-bold">Remark</label>
                                        <textarea name="description" class="form-control" rows="1" placeholder="Enter remark">{{ old('description', $location->description) }}</textarea>
                                        @if ($errors->has('description'))
                                            <p class="text-danger mt-1">{{ $errors->first('description') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary px-4">Update</button>
                                    <a class="btn btn-secondary px-4 ms-2" href="{{ route('location-lat-long-master.index') }}">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const getLocationBtn = document.getElementById('get-location-btn');
        if (getLocationBtn) {
            getLocationBtn.addEventListener('click', function() {
                if (!navigator.geolocation) {
                    alert('Geolocation is not supported by your browser.');
                    return;
                }
                
                const originalText = getLocationBtn.innerHTML;
                getLocationBtn.disabled = true;
                getLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Fetching...';
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const latInput = document.querySelector('input[name="latitude"]');
                        const lngInput = document.querySelector('input[name="longitude"]');
                        
                        if (latInput && lngInput) {
                            latInput.value = position.coords.latitude.toFixed(7);
                            lngInput.value = position.coords.longitude.toFixed(7);
                        }
                        
                        getLocationBtn.disabled = false;
                        getLocationBtn.innerHTML = originalText;
                    },
                    function(error) {
                        getLocationBtn.disabled = false;
                        getLocationBtn.innerHTML = originalText;
                        
                        let errorMsg = 'Unable to retrieve your location.';
                        if (error.code === error.PERMISSION_DENIED) {
                            errorMsg = 'Location permission was denied. Please allow location access.';
                        } else if (error.code === error.POSITION_UNAVAILABLE) {
                            errorMsg = 'Location information is unavailable.';
                        } else if (error.code === error.TIMEOUT) {
                            errorMsg = 'The request to get your location timed out.';
                        }
                        alert(errorMsg);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            });
        }
    });
</script>
@endpush
