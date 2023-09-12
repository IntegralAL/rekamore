@extends('layout.admin', ['title' => 'Админка - Добавление категории'])

@section('content')
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @include('admin.category.form')
    </form>
@endsection
