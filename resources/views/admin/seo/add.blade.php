@extends('layout.admin', ['title' => 'Админка - Добавление SEO страницы'])

@section('content')
    <form method="POST" action="{{ route('admin.add-seo-store') }}">
        @include('admin.seo.form')
    </form>
@endsection
