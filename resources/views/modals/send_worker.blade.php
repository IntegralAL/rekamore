<div id="send" class="modal">
    <div class="modal__body">
        <div class="modal__title">Отправить сообщение соискателю</div>
        <div class="modal__text">Если у вас есть предложение для данного работника, напишите ему письмо</div>
        <form class="modal__form" id="form_worker" name="form_worker">
            <div class="modal__form-item error">
                <input id="title" name="title" type="text" class="input" placeholder="Тема" required>
                <label for="title">Не заполнено поле</label>
            </div>
            <div class="modal__form-item">
                <textarea id="i2" class="textarea" id="text" name="text" placeholder="Напишите текст с предложением  о работе" required></textarea>
                <label for="i2">Не заполнено поле</label>
            </div>
            <div class="modal__form-item">
                <div class="file">
                    <label class="file__input">
                        <input type="file" name="file" id="name">
                        <span class="button button_light">
                            <svg>
                                <use xlink:href="{{ asset('images/sprite.svg#share') }}"></use>
                            </svg>
                            Прикрепить файл-документ
                        </span>
                    </label>

                    <div class="file__list">
                        <div class="file__list-item">
                            <div class="file__list-item-left">
                                <svg>
                                    <use xlink:href="{{ asset('images/sprite.svg#clip') }}"></use>
                                </svg>
                                <span id="name_file" name="name_file">123</span>
                            </div>
                            <button type="button" class="file__list-item-right js-parent-remove">
                                <svg>
                                    <use xlink:href="{{ asset('images/sprite.svg#cross-bold') }}"></use>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal__form-item">
                <button type="submit" class="button">Отправить</button>
            </div>
        </form>
    </div>
</div>
