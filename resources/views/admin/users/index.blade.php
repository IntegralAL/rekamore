<<<<<<< HEAD
@extends('layout.admin', ['title' => 'Админка - Пользователи системы'])
=======
@extends('layout.admin', ['title' => $title])
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b

@section('script')
    <script>
        $(document).ready(function() {
<<<<<<< HEAD
            $(document).on('click', '.checkban', function () {
                var this_ = $(this);
                var value = this_.val();
                var ajax_block = $('#ajax_block');
                var bool = 0;
=======
            $(document).on('click', '.check_click', function () {
                var this_ = $(this);
                var value = this_.val();
                var field = this_.attr('data-field');
                var ajax_block = $('#ajax_block');
                var bool = 0;
                var str_get = '';
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b

                if(this.checked){
                    bool = 1;
                } else {
                    bool = 0;
                }
<<<<<<< HEAD
=======
                console.log(field);
                str_get = "id=" + value + "&" + field + "=" + bool;
                console.log(str_get);
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b

                $.ajax({
                    type: "GET",
                    url: "{{ url()->full()}}",
<<<<<<< HEAD
                    data: "id=" + value + "&is_ban=" + bool,
                    success: function (data) {
                        console.log('Обновление таблицы пользователей ');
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

            $(document).on('click', '.checknew', function () {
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
                    data: "id=" + value + "&is_new=" + bool,
                    success: function (data) {
                        console.log('Обновление таблицы пользователей ');
                        //data = JSON.parse(data);
                        console.log(data);
=======
                    data: str_get,
                    success: function (data) {
                        console.log('Обновление таблицы пользователей ');
                        //data = JSON.parse(data);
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
                    <th class="px-4 py-3">Имя</th>
                    <th class="px-4 py-3">Email/логин</th>
                    <th class="px-4 py-3">Работодатель/работник/администратор</th>
<<<<<<< HEAD
                    <th class="px-4 py-3">Заблокированный</th>
                    <th class="px-4 py-3">Новый</th>
=======
                    <th class="px-4 py-3">Бан</th>
                    <th class="px-4 py-3">Новый</th>
                    @if ($id_admin == 1)
                    <th class="px-4 py-3">Админ</th>
                    @endif
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
                    <th class="px-4 py-3">Дата регистрации</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($users as $user)
                <tr class="text-gray-700 dark:text-gray-400">
                    <td class="px-4 py-3">
                       {{$user->id}}
                    </td>
                    <td class="px-4 py-3">
                        <!--<div class="flex items-center text-sm">
                            <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                                <div
                                    class="absolute inset-0 rounded-full shadow-inner"
                                    aria-hidden="true"
                                ></div>
                            </div>
                            <div>
                                <p class="font-semibold"><a href="{{ route('admin.users') }}">Пользователи</a></p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    Все пользователи сайта
                                </p>
                            </div>
                        </div>
                        -->
                        {{ $user->name }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                        {{ $user->email }}
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                          @if ($user->is_worker)
                              Работник
                           @else
                              Работодатель
                          @endif
                        </span>
                        @if ($user->admin)
                        <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:text-white dark:bg-orange-600">
                           Администратор
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">
<<<<<<< HEAD
                        <input type="checkbox" class="checkban" value="{{$user->id}}" name="ban_{{$user->id}}" {{ ($user->is_ban) ? "checked" : "" }}/>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <input type="checkbox" class="checknew" value="{{$user->id}}" name="new_{{$user->id}}" {{ ($user->is_new) ? "checked" : "" }}/>
                    </td>
=======
                        @if ($user->id > 1)
                        <input type="checkbox" class="check_click" value="{{$user->id}}" data-field="is_ban" name="ban_{{$user->id}}" {{ ($user->is_ban) ? "checked" : "" }}/>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-sm">
                        <input type="checkbox" class="check_click" value="{{$user->id}}" data-field="is_new" name="new_{{$user->id}}" {{ ($user->is_new) ? "checked" : "" }}/>
                    </td>

                    @if ($id_admin == 1)
                        <td class="px-4 py-3 text-sm">
                            @if ($user->id > 1)
                                <input type="checkbox" class="check_click" value="{{$user->id}}" data-field="admin" name="admin_{{$user->id}}" {{ ($user->admin) ? "checked" : "" }}/>
                            @endif
                        </td>
                    @endif

>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
                    <td class="px-4 py-3 text-sm">
                        {{ $user->created_at }}
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
        <?//=$users->appends($_GET)->links('admin.pagginate'); ?>
        <?=$users->links('admin.pagginate'); ?>
        </div>


        <!--<div
            class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800"
        >
                <span class="flex items-center col-span-3">
                  Showing 21-30 of 100
                </span>
            <span class="col-span-2"></span>

            <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                  <nav aria-label="Table navigation">
                    <ul class="inline-flex items-center">
                      <li>
                        <button
                            class="px-3 py-1 rounded-md rounded-l-lg focus:outline-none focus:shadow-outline-purple"
                            aria-label="Previous"
                        >
                          <svg
                              aria-hidden="true"
                              class="w-4 h-4 fill-current"
                              viewBox="0 0 20 20"
                          >
                            <path
                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                                fill-rule="evenodd"
                            ></path>
                          </svg>
                        </button>
                      </li>
                      <li>
                        <button
                            class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple"
                        >
                          1
                        </button>
                      </li>
                      <li>
                        <button
                            class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple"
                        >
                          2
                        </button>
                      </li>
                      <li>
                        <button
                            class="px-3 py-1 text-white transition-colors duration-150 bg-purple-600 border border-r-0 border-purple-600 rounded-md focus:outline-none focus:shadow-outline-purple"
                        >
                          3
                        </button>
                      </li>
                      <li>
                        <button
                            class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple"
                        >
                          4
                        </button>
                      </li>
                      <li>
                        <span class="px-3 py-1">...</span>
                      </li>
                      <li>
                        <button
                            class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple"
                        >
                          8
                        </button>
                      </li>
                      <li>
                        <button
                            class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple"
                        >
                          9
                        </button>
                      </li>
                      <li>
                        <button
                            class="px-3 py-1 rounded-md rounded-r-lg focus:outline-none focus:shadow-outline-purple"
                            aria-label="Next"
                        >
                          <svg
                              class="w-4 h-4 fill-current"
                              aria-hidden="true"
                              viewBox="0 0 20 20"
                          >
                            <path
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"
                                fill-rule="evenodd"
                            ></path>
                          </svg>
                        </button>
                      </li>
                    </ul>
                  </nav>
                </span>
        </div>-->
    </div>

    <?//=$users->appends($_GET)->links('catalogs.paginate'); ?>


@endsection
