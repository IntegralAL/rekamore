@extends('layout.admin', ['title' => 'Админка - Редактирование страницы'])

@section('content')
    <form method="POST" action="{{ route('admin.update-page', ['page' => $page->id]) }}">
        @include('admin.pages.form')
    </form>
@endsection
