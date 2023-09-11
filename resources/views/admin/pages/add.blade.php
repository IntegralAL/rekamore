@extends('layout.admin', ['title' => 'Админка - Добавление страницы'])

@section('content')
    <form method="POST" action="{{ route('admin.add-page-store') }}">
        @include('admin.pages.form')
    </form>
@endsection
