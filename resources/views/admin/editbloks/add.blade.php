@extends('layout.admin', ['title' => 'Админка - Добавление элемента шапки-футера'])

@section('content')
    <form method="POST" action="{{ route('admin.add-block-store') }}">
        @include('admin.editbloks.form')
    </form>
@endsection
