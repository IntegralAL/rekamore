@extends('layout.admin', ['title' => 'Админка - Редактирование элемента шапки-футера'])

@section('content')
    <form method="POST" action="{{ route('admin.update-block', ['block' => $block->id]) }}">
        @include('admin.editbloks.form')
    </form>
@endsection
