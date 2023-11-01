        <div class="w-full overflow-x-auto">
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
                        <!--<a style="text-decoration: underline;" href="{{ route('admin.user-profile', ['user' => $user->id]) }}"></a>-->

                            {{ $user->name }}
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

                        <td class="px-4 py-3 text-sm">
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

                        <td class="px-4 py-3 text-sm">
                            {{ date('d.m.Y', strtotime($user->created_at)) }}
                        </td>

                        <td class="px-4 py-3 text-sm_">
                            <form action="{{ route('admin.delete-basedata', ['user' => $user->id]) }}" method="POST">
                                <a href="{{ route('admin.edit-basedata', ['user' => $user->id]) }}">Изменить</a> |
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
        <?//=$users->appends($_GET)->links('admin.pagginate'); ?>
        <?=$users->links('admin.pagginate'); ?>
        </div>
