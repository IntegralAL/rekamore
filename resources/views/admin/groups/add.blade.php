@extends('layout.admin', ['title' => 'Админка - Добавление новой группы'])

@section('script')
    @include('admin.groups.script')
@endsection

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Добавление новой группы
    </h4>
    <form method="POST" action="{{ route('admin.add-group-store') }}">
        @csrf
        @include('admin.groups.form')
    </form>
@endsection
