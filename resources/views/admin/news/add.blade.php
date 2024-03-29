@extends('layout.admin', ['title' => 'Админка - Добавление новости'])

@section('content')
    <form method="POST" action="{{ route('admin.new_admin_save_add') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.news.form')
    </form>
@endsection
