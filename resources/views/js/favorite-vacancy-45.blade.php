<script>
    console.log('js выполняется...123');

    $(document).ready(function() {
        $(document).on('click', '.js_vac_favorite', function () {
            var _this = $(this);
            var id = _this.attr('id');
            var id_vacancy = _this.attr('data-val');
            console.log('active='+id);

            if ($( "#"+id ).hasClass( "active" )) {
                console.log('Download 41... final');
                $.ajax({
                    type: "GET",
                    url: "{{ route('like-vacancy') }}",
                    data: "code_record=" + id_vacancy,
                    success: function (data) {
                        console.log('Выбор сортировки');
                        console.log(data);

                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    error: function (data) {
                        data = JSON.stringify(data);
                        console.log('Error: ' + data);
                    }
                });
            } else {
                console.log('Не выполнить условие никогда');
                $.ajax({
                    type: "GET",
                    url: "{{ route('like-vacancy') }}",
                    data: "code_record=" + id_vacancy + "&delete=1",
                    success: function (data) {
                        console.log('Выбор сортировки');
                        console.log(data);
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    error: function (data) {
                        data = JSON.stringify(data);
                        console.log('Error: ' + data);
                    }
                });
            }
        });
    });
</script>
