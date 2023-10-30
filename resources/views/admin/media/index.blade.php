@extends('layout.admin', ['title' => 'Админка - Медиа проекта'])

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

@endsection

@section('search')

@endsection

@section('content')

    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Картинка</th>
                    <th class="px-4 py-3">Юзер</th>
                    <th class="px-4 py-3">Дата загрузки</th>
                    <th class="px-4 py-3">Редактировать</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($Media as $img)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            {{$img->id}}
                        </td>
                        <td class="px-4 py-3">
                            <img style="width: 50px" src="{{ asset(Storage::url($img->file)) }}" />
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <div>
                                    @if (isset($img->user->id))
                                    <p class="font-semibold">
                                        {{$img->user->name_man}} {{$img->user->surname}} {{$img->user->surname2}}
                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">
                                        ID: {{$img->id}}
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            {{$img->created_at}}
                        </td>

                        <td class="px-4 py-3 text-sm_">
                            <form action="{{ route('admin.delete-media', ['media' => $img->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input class="btn btn-danger" type="submit" value="Удалить"/>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <?=$Media->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection
