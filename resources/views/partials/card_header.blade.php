<div class="dashboard-header pagetitle">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>{{ $title }}</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    @foreach($breadcrumbs as $label => $url)
                        @if($url)
                            <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                        @else
                            <li class="breadcrumb-item active">{{ $label }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            @if(isset($edit_url) && $edit_url)
            @can('Quotation-Pdf')
                <a href="{{ $edit_url }}" class="btn btn-primary btn-sm" target="_blank">
                    <i class="bi bi-download"></i> Download PDF
                </a>
            @endcan
            @endif
            @if(isset($back_url) && $back_url)
            <a href="{{ $back_url }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            @endif
        </div>
    </div>
</div>