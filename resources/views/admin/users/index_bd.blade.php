@extends('layout.admin', ['title' => $title])

@section('script')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.check_click', function () {
                var this_ = $(this);
                var value = this_.val();
                var field = this_.attr('data-field');
                var ajax_block = $('#ajax_block');
                var bool = 0;
                var str_get = '';

                if(this.checked){
                    bool = 1;
                } else {
                    bool = 0;
                }
                console.log(field);
                str_get = "id=" + value + "&" + field + "=" + bool;
                console.log(str_get);

                $.ajax({
                    type: "GET",
                    url: "{{ url()->full()}}",
                    data: str_get,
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

    <script>
        const btns = document.querySelectorAll('.btn_del');
        btns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                console.log('click button');
                let id = e.target.id;
                let form = document.getElementById("form_modal_del");
                form.action = "<?=$_SERVER['APP_URL']?>public/admin/basedata/delete/"+e.target.getAttribute('data-user');
                //document.getElementById("title_modal").innerHTML = id;
                console.log(e.target.getAttribute('data-employer'));
                console.log(e.target.getAttribute('data-user'));

            });
        });
    </script>
@endsection

@section('modal')
    @include('admin.users.modal')
@endsection

@section('search')
    @include('admin.find')
@endsection

@section('content')
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <a class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple" href="{{ route('admin.add-basedata') }}">Добавить пользователя</a><br><br>
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Имя</th>
                    <th class="px-4 py-3">Email/телефон</th>
                    <th class="px-4 py-3">Должность</th>
                    <th class="px-4 py-3">Анкета</th>
                    <th class="px-4 py-3">Дата регистрации</th>
                    <th class="px-4 py-3">Изменить</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($users as $user)
                <tr class="text-gray-700 dark:text-gray-400">
                    <td class="px-4 py-3 text-xs">
                       {{$user->id}}
                    </td>
                    <td class="px-4 py-3 text-xs">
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
                            <!--<a style="text-decoration: underline;" href="{{ route('admin.user-profile', ['user' => $user->id]) }}"></a>-->

                        {{ $user->name }}
                    </td>

                    <td class="px-4 py-3 text-xs">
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

                    <!--<td class="px-4 py-3 text-xs">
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
                        @if ($user->is_bd)
                            <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-700">
                               База данных
                            </span>
                        @endif
                    </td>-->

                    <td class="px-4 py-3 text-xs">
                        @if (isset($user->jobtitles[0]->name))
                            {{ $user->jobtitles[0]->name }}
                        @else
                             -
                        @endif
                    </td>

                    <td class="px-4 py-3 text-xs">
                        @if (isset($user->workers[0]->id))
                            <!--<a href="{{ route('admin.worker-profile-edit', ['worker' => $user->workers[0]->id]) }}">Править</a> |-->
                            <!--<a href="{{ route('admin.doc-basedata', ['user' => $user->id]) }}">Скачать</a>-->
                        @endif
                        @isset($user->file)
                           <a class="text-gray-700 dark:text-gray-400" target="blank" href="{{ asset(Storage::url($user->file)) }}">Скачать</a>
                        @else
                           <p class="text-gray-700 dark:text-gray-400">-</p>
                        @endisset
                    </td>

                    <td class="px-4 py-3 text-xs">
                        {{ date('d.m.Y', strtotime($user->created_at)) }}
                    </td>

                    <td class="px-4 py-3 text-xs text-sm_">
                        @if (!empty($user->id))
                            <a href="{{ route('admin.edit-basedata', ['user' => $user->id]) }}">Изменить</a>
                             | <a @click="openModal" style="cursor: pointer;" data-user="{{$user->id}}" class="btn_del btn btn-danger">Удалить</a>
                        @endif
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
