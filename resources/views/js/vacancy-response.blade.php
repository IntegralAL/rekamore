<script>
    $(document).on('click', '.ask_comment', function() {
        var this_ = $(this);

        $('#modal_user_id').val(this_.attr('data-uid'));
        $('#modal_to_user_id').val(this_.attr('data-tuid'));
        $('#modal_vacancy').val(this_.attr('data-vacancy'));
    });

    $(document).on('click', '.ask_percent', function() {
        $('#modal_vacancy')
            .val($(this).attr('data-vacancy'))
            .trigger('change');
    });
</script>
