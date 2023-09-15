<div class="w-full overflow-x-auto">
    <table class="w-full whitespace-no-wrap">
        <thead>
        <tr
            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
        >
            <th class="px-4 py-3">№</th>
            <th class="px-4 py-3">Юзер (имя/код)</th>
            <th class="px-4 py-3">Интервал времени</th>
            <th class="px-4 py-3">Просмотры</th>
            <th class="px-4 py-3">Сообщения</th>
        </tr>
        </thead>
        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        @foreach($stat as $user)
            <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                    {{$user->id}}
                </td>
                <td class="px-4 py-3">
                    {{ !empty($user->users->name) ? $user->users->name : $user->users->name_man }} ({{ $user->user_id }})
                </td>
                <td class="px-4 py-3">
                    {{ $user->year_month }}
                </td>
                <td class="px-4 py-3">
                    {{ $user->lookin }}
                </td>
                <td class="px-4 py-3">
                    {{ $user->message }}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
    <?=$stat->appends($_GET)->links('admin.pagginate'); ?>
</div>
