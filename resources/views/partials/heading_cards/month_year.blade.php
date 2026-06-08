<div class="col-md-3 col-sm-6 mt-3">
    <label for="filterYear"><strong>Select Year</strong></label>
    <select class="form-select" name="year" id="filterYear">
        @php $currentYear = date('Y'); @endphp
        <option value="all" {{ request('year') == 'all' ? 'selected' : '' }}>All Years</option>
        @foreach (range($currentYear, $currentYear - 8) as $year)
            <option value="{{ $year }}" {{ request('year', $currentYear) == $year ? 'selected' : '' }}>
                {{ $year }}
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-3 col-sm-6 mt-3">
    <label for="filterMonth"><strong>Select Month</strong></label>
    <select class="form-select" name="month" id="filterMonth">
        <option value="all" {{ request('month') == 'all' ? 'selected' : '' }}>All Months</option>
        @foreach (range(1, 12) as $month)
            <option value="{{ $month }}" {{ request('month', date('n')) == $month ? 'selected' : '' }}>
                {{ date('F', mktime(0, 0, 0, $month, 1)) }}
            </option>
        @endforeach
    </select>
</div>
