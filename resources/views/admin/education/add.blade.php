@extends('layout.admin', ['title' => 'Админка - Добавление образования'])

@section('content')
    <form method="POST" action="{{ route('admin.education.store') }}">
        @include('admin.education.form')
    </form>
@endsection
