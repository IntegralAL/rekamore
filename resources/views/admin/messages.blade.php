@extends('layout.admin', ['title' => 'Админка - Сообщения'])

@section('script')
@endsection

@section('search')
   @include('admin.find_message')
@endsection

@section('content')
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">От юзера</th>
                    <th class="px-4 py-3">К юзеру</th>
                    <th class="px-4 py-3" style="display:none">Отклик</th>
                    <th class="px-4 py-3">Читать</th>
                    <th class="px-4 py-3">Дата</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($Msgs as $msg)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            {{$msg->id}}
                        </td>
                        <td class="px-4 py-3">
                        @if (isset($msg->user_from->id))
                            {{$msg->user_from->name}} ({{$msg->user_from->id}})
                        @else
                             Пользователь удален
                        @endif
                        </td>
                        <td class="px-4 py-3">
                        @if (isset($msg->user_to->id))
                            {{$msg->user_to->name}} ({{$msg->user_to->id}})
                        @else
                            Пользователь удален
                        @endif
                        </td>
                        <td class="px-4 py-3" style="display:none">
                            <div class="flex items-center text-sm">
                                <div>
                                @if (true) //$msg->response->count())
                                    Да
                                @else
                                    Нет
                                @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <a style="text-decoration: underline;"  href="{{ route('admin.read-message', ['message' => $msg->id]) }}">Читать</a>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ $msg->created_at }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <?=$Msgs->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection
