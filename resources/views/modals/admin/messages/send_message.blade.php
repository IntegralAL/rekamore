<div class="hide">
    <div id="send_message" class="modal-dialog">
        <div class="modal-dialog-title">
            <h2>Отправить сообщение</h2>
        </div>
        <div class="modal-dialog-body">
            <p>Вы действительно хотите отправить сообщение №<span class="message-id"></span> от "<b><span class="user-name"></span></b>"?</p>
        </div>
        <div class="modal-dialog-footer">
            @include('modals.admin.modal_buttons.green', ['adm_modal_btn_class' => 'send-message-button', 'adm_modal_btn_title' => 'Отправить'])
            @include('modals.admin.modal_buttons.close', ['adm_modal_btn_title' => 'Закрыть'])
        </div>
    </div>
</div>

<script>
    $(function(){
        $('.send-message-button').click(function(){
            spinStart($(this));
            var wrap = $(this).closest('#send_message');
            var message_id = wrap.data('message-id');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.send_message')  }}",
                data: {
                    id: message_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('[name="_token"]').val()
                },
                success: function(){
                    location.reload();
                }
            });
        });
    });
</script>
