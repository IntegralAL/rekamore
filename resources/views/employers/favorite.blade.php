@extends('layout.frontend', ['title' => 'Избраннные соискатели - РекаМоре'])

@section('scripts')
    <script>
        console.log('Test system');
        $(document).on('change', '#sort_ajax', function() {
            var this_ = $(this);
            var val_ = this_.val();
            console.log('sort items '+val_);

            $.ajax({
                type: "GET",
                url: "{{ route('shipping_companies') }}",
                data: "sort="+val_+"&block=1",
                success: function (data) {
                    console.log('Выбор сортировки');
                    console.log(data);
                    $('#block_1').html(data);
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                error: function (data) {
                    data = JSON.stringify(data);
                    console.log('Error: ' + data);
                }
            });

            $.ajax({
                type: "GET",
                url: "{{ route('shipping_companies') }}",
                data: "sort="+val_+"&block=2",
                success: function (data) {
                    console.log('Выбор сортировки2');
                    console.log(data);
                    history.pushState({}, '', "{{ route('shipping_companies') }}?sort="+val_+"@if (isset($_GET['page']))&page={{ $_GET['page'] }}@endif");
                    $('#block_2').html(data);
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
    @include('js.favorite-worker')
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

                    @include('employers.menu', ['item' => 6])

                </div>

                <div class="cabinet__body">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">Избранные кандидаты</h2>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__filters">
                            <div class="cabinet__filters-item">
                                <form class="search" action="{{ route('employer.favorites') }}">
                                    <input type="search" name="search" id="search" class="input" placeholder="Поиск&hellip;" value="@if ((isset($_GET['search'])) && (!empty($_GET['search']))) {{ $_GET['search'] }} @endif">
                                    <button type="submit" class="button">Найти</button>
                                    <span>
                                            <svg>
                                                <use xlink:href="{{ asset('images/sprite.svg#search') }}"></use>
                                            </svg>
                                        </span>
                                </form>
                            </div>
                            <!--<div class="cabinet__filters-item">
                                <div class="select">
                                    <select class="js-select2" id="sort_ajax" name="sort_ajax">
                                        <option value="default">Сортировка (по умолчанию)</option>
                                        <option value="name (asc)">По имени (возрастание)</option>
                                        <option value="name (desc)">По имени (убывание)</option>
                                        <option value="created_at (asc)">По дате (возрастание)</option>
                                        <option value="created_at (desc)">По дате (убывание)</option>
                                    </select>
                                </div>
                            </div>-->
                        </div>
                        <div class="cvs">
                            <!--<button type="button" class="cvs__button js-toggle js-parent-toggle button button_light button_more">
                                <span>Показать ещё</span>
                                <span>Скрыть</span>
                            </button>-->
                        @if ((isset($Workers) && ($Workers->count())))
                            @foreach ($Workers as $it)
                                <div class="cvs__body">
                                    <div class="cvs__item">
                                        <button type="button" id="elem_{{ $it->id }}" data-val="{{ $it->id }}" class="like cvs__item-like js_box_favorit js-toggle {{ \App\Classes\LikesClass::get_status_worker($it) }}">
                                            <svg>
                                                <use xlink:href="{{ asset('images/sprite.svg#heart') }}"></use>
                                            </svg>
                                        </button>
                                        <div class="cvs__item-photo">
                                            <svg>
                                                <use xlink:href="{{ asset('images/sprite.svg#pic') }}"></use>
                                            </svg>
                                            @if (!empty($it->photo))
                                                <img src="{{ asset(\Illuminate\Support\Facades\Storage::url($it->photo)) }}" alt="">
                                            @else
                                                <img src="{{ asset('images/default_man.jpg') }}" alt="">
                                            @endif
                                        </div>
                                        <div class="cvs__item-text">
                                            <div>
                                                Статус
                                                <span>@if ($it->status_work == 0) Ищу работу
                                                      @elseif ($it->status_work == 1) Не указано
                                                      @elseif ($it->status_work == 2) Не ищу
                                                      @endif
                                                </span>
                                            </div>
                                            <div>
                                                Имя кандидата
                                                <span>({{ $it->id }}) @if (isset($it->users)) {{ $it->users->surname." ".$it->users->name_man." ".$it->users->surname2." (".$it->users->id.")" }} @endif</span>
                                            </div>

                                            @if (!empty($it->telephone))
                                            <div>
                                                Номер телефона
                                                <a href="tel:{{ $it->telephone }}">{{ $it->telephone }}</a>
                                            </div>
                                            @endif

                                            @if (!empty($it->telephone2))
                                            <div>
                                                Номер телефона2
                                                <a href="tel:{{ $it->telephone2 }}">{{ $it->telephone2 }}</a>
                                            </div>
                                            @endif
                                            @if (!empty($it->email))
                                            <div>
                                                Электронный адрес
                                                <a href="emailto: {{ $it->email }}">{{ $it->email }}</a>
                                            </div>
                                            @endif
                                            @if (!empty($it->city))
                                            <div>
                                                Город проживания
                                                <span>{{ $it->city }}, {{ $it->address }}</span>
                                            </div>
                                            @endif

                                            <div>
                                                Опыт работы на танкерах
                                                <span>@if (!empty($it->experience)) {{ $it->experience }} @else 0 @endif годов (лет).</span>
                                            </div>
                                        </div>
                                        <div class="cvs__item-button">
                                            <a href="{{ route('resume_profile', ['worker' => $it->id]) }}" class="button">Перейти к профилю</a>
                                        </div>
                                    </div>
                                    </div>
                            @endforeach
                         </div>
                        @else
                        <div class="notify">
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#i') }}"></use>
                            </svg>
                            <span>Нет избранных кандидатов</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </section>
    </div>
@endsection
