
<div class="w-full overflow-x-auto">
    <table class="w-full whitespace-no-wrap">
        <thead>
        <tr
            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
        >
            <th class="px-4 py-3">№</th>
            <th class="px-4 py-3">Лого</th>
            <th class="px-4 py-3">ФИО/Email/Телефон</th>
            <th class="px-4 py-3">Статус</th>
            <th class="px-4 py-3">% анкеты</th>
            <th class="px-4 py-3">Должность</th>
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
                    @if (isset($user->workers[0]->photo))
                        <div class="flex items-center text-sm">
                            <div
                                class="relative hidden w-8 h-8 mr-3 rounded-full md:block"
                            >
                                <img
                                    class="object-cover w-full h-full rounded-full"
                                    src="{{ asset(Storage::url($user->workers[0]->photo)) }}"
                                    alt=""
                                    loading="lazy"
                                />
                                <div
                                    class="absolute inset-0 rounded-full shadow-inner"
                                    aria-hidden="true"
                                ></div>
                            </div>
                        </div>
                    @else
                        -
                    @endif
                </td>

                <td class="px-4 py-3">
                    <div class="flex items-center text-sm">
                        <div>
                            <p class="font-semibold">
                                @if (isset($user->id))
                                    <a style="text-decoration: underline;" href="{{ route('admin.user-profile', ['user' => $user->id]) }}}">{{ $user->surname }} {{ !empty($user->name_man) ? $user->name_man : $user->name }} {{ $user->surname2 }}</a>
                                @else
                                    {{ $user->surname }} {{ !empty($user->name_man) ? $user->name_man : $user->name }} {{ $user->surname2 }}
                                @endif
                            </p>
                            <p class="font-semibold">{{ empty($user->workers->email) ? $user->email : $user->workers->email }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                {{ empty($user->workers->telephone) ? $user->telephone : $user->workers->telephone }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="px-4 py-3">
                    @if (isset($user->workers[0]->status_work))
                        {{ $status_wor[$user->workers[0]->status_work] }}
                    @else
                        -
                    @endif
                </td>

                <td class="px-4 py-3 text-xs">
                    @if (isset($user->workers[0]->persent_anketa))
                        @if ($user->workers[0]->persent_anketa > 40)
                            <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                    {{$user->workers[0]->persent_anketa}}%
                                    </span>
                        @else
                            <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:text-white dark:bg-orange-600">
                                    {{$user->workers[0]->persent_anketa}}%
                                </span>
                        @endif
                    @else
                        <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:text-white dark:bg-orange-600">
                                    0%
                                </span>
                    @endif
                </td>
                <td class="px-4 py-3 text-sm">
                    @if (isset($user->jobtitles[0]->name))
                        {{ $user->jobtitles[0]->name }}
                    @else
                        Не задана
                    @endif
                </td>
                <td class="px-4 py-3 text-sm">
                    {{ date('d.m.Y h:i:s', strtotime($user->created_at)) }}
                </td>
                <td class="px-4 py-3 text-sm">
                    <!--if ($user->id > 1)-->
                    @if (isset($user->workers[0]->id))
                        <a href="{{ route('admin.worker-profile-edit', ['worker' => $user->workers[0]->id]) }}">Изменить</a>

                @endif
                <!--endif-->
                </td>
            <!--<td class="px-4 py-3 text-sm">
                            @if ($user->id > 1)
                <input type="checkbox" class="checkban" value="{{$user->id}}" name="ban_{{$user->id}}" {{ ($user->is_ban) ? "checked" : "" }}/>
                            @endif
                </td>-->
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
    <?=$users->appends($_GET)->links('admin.pagginate'); ?>
</div>
