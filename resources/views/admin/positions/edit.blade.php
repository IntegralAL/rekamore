@extends('layout.admin', ['title' => 'Админка - Редактирование позиции'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Редактирование должности
    </h4>
    <form method="POST" action="{{ route('admin.update-position', ['position' => $position->id]) }}">
        @csrf
        @include('admin.positions.form')
    </form>
@endsection
