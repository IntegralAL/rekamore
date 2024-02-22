@extends('layout.frontend', ['title' => 'База резюме - РекаМоре'])

@section('scripts')
    <script>
        console.log('Test system');
        $(document).on('change', '#jobs', function() {
            var val = $(this).val();
            var main_oskar = $('#main_ockar');

            console.log('Code='+val);
            console.log('Click change...');
            $.ajax({
                type: "GET",
                url: "",
                data: "job="+val,
                success: function (data) {
                    console.log('Выбор сделан!');
                    console.log(data);
                    main_oskar.html(data);
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                error: function (data) {
                    data = JSON.stringify(data);
                    console.log('Error: ' + data);
                }
            });
        });
    </script>
@endsection

@section('content')
    <section class="thing">
        <div class="container">
            <form class="thing__body" action="{{ url()->current() }}">
                <ul class="breadcrumbs thing__breadcrumbs">
                    <li><a href="{{ route('index') }}">Главная</a></li>
                    <li><b>База резюме</b></li>
                </ul>
                <h1 class="thing__title">База резюме</h1>
                <p class="thing__text">С другой стороны, социально-экономическое развитие не оставляет шанса для
                    существующих финансовых и административных условий.</p>
                <div class="search thing__search">
                    <input type="search" class="input" name="search" id="search" placeholder="Введите наименование должности" required>
                    <button type="submit" class="button">Найти</button>
                    <span>
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#search') }}"></use>
                            </svg>
                    </span>
                </div>
                <label class="checkbox thing__checkbox">
                    <input type="checkbox" class="checkbox__input" name="experience" id="experience">
                    <span class="checkbox__icon">
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#v') }}"></use>
                            </svg>
                        </span>
                    <span class="checkbox__text">
                            <span>
                                Опыт работы
                            </span>
                        </span>
                </label>
            </form>
        </div>
    </section>

    <main class="main">
        <div class="container">
            <div class="main__resume-base">
                <h2>Резюме работников</h2>
                <div class="filters">
                    <div class="filters__label">Показано @if ($res_count > 0) 1 @else 0 @endif – @if($res_count < 5) {{ $res_count }} @else 5 @endif из {{ $res_count }} результатов поиска</div>
                    <div class="filters__body">
                        <div class="select filters__select">
                            <select class="js-select2" id="sort_ajax" name="sort_ajax">
                                <option value="default">Сортировка (по умолчанию)</option>
                                <option value="name (asc)">По имени (возрастание)</option>
                                <option value="name (desc)">По имени (убывание)</option>
                                <option value="created_at (asc)">По дате (возрастание)</option>
                                <option value="created_at (desc)">По дате (убывание)</option>
                            </select>
                        </div>
                        <button type="button" class="filters__item active" data-tab="1">
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#grid-1') }}"></use>
                            </svg>
                        </button>
                        <button type="button" class="filters__item" data-tab="2">
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#grid-2') }}"></use>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="main__resume-base-body showed" data-body="1">
                    <div class="main__resume-base-body-one">
                        @if ($resumes->count())
                        @foreach ($resumes as $res)
                            <div class="main__resume-base-body-item">
                            <div class="main__resume-base-body-item-buttons">
                                <button type="button" class="like js-toggle">
                                    <svg>
                                        <use xlink:href="{{ asset('images/sprite.svg#heart') }}"></use>
                                    </svg>
                                </button>
                                <button type="button" class="chat js-toggle">
                                    <svg>
                                        <use xlink:href="{{ asset('images/sprite.svg#chat') }}"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="main__resume-base-body-item-wrapper">
                                <img src="@isset ($res->photo) {{ asset(Storage::url($res->photo)) }} @else {{ asset('images/default_man.jpg')}} @endif" alt="" class="main__resume-base-body-item-photo">
                                <div class="main__resume-base-body-item-inner">
                                    <div>
                                        <b>Статус</b>
                                        <span>{{ $status_work[$res->status_work] }}</span>
                                    </div>
                                    <div>
                                        <b>Имя работника</b>
                                        <span>@if (isset($res->users)){{ $res->users->surname." ".$res->users->name_man." ".$res->users->surname2 }} @endif</span>
                                    </div>
                                    <div>
                                        <b>Номер телефона</b>
                                        <span><a href="tel:{{ $res->telephone }}">{{ $res->telephone }}</a></span>
                                    </div>
                                    <div>
                                        <b>Электронный адрес</b>
                                        <span><a href="mailto:{{ $res->email }}">{{ $res->email }}</a></span>
                                    </div>
                                    <div>
                                        <b>Город проживания</b>
                                        <span>{{ $res->city }}</span>
                                    </div>
                                    <div>
                                        <b>Опыт работы</b>
                                        <span>{{ $res->experience }}</span>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('resume_profile', ['worker' => $res->id]) }}" class="button button_light main__resume-base-body-item-link">Перейти в резюме</a>
                        </div>
                        @endforeach

                        {{ $resumes->appends($_GET)->links('paginate') }}
                        @endif
                    </div>
                </div>
                <div class="main__resume-base-body" data-body="2">
                    <div class="main__resume-base-body-two">
                        <div class="main__resume-base-body-item">
                            <div class="main__resume-base-body-item-buttons">
                                <button type="button" class="like js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#heart"></use>
                                    </svg>
                                </button>
                                <button type="button" class="chat js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#chat"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="main__resume-base-body-item-wrapper">
                                <img src="images/face.jpg" alt="" class="main__resume-base-body-item-photo">
                                <div class="main__resume-base-body-item-inner">
                                    <div>
                                        <b>Статус</b>
                                        <span>Ищу работу</span>
                                    </div>
                                    <div>
                                        <b>Имя работника</b>
                                        <span>Назаров Платон Фёдорович</span>
                                    </div>
                                    <div>
                                        <b>Номер телефона</b>
                                        <span><a href="#">+7 (000) 123 45 67</a></span>
                                    </div>
                                    <div>
                                        <b>Электронный адрес</b>
                                        <span><a href="#">info@rekamore.su</a></span>
                                    </div>
                                    <div>
                                        <b>Город проживания</b>
                                        <span>Новосибирск</span>
                                    </div>
                                    <div>
                                        <b>Опыт работы на танкерах</b>
                                        <span>12 лет</span>
                                    </div>
                                </div>
                            </div>
                            <a href="#" class="button button_light main__resume-base-body-item-link">Перейти в
                                резюме</a>
                        </div>
                        <div class="main__resume-base-body-item">
                            <div class="main__resume-base-body-item-buttons">
                                <button type="button" class="like js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#heart"></use>
                                    </svg>
                                </button>
                                <button type="button" class="chat js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#chat"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="main__resume-base-body-item-wrapper">
                                <img src="images/face.jpg" alt="" class="main__resume-base-body-item-photo">
                                <div class="main__resume-base-body-item-inner">
                                    <div>
                                        <b>Статус</b>
                                        <span>Ищу работу</span>
                                    </div>
                                    <div>
                                        <b>Имя работника</b>
                                        <span>Назаров Платон Фёдорович</span>
                                    </div>
                                    <div>
                                        <b>Номер телефона</b>
                                        <span><a href="#">+7 (000) 123 45 67</a></span>
                                    </div>
                                    <div>
                                        <b>Электронный адрес</b>
                                        <span><a href="#">info@rekamore.su</a></span>
                                    </div>
                                    <div>
                                        <b>Город проживания</b>
                                        <span>Новосибирск</span>
                                    </div>
                                    <div>
                                        <b>Опыт работы на танкерах</b>
                                        <span>12 лет</span>
                                    </div>
                                </div>
                            </div>
                            <a href="#" class="button button_light main__resume-base-body-item-link">Перейти в
                                резюме</a>
                        </div>
                        <div class="main__resume-base-body-item">
                            <div class="main__resume-base-body-item-buttons">
                                <button type="button" class="like js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#heart"></use>
                                    </svg>
                                </button>
                                <button type="button" class="chat js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#chat"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="main__resume-base-body-item-wrapper">
                                <img src="images/face.jpg" alt="" class="main__resume-base-body-item-photo">
                                <div class="main__resume-base-body-item-inner">
                                    <div>
                                        <b>Статус</b>
                                        <span>Ищу работу</span>
                                    </div>
                                    <div>
                                        <b>Имя работника</b>
                                        <span>Назаров Платон Фёдорович</span>
                                    </div>
                                    <div>
                                        <b>Номер телефона</b>
                                        <span><a href="#">+7 (000) 123 45 67</a></span>
                                    </div>
                                    <div>
                                        <b>Электронный адрес</b>
                                        <span><a href="#">info@rekamore.su</a></span>
                                    </div>
                                    <div>
                                        <b>Город проживания</b>
                                        <span>Новосибирск</span>
                                    </div>
                                    <div>
                                        <b>Опыт работы на танкерах</b>
                                        <span>12 лет</span>
                                    </div>
                                </div>
                            </div>
                            <a href="#" class="button button_light main__resume-base-body-item-link">Перейти в
                                резюме</a>
                        </div>
                        <div class="main__resume-base-body-item">
                            <div class="main__resume-base-body-item-buttons">
                                <button type="button" class="like js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#heart"></use>
                                    </svg>
                                </button>
                                <button type="button" class="chat js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#chat"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="main__resume-base-body-item-wrapper">
                                <img src="images/face.jpg" alt="" class="main__resume-base-body-item-photo">
                                <div class="main__resume-base-body-item-inner">
                                    <div>
                                        <b>Статус</b>
                                        <span>Ищу работу</span>
                                    </div>
                                    <div>
                                        <b>Имя работника</b>
                                        <span>Назаров Платон Фёдорович</span>
                                    </div>
                                    <div>
                                        <b>Номер телефона</b>
                                        <span><a href="#">+7 (000) 123 45 67</a></span>
                                    </div>
                                    <div>
                                        <b>Электронный адрес</b>
                                        <span><a href="#">info@rekamore.su</a></span>
                                    </div>
                                    <div>
                                        <b>Город проживания</b>
                                        <span>Новосибирск</span>
                                    </div>
                                    <div>
                                        <b>Опыт работы на танкерах</b>
                                        <span>12 лет</span>
                                    </div>
                                </div>
                            </div>
                            <a href="#" class="button button_light main__resume-base-body-item-link">Перейти в
                                резюме</a>
                        </div>
                        <div class="main__resume-base-body-item">
                            <div class="main__resume-base-body-item-buttons">
                                <button type="button" class="like js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#heart"></use>
                                    </svg>
                                </button>
                                <button type="button" class="chat js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#chat"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="main__resume-base-body-item-wrapper">
                                <img src="images/face.jpg" alt="" class="main__resume-base-body-item-photo">
                                <div class="main__resume-base-body-item-inner">
                                    <div>
                                        <b>Статус</b>
                                        <span>Ищу работу</span>
                                    </div>
                                    <div>
                                        <b>Имя работника</b>
                                        <span>Назаров Платон Фёдорович</span>
                                    </div>
                                    <div>
                                        <b>Номер телефона</b>
                                        <span><a href="#">+7 (000) 123 45 67</a></span>
                                    </div>
                                    <div>
                                        <b>Электронный адрес</b>
                                        <span><a href="#">info@rekamore.su</a></span>
                                    </div>
                                    <div>
                                        <b>Город проживания</b>
                                        <span>Новосибирск</span>
                                    </div>
                                    <div>
                                        <b>Опыт работы на танкерах</b>
                                        <span>12 лет</span>
                                    </div>
                                </div>
                            </div>
                            <a href="#" class="button button_light main__resume-base-body-item-link">Перейти в
                                резюме</a>
                        </div>
                        <div class="main__resume-base-body-item">
                            <div class="main__resume-base-body-item-buttons">
                                <button type="button" class="like js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#heart"></use>
                                    </svg>
                                </button>
                                <button type="button" class="chat js-toggle">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#chat"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="main__resume-base-body-item-wrapper">
                                <img src="images/face.jpg" alt="" class="main__resume-base-body-item-photo">
                                <div class="main__resume-base-body-item-inner">
                                    <div>
                                        <b>Статус</b>
                                        <span>Ищу работу</span>
                                    </div>
                                    <div>
                                        <b>Имя работника</b>
                                        <span>Назаров Платон Фёдорович</span>
                                    </div>
                                    <div>
                                        <b>Номер телефона</b>
                                        <span><a href="#">+7 (000) 123 45 67</a></span>
                                    </div>
                                    <div>
                                        <b>Электронный адрес</b>
                                        <span><a href="#">info@rekamore.su</a></span>
                                    </div>
                                    <div>
                                        <b>Город проживания</b>
                                        <span>Новосибирск</span>
                                    </div>
                                    <div>
                                        <b>Опыт работы на танкерах</b>
                                        <span>12 лет</span>
                                    </div>
                                </div>
                            </div>
                            <a href="#" class="button button_light main__resume-base-body-item-link">Перейти в
                                резюме</a>
                        </div>
                        <div class="pagination">
                            <a href="#" class="pagination__nav pagination__nav_prev">
                                <svg>
                                    <use xlink:href="images/sprite.svg#arrow-bold"></use>
                                </svg>
                            </a>
                            <span class="pagination__item active">1</span>
                            <a href="#" class="pagination__item">2</a>
                            <a href="#" class="pagination__item">3</a>
                            <a href="#" class="pagination__item">4</a>
                            <a href="#" class="pagination__item">5</a>
                            <span class="pagination__dots">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#dots"></use>
                                    </svg>
                                </span>
                            <a href="#" class="pagination__item">25</a>
                            <a href="#" class="pagination__nav pagination__nav_next">
                                <svg>
                                    <use xlink:href="images/sprite.svg#arrow-bold"></use>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    </div>
</div>
@endsection
