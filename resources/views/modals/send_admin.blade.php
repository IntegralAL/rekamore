<div id="send" class="modal">
    <div class="modal__body">
        <div class="modal__title">Отправить сообщение работодателю</div>
        <div class="modal__text">Если у вас возникли вопросы насчет вакансии, вы можете задать их работодателю</div>
        <form class="modal__form">
            <div class="modal__form-item error">
                <input id="i1" type="text" class="input" placeholder="Тема" required>
                <label for="i1">Не заполнено поле</label>
            </div>
            <div class="modal__form-item">
                <textarea id="i2" class="textarea" placeholder="Укажите по какому поводу вы пишите работодателю, уточните название вакансии или прикрепите ссылку на вакансию, дайте как можно больше информации.&#10;&#10;ВАЖНО не стоит писать работодателю короткий текст цитирую «Какая зарплата?, работодатель не поймет о чем речь, опишите вопрос максимально подробно»." required></textarea>
                <label for="i2">Не заполнено поле</label>
            </div>
            <div class="modal__form-item">
                <div class="file">
                    <label class="file__input">
                        <input type="file" accept=".pdf, .xls, .xlsx">
                        <span class="button button_light">
                                    <svg>
                                        <use xlink:href="images/sprite.svg#share"></use>
                                    </svg>
                                    Прикрепить резюме
                                </span>
                    </label>
                    <div class="file__list">
                        <div class="file__list-item">
                            <div class="file__list-item-left">
                                <svg>
                                    <use xlink:href="images/sprite.svg#clip"></use>
                                </svg>
                                <span>image1.png</span>
                            </div>
                            <button type="button" class="file__list-item-right js-parent-remove">
                                <svg>
                                    <use xlink:href="images/sprite.svg#cross-bold"></use>
                                </svg>
                            </button>
                        </div>
                        <div class="file__list-item">
                            <div class="file__list-item-left">
                                <svg>
                                    <use xlink:href="images/sprite.svg#clip"></use>
                                </svg>
                                <span>Резюме капитана корабля</span>
                            </div>
                            <button type="button" class="file__list-item-right js-parent-remove">
                                <svg>
                                    <use xlink:href="images/sprite.svg#cross-bold"></use>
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
