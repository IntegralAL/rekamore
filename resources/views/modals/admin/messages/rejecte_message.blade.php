<div class="hide">
    <div id="rejecte_message" class="modal-dialog">
        <div class="modal-dialog-title">
            <h2>Отклонить сообщение</h2>
        </div>
        <div class="modal-dialog-body">
            <p>Вы действительно хотите отклонить сообщение №<span class="message-id"></span> от "<b><span class="user-name"></span></b>"?</p>
        </div>
        <div class="modal-dialog-footer">
            @include('modals.admin.modal_buttons.red', ['adm_modal_btn_class' => 'rejecte-message-button', 'adm_modal_btn_title' => 'Отклонить'])
            @include('modals.admin.modal_buttons.close', ['adm_modal_btn_title' => 'Закрыть'])
        </div>
    </div>
</div>

<script>
    $(function(){
        $('.rejecte-message-button').click(function(){
            spinStart($(this));
            var wrap = $(this).closest('#rejecte_message');
            var message_id = wrap.data('message-id');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.reject_message')  }}",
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
