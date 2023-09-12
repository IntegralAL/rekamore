@extends('layout.admin', ['title' => 'Админка - Редактирование документа-диплома'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Редактирование документа-диплома
    </h4>
    <form method="POST" action="{{ route('admin.infobloks.update', ['infoblok' => $infoblok->id]) }}">
        @csrf
        @isset($infoblok)
            @method('PUT')
        @endisset

        @include('admin.infobloks.form')
    </form>
@endsection
