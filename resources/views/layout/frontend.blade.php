<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#377D87">
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery.cookie.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .err_red {
            border: red 2px solid;
        }
    </style>
</head>

<body id="body">
<a href="#body" class="to-top js-scroll-to">
    <svg>
        <use xlink:href="{{ asset('images/sprite.svg#arrow-top') }}"></use>
    </svg>
</a>

<div> <!-- BEGIN TOP WRAPPER -->
    <header class="header">
        <div class="container">
            <div class="header__body">
                <div class="header__left">
                    <a href="{{ route('index') }}" class="header__logo">
                        <svg>
                            <use xlink:href="{{ asset('images/sprite.svg#logo') }}"></use>
                        </svg>
                    </a>
                    <nav class="header__menu">
                        <a href="{{ route('vacancies') }}" class="header__menu-item">Вакансии</a>
                        <a href="{{ route('shipping_companies') }}" class="header__menu-item">Судоходные компании</a>
                        <a href="{{ route('education') }}" class="header__menu-item">Образование</a>
                    </nav>
                </div>
                <div class="header__right">
                    @guest

                    @else
                    <button class="header__notifs header__notifs_actived">
                        <svg>
                            <use xlink:href="{{ asset('images/sprite.svg#ring') }}"></use>
                        </svg>
                        <span>Уведомления</span>
                    </button>
                    <a href="@if ($UserId->is_worker) {{ route('worker.cabinet') }} @else {{ route('employer.cabinet') }} @endif" class="header__notifs">
                        Кабинет
                    </a>
                    @endguest
                    <div class="header__right-line"></div>
                    <button class="header__burger">
                        <svg>
                            <use xlink:href="{{ asset('images/sprite.svg#burger') }}"></use>
                        </svg>
                    </button>
                    @guest
                        <a class="button header__sign" data-fancybox data-src="#sign" data-options='{"touch":false,"autoFocus":false}'>Войти</a>
                    @else
                        <a class="button header__sign" href="{{ route('logout') }}">Выйти</a>
                    @endguest
                </div>
            </div>
        </div>
    </header>
    @yield('content')
</div> <!-- END TOP WRAPPER -->

<div> <!-- BEGIN BOTTOM WRAPPER -->
    <footer class="footer">
        <div class="container">
            <div class="footer__mobile">

                <button class="footer__mobile-toper js-toggle active">
                    <a href="{{ route('index') }}">
                        <svg>
                            <use xlink:href="{{ asset('images/sprite.svg#logo') }}"></use>
                        </svg>
                    </a>
                    <span>
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#arrow-top') }}"></use>
                            </svg>
                        </span>
                </button>
                <div class="footer__mobile-menu">
                    <div class="footer__mobile-menu-item">
                        <button class="js-toggle">
                            <b>Соискателям</b>
                            <span><svg>
                                        <use xlink:href="{{ asset('images/sprite.svg#arrow-top') }}"></use>
                                    </svg></span>
                        </button>
                        <div>
                            <a href="{{ route('vacancies') }}">Вакансии</a>
                            <a href="{{ route('page', ['pages' => "Usloviya-razmescheniya"]) }}">Условия размещения</a>
                            <a href="{{ route('education') }}">Образование</a>
                            <a href="{{ route('news') }}">Новости</a>
                            <a href="{{ route('contacts') }}">Контакты</a>
                            <a href="{{ route('page', ['pages' => "Publichnaya-oferta-soiskatelyam"]) }}">Публичная оферта</a>
                        </div>
                    </div>
                    <div class="footer__mobile-menu-item">
                        <button class="js-toggle">
                            <b>Работодателям</b>
                            <span><svg>
                                        <use xlink:href="{{asset('images/sprite.svg#arrow-top') }}"></use>
                                    </svg></span>
                        </button>
                        <div>
                            <a href="{{ route('register') }}">Регистрация</a>
                            <a href="{{ route('bd_resume') }}">База резюме</a>
                            <a href="{{ route('page', ['pages' => "Stoimost-razmescheniya"]) }}">Стоимость размещения</a>
                            <a href="{{ route('page', ['pages' => "Instrukcii"]) }}">Инструкции</a>
                            <a href="{{ route('page', ['pages' => "Effektivnost-obyavleniya"]) }}">Эффективность объявления</a>
                            <a href="{{ route('page', ['pages' => "Publichnaya-oferta-rabotodatelyam"]) }}">Публичная оферта</a>
                        </div>
                    </div>
                </div>
                <div class="footer__mobile-contacts">
                    <b>Контакты</b>
                    <a href="tel:{{ $companies[0]->telephone }}">{{ $companies[0]->telephone }}</a>
                    <a href="mailto:{{ $companies[0]->email }}">{{ $companies[0]->email }}</a>
                </div>
                <div class="footer__mobile-bottom">
                    <div class="socials">
                        <a href="{{ $companies[0]->vkontact }}" target="_blank">
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#vk') }}"></use>
                            </svg>
                        </a>
                        <a href="{{ $companies[0]->telegram }}" target="_blank">
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#tg') }}"></use>
                            </svg>
                        </a>
                    </div>
                    <nav class="footer__mobile-links">
                        <a href="{{ route('page', ['pages' => "Politika-konfidencialnosti"]) }}">Политика конфиденциальности</a>
                        <span></span>
                        <a href="{{ route('page', ['pages' => "Polzovatelskoe-soglashenie"]) }}">Пользовательское соглашение</a>
                    </nav>
                    &copy; 2023 &mdash; RekaMore.su
                    <a href="{{ route('index') }}" class="nls" target="_blank">
                        <svg>
                            <use xlink:href="{{ asset('images/sprite.svg#nls') }}"></use>
                        </svg>
                        <span>
                                Дизайн и разработка:
                                <b>NoLogoStudio.ru</b>
                            </span>
                    </a>
                </div>
            </div>
            <div class="footer__main">
                <div class="footer__main-body">

                    <a href="" class="footer__main-logo">
                        <svg>
                            <use xlink:href="{{ asset('images/sprite.svg#logo') }}"></use>
                        </svg>
                    </a>
                    <div class="footer__main-col">
                        <div class="footer__main-title">Соискателям</div>
                        <nav>
                            <a href="{{ route('vacancies') }}">Вакансии</a>
                            <a href="{{ route('page', ['pages' => "Usloviya-razmescheniya"]) }}">Условия размещения</a>
                            <a href="{{ route('education') }}">Образование</a>
                            <a href="{{ route('news') }}">Новости</a>
                            <a href="{{ route('contacts') }}">Контакты</a>
                            <a href="{{ route('page', ['pages' => "Publichnaya-oferta-soiskatelyam"]) }}">Публичная оферта</a>
                        </nav>
                    </div>
                    <div class="footer__main-col">
                        <div class="footer__main-title">Работодателям</div>
                        <nav>
                            <a href="{{ route('register') }}">Регистрация</a>
                            <a href="{{ route('bd_resume') }}">База резюме</a>
                            <a href="{{ route('page', ['pages' => "Stoimost-razmescheniya"]) }}">Стоимость размещения</a>
                            <a href="{{ route('page', ['pages' => "Instrukcii"]) }}">Инструкции</a>
                            <a href="{{ route('page', ['pages' => "Effektivnost-obyavleniya"]) }}">Эффективность объявления</a>
                            <a href="{{ route('page', ['pages' => "Publichnaya-oferta-rabotodatelyam"]) }}">Публичная оферта</a>
                        </nav>
                    </div>

                    <div class="footer__main-col">
                        <div class="footer__main-title">Контакты</div>
                        <div class="footer__main-contacts">
                            <a href="tel:{{ $companies[0]->telephone }}">{{ $companies[0]->telephone }}</a>
                            <a href="mailto:{{ $companies[0]->email }}">{{ $companies[0]->email }}</a>
                        </div>
                        <div class="socials">
                            <a href="{{ $companies[0]->vkontact }}" target="_blank">
                                <svg>
                                    <use xlink:href="{{ asset('images/sprite.svg#vk') }}"></use>
                                </svg>
                            </a>
                            <a href="{{ $companies[0]->telegram }}" target="_blank">
                                <svg>
                                    <use xlink:href="{{ asset('images/sprite.svg#tg') }}"></use>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <pre>{{ print_r($_COOKIE) }}</pre>
                <div class="footer__main-copy">
                    <div>&copy; 2023 &mdash; RekaMore.su</div>
                    <nav>
                        <a href="{{ route('page', ['pages' => "Politika-konfidencialnosti"]) }}">Политика конфиденциальности</a>
                        <span></span>
                        <a href="{{ route('page', ['pages' => "Polzovatelskoe-soglashenie"]) }}">Пользовательское соглашение</a>
                    </nav>
                    <a href="{{ route('index') }}" class="nls" target="_blank">
                        <svg>
                            <use xlink:href="{{ asset('images/sprite.svg#nls') }}"></use>
                        </svg>
                        <span>
                                Дизайн и разработка:
                                <b>NoLogoStudio.ru</b>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</div> <!-- END BOTTOM WRAPPER -->

<div hidden> <!-- BEGIN MODALS WRAPPER -->
    <!-- Отправить сообщение соискателю -->
    @include('modals.send_worker')

    <!-- Сообщение-предупреждение о том, что сообщения только можно отправить авторизованным пользователям -->
    @include('modals.send_message_noaut')

    <!-- Форма авторизации -->
    @include('modals.send_login')

    <!-- Сбросить пароль -->
    @include('modals.reset_password')

    <!-- Регистрация -->
    @include('modals.register')

    <!-- Благодарность по отправке сообщения работодателю -->
    @include('modals.thank_you_send_employer')

    <!-- Благодарность по отправке сообщения менеджеру -->
    @include('modals.thank_you_send_manager')


    <div id="thanks-3" class="modal modal_bg">
        <div class="modal__body">
            <div class="modal__title">Спасибо!</div>
            <div class="modal__text">Вы успешно зарегистрировались</div>
            <div class="modal__text left"><span>Ваш аккаунт требует подтверждение администратора сайта. Администратор сайта должен изменить статус работодателя, чтобы вы смогли авторизоваться в системе.</span></div>
            <div class="modal__text left"><span>После подтверждения администратором, вам прейдет сообщение на электронную почту, о подтверждении регистрации.</span></div>
            <a href="#" class="button button_light modal__button">Войти</a>
        </div>
    </div>

    <div id="thanks-4" class="modal modal_bg">
        <div class="modal__body">
            <div class="modal__title">Спасибо!</div>
            <div class="modal__text">Ваше сообщение успешно отправлено администратору сайта на подтверждение.</div>
            <a href="#" class="button button_light modal__button">На главную</a>
        </div>
    </div>
    <div id="delete" class="modal modal_bg">
        <div class="modal__body">
            <div class="modal__title">Удалить профиль?</div>
            <div class="modal__text">Вы действительно хотите удалить свой профиль?</div>
            <div class="modal__buttons">
                <button href="button" class="button">Да</button>
                <button href="button" class="button button_light">Нет</button>
            </div>
        </div>
    </div>
    <div id="is-deleted" class="modal modal_bg">
        <div class="modal__body">
            <div class="modal__title">Профиль удален</div>
            <div class="modal__text">Вы успешно удалили свой профиль.</div>
            <a href="#" class="button button_light modal__button">На главную</a>
        </div>
    </div>
</div> <!-- END MODALS WRAPPER -->


<script src="{{ asset('js/jquery.maskedinput.js') }}"></script>
<script src="{{ asset('js/jquery.fancybox.js') }}"></script>
<script src="{{ asset('js/jquery.select2.js') }}"></script>
<script src="{{ asset('js/swiper.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>
<script>
    var getUrlParameter = function getUrlParameter(sParam) {
        var sPageURL = decodeURIComponent(window.location.search.substring(1)),
            sURLVariables = sPageURL.split('&'),
            sParameterName,
            i;
        for (i = 0; i < sURLVariables.length; i++) {
            sParameterName = sURLVariables[i].split('=');
            if (sParameterName[0] === sParam) {
                return sParameterName[1] === undefined ? true : sParameterName[1];
            }
        }
    };
</script>
@yield('scripts')
</body>
</html>
