@extends('layout.frontend', ['title' => 'Карточка соискателя - РекаМоре'])

@section('scripts')
    <script>
        $(function(){
            $('[name="footer-like-button"]').click(function(){
                $('[name="header-like-button"]').click();
                $(this).toggleClass('active');
            });
            $('[name="header-like-button"]').click(function(){
                $('[name="footer-like-button"]').toggleClass('active');
            });
        });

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

    <script>
        $(document).on('click', '.js_it_button', function() {
            var this_ = $(this);
            var code_user_id = this_.attr('data-uid');
            var code_to_user_id = this_.attr('data-tuid');
            var code_vacancy = this_.attr('data-vacancy');
            var user_id = $('#_user_id');
            var to_user_id = $('#_to_user_id');
            var vacancy = $('#_vacancy');

            console.log('code_to_user_id='+code_to_user_id);
            console.log('code_user_id='+code_user_id);
            console.log('code_vacancy='+code_vacancy);
            console.log('Клик на кнопке...');

            user_id.val(code_user_id);
            to_user_id.val(code_to_user_id);
            vacancy.val(code_vacancy);
        });
    </script>
    @include('js.favorite-worker')
@endsection

@section('content')
@php
    $worker = $Query[0];
@endphp
    <section class="thing">
        <div class="container">
            <ul class="breadcrumbs thing__breadcrumbs">
                <li><a href="{{ route('index') }}">Главная</a></li>
                <li><a href="{{ route('bd_resume') }}">База резюме</a></li>
                <li><b>@if (isset($Query[0]->users)) {{ $Query[0]->users->surname." ".$Query[0]->users->name_man." ".$Query[0]->users->surname2 }} @else Неизвестно @endif</b></li>
            </ul>
            <div class="thing__profile">
                <img src="@if (isset($Query[0]->photo)) {{ asset(Storage::url($Query[0]->photo)) }} @else {{ asset('images/default_man.jpg') }} @endif" alt="" class="main__resume-base-body-item-photo">
                <div class="thing__profile-body">
                    <h1 class="thing__title">@if (isset($Query[0]->users)) {{ $Query[0]->users->surname." ".$Query[0]->users->name_man." ".$Query[0]->users->surname2 }} @else Неизвестно @endif</h1>
                    <p class="thing__text">Сложно сказать, почему ключевые особенности структуры проекта рассмотрены
                        исключительно в разрезе маркетинговых и финансовых предпосылок.</p>
                    <div class="main__resume-profile-about-buttons thing__bottom">
                        <button type="button" class="like js-toggle js_box_favorit {{ \App\Classes\LikesClass::get_status_worker($Query[0]) }}" data-val="{{ $Query[0]->id }}" id="elem{{ $Query[0]->id }}"
                                name="header-like-button"
                        >
                            <svg class="mr-10">
                                <use xlink:href="{{ asset('images/sprite.svg#heart') }}"></use>
                            </svg>
                            <span class="to-favorites">В избранное</span>
                            <span class="in-favorites">В избранном</span>
                        </button>
                        <div class="button button_light mr-10 main__resume-profile-about-button js_it_button" data-fancybox data-src="#send2" data-vacancy="0" data-uid="{{ $idiot }}" data-tuid="{{ $Query[0]->users->id }}"  data-options='{"touch":false,"autoFocus":false}'>
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#chat') }}"></use>
                            </svg>
                            Написать
                        </div>
                        <a class="button" href="{{ route('resume_download', ['worker' => $Query[0]->id]) }}" target="_blank">
                            Скачать резюме
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#download') }}"></use>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <main class="main">
        <div class="container">
            <div class="main__resume-profile">
                <div class="main__content">
                    <div class="main__spoiler">
                        <button type="button" class="main__spoiler-toper js-toggle active">
                            Основная информация</button>

                        <div class="main__spoiler-body">
                            <table class="main__table">
                                <tbody>
                                <tr>
                                    <td><b>Статус:</b></td>
                                    <td>{{ $status_work[$worker->status_work] }}</td>
                                </tr>
                                <tr>
                                    <td><b>ФИО:</b></td>
                                    <td>{{ $worker->users->surname." ".$worker->users->name_man." ".$worker->users->surname2 }}</td>
                                </tr>
                                <tr>
                                    <td><b>Возраст:</b></td>
                                    <td>{{ $worker->old_year ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Желаемые вакансии:</b></td>
                                    <td>
                                        @if ($Query[0]->job_titles->count())
                                            @foreach ($Query[0]->job_titles as $it)
                                                @if ($it->is_remove == 0)
                                                    {{ $it->name }} /
                                                @endif
                                            @endforeach
                                        @else
                                        -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>Пожелания по З/П:</b></td>
                                    <td>{{ $worker->salary_expectations ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Опыт работы:</b></td>
                                    <td>{{ $worker->experience ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Уровень английского:</b></td>
                                    <td>{{ $worker->english_level ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Дата готовности к посадке:</b></td>
                                    <td>{{ $worker->ready_boart_date ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Предпочтение по типу судна:</b></td>
                                    <td>{{ $worker->boart_type_preference ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Наличие визы:</b></td>
                                    <td>{{ $worker->visa_available ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Наличие танкерных документов:</b></td>
                                    <td>{{ $worker->tanker_documents_available ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Наличие подтверждения для работы на ВВП:</b></td>
                                    <td>{{ $worker->confirmation_work_for_vvp ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Наличие военного билета / приписного свидетельства:</b></td>
                                    <td>{{ $worker->military_id_available ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Город проживания:</b></td>
                                    <td>{{ $worker->city ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Телефон:</b></td>
                                    <td>{{ $worker->telephone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>E-mail:</b></td>
                                    <td>{{ $worker->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Контакты родственников:</b></td>
                                    <td>{{ $worker->telephone2 ?? '-' }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="main__spoiler">
                        <button type="button" class="main__spoiler-toper js-toggle active">Сертификаты / документы</button>
                        <div class="main__spoiler-body">

                            @if (isset($Query[0]->sertificate))
                                @if ($Query[0]->sertificate->count())
                                    <table class="main__table">
                                        <tbody>
                                            <tr>
                                                <td><b>Название сертификата:</b></td>
                                                <td><b>Действителен до:</b></td>
                                            </tr>
                                            @foreach($Query[0]->sertificate as $it)
                                                <tr>
                                                    <td>{{ $it->name }}</td>
                                                    <td>{{ date('d.m.Y', strtotime($it->end_begin)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                               @endif
                            @endif
                        </div>
                    </div>

                    <div class="main__spoiler">
                        <button type="button" class="main__spoiler-toper js-toggle active">Дополнительные документы</button>
                        <div class="main__spoiler-body">
                            @if ($infoblocks->count())
                            <table class="main__table">
                                <tbody>
                                @foreach ($infoblocks as $info)
                                @php $finder = false; @endphp
                                @if (isset($Query[0]->infobloks))
                                @if ($Query[0]->infobloks->count())

                                @foreach($Query[0]->infobloks as $it)
                                @if ($info->id == $it->id)
                                <tr>
                                    <td><b>{{ $it->name }}</b></td>
                                    <td>
                                        @if ($it->model_dop_info[0]->status == 0) Не указано
                                        @elseif($it->model_dop_info[0]->status==1) В наличии
                                        @else Отсутствует
                                        @endif
                                    </td>
                                </tr>
                                @php $finder = true; @endphp
                                @endif
                                @endforeach
                                @endif
                                @endif
                                @if (!$finder)
                                <tr>
                                    <td><b>{{ $info->name }}</b></td>
                                    <td>
                                        Не указано
                                    </td>
                                </tr>
                                @endif
                                @endforeach
                                </tbody>
                            </table>
                            @endif
                        </div>
                    </div>

                    <div class="main__spoiler">
                        <button type="button" class="main__spoiler-toper js-toggle active">Опыт работы</button>
                        <div class="main__spoiler-body">

                            @if (isset($Query[0]->place_worker))
                                @if ($Query[0]->place_worker->count())
                                    <table class="main__table">
                                        <tbody>
                                            <tr>
                                                <td><b>Должность:</b></td>
                                                <td><b>Название т/х:</b></td>
                                                <td><b>Тип судна:</b></td>
                                                <td><b>Марка ГД:</b></td>
                                                <td><b>Мощность ГД (кВТ):</b></td>
                                                <td><b>Водоизмещение (DWT):</b></td>
                                                <td><b>Название компании:</b></td>
                                                <td><b>Начало контракта:</b></td>
                                                <td><b>Окончание контракта:</b></td>
                                            </tr>
                                            @foreach($Query[0]->place_worker as $it)
                                                <tr>
                                                    <td>{{ $it->job_title }}</td>
                                                    <td>{{ $it->teplohod }}</td>
                                                    <td>{{ $it->GWT }}</td>
                                                    <td>{{ $it->Marka_GD }}</td>
                                                    <td>{{ $it->KBT }}</td>
                                                    <td>{{ $it->GRT }}</td>
                                                    <td>{{ $it->name_company }}</td>
                                                    <td>{{ date('d.m.Y', strtotime($it->begin_work)) }}</td>
                                                    <td>{{ date('d.m.Y', strtotime($it->end_work)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="main__spoiler">
                        <button type="button" class="main__spoiler-toper js-toggle active">Данные о прошлых компаниях</button>
                        <div class="main__spoiler-body">
                            @if ((isset($worker->prev_company)) && ($worker->prev_company->count()))
                                <table class="main__table">
                                    <tbody>
                                        <tr>
                                            <td><b>Название компании:</b></td>
                                            <td><b>ФИО сотрудника:</b></td>
                                            <td><b>Должность сотрудника:</b></td>
                                            <td><b>Телефон сотрудника:</b></td>
                                        </tr>
                                        @foreach ($worker->prev_company as $prev_company)
                                            <tr>
                                                <td>{{ $prev_company->name_company }}</td>
                                                <td>{{ $prev_company->direct }}</td>
                                                <td>{{ $prev_company->telephone }}</td>
                                                <td>{{ $prev_company->telephone2 }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="main__resume-profile-about">
                    <h2 class="main__resume-profile-about-title">О себе</h2>
                    <p class="main__resume-profile-about-text">{{ $Query[0]->text }}</p>
                    @if (App\Classes\StatusUser::Status()==0)
                        @if ((!Auth()->user()->is_worker) && (Auth()->user()->is_message))
                            <div class="main__resume-profile-about-buttons flex width100">
                                <button type="button" class="like js-toggle active mr-10 js_box_favorit {{ \App\Classes\LikesClass::get_status_worker($Query[0]) }}"
                                    name="footer-like-button"
                                >
                                    <svg class="mr-10">
                                        <use xlink:href="{{ asset('images/sprite.svg#heart') }}"></use>
                                    </svg>
                                    <span class="to-favorites">В избранное</span>
                                    <span class="in-favorites">В избранном</span>
                                </button>
                                <div class="button button_light mr-10 main__resume-profile-about-button js_it_button" data-fancybox data-src="#send2" data-vacancy="0" data-uid="{{ $idiot }}" data-tuid="{{ $Query[0]->users->id }}"  data-options='{"touch":false,"autoFocus":false}'>
                                    <svg>
                                        <use xlink:href="{{ asset('images/sprite.svg#chat') }}"></use>
                                    </svg>
                                    Написать
                                </div>
                                <a class="button mr-10" href="{{ route('resume_download', ['worker' => $Query[0]->id]) }}">
                                    <svg>
                                        <use xlink:href="{{ asset('images/sprite.svg#download') }}"></use>
                                    </svg>
                                    Скачать резюме
                                </a>
                            </div>
                        @endif
                    @endif
                </div>

                <div class="main__resume-profile-info">
                    <h2 class="main__resume-profile-info-title">Количество просмотров страницы: ({{ $stat[0]->lookin }})</h2>
                </div>

                <div class="main__resume-profile-info">
                    <h2 class="main__resume-profile-info-title">Отзывы о работнике ({{ $Query[0]->response->count() }})</h2>
                    <div class="main__resume-profile-info-body">
                        @if ((isset($Query[0]->response)) && ($Query[0]->response->count()))
                                <div class="main__resume-profile-info-body-item">
                                    <ul class="main__resume-profile-info-body-inner">
                                        @php $i = 1; @endphp
                                        @foreach($Query[0]->response as $it)
                                        <li>
                                            <span><h3>Комментарий №{{$i}}</h3></span>
                                            <span><b>Оценка человека: {{ $it->stars }}</b></span>
                                            <span><b>Сообщение: </b>{{ $it->message }}</span>
                                        </li>
                                        @php $i++; @endphp
                                        @endforeach
                                    </ul>
                                </div>
                        @else
                            <div class="main__resume-profile-info-body-item">
                                <h3 class="main__resume-profile-info-body-subtitle">Нету комментариев</h3>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="main__resume-profile-review">
                    <form action="{{ route('stars_answer') }}" method="POST">
                    @csrf
                    <h2 class="main__resume-profile-review-title">Оставить отзыв о работнике</h2>
                    <div class="rate">
                        <div class="rate__label">Ваша оценка:</div>
                        <div class="rate__stars">
                            <select name="stars" id="stars" class="star-rating js-stars">
                                <option value="5">5</option>
                                <option value="4">4</option>
                                <option value="3">3</option>
                                <option value="2">2</option>
                                <option value="1" selected>1</option>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="worker_id" id="worker_id" value="{{ $Query[0]->id }}"/>
                    <div class="main__resume-profile-review-body">
                        <h3>Ваш отзыв</h3>
                        <textarea class="textarea" name="message" id="message" placeholder="Текст отзыва&hellip;" required></textarea>
                        <button type="submit" class="button">Оставить отзыв</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    </div>
@endsection
