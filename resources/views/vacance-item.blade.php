@php
    use App\Classes\StatusUser;
@endphp

@extends('layout.frontend', ['title' => $title])

@section('scripts')
    @include('js.favorite-vacancy-45')
    @include('js.vacancy-response')
@endsection

@section('content')
    <main class="main">
        <div class="container">
            <ul class="breadcrumbs main__breadcrumbs">
                <li><a href="{{ route('index') }}">Главная</a></li>
                <li><a href="{{ route('vacancies') }}">Вакансии</a></li>
                <li><b>{{ $title }}</b></li>
            </ul>
            <div class="main__employer-page">

                @if (isset($Query[0]->employer))
                <h2 class="main__employer-page-title">О компании</h2>
                <div class="main__employer-page-two-item-toper">
                    @if (!empty($Query[0]->employer->logo))
                        <img src="{{ asset(Storage::url($Query[0]->employer->logo)) }}" alt="{{ $Query[0]->employer->name }}">
                    @else
                        <img src="{{ asset('images/default_ship.jpg') }}" alt="{{ $Query[0]->employer->name }}">
                    @endif
                    <span>{{ $Query[0]->employer->name_company }}</span>
                </div>

                <div class="main__employer-page-info">
                    <div class="main__employer-page-item">
                        <b>  Адрес компании</b>
                        <span>
                                {{ $Query[0]->employer->address }}
                        </span>
                    </div>
                    <div class="main__employer-page-item">
                        <b>Сайт</b>
                        <span>
                             {{ $Query[0]->employer->site }}
                        </span>
                    </div>
                    <div class="main__employer-page-item">
                        <b>Почта</b>
                        <span>
                           {{ $Query[0]->employer->email }}
                        </span>
                    </div>
                    <div class="main__employer-page-item">
                        <b>Телефон</b>
                        <span>
                            {{ $Query[0]->employer->telephone }}
                        </span>
                    </div>
                </div>
                @else
                    <div class="main__employer-page-info">
                        <div class="main__employer-page-item">
                            <b>Ничего не найдено</b>
                            <span>
                               Нет данных о компании
                            </span>
                        </div>
                    </div>
                @endif
                <h2 class="main__employer-page-title">{{ $Query[0]->name }}</h2>
                <h3 class="main__employer-page-title_">Описание вакансии</h3>
            </div>

            @foreach ($Query as $Q)
                <div class="main__vacancies-item-page main__employer-page-two-item">
                    <div class="main__employer-page-two-item-text">
                        <div class="main__employer-page-two-item-text-name">Мы предлагаем:</div>
                        <div class="main__employer-page-two-item-text-body">
                            {!! $Q->text !!}
                        </div>
                    </div>
                    <div class="main__employer-page-two-item-tags">
                        @if (!empty($Q->jobs_code[0]->position_ship))
                            <span class="main__employer-page-two-item-tag">#{{ $Q->jobs_code[0]->position_ship }}</span>
                        @else
                            @if (isset($Q->jobs))
                                @foreach ($Q->jobs as $key => $j)
                                    <span class="main__employer-page-two-item-tag">#{{ $j->name }}</span>
                                @endforeach
                            @endif
                        @endif
                    </div>
                    <br>
                    <div class="main__employer-page-two-item-buttons">
                        @guest
                            <button type="button"
                                    data-fancybox
                                    data-src="#question"
                                    data-options='{"touch":false,"autoFocus":false}'
                                    class="button main__employer-page-two-item-button">
                                Откликнуться
                            </button>
                        @else
                            @if (App\Classes\StatusUser::Status() == 1)
                                    <?php
                                    if (\App\Classes\Tools::getWorkerProfilePercent(Auth()->user()->workers[0]) >= 50) {
                                        $buttonId = 'ask_comment';
                                    } else {
                                        $buttonId = 'ask_percent';
                                    }
                                    ?>
                                <button type="button"
                                        data-fancybox
                                        data-src="#{{$buttonId}}"
                                        data-vacancy="{{ $Q->id }}"
                                        data-uid="{{ $uid }}"
                                        data-tuid="{{ $Q->employer->user_id }}"
                                        data-options='{"touch":false,"autoFocus":false}'
                                        class="button main__employer-page-two-item-button {{ $buttonId }}">
                                    Откликнуться
                                </button>
                                <div class="main__employer-page-two-item-bottom">
                                    <div class="main__employer-page-two-item-bottom-date">{{ date('d.m.Y', strtotime($Q->updated_at)) }}</div>
                                    <button type="button"  id="like{{ $Q->id }}" data-val="{{ $Q->id }}" class="like main__employer-page-two-item-bottom-like js_vac_favorite js-toggle {{ \App\Classes\LikesClass::get_status_vacancy($Q)  }}">
                                        <svg>
                                            <use xlink:href="{{ asset('images/sprite.svg#heart') }}"></use>
                                        </svg>
                                    </button>
                                </div>
                            @endif
                        @endguest
                    </div>

                </div>
            @endforeach

            <a href="{{ redirect()->back()->getTargetUrl() }}" class="back">
                <svg>
                    <use xlink:href="{{ asset('images/sprite.svg#back') }}"></use>
                </svg>
                <span>Вернуться к списку вакансий</span>
            </a>
        </div>
    </main>
    </div>
@endsection
