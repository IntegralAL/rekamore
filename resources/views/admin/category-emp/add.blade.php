@extends('layout.admin', ['title' => 'Админка - Добавление категории работодателей'])

@section('content')
    <form method="POST" action="{{ route('admin.category-emp.store') }}">
        @include('admin.category-emp.form')
    </form>
@endsection
