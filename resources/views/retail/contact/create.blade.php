@extends('layouts.main')
@section('title', 'Create Contact')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create Contact',
            'breadcrumbs' => [
                'Contacts' => route('retail.contacts.index'),
                'Create' => null,
            ],
            'back_url' => route('retail.contacts.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.contacts.store') }}" method="POST">
                @csrf
                @include('retail.contact._form', ['isEdit' => false])
            </form>
        </section>
    </main>
@endsection
