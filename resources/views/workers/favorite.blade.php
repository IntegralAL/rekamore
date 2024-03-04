@extends('layout.frontend', ['title' => 'Избранные - РекаМоре'])

@section('scripts')

@endsection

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
                        @include('employers.emblema')

                    </div>

                    @include('workers.menu', ['item' => 3])
                </div>

                <div class="cabinet__body">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">Избранные вакансии</h2>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__filters">
                            <div class="cabinet__filters-item">
                                <form class="search">
                                    <input type="search" class="input" placeholder="Поиск&hellip;" required>
                                    <button type="submit" class="button">Найти</button>
                                    <span>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#search"></use>
                                            </svg>
                                        </span>
                                </form>
                            </div>
                            <div class="cabinet__filters-item">
                                <div class="select">
                                    <select class="js-select2">
                                        <option>Сортировка (по умолчанию)</option>
                                        <option>Вариант 1</option>
                                        <option>Вариант 2</option>
                                        <option>Вариант 3</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="notify">
                            <svg>
                                <use xlink:href="images/sprite.svg#i"></use>
                            </svg>
                            <span>Нет избранных работодателей</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </div> <!-- END TOP WRAPPER -->

@endsection
