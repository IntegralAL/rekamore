@extends('layout.admin', ['title' => 'Админка - Редактирование категории'])

@section('content')
    <form method="POST" action="{{ route('admin.categories.update', ['category' => $category->id]) }}">
        @include('admin.category.form')
    </form>
@endsection
