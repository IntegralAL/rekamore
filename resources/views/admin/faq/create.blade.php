@extends('layout.admin', ['title' => 'Админка - Страница статистики'])

@section('content')
    <form method="POST" action="{{ route('admin.faq.store') }}">
        @include('admin.faq.form')
    </form>
@endsection
