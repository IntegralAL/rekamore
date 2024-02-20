@extends('layout.admin', ['title' => 'Админка - Добавление корабля'])

@section('content')
    <form method="POST" action="{{ route('admin.flot_add_save') }}" enctype="multipart/form-data">
        @include('admin.flot.test')
    </form>
@endsection
