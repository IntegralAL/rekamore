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
