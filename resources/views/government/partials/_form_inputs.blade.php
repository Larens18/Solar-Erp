@php
    /**
     * Renders input controls for a dynamic form schema (the same shape produced
     * by retail.partials.form_builder), for capturing values on submit.
     *
     * Args:
     *   - $fields:     array schema [{key,label,type,required,placeholder,options,source}]
     *   - $namePrefix: input name prefix (default 'form_data') → name="form_data[key]"
     *   - $values:     optional array of existing values (key => value) for edit
     */
    $fields     = $fields ?? [];
    $namePrefix = $namePrefix ?? 'form_data';
    $values     = $values ?? [];
    $sourceSvc  = app(\App\Services\FormDataSourceService::class);

    $valFor = function ($key, $default = null) use ($namePrefix, $values) {
        return old($namePrefix . '.' . $key, $values[$key] ?? $default);
    };
@endphp

@if (!empty($fields))
    <div class="row g-3">
        @foreach ($fields as $f)
            @php
                $key   = $f['key'] ?? null;
                if (!$key) continue;
                $type  = $f['type'] ?? 'text';
                $name  = $namePrefix . '[' . $key . ']';
                $req   = !empty($f['required']);
                $ph    = $f['placeholder'] ?? '';
                $opts  = (array) ($f['options'] ?? []);
                $cur   = $valFor($key);
                $wide  = in_array($type, ['textarea', 'multiselect'], true);
            @endphp
            <div class="{{ $wide ? 'col-12' : 'col-md-6' }}">
                <label class="form-label small fw-bold mb-1">
                    {{ $f['label'] ?? $key }} @if ($req)<span class="text-danger">*</span>@endif
                </label>

                @switch($type)
                    @case('textarea')
                        <textarea name="{{ $name }}" class="form-control" rows="2" placeholder="{{ $ph }}" {{ $req ? 'required' : '' }}>{{ $cur }}</textarea>
                        @break

                    @case('number')
                        <input type="number" step="any" name="{{ $name }}" class="form-control" value="{{ $cur }}" placeholder="{{ $ph }}" {{ $req ? 'required' : '' }}>
                        @break

                    @case('date')
                        <input type="date" name="{{ $name }}" class="form-control" value="{{ $cur }}" {{ $req ? 'required' : '' }}>
                        @break

                    @case('boolean')
                        <select name="{{ $name }}" class="form-select no-select2" {{ $req ? 'required' : '' }}>
                            <option value="">—</option>
                            <option value="Yes" {{ $cur === 'Yes' ? 'selected' : '' }}>Yes</option>
                            <option value="No" {{ $cur === 'No' ? 'selected' : '' }}>No</option>
                        </select>
                        @break

                    @case('select')
                    @case('radio')
                        <select name="{{ $name }}" class="form-select no-select2" {{ $req ? 'required' : '' }}>
                            <option value="">— select —</option>
                            @foreach ($opts as $o)
                                <option value="{{ $o }}" {{ (string) $cur === (string) $o ? 'selected' : '' }}>{{ $o }}</option>
                            @endforeach
                        </select>
                        @break

                    @case('multiselect')
                        @php $curArr = is_array($cur) ? $cur : (array) old($namePrefix . '.' . $key, $values[$key] ?? []); @endphp
                        <div class="border rounded p-2">
                            @foreach ($opts as $o)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="{{ $name }}[]" value="{{ $o }}"
                                        id="fi_{{ $key }}_{{ $loop->index }}" {{ in_array($o, $curArr) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="fi_{{ $key }}_{{ $loop->index }}">{{ $o }}</label>
                                </div>
                            @endforeach
                        </div>
                        @break

                    @case('lookup')
                    @case('lookup_multi')
                        @php
                            $src = $f['source'] ?? '';
                            $lookupOpts = ($src && $sourceSvc->exists($src)) ? $sourceSvc->search($src, null, 500) : collect();
                            $multi = $type === 'lookup_multi';
                            $curArr = $multi ? (array) ($cur ?: []) : [];
                        @endphp
                        @if ($lookupOpts->isNotEmpty())
                            <select name="{{ $name }}{{ $multi ? '[]' : '' }}" class="form-select" {{ $multi ? 'multiple' : '' }} {{ $req ? 'required' : '' }}>
                                @unless($multi)<option value="">— select —</option>@endunless
                                @foreach ($lookupOpts as $o)
                                    <option value="{{ $o['value'] }}"
                                        {{ $multi ? (in_array($o['value'], $curArr) ? 'selected' : '') : ((string) $cur === (string) $o['value'] ? 'selected' : '') }}>
                                        {{ $o['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            {{-- Source unavailable → fall back to a plain text input. --}}
                            <input type="text" name="{{ $name }}" class="form-control" value="{{ $cur }}" placeholder="{{ $ph }}" {{ $req ? 'required' : '' }}>
                        @endif
                        @break

                    @default
                        <input type="text" name="{{ $name }}" class="form-control" value="{{ $cur }}" placeholder="{{ $ph }}" {{ $req ? 'required' : '' }}>
                @endswitch
            </div>
        @endforeach
    </div>
@endif
