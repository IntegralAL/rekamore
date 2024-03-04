@extends('layout.frontend', ['title' => 'Удаление профиля - РекаМоре'])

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

                    @include('workers.menu', ['item' => 5])
                </div>
                <div class="cabinet__body">
                    <div class="cabinet__body-item">
                        <h2 class="title cabinet__title">Удалить профиль</h2>
                        <p class="cabinet__text"><b>Вы уверены, что хотите удалить свой профиль?</b></p>
                        <div class="notify notify_red">
                            <svg>
                                <use xlink:href="images/sprite.svg#i"></use>
                            </svg>
                            <span>Это действие не может быть отменено!</span>
                        </div>
                        <form class="cabinet__inputs">
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Пожалуйста, введите пароль от учётной записи для подтверждения:</label>
                                <div class="form-group__item">
                                    <input type="password" class="input" placeholder="**********" required>
                                    <button type="button" class="eye">
                                        <svg class="js-password-show">
                                            <use xlink:href="images/sprite.svg#eye"></use>
                                        </svg>
                                        <svg class="js-password-hide">
                                            <use xlink:href="images/sprite.svg#eye-2"></use>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <div class="buttons">
                                    <button type="submit" class="button">Отменить</button>
                                    <a href="#" class="button button_light">Удалить профиль</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>
    <div>
@endsection
