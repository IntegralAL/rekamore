@extends('layout.frontend', ['title' => 'База резюме - РекаМоре'])

@section('scripts')
    <script>
        console.log('Test system');
        $(document).on('click', '.die_black', function() {
            var this_ = $(this);
            var ajax_ = $('#ajax_flot_div');
            var id_ = this_.attr('data-test');
            var url_ = this_.attr('data-link');

            console.log(url_);
            $.ajax({
                type: "GET",
                url: url_,
                success: function (data) {
                    console.log('Ответка');
                    ajax_.html(data);
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                error: function (data) {
                    console.log('Error: ' + data);
                }
            });

        });
    </script>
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
                    @include('employers.menu', ['item' => 8])
                </div>

                <div class="cabinet__body">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">База резюме</h2>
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
                                <button type="button" class="button">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#share"></use>
                                    </svg>
                                    Экспорт
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__table-header">
                            <div>Капитан</div>
                            <span>
                                    Всего вакансий найдено:
                                    <b>18</b>
                                </span>
                        </div>
                        <div class="table table_spoiler">
                            <button type="button" class="table__button js-toggle js-parent-toggle button button_light button_more">
                                <span>Показать ещё</span>
                                <span>Свернуть</span>
                            </button>
                            <div class="table__scroll">
                                <div class="table__body table__body_min-width">
                                    <table>
                                        <thead>
                                        <tr>
                                            <th>ФИО соискателя</th>
                                            <th>Номер телефона</th>
                                            <th>Электронная<br>почта</th>
                                            <th>Наличие<br>анкеты</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if ($Resume->count())
                                            @foreach($Resume as $it)
                                            <tr>
                                                <td>{{ $it->surname." ".$it->name_man }}<br>{{ $it->surname2 }}</td>
                                                <td>
                                                    @if (isset($it->worker->telephone))
                                                        <a href="tel:{{ $it->worker->telephone }}">{{ $it->worker->telephone }}</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (isset($it->worker->email))
                                                        <a href="emailto:{{ $it->worker->email }}">{{ $it->worker->email }}</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="" class="table__link">
                                                        <svg>
                                                            <use xlink:href="{{ asset('images/sprite.svg#share') }}"></use>
                                                        </svg>
                                                        Скачать
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>
<div>
@endsection
