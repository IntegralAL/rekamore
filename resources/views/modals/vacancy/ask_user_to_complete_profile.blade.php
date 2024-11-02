<div id="ask_percent" class="modal modal_bg">
    <div style="display:none">
        <!-- Вакансия: -->
        <input type="hidden" id="modal_vacancy" name="_vacancy" class="input" placeholder="vacancy" value="">
    </div>

    <div class="modal__body">
        <div class="modal__title">Вы откликнулись на вакансию <span id="vac_name"></span></div>
        <div class="modal__text">Ваше резюме заполнено менее чем на 50%</div>
        <div class="modal__text">Вы хотите дополнить ваше резюме?</div>
        <div class="modal__buttons">
            <a href="{{ route('worker.cabinet') }}" class="button main__employer-page-two-item-button">Да</a>
            <button type="button"
                    data-fancybox
                    data-src="#tell_to_update_profile"
                    class="button main__employer-page-two-item-button">Нет</button>
        </div>
    </div>
</div>

<script>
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
</script>
