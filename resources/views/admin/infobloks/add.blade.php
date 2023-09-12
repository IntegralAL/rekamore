@extends('layout.admin', ['title' => 'Админка - Добавление документа-диплома'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Добавление документа-диплома
    </h4>
    <form method="POST" action="{{ route('admin.infobloks.store') }}">
        @csrf
        @include('admin.infobloks.form')
    </form>
@endsection
