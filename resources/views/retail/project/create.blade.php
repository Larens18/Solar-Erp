@extends('layouts.main')
@section('title', 'Create Project Template')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Create Project Template',
            'breadcrumbs' => [
                'Project Master' => route('retail.project-master.index'),
                'Create' => null,
            ],
            'back_url' => route('retail.project-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.project-master.store') }}" method="POST">
                @csrf
                @include('retail.project._form', ['isEdit' => false])
            </form>
        </section>

    </main>

@endsection
