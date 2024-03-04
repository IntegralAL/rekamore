@extends('layout.admin', ['title' => 'Админка - Редактирование корабля'])

@section('content')
    <form method="POST" action="{{ route('admin.flot_edit', ['flot' => $flot]) }}" enctype="multipart/form-data">
        @include('admin.flot.test', ['flot' => $flot])
    </form>
@endsection
