@extends('layout.admin', ['title' => 'Админка - Работодатели'])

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
                        console.log('Обновление таблицы пользователей ');
                        //data = JSON.parse(data);
<<<<<<< HEAD
                        console.log(data);
=======
                        //console.log(data);
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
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

<<<<<<< HEAD
=======
@section('search')
    <div class="absolute inset-y-0 flex items-center pl-2">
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
    </form>
@endsection

>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
@section('content')
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Название компании</th>
                    <th class="px-4 py-3">Email/Телефон</th>
                    <th class="px-4 py-3">Имя</th>
                    <th class="px-4 py-3">Дата регистрации</th>
                    <th class="px-4 py-3">Изменить</th>
<<<<<<< HEAD
                    <th class="px-4 py-3">Блокировать</th>
=======
                    <th class="px-4 py-3">Бан</th>
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($users as $user)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            {{$user->id}}
                        </td>
                        <td class="px-4 py-3">
                            {{$user->name}}
                        </td>
                        <td class="px-4 py-3">
                        <div class="flex items-center text-sm">
                            <!--<div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                                <div
                                    class="absolute inset-0 rounded-full shadow-inner"
                                    aria-hidden="true"
                                ></div>
                            </div>-->
                            <div>
                                <p class="font-semibold">{{ empty($user->employers->email) ? $user->email : $user->employers->email }}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ empty($user->employers->telephone) ? $user->telephone : $user->employers->telephone }}
                                </p>
                            </div>
                        </div>

                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ $user->name_man }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ $user->created_at }}
                        </td>
                        <td class="px-4 py-3 text-sm">
<<<<<<< HEAD
                            <a href="">Изменить</a>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <input type="checkbox" class="checkban" value="{{$user->id}}" name="ban_{{$user->id}}" {{ ($user->is_ban) ? "checked" : "" }}/>
=======
                            @if ($user->id > 1)
                                <a href="{{ route('admin.user-profile', ['user' => $user->id]) }}">Изменить</a>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if ($user->id > 1)
                            <input type="checkbox" class="checkban" value="{{$user->id}}" name="ban_{{$user->id}}" {{ ($user->is_ban) ? "checked" : "" }}/>
                            @endif
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <?=$users->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection
