<div id="reset" class="modal">
    <div class="modal__body">
        <div class="modal__title left">Сбросить пароль</div>
        <div class="modal__text left">Пожалуйста, введите имя пользователя или адрес электронной почты</div>
        <form class="modal__sign" action="{{ route('repair_password') }}">
            <div class="modal__sign-item">
                <input type="text" class="input" name="email" id="email" placeholder="Введите свой email для восстановления" required>
            </div>
            <div class="modal__sign-item">
                <button type="submit" class="button">Получить новый пароль</button>
            </div>
        </form>
        <div class="modal__text">
            <span>Вспомнили пароль?</span>
            &nbsp;
            <a data-fancybox data-src="#sign" data-options='{"touch":false,"autoFocus":false}'>Войти</a>
        </div>
    </div>
</div>
