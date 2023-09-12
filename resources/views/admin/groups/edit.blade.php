@extends('layout.admin', ['title' => 'Админка - Редактирование группы'])

@section('script')
    @include('admin.groups.script')
@endsection

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Редактирование группы
    </h4>
    <form method="POST" action="{{ route('admin.update-group', ['group' => $group->id]) }}">
        @csrf
        @include('admin.groups.form')
    </form>
@endsection
