@extends('layout.frontend', ['title' => 'Моя анкета - РекаМоре'])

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
                        @include('workers.emblema')

                    </div>

                    @include('workers.menu', ['item' => 1])
                </div>
                <form class="cabinet__body">
                    <div class="cabinet__body-item">
                        <div class="cabinet__anketa">
                            <h2 class="title cabinet__title">Моя анкета</h2>
                            <div class="cabinet__anketa-buttons">
                                <button type="button" class="button">Поднять резюме</button>
                                <a href="#" class="button">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#share"></use>
                                    </svg>
                                    Скачать резюме
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__stats">
                            <h3 class="cabinet__subtitle cabinet__stats-title">Статистика</h3>
                            <div class="cabinet__stats-body">
                                <div class="cabinet__stats-item">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#eye-3"></use>
                                    </svg>
                                    <span>Просмотров:</span>
                                    <b>23</b>
                                </div>
                                <div class="cabinet__stats-item">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#warning"></use>
                                    </svg>
                                    <span>Отзывов:</span>
                                    <b>12</b>
                                </div>
                            </div>
                            <div class="cabinet__stats-subtitle">Анкета заполнена на 20%</div>
                            <div class="cabinet__stats-line">
                                <span style="width:20%"></span>
                            </div>
                            <div class="cabinet__stats-bottom">Заполните профиль, чтобы повысить процент анкеты на 80%</div>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <h3 class="cabinet__subtitle">Профиль</h3>
                        <div class="cabinet__avatar">
                            <div class="cabinet__avatar-pic">
                                <svg>
                                    <use xlink:href="images/sprite.svg#pic"></use>
                                </svg>
                            </div>
                            <div class="cabinet__avatar-form">
                                <label class="file">
                                        <span class="file__input">
                                            <input type="file">
                                            <span class="button">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#plus"></use>
                                                </svg>
                                                Загрузить
                                            </span>
                                        </span>
                                </label>
                                <p class="cabinet__text">Загрузите фотографию в формате svg.</p>
                            </div>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Электронная почта *</label>
                                <div class="form-group__item">
                                    <input type="email" class="input" placeholder="info@rekamore.su" required>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Статус *</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" required>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">ФИО *</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" placeholder="Филиппов Егор Алексеевич" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <h3 class="cabinet__subtitle">Основная информация</h3>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item cabinet__inputs-item_min form-group">
                                <label class="form-group__label">Возраст</label>
                                <div class="form-group__item">
                                    <input type="number" class="input" placeholder="0" required>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_max form-group">
                                <label class="form-group__label">Возраст</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2" multiple="multiple">
                                            <option selected>Капитан</option>
                                            <option selected>Старший помощник капитана</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">ФИО *</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" placeholder="Челябинск" required>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Опыт работы</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>1 год</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Кому хотите отправить сообщение</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Электронная почта</label>
                                <div class="form-group__item">
                                    <input type="email" class="input" placeholder="info@rekamore.su" required>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Номер телефона</label>
                                <div class="form-group__item">
                                    <input type="tel" class="input" placeholder="+7 (___) ___-__-__" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <h3 class="cabinet__subtitle">Сертификаты / документы</h3>
                        <h4 class="cabinet__h4">Сертификат 1</h4>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Название сертификата</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" value="Сертификат 1 - Филиппов Егор Алексеевич" disabled>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Название сертификата</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" value="04.11.26" disabled>
                                </div>
                            </div>
                            <button type="button" class="button button_light">
                                <svg>
                                    <use xlink:href="images/sprite.svg#del"></use>
                                </svg>
                                Удалить
                            </button>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <h4 class="cabinet__h4">Сертификат 2</h4>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Название сертификата</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" value="Сертификат 1 - Филиппов Егор Алексеевич" disabled>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Название сертификата</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" value="04.11.26" disabled>
                                </div>
                            </div>
                            <button type="button" class="button button_light">
                                <svg>
                                    <use xlink:href="images/sprite.svg#del"></use>
                                </svg>
                                Удалить
                            </button>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <h4 class="cabinet__h4">Добавить сертификат</h4>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Название сертификата</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" value="Сертификат 1 - Филиппов Егор Алексеевич">
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Название сертификата</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" value="04.11.26">
                                </div>
                            </div>
                            <button type="button" class="button button_light">
                                Добавить сертификат
                            </button>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <h4 class="cabinet__h4">Дополнительная информация</h4>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Загран паспорт</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">МК</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">ВВП</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">УЛМ</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Речной диплом</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Морской диплом</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">МПСС 72</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">ГМССБ</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Образование</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option>Не указано</option>
                                            <option>Сортировка 1</option>
                                            <option>Сортировка 2</option>
                                            <option>Сортировка 3</option>
                                            <option>Сортировка 4</option>
                                            <option>Сортировка 5</option>
                                            <option>Сортировка 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="button button_light">
                                Добавить сертификат
                            </button>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <div class="cabinet__works">
                            <div class="cabinet__works-item">
                                <div class="cabinet__works-spoiler active">
                                    <div class="cabinet__works-spoiler-left">
                                        <div class="cabinet__works-spoiler-buttons">
                                            <button type="button" class="button button_light js-works-remove">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                            </button>
                                            <button type="button" class="button button_light js-works-edit">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#pencil"></use>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="cabinet__works-spoiler-text">Место работы 1</div>
                                    </div>
                                    <button type="button" class="cabinet__works-spoiler-right js-parent-toggle">
                                        <svg>
                                            <use xlink:href="images/sprite.svg#arrow-bold"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="cabinet__works-body">
                                    <div class="cabinet__inputs">
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Должность</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Опыт работы в танкерном флоте</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Название теплохода</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Тип (GWT)</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">ГД (кВТ)</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Начало контракта</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Окончание контракта</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Название компании</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="cabinet__works-item">
                                <div class="cabinet__works-spoiler">
                                    <div class="cabinet__works-spoiler-left">
                                        <div class="cabinet__works-spoiler-buttons">
                                            <button type="button" class="button button_light js-works-remove">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#del"></use>
                                                </svg>
                                            </button>
                                            <button type="button" class="button button_light js-works-edit">
                                                <svg>
                                                    <use xlink:href="images/sprite.svg#pencil"></use>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="cabinet__works-spoiler-text">Место работы 2</div>
                                    </div>
                                    <button type="button" class="cabinet__works-spoiler-right js-parent-toggle">
                                        <svg>
                                            <use xlink:href="images/sprite.svg#arrow-bold"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="cabinet__works-body">
                                    <div class="cabinet__inputs">
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Должность</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Опыт работы в танкерном флоте</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Название теплохода</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Тип (GWT)</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">ГД (кВТ)</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Начало контракта</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Окончание контракта</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                        <div class="cabinet__inputs-item form-group">
                                            <label class="form-group__label">Название компании</label>
                                            <div class="form-group__item">
                                                <input type="text" class="input" value="Не указано">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="button button_light cabinet__works-add">Добавить место работы</button>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                        <h4 class="cabinet__h4">О себе</h4>
                        <textarea class="textarea" placeholder="Не указано"></textarea>
                        <div class="cabinet__buttons">
                            <button type="submit" class="button">Сохранить</button>
                            <label class="file">
                                    <span class="file__input">
                                        <input type="file">
                                        <span class="button button_light">Прикрепить резюме</span>
                                    </span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    </div>
<div>
@endsection
