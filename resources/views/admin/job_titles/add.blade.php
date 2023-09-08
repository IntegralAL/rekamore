@extends('layout.admin', ['title' => 'Админка - Добавление новой должности'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Добавление новой должности
    </h4>
    <form method="POST" action="{{ route('admin.job-titles.store') }}">
        @csrf
        @include('admin.job_titles.form')
    </form>
@endsection
