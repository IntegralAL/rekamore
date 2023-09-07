        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Имя</th>
                    <th class="px-4 py-3">Email/логин</th>
                    <th class="px-4 py-3">Просмотр резюме</th>
                    <th class="px-4 py-3">Отправка сообщений</th>
                    <th class="px-4 py-3">Публикация вакансий</th>
                    <th class="px-4 py-3">Админ</th>
                    <!--<th class="px-4 py-3">Дата регистрации</th>-->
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
                        <td class="px-4 py-3 text-sm">
                            <input type="checkbox" class="check_click" value="{{$user->id}}" data-field="is_lookin" name="lookin_{{$user->id}}" {{ ($user->is_lookin) ? "checked" : "" }}/>
                        </td>

                        <td class="px-4 py-3 text-sm">
                            <input type="checkbox" class="check_click" value="{{$user->id}}" data-field="is_message" name="message_{{$user->id}}" {{ ($user->is_message) ? "checked" : "" }}/>
                        </td>

                        <td class="px-4 py-3 text-sm">
                            <input type="checkbox" class="check_click" value="{{$user->id}}" data-field="is_public" name="public_{{$user->id}}" {{ ($user->is_public) ? "checked" : "" }}/>
                        </td>

                        <td class="px-4 py-3 text-sm">
                            @if ($user->id > 1)
                                <input type="checkbox" class="check_click" value="{{$user->id}}" data-field="admin" name="admin_{{$user->id}}" {{ ($user->admin) ? "checked" : "" }}/>
                            @endif
                        </td>

                        <!--<td class="px-4 py-3 text-sm">
                            {{ $user->created_at }}
                        </td>-->
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
        <?//=$users->appends($_GET)->links('admin.pagginate'); ?>
        <?=$users->links('admin.pagginate'); ?>
        </div>
