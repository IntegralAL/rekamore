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
            <?//=$users->appends($_GET)->links('admin.pagginate'); ?>
            <?=$users->links('admin.pagginate'); ?>
        </div>

