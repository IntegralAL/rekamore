@extends('layout.admin', ['title' => 'Админка - Сообщения'])

@section('script')
@endsection

@section('search')
    <!--<div class="absolute inset-y-0 flex items-center pl-2">
        <svg
            class="w-4 h-4"
            aria-hidden="true"
            fill="currentColor"
            viewBox="0 0 20 20"
        >
            <path
                fill-rule="evenodd"
                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                clip-rule="evenodd"
            ></path>
        </svg>
    </div>
    <form action="" method="POST">
        <div style="float:left;"><input
                class="w-full pl-8 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:focus:shadow-outline-gray dark:focus:placeholder-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
                style="width: 400px"
                type="text"
                placeholder="Искать компанию или вакансию"
                aria-label="Search"
            /></div>
        <div style="float: left">
            <button type="submit" class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple">Поиск</button>
        </div>
    </form>-->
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
                    <th class="px-4 py-3">Заголовок</th>
                    <th class="px-4 py-3">Отклик</th>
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
                        <td class="px-4 py-3">
                            {{$msg->title}}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <div>
                                @if ($msg->response->count())
                                    Да
                                @else
                                    Нет
                                @endif
                                </div>
                            </div>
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
