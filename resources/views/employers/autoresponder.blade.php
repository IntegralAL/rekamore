@extends('layout.frontend', ['title' => 'Автоответчик'])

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
                    @include('employers.menu', ['item' => 16])
                </div>

                <form class="cabinet__body" action="{{ route('employer.autoresponder_save') }}">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">Автоответчик</h2>
                        <div class="cabinet__inputs">
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth">
                                <label class="toggle">
                                    <input name="autoresponder" type="checkbox" class="toggle__input"
                                           @if($user->autoresponder) checked @endif>
                                    <span class="toggle__icon"></span>
                                    <span class="toggle__text">Деактивировано</span>
                                    <span class="toggle__text">Активировано</span>
                                </label>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth">
                                <p>В этом разделе вы сможете задать автоматический ответ на письма, поступающие в
                                    почтовый ящик.</p>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Введите текст</label>
                                <div class="form-group__item">
                                    <textarea
                                        name="autoresponder_message"
                                        class="textarea"
                                        placeholder="Ваше сообщение"
                                        required
                                    >{{$user->autoresponder_message}}</textarea>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth">
                                <button type="submit" class="button">Сохранить</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    </div>
@endsection
