<div id="ask_comment" class="modal modal_bg">
    <div style="display:none">
        <!-- Отправитель сообщения: -->
        <input type="hidden" id="modal_user_id" value="">
        <!-- Получатель сообщения: -->
        <input type="hidden" id="modal_to_user_id" value="">
        <!-- Вакансия: -->
        <input type="hidden" id="modal_vacancy" value="">
    </div>

    <div class="modal__body">
        <div class="modal__title">Вы откликнулись на вакансию <span id="vac_name"></span></div>
        <div class="modal__text">Вы хотите добавить комментарий к вашему резюме?</div>
        <div class="modal__buttons">
            <button type="button"
                    id="comment"
                    data-fancybox
                    data-src="#add_comment"
                    data-auto-focus="false"
                    class="button main__employer-page-two-item-button">Да</button>
            <button type="button"
                    data-fancybox
                    id="send_resume_no_comment"
                    data-src="#response_sent_no_comment"
                    class="button main__employer-page-two-item-button">Нет</button>
        </div>
    </div>
</div>

<script>
    $(document).on('change', '#modal_user_id', function () {
        $('.js_send_wp_button').data('uid', $('#modal_user_id').val());
    })
    $(document).on('change', '#modal_to_user_id', function () {
        $('.js_send_wp_button').data('tuid', $('#modal_to_user_id').val());
    })
    $(document).on('change', '#modal_vacancy', function () {
        $('.js_send_wp_button').data('vacancy', $('#modal_vacancy').val());
        $.ajax({
            url: 'vacancy/'+$('#modal_vacancy').val(),
            type: 'GET',
            dataType: "json",
            success: function (data) {
                $('#vac_name').html(data.name)
            }
        })
    })
    $(document).on('click', '#comment', function() {
        $('#response_user_id').val($('#modal_user_id').val());
        $('#response_to_user_id').val($('#modal_to_user_id').val());
        $('#response_vacancy').val($('#modal_vacancy').val());
    });

    $(document).on('click', '#send_resume_no_comment', function(){
        $.ajax({
            url: '{{ route('worker.new_message') }}',
            type: 'POST',
            data: {
                user_from: $('#modal_user_id').val(),
                user_to: $('#modal_to_user_id').val(),
                vacancy: $('#modal_vacancy').val(),
                _token: '{{csrf_token()}}'
            },
            success: function (data) {
                //
            }
        })
    })

</script>
