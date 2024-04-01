@extends('layout.admin', ['title' => 'Админка - Реклама сайта'])

@section('script')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.btn-eye', function () {
                var this_ = $(this);
                var status_ = this_.attr('data-status');
                var id_ = this_.attr('data-id');
                var ajax_block = $('#ajax_block');

                $.ajax({
                    type: "GET",
                    url: "{{ url()->full()}}",
                    data: "id=" + id_ + "&status=" + status_,
                    success: function (data) {
                        console.log('Обновление таблицы ');
                        //data = JSON.parse(data);
                        //console.log(data);
                        ajax_block.html(data);
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    error: function (data) {
                        console.log('Error: ' + data);
                    }
                });
            });
        });
    </script>

@endsection

@section('modal')
    @include('admin.reclames.modal')
@endsection

@section('search')

@endsection

@section('content')

    <a href="{{ route('admin.new_admin_add') }}" style="width: 160px" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
        Добавить новость
    </a>
    <br>

    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">


        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Заголовок новости</th>
                    <th class="px-4 py-3">Дата публикации/редактирования</th>
                    <th class="px-4 py-3">Редактировать</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($news as $new)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            {{$new->id}}
                        </td>
                        <td class="px-4 py-3">
                            {{$new->title}}
                        </td>

                        <td class="px-4 py-3">
                            {{ $new->created_at }} / {{ $new->updated_at }}
                        </td>
                        <td class="px-4 py-3 text-sm_">
                            <a href="{{ route('admin.new_admin_edit', ['new' => $new->id]) }}" style="float:left">Изменить</a> |
                            <a href="{{ route('admin.new_admin_delete', ['new' => $new->id]) }}" class="btn_del btn btn-danger">Удалить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <?=$news->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection
