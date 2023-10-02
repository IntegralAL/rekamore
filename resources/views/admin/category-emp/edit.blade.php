@extends('layout.admin', ['title' => 'Админка - Редактирование категории работодателей'])

@section('content')
    <form method="POST" action="{{ route('admin.category-emp.update', ['category_emp' => $category_emp->id]) }}">
        @include('admin.category-emp.form')
    </form>
@endsection
