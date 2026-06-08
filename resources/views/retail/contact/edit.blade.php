@extends('layouts.main')
@section('title', 'Edit Contact')

@section('content')
    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Contact',
            'breadcrumbs' => [
                'Contacts' => route('retail.contacts.index'),
                'Edit' => null,
            ],
            'back_url' => route('retail.contacts.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.contacts.update', $contact->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('retail.contact._form', ['isEdit' => true, 'contact' => $contact])
            </form>
        </section>
    </main>
@endsection
