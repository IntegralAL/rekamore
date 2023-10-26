<div class="w-full overflow-x-auto">
    <table class="w-full whitespace-no-wrap">
        <thead>
        <tr
            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
        >
            <th class="px-4 py-3">№</th>
            <th class="px-4 py-3">Имя в админке/Заголовок</th>
            <th class="px-4 py-3">Позиция</th>
            <th class="px-4 py-3">Клики</th>
            <th class="px-4 py-3">Редактировать</th>
        </tr>
        </thead>
        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        @foreach($reclames as $reclame)
            <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                    {{$reclame->id}}
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center text-sm">
                        <div>
                            <p class="font-semibold">
                                {{$reclame->name}}
                            </p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                {{$reclame->title}}
                            </p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                {{$reclame->link}}
                            </p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3">
                    {{$reclame->position}}
                </td>

                <td class="px-4 py-3">
                    {{$reclame->col_vo_click}}
                </td>
                <td class="px-4 py-3 text-sm_">
                    <form action="{{ route('admin.delete-reclames', ['reclame' => $reclame->id]) }}" method="POST">
                        <a href="{{ route('admin.edit-reclames', ['reclame' => $reclame->id]) }}" style="float:left">Изменить |</a>
                        @csrf
                        @method('DELETE')
                        @if ($reclame->is_hidden)
                            <img class="btn-eye" name="btn_close_{{$reclame->id}}" data-status="close" data-id="{{$reclame->id}}" src="{{asset('/assets/img/close-eye.png')}}" style="width:25px; float:left; margin: 0px 5px 0px 5px; cursor: pointer;" />
                        @else
                            <img class="btn-eye" name="btn_open_{{$reclame->id}}" data-status="open" data-id="{{$reclame->id}}" src="{{asset('/assets/img/open-eye.png')}}" style="width:25px; float: left; margin: 0px 5px 0px 5px; cursor: pointer;"/>
                        @endif

                        <a @click="openModal" style="cursor: pointer;" data-reclame="{{$reclame->id}}" class="btn_del btn btn-danger">| Удалить</a>
                        <!--<input class="btn btn-danger" type="submit" style="float:left" value="Удалить"/>-->
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
    <?=$reclames->appends($_GET)->links('admin.pagginate'); ?>
</div>


