<?php

/*
|--------------------------------------------------------------------------
| Mentionable Source Configuration
|--------------------------------------------------------------------------
|
| Controls which Eloquent model powers the "@mention" feature in chat
| (and any other mention/autocomplete UI). To switch the source from
| `users` to `employees` (or any other model), edit the `model` and
| `columns` keys here — no other code changes needed.
|
*/

return [

    // Eloquent model class that backs the mention list
    'model' => \App\Models\Employee::class,

    // Columns the search query (LIKE %q%) will be applied against
    'search_columns' => ['first_name', 'last_name', 'email', 'employee_id', 'designation'],

    // Maximum results returned by the autocomplete endpoint
    'limit' => 10,

    // How to display each mentionable record in the UI
    // Each callback receives one model instance and returns a string
    'display' => [
        // Primary label (e.g. "John Doe")
        'label'    => fn ($m) => trim(($m->first_name ?? '') . ' ' . ($m->last_name ?? '')) ?: ($m->name ?? "Employee #{$m->id}"),

        // Secondary label shown in the dropdown (employee id + designation)
        'subtitle' => fn ($m) => trim(($m->employee_id ?? '') . ($m->designation ? ' • ' . $m->designation : '')) ?: ($m->email ?? null),

        // Avatar URL (optional). If null, the UI shows initials.
        'avatar'   => fn ($m) => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Optional: scope the source query
    |--------------------------------------------------------------------------
    | Only active employees who have task management enabled can be mentioned.
    */
    'scope' => fn ($query) => $query->where('status', 'Active')->where('task_enabled', true),

];
