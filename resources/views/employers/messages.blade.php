@extends('layout.frontend', ['title' => 'Сообщения от пользователей - РекаМоре'])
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


                    @include('employers.menu', ['item' => 5])
                </div>

                <div class="cabinet__body">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">Сообщения</h2>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__filters">
                            <div class="cabinet__filters-item">
                                <div class="cabinet__filters-buttons">
                                    <a href="{{ route('employer.messages', ['type_message' => 'input']) }}" class="button button_light @if ($type_message == 'input') active @endif">Входящие ({{ $count_input }})</a>
                                    <a href="{{ route('employer.messages', ['type_message' => 'output']) }}" class="button button_light @if ($type_message == 'output') active @endif">Исходящие ({{ $count_output }})</a>
                                </div>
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
                        <div class="messages">
                            <!--<button type="button" class="messages__button js-toggle js-parent-toggle button button_light button_more">
                                <span>Показать ещё</span>
                                <span>Скрыть</span>
                            </button>-->
                            <div class="messages__body">
                                @if ($messages->count())
                                    @foreach($messages as $it)
                                        <div class="messages__item">
                                            <div class="messages__item-info">
                                                <div class="messages__item-photo">
                                                    <svg>
                                                        <use xlink:href="{{ asset('images/sprite.svg#pic') }}"></use>
                                                    </svg>
                                                    @if ($type_message == 'input')

                                                       @if (isset($it->user_from->is_worker))
                                                        @if ($it->user_from->is_worker)
                                                            @if (isset($it->user_from->workers[0]->photo))
                                                                <img src="{{ asset(Storage::url($it->user_from->workers[0]->photo)) }}" alt="">
                                                            @else
                                                                <img src="{{ asset('images/default_man.jpg') }}" alt="">
                                                            @endif
                                                        @else
                                                            @if (isset($it->user_from->employers[0]->logo))
                                                                <img src="{{ asset(Storage::url($it->user_from->employers[0]->logo)) }}" alt="">
                                                            @else
                                                                <img src="{{ asset('images/default_man.jpg') }}" alt="">
                                                            @endif
                                                        @endif
                                                       @else
                                                            <img src="{{ asset('images/default_man.jpg') }}" alt="">
                                                       @endif
                                                    @endif

                                                    @if ($type_message == 'output')
                                                        @if (isset($it->user_from->is_worker))
                                                            @if ($it->user_from->is_worker)
                                                                @if (isset($it->user_from->workers[0]->photo))
                                                                    <img src="{{ asset(Storage::url($it->user_from->workers[0]->photo)) }}" alt="">
                                                                @else
                                                                    <img src="{{ asset('images/default_man.jpg') }}" alt="">
                                                                @endif
                                                            @else
                                                                @if (isset($it->user_from->employers[0]->logo))
                                                                    <img src="{{ asset(Storage::url($it->user_from->employers[0]->logo)) }}" alt="">
                                                                @else
                                                                    <img src="{{ asset('images/default_man.jpg') }}" alt="">
                                                                @endif
                                                            @endif
                                                        @else
                                                            <img src="{{ asset('images/default_man.jpg') }}" alt="">
                                                        @endif
                                                    @endif
                                                </div>
                                                <div class="messages__item-text">
                                                    <div>
                                                        От: @if (isset($it->user_from))
                                                                @if ($it->user_from->id !== $user_id)
                                                                    <!--<a href=" route('employer.dialog', ['user1' => $user_id, 'user2' => $it->user_from->id]) }}" style="text-decoration: underline">-->
                                                                        {{ $it->user_from->surname." ".$it->user_from->name_man." ".$it->user_from->surname2." (".$it->user_from->id.")" }}
                                                                    <!--</a>-->
                                                                @else
                                                                    {{ $it->user_from->surname." ".$it->user_from->name_man." ".$it->user_from->surname2." (".$it->user_from->id.")" }}
                                                                @endif
                                                        @else
                                                            Удаленный пользователь
                                                        @endif
                                                        <br>
                                                        К: @if (isset($it->user_to))
                                                                @if ($it->user_to->id !== $user_id)
                                                                    <!--<a href=" route('employer.dialog', ['user1' => $user_id, 'user2' => $it->user_to->id]) }}" style="text-decoration: underline">-->
                                                                        {{ $it->user_to->surname." ".$it->user_to->name_man." ".$it->user_to->surname2." (".$it->user_to->id.")" }}
                                                                    <!--</a>-->
                                                                @else
                                                                    {{ $it->user_to->surname." ".$it->user_to->name_man." ".$it->user_to->surname2." (".$it->user_to->id.")" }}
                                                                @endif
                                                           @else
                                                              Удаленный пользователь
                                                           @endif
                                                    </div>
                                                    <div>
                                                        <span>Вакансия: </span>
                                                        @if (isset($it->user_from))
                                                            @if ($it->user_from->id !== $user_id)
                                                                @if (isset($it->vacancies))
                                                                    <a href="{{ route('employer.dialog', ['user1' => $user_id, 'user2' => $it->user_from->id, 'ad_employer' => $it->vacancies->id, 'ad_name' => $it->vacancies->name ]) }}" style="text-decoration: underline">
                                                                        {{ $it->vacancies->name." (".($it->vacancies->id).")" }}
                                                                    </a>
                                                                @else
                                                                    <a href="{{ route('employer.dialog', ['user1' => $user_id, 'user2' => $it->user_from->id, 'ad_employer' => 0, 'ad_name' => 'Не указана вакансия' ]) }}" style="text-decoration: underline">
                                                                        Вакансия не указана
                                                                    </a>
                                                                @endif
                                                            @else

                                                            @endif
                                                        @endif

                                                        @if (isset($it->user_to))
                                                            @if ($it->user_to->id !== $user_id)
                                                                @if (isset($it->vacancies))
                                                                    <a href="{{ route('employer.dialog', ['user1' => $user_id, 'user2' => $it->user_to->id, 'ad_employer' => $it->vacancies->id, 'ad_name' => $it->vacancies->name ]) }}" style="text-decoration: underline">
                                                                        {{ $it->vacancies->name." (".($it->vacancies->id).")" }}
                                                                    </a>
                                                                @else
                                                                    <a href="{{ route('employer.dialog', ['user1' => $user_id, 'user2' => $it->user_to->id, 'ad_employer' => 0, 'ad_name' => 'Не указана вакансия' ]) }}" style="text-decoration: underline">
                                                                        Вакансия не указана
                                                                    </a>
                                                                @endif
                                                            @else

                                                            @endif
                                                        @endif

                                                    </div>
                                                    <div><span>Текст:</span>{{ $it->text }}</div>
                                                </div>
                                            </div>

                                            <div class="messages__item-date">{{ $it->created_at }}</div>
                                        </div>
                                    @endforeach
                                    <div style="margin-top: 20px">
                                        {{ $messages->onEachSide(0)->appends($_GET)->links('paginate') }}
                                    </div><!-- конец -->
                                @else
                                    <div class="notify">
                                        <svg>
                                            <use xlink:href="{{ asset('images/sprite.svg#i') }}"></use>
                                        </svg>
                                        <span>Сообщений не найдено</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>
@endsection
