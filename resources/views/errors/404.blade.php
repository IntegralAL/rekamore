@extends('layout.frontend', ['title' => 'Судоходные компании РекаМоре'])

@section('scripts')

@endsection

@section('content')
    <section class="page-404">
        <div class="container">
            <div class="page-404__body">
                <div class="page-404__numb">404</div>
                <div class="page-404__title">Упс! Страница не найдена</div>
                <div class="page-404__subtitle">Такой страницы не существует. Воспользуйтесь меню или перейдите на главную.</div>
                <a href="{{ route('index') }}" class="button page-404__button">Перейти на главную</a>
            </div>
        </div>
    </section>
@endsection

