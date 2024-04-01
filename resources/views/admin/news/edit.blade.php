@extends('layout.admin', ['title' => 'Админка - Редактирование новости'])

@section('content')
    <form method="POST" action="{{ route('admin.new_admin_update', ['new' => $new->id]) }}" enctype="multipart/form-data">
        @csrf
        @include('admin.news.form')
    </form>
@endsection
