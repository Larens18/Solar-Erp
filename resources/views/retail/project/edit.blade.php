@extends('layouts.main')
@section('title', 'Edit Project Template')

@section('content')

    <main id="main" class="main">

        @include('partials.card_header', [
            'title' => 'Edit Project Template',
            'breadcrumbs' => [
                'Project Master' => route('retail.project-master.index'),
                'Edit' => null,
            ],
            'back_url' => route('retail.project-master.index'),
        ])

        @include('partials.alert.index')

        <section class="section">
            <form action="{{ route('retail.project-master.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('retail.project._form', ['isEdit' => true])
            </form>
        </section>

    </main>

@endsection
