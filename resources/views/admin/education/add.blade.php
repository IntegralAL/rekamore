@extends('layout.admin', ['title' => 'Админка - Добавление образования'])

@section('content')
    <form method="POST" action="{{ route('admin.education.store') }}" enctype="multipart/form-data">
        @include('admin.education.form-add')
    </form>
@endsection
