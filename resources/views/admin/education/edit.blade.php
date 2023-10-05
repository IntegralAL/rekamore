@extends('layout.admin', ['title' => 'Админка - Редактирование образования'])

@section('content')
    <form method="POST" action="{{ route('admin.education.update', ['education' => $education->id]) }}">
        @include('admin.education.form')
    </form>
@endsection
