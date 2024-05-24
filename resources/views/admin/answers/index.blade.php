@extends('layout.admin', ['title' => 'Админка - Отзывы о работодателях'])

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
                var str ="id=" + value + "&is_moderate=" + bool;
                console.log(str);
                $.ajax({
                    type: "GET",
                    url: "{{ url()->full()}}",
                    data: str,
                    success: function (data) {
                        console.log('Обновление таблицы пользователей ');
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

@section('search')
    <!--<div class="absolute inset-y-0 flex items-center pl-2">
        <svg
            class="w-4 h-4"
            aria-hidden="true"
            fill="currentColor"
            viewBox="0 0 20 20"
        >
            <path
                fill-rule="evenodd"
                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                clip-rule="evenodd"
            ></path>
        </svg>
    </div>
    <form action="" method="POST">
        <div style="float:left;"><input
                class="w-full pl-8 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:focus:shadow-outline-gray dark:focus:placeholder-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
                style="width: 400px"
                type="text"
                placeholder="Искать..."
                aria-label="Search"
            /></div>
        <div style="float: left">
            <button type="submit" class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple">Искать</button>
        </div>
    </form>-->
@endsection

@section('content')
    <style>
        .col {
            width: 250px; /* Ширина блока */
            word-wrap: break-word; /* Перенос слов */
            word-break: break-all;
        }
    </style>
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Название компании</th>
                    <th class="px-4 py-3">Комментатор</th>
                    <th class="px-4 py-3">Заголовок/Текст</th>
                    <th class="px-4 py-3">Дата коммента</th>
                    <th class="px-4 py-3">Разрешить</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($answers as $answer)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            {{$answer->id}}
                        </td>
                        <td class="px-4 py-3">
                            @if (isset($answer->employer->name_company))
                                {{$answer->employer->name_company}}
                            @else
                                Не определено
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            {{$answer->user->name}}
                        </td>
                        <td class="px-4 py-3 col" >
                            <!--<div class="flex items-center text-sm">
                                <div >-->
                                    <p class="font-semibold">{{$answer->title}}</p>
                                    <textarea style="width:250px; height: 100px;" readonly="readonly" class="text-xs text-gray-600 dark:text-gray-400">{{ $answer->text }}</textarea>
                                <!--</div>
                            </div>-->
                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ $answer->created_at }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                          <input type="checkbox" class="checkban" value="{{$answer->id}}" name="moderate_{{$answer->id}}" {{ ($answer->is_moderate) ? "checked" : "" }}/>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <?=$answers->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection
