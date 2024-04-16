@extends('layout.frontend', ['title' => 'Рассылка сообщений - РекаМоре'])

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

                    @include('employers.menu', ['item' => 9])
                </div>

                <form class="cabinet__body" action="{{ route('employer.send_all_post') }}" method="POST">
                    @csrf
                    <div class="cabinet__body-item">
                        <div class="cabinet__descr">
                            <h2 class="title cabinet__title">Рассылка сообщений</h2>
                            @include('messages_error')
                            <p class="cabinet__text"><b>Контактные данные</b></p>
                            <p class="cabinet__text">Все поля обязательны для заполнения *</p>
                        </div>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Название судоходной компании</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" name="name_company" placeholder="ООО Река Море" value="{{ old('name_company') ?? $Employer[0]->name_company }}" required>
                                </div>
                            </div>

                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Электронная почта</label>
                                <div class="form-group__item">
                                    <input type="email" class="input" name="email" placeholder="info@rekamore.su" value="{{ old('email') ?? $Employer[0]->email }}" required>
                                </div>
                            </div>

                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Номер телефона</label>
                                <div class="form-group__item">
                                    <input type="tel" class="input" name="telephone" placeholder="+7 (___) ___-__-__" value="{{ old('telephone') ?? $Employer[0]->telephone }}" required>
                                </div>
                            </div>

                            <div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Адрес (Город)</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" name="city" placeholder="Мурманск" value="{{ old('city') ?? $Employer[0]->city }}" required>
                                </div>
                            </div>

                            <!--<div class="cabinet__inputs-item form-group">
                                <label class="form-group__label">Адрес компании</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2">
                                            <option selected disabled>Выберите должность из списка</option>
                                            <option>Вариант 1</option>
                                            <option>Вариант 2</option>
                                            <option>Вариант 3</option>
                                            <option>Вариант 4</option>
                                            <option>Вариант 5</option>
                                            <option>Вариант 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>-->
                        </div>
                    </div>

                    <div class="cabinet__body-item">
                        <div class="cabinet__descr">
                            <p class="cabinet__text"><b>Ваше сообщение</b></p>
                        </div>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Тема сообщения</label>
                                <div class="form-group__item">
                                    <input type="text" name="text_sms" class="input" value="{{ old('text_sms') ?? '' }}" required>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">О компании (Приглашение)</label>
                                <div class="form-group__item">
                                    <textarea class="textarea" name="message_text" required>{{ old('message_text') ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="button cabinet__submit">Отправить</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    </div>
@endsection


