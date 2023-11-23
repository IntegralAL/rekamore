        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3 text-xs">№</th>
                    <th class="px-4 py-3 text-xs">Имя</th>
                    <th class="px-4 py-3 text-xs">Email/логин</th>
                    <th class="px-4 py-3 text-xs">Работодатель/работник/администратор</th>
                    <th class="px-4 py-3 text-xs">Админ</th>
                    <th class="px-4 py-3 text-xs">Менеджер</th>
                    <th class="px-4 py-3 text-xs">Дата регист.</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($users as $user)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3 text-xs">
                            {{$user->id}}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <a style="text-decoration: underline;" href="{{ route('admin.user-profile', ['user' => $user->id]) }}">{{ $user->name }}</a>
                        </td>
                        <td class="px-4 py-3 text-xs">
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
                            @if ($user->is_bd)
                                <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-700">
                               База данных
                            </span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-xs">
                            @if ($user->id > 1)
                                <input type="checkbox" class="check_click" data-id="{{$user->id}}" data-field="admin" name="admin_{{$user->id}}" {{ ($user->admin) ? "checked" : "" }}/>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-xs">
                            @if ($user->id > 1)
                                <input type="checkbox" class="check_click" data-id="{{$user->id}}" data-field="is_manager" name="manager_{{$user->id}}" {{ ($user->is_manager) ? "checked" : "" }}/>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-xs">
                            {{ date('d.m.Y', strtotime($user->created_at)) }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            {{ $users->links('admin.pagginate') }}
        </div>
