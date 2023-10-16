@extends('layout.admin', ['title' => 'Админка - Редактирование пользователя в базу данных'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Редактирование пользователя в базу данных
    </h4>
    <form method="POST" action="{{ route('admin.update-basedata', ['user' => $user->id]) }}" enctype="multipart/form-data">
        @csrf
        @isset($user)
            @method('PUT')
        @endisset

        @include('admin.users.form')
    </form>
@endsection
