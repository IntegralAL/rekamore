@extends('layout.admin', ['title' => 'Админка - Редактор счетчиков на главной странице'])

@section('content')
    @foreach ($block_names as $block_name)
        <form method="POST" action="{{ route('admin.counters-main-update', ['name' => $block_name]) }}">
            @csrf
            @include('admin.counters_main.form')
        </form>
    @endforeach
@endsection
