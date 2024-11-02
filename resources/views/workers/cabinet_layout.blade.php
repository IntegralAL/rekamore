@extends('layout.frontend')

@section('content')
<section class="cabinet">
    <div class="container">
        <ul class="breadcrumbs cabinet__breadcrumbs">
            <li><a href="{{ route('index') }}">Главная</a></li>
            <li><b>Личный кабинет</b></li>
        </ul>
        <div class="cabinet__wrapper">
            <div class="cabinet__side">
                <div class="cabinet__side-toper">
                    @include('workers.emblema')
                </div>

                @include('workers.menu', ['item' => 1])
            </div>
            <div class="cabinet__body">@yield('cabinet_content')</div>
        </div>
    </div>
</section>
@endsection




