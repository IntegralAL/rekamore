<form action="{{ route('employer.action_delete_user') }}" id="delete" class="modal modal_bg">
    @csrf
    <div class="modal__body">
        <input type="hidden" id="email_delete" name="email" value=""/>
        <input type="hidden" id="password_delete" name="password" value=""/>
        <div class="modal__title">Удалить профиль?</div>
        <div class="modal__text">Вы действительно хотите удалить свой профиль?</div>
        <div class="modal__buttons">
            <button type="submit" class="button">Да</button>
            <button href="button" class="button button_light">Нет</button>
        </div>
    </div>
</form>
