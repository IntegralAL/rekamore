@extends('layout.admin', ['title' => 'Админка - Работники'])
@section('script')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.checkban', function () {
                var this_ = $(this);
                var value = this_.val();
                var ajax_block = $('#ajax_block');
                var bool = 0;

                if(this.checked){
                    bool = 1;
                } else {
                    bool = 0;
                }

                $.ajax({
                    type: "GET",
                    url: "{{ url()->full()}}",
                    data: "id=" + value + "&is_ban=" + bool,
                    success: function (data) {
                        console.log('Обновление таблицы работников ');
                        //data = JSON.parse(data);
                        console.log(data);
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

@section('search')
@endsection

@section('content')

    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <a class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple" href="{{ route('admin.add-position') }}">Создать позицию</a><br><br>
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Позиция</th>
                    <th class="px-4 py-3">Дата создания</th>
                    <th class="px-4 py-3">Изменить</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($Positions as $Pos)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3 text-xs">
                            {{$Pos->id}}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ $Pos->name }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ date('d.m.Y h:i:s', strtotime($Pos->created_at)) }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <a href="{{ route('admin.edit-position', ['position' => $Pos->id]) }}">Изменить</a> |
                            <a href="{{ route('admin.delete-position', ['position' => $Pos->id]) }}">Удалить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
