<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <title>title</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#377D87">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body id="body">
<a href="#body" class="to-top js-scroll-to">
    <svg>
        <use xlink:href="images/sprite.svg#arrow-top"></use>
    </svg>
</a>

<div> <!-- BEGIN TOP WRAPPER -->
    <section class="mob-menu">
        <div class="container">
            <div class="footer__mobile-menu">
                <div class="footer__mobile-menu-item">
                    <button class="js-toggle">
                        <b>Соискателям</b>
                        <span><svg>
                                    <use xlink:href="images/sprite.svg#arrow-top"></use>
                                </svg></span>
                    </button>
                    <div>
                        <a href="#">Вакансии</a>
                        <a href="#">Условия размещения</a>
                        <a href="#">Образование</a>
                        <a href="#">Новости</a>
                        <a href="#">Контакты</a>
                        <a href="#">Публичная оферта</a>
                    </div>
                </div>
                <div class="footer__mobile-menu-item">
                    <button class="js-toggle">
                        <b>Работодателям</b>
                        <span><svg>
                                    <use xlink:href="images/sprite.svg#arrow-top"></use>
                                </svg></span>
                    </button>
                    <div>
                        <a href="#">Регистрация</a>
                        <a href="#">База резюме</a>
                        <a href="#">Стоимость размещения</a>
                        <a href="#">Инструкции</a>
                        <a href="#">Эффективность объявления</a>
                        <a href="#">Публичная оферта</a>
                    </div>
                </div>
            </div>
            <div class="footer__mobile-contacts">
                <a href="#">Контакты</a>
            </div>
            <div class="mob-menu__bottom">
                <a href="#" class="button">Войти</a>
                <a href="#" class="mob-menu__bottom-link">+7(963)-87-43-197</a>
                <a href="#" class="mob-menu__bottom-link">info@rekamore.su</a>
                <div class="socials">
                    <a href="#" target="_blank">
                        <svg>
                            <use xlink:href="images/sprite.svg#vk"></use>
                        </svg>
                    </a>
                    <a href="#" target="_blank">
                        <svg>
                            <use xlink:href="images/sprite.svg#tg"></use>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <header class="header">
        <div class="container">
            <div class="header__body">
                <div class="header__left">
                    <a href="#" class="header__logo">
                        <svg>
                            <use xlink:href="images/sprite.svg#logo"></use>
                        </svg>
                    </a>
                    <nav class="header__menu">
                        <a href="#" class="header__menu-item">Вакансии</a>
                        <a href="#" class="header__menu-item">Судоходные компании</a>
                        <a href="#" class="header__menu-item">Образование</a>
                    </nav>
                </div>
                <div class="header__right">
                    <button class="header__notifs header__notifs_actived">
                        <svg>
                            <use xlink:href="images/sprite.svg#ring"></use>
                        </svg>
                        <span>Уведомления</span>
                    </button>
                    <div class="header__right-line"></div>
                    <button class="header__burger js-menu-toggle">
                        <svg>
                            <use xlink:href="images/sprite.svg#burger"></use>
                        </svg>
                        <svg>
                            <use xlink:href="images/sprite.svg#cross"></use>
                        </svg>
                    </button>
                    <button class="button header__sign">Войти</button>
                </div>
            </div>
        </div>
    </header>
    <section class="cabinet">
        <div class="container">
            <ul class="breadcrumbs cabinet__breadcrumbs">
                <li><a href="#">Главная</a></li>
                <li><b>Личный кабинет</b></li>
            </ul>
            <div class="cabinet__wrapper">
                <div class="cabinet__side">
                    <div class="cabinet__side-toper">
                        <div class="cabinet__side-toper-pic">
                            <svg>
                                <use xlink:href="images/sprite.svg#pic"></use>
                            </svg>
                            <img src="images/18.jpg" alt="">
                        </div>
                        <b>Судоходное агентство<br>“Транс-Флот”</b>
                    </div>
                    <div class="cabinet__side-item">
                        <div class="cabinet__menu">
                            <button type="button" class="cabinet__menu-toper js-toggle">
                                    <span class="cabinet__menu-toper-text">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-4"></use>
                                            </svg>
                                        </i>
                                        <span>Отклики на вакансию</span>
                                    </span>
                                <i class="cabinet__menu-toper-arrow">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#arrow"></use>
                                    </svg>
                                </i>
                            </button>
                            <div class="cabinet__menu-body">
                                <div class="cabinet__menu-items">
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-1"></use>
                                            </svg>
                                        </i>
                                        <span>Профиль</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-2"></use>
                                            </svg>
                                        </i>
                                        <span>Разместить вакансию</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-3"></use>
                                            </svg>
                                        </i>
                                        <span>Мои вакансии</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item active">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-4"></use>
                                            </svg>
                                        </i>
                                        <span>Отклики на вакансию</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-5"></use>
                                            </svg>
                                        </i>
                                        <span>Сообщения</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-6"></use>
                                            </svg>
                                        </i>
                                        <span>Избранные кандидаты</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-7"></use>
                                            </svg>
                                        </i>
                                        <span>База данных</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-8"></use>
                                            </svg>
                                        </i>
                                        <span>База резюме</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-9"></use>
                                            </svg>
                                        </i>
                                        <span>Рассылка сообщений</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-10"></use>
                                            </svg>
                                        </i>
                                        <span>FAQ</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item">
                                        <i>
                                            <svg>
                                                <use xlink:href="images/sprite.svg#cabinet-11"></use>
                                            </svg>
                                        </i>
                                        <span>Настройки уведомлений</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item green">
                                        <i></i>
                                        <span>Сменить пароль</span>
                                    </a>
                                    <a href="#" class="cabinet__menu-item red">
                                        <i></i>
                                        <span>Удалить профиль</span>
                                    </a>
                                </div>
                                <div class="cabinet__menu-bottom">
                                    <a href="#" class="button cabinet__menu-leave">
                                        <svg>
                                            <use xlink:href="images/sprite.svg#leave"></use>
                                        </svg>
                                        Выход
                                    </a>
                                    <span class="cabinet__menu-copy">
                                            &copy; 2020 &ndash; Rekamore.su
                                        </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cabinet__body">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">Отклики на вакансию</h2>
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
                                <div class="select">
                                    <select class="js-select2">
                                        <option>Фильтр по вакансиям</option>
                                        <option>Вариант 1</option>
                                        <option>Вариант 2</option>
                                        <option>Вариант 3</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="responses">
                            <button type="button" class="messages__button js-toggle js-parent-toggle button button_light button_more">
                                <span>Показать ещё</span>
                                <span>Скрыть</span>
                            </button>
                            <div class="responses__body">
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle active">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle active">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle active">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle active">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle active">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle active">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="responses__item">
                                    <div class="responses__item-date">07.09.23 - 15:39</div>
                                    <div class="responses__item-wrapper">
                                        <div class="responses__item-inner">
                                            <div class="responses__item-row">
                                                <span>Название вакансии</span>
                                                Старший матрос
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Имя кандидата</span>
                                                Назаров Платон Фёдорович
                                            </div>
                                            <div class="responses__item-row">
                                                <span>Статус</span>
                                                Новое
                                            </div>
                                        </div>
                                        <div class="responses__item-buttons">
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#v"></use>
                                                </svg>
                                                Принят
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#cross"></use>
                                                </svg>
                                                Отклонить
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#time"></use>
                                                </svg>
                                                Удержать
                                            </button>
                                            <button type="button" class="button button_light js-toggle">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                                Удалить
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div> <!-- END TOP WRAPPER -->

<div> <!-- BEGIN BOTTOM WRAPPER -->
    <footer class="footer">
        <div class="container">
            <div class="footer__mobile">
                <button class="footer__mobile-toper js-toggle active">
                    <b>
                        <svg>
                            <use xlink:href="images/sprite.svg#logo"></use>
                        </svg>
                    </b>
                    <span>
                            <svg>
                                <use xlink:href="images/sprite.svg#arrow-top"></use>
                            </svg>
                        </span>
                </button>
                <div class="footer__mobile-menu">
                    <div class="footer__mobile-menu-item">
                        <button class="js-toggle">
                            <b>Соискателям</b>
                            <span><svg>
                                        <use xlink:href="images/sprite.svg#arrow-top"></use>
                                    </svg></span>
                        </button>
                        <div>
                            <a href="#">Вакансии</a>
                            <a href="#">Условия размещения</a>
                            <a href="#">Образование</a>
                            <a href="#">Новости</a>
                            <a href="#">Контакты</a>
                            <a href="#">Публичная оферта</a>
                        </div>
                    </div>
                    <div class="footer__mobile-menu-item">
                        <button class="js-toggle">
                            <b>Работодателям</b>
                            <span><svg>
                                        <use xlink:href="images/sprite.svg#arrow-top"></use>
                                    </svg></span>
                        </button>
                        <div>
                            <a href="#">Регистрация</a>
                            <a href="#">База резюме</a>
                            <a href="#">Стоимость размещения</a>
                            <a href="#">Инструкции</a>
                            <a href="#">Эффективность объявления</a>
                            <a href="#">Публичная оферта</a>
                        </div>
                    </div>
                </div>
                <div class="footer__mobile-contacts">
                    <b>Контакты</b>
                    <a href="#">+7(963)-87-43-197</a>
                    <a href="#">info@rekamore.su</a>
                </div>
                <div class="footer__mobile-bottom">
                    <div class="socials">
                        <a href="#" target="_blank">
                            <svg>
                                <use xlink:href="images/sprite.svg#vk"></use>
                            </svg>
                        </a>
                        <a href="#" target="_blank">
                            <svg>
                                <use xlink:href="images/sprite.svg#tg"></use>
                            </svg>
                        </a>
                    </div>
                    <nav class="footer__mobile-links">
                        <a href="#">Политика конфиденциальности</a>
                        <span></span>
                        <a href="#">Пользовательское соглашение</a>
                    </nav>
                    &copy; 2023 &mdash; RekaMore.su
                    <a href="#" class="nls" target="_blank">
                        <svg>
                            <use xlink:href="images/sprite.svg#nls"></use>
                        </svg>
                        <span>
                                Разработка сайта:
                                <b>NoLogoStudio.ru</b>
                            </span>
                    </a>
                </div>
            </div>
            <div class="footer__main">
                <div class="footer__main-body">
                    <a href="" class="footer__main-logo">
                        <svg>
                            <use xlink:href="images/sprite.svg#logo"></use>
                        </svg>
                    </a>
                    <div class="footer__main-col">
                        <div class="footer__main-title">Соискателям</div>
                        <nav>
                            <a href="#">Вакансии</a>
                            <a href="#">Условия размещения</a>
                            <a href="#">Образование</a>
                            <a href="#">Новости</a>
                            <a href="#">Контакты</a>
                            <a href="#">Публичная оферта</a>
                        </nav>
                    </div>
                    <div class="footer__main-col">
                        <div class="footer__main-title">Работодателям</div>
                        <nav>
                            <a href="#">Регистрация</a>
                            <a href="#">База резюме</a>
                            <a href="#">Стоимость размещения</a>
                            <a href="#">Инструкции</a>
                            <a href="#">Эффективность объявления</a>
                            <a href="#">Публичная оферта</a>
                        </nav>
                    </div>
                    <div class="footer__main-col">
                        <div class="footer__main-title">Контакты</div>
                        <div class="footer__main-contacts">
                            <a href="#">+7(963)-87-43-197</a>
                            <a href="#">info@rekamore.su</a>
                        </div>
                        <div class="socials">
                            <a href="#" target="_blank">
                                <svg>
                                    <use xlink:href="images/sprite.svg#vk"></use>
                                </svg>
                            </a>
                            <a href="#" target="_blank">
                                <svg>
                                    <use xlink:href="images/sprite.svg#tg"></use>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="footer__main-copy">
                    <div>&copy; 2023 &mdash; RekaMore.su</div>
                    <nav>
                        <a href="#">Политика конфиденциальности</a>
                        <span></span>
                        <a href="#">Пользовательское соглашение</a>
                    </nav>
                    <a href="#" class="nls" target="_blank">
                        <svg>
                            <use xlink:href="images/sprite.svg#nls"></use>
                        </svg>
                        <span>
                                Разработка сайта:
                                <b>NoLogoStudio.ru</b>
                            </span>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</div> <!-- END BOTTOM WRAPPER -->

<script src="{{ asset('js/jquery.js') }}"></script>
<script src="{{ asset('js/jquery.maskedinput.js') }}"></script>
<script src="{{ asset('js/jquery.fancybox.js') }}"></script>
<script src="{{ asset('js/jquery.select2.js') }}"></script>
<script src="{{ asset('js/swiper.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
