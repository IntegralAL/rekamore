@extends('layout.admin', ['title' => 'Админка - Редактирование рекламы'])

@section('content')
    <form method="POST" action="{{ route('admin.update-reclames', ['reclame' => $reclame->id]) }}" enctype="multipart/form-data">
        @include('admin.reclames.form')
    </form>
@endsection
