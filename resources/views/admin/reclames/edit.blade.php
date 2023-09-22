@extends('layout.admin', ['title' => 'Админка - Редактирование рекламы'])

@section('content')
    <form method="POST" action="{{ route('admin.update-reclames', ['reclame' => $reclame->id]) }}" enctype="multipart/form-data">
        @csrf
        @isset($reclame)
            @method('PUT')
        @endisset
        @include('admin.reclames.form')
    </form>
@endsection
