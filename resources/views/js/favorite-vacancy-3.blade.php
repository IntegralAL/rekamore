
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script>
    console.log('js выполняется...');
    console.log(read_array());
    $(document).ready(function() {
        $(document).on('click', '.js_vac_favorite', function () {
            var _this = $(this);
            var id_vacancy = _this.attr('data-val');

            console.log('Download... final');
            $.ajax({
                type: "GET",
                url: "{{ route('like-vacancy') }}",
                data: "code_record="+id_vacancy,
                success: function (data) {
                    console.log('Выбор сортировки');
                    console.log(data);
                    $('#main_ockar').html(data);
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                error: function (data) {
                    data = JSON.stringify(data);
                    console.log('Error: ' + data);
                }
            });
            console.log("Вывод куков "+str);

        });
    });
</script>
