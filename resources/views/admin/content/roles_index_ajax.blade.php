<div class="w-full overflow-x-auto">
    <table class="w-full whitespace-no-wrap">
        <thead>
        <tr
            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
        >
            <th class="px-4 py-3 text-xs">№</th>
            <th class="px-4 py-3 text-xs">Раздел</th>
            <th class="px-4 py-3 text-xs">URL-страницы</th>
            <th class="px-4 py-3 text-xs">Админ</th>
            <th class="px-4 py-3 text-xs">Менеджер</th>
            <th class="px-4 py-3 text-xs">Дата регист.</th>
        </tr>
        </thead>
        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        @foreach($roles as $role)
            <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3 text-xs">
                    {{$role->id}}
                </td>
                <td class="px-4 py-3 text-xs">
                    {{$role->name}}
                </td>
                <td class="px-4 py-3 text-xs">
                    {{ $role->url_page }}
                </td>
                <td class="px-4 py-3 text-xs">
                    <input type="checkbox" class="check_click" value="{{$role->id}}" data-field="admin" name="admin_{{$role->id}}" {{ ($role->is_admin) ? "checked" : "" }}/>

                </td>
                <td class="px-4 py-3 text-xs">
                    <input type="checkbox" class="check_click" value="{{$role->id}}" data-field="admin" name="admin_{{$role->id}}" {{ ($role->is_manager) ? "checked" : "" }}/>

                </td>

                <td class="px-4 py-3 text-xs">
                    {{ date('d.m.Y', strtotime($role->created_at)) }}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
    {{$roles->links('admin.pagginate') }}
</div>
