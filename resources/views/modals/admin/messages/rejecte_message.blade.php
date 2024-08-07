<div class="hide">
    <div id="rejecte_message" class="modal-dialog">
        <div class="modal-dialog-title">
            <h2>Отклонить сообщение</h2>
        </div>
        <div class="modal-dialog-body">
            <p>Вы действительно хотите отклонить сообщение №<span class="message-id"></span> от "<b><span class="user-name"></span></b>"?</p>
        </div>
        <div class="modal-dialog-footer">
            <button type="button" class="rejecte-message-button flex px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                Отклонить
            </button>
            <button type="button" class="px-3 py-1 text-sm font-medium leading-5 transition-colors duration-150 bg-white border border-transparent rounded-md border-gray-300"
                    onclick="$.fancybox.close();">
                Закрыть
            </button>
        </div>
    </div>
</div>

<script>
    $(function(){
        $('.rejecte-message-button').click(function(){
            spinStart($(this));
            var wrap = $(this).closest('#rejecte_message');
            var chat_id = wrap.data('chat-id');

            /*$.ajax({
                type: "POST",
                url: "{{ route('employer.remove_chat')  }}",
                data: {
                    id: chat_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('[name="_token"]').val()
                },
                success: function(){
                    location.reload();
                }
            });*/
        });
    });
</script>
