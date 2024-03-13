<div id="sign" class="modal">
    <div class="modal__body">
        <div class="modal__title left">Войти</div>
        <form class="modal__sign">
            <div id="message_error" name="message_error" style="color: red">
            </div>
            <div class="modal__sign-item">
                <input type="email" class="input" id="email_input" name="email" placeholder="E-mail" required>
            </div>
            <div class="modal__sign-item">
                <input type="password" class="input" id="password" name="password" placeholder="Пароль" required>
                <button type="button" class="eye">
                    <svg class="js-password-show">
                        <use xlink:href="{{ asset('images/sprite.svg#eye') }}"></use>
                    </svg>
                    <svg class="js-password-hide">
                        <use xlink:href="{{ asset('images/sprite.svg#eye-2') }}"></use>
                    </svg>
                </button>
            </div>
            <div class="modal__sign-item">
                <div class="modal__sign-bottom">
                    <div>
                        <label class="checkbox">
                            <input type="checkbox" id="save_me" name="save_me" class="checkbox__input" required>
                            <span class="checkbox__icon">
                                <svg>
                                    <use xlink:href="{{ asset('images/sprite.svg#v') }}"></use>
                                </svg>
                            </span>
                            <span class="checkbox__text">
                                <span>
                                    Запомнить меня
                                </span>
                            </span>
                        </label>
                    </div>
                    <div>
                        <a data-fancybox data-src="#reset" data-options='{"touch":false,"autoFocus":false}' class="modal__sign-bottom-link">Забыли пароль?</a>
                    </div>
                </div>
            </div>
            <div class="modal__sign-item">
                <a id="button_send" name="button_send" class="button">Войти</a>
            </div>
        </form>
        <div class="modal__text">
            <span>У Вас ещё нет аккаунта?</span>
            &nbsp;
            <a data-fancybox data-src="#reg" data-options='{"touch":false,"autoFocus":false}'>Создать аккаунт</a>
        </div>
    </div>
</div>
