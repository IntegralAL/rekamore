<div id="add_comment" class="modal">
    <div class="modal__body">
        <div class="modal__title">Комментарий для работодателя</div>
        <form class="modal__form comment_form">
            @csrf
            <div class="modal__form-item" style="display:none">
                <!-- Отправитель сообщения: -->
                <input type="hidden" id="response_user_id" name="_user_id" class="input" placeholder="user_id" value="">
                <!-- Получатель сообщения: -->
                <input type="hidden" id="response_to_user_id" name="_to_user_id" class="input" placeholder="to_user_id" value="">
                <!-- Вакансия: -->
                <input type="hidden" id="response_vacancy" name="_vacancy" class="input" placeholder="vacancy" value="">
            </div>
            <div class="modal__form-item">
                <textarea id="comment_text" class="textarea" name="text" placeholder="Комментарий" required value=""></textarea>
                <label for="comment_text">Не заполнено поле</label>
            </div>
            <div class="modal__form-item">
                {{--<a id="send_resume" class="button">Отправить</a>--}}
                <button type="button"
                        data-fancybox
                        id="send_resume"
                        data-src="#response_sent"
                        class="button main__employer-page-two-item-button">Отправить</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).on('click', '#send_resume', function(){
        $.ajax({
            url: '{{ route('worker.new_message') }}',
            type: 'POST',
            data: {
                user_from: $('#response_user_id').val(),
                user_to: $('#response_to_user_id').val(),
                vacancy: $('#response_vacancy').val(),
                comment: $('.comment_form textarea').serializeArray()[0].value,
                _token: '{{csrf_token()}}'
            },
            success: function (data) {
                //
            }
        })
    })
</script>
