@extends('layout.admin', ['title' => 'Админка - Добавление пользователя в базу данных'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Добавление пользователя в базу данных
    </h4>
    <form method="POST" action="{{ route('admin.add-store-basedata') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.users.form')
    </form>
@endsection
