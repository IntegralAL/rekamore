@extends('layout.admin', ['title' => 'Админка - Добавление рекламы'])

@section('content')
    <form method="POST" action="{{ route('admin.add-reclames-store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.reclames.form')
    </form>
@endsection
