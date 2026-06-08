<?php

/*
|--------------------------------------------------------------------------
| Form Data Sources
|--------------------------------------------------------------------------
|
| Registers the master tables that can power "linked dropdown" / "linked
| multi-select" fields in the dynamic task forms. To add a new source,
| append a new key with: model, label_column (what users see), and an
| optional search_columns / scope.
|
| The 'value' stored in the form submission is always the row's primary key.
|
*/

return [

    'brands' => [
        'label'           => 'Brand',
        'model'           => \App\Models\Brand::class,
        'label_column'    => 'name',
        'search_columns'  => ['name'],
    ],

    'item_masters' => [
        'label'           => 'Item Master',
        'model'           => \App\Models\ItemMaster::class,
        'label_column'    => 'name',
        'search_columns'  => ['name', 'hsn_code'],
        // Only active items can be picked
        'scope'           => fn ($q) => $q->where('status', 'Active'),
    ],

    'kit_masters' => [
        'label'           => 'Kit Master',
        'model'           => \App\Models\KitMaster::class,
        'label_column'    => 'kit_name',
        'search_columns'  => ['kit_name', 'description'],
    ],

    'users' => [
        'label'           => 'User',
        'model'           => \App\Models\User::class,
        'label_column'    => null, // computed below via display
        'display'         => fn ($u) => trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? '')) ?: $u->email,
        'search_columns'  => ['first_name', 'last_name', 'email'],
    ],

    'retail_contacts' => [
        'label'           => 'Retail Contact',
        'model'           => \App\Models\RetailContact::class,
        'label_column'    => null,
        'display'         => fn ($c) => trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? ''))
                                . ($c->phone ? ' (' . $c->phone . ')' : ''),
        'search_columns'  => ['first_name', 'last_name', 'phone', 'email'],
    ],

];
