@extends('layout.admin', ['title' => 'Админка - Добавление позиции'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Добавление новой позиции
    </h4>
    <form method="POST" action="{{ route('admin.add-save-position') }}">
        @csrf
        @include('admin.positions.form')
    </form>
@endsection
