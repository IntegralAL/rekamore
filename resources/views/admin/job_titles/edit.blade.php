@extends('layout.admin', ['title' => 'Админка - Редактирование должности'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Редактирование должности
    </h4>
    <form method="POST" action="{{ route('admin.job-titles.update', ['job_title' => $job_title->id]) }}">
        @csrf
        @isset($job_title)
            @method('PUT')
        @endisset

        @include('admin.job_titles.form')
    </form>
@endsection
