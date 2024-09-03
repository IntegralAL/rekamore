@extends('layout.admin', ['title' => 'Админка - Добавление страницы'])

@section('content')
    <form method="POST" action="{{ route('admin.faq.update', ['id' => $question->id]) }}" enctype="multipart/form-data">
        @include('admin.faq.form')
    </form>
@endsection
