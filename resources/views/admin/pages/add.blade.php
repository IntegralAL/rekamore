@extends('layout.admin', ['title' => 'Админка - Добавление страницы'])

@section('content')
    <form method="POST" action="{{ route('admin.add-page-store') }}" enctype="multipart/form-data">
        @include('admin.pages.form')
    </form>
@endsection
