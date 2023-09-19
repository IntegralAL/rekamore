@extends('layout.admin', ['title' => 'Админка - Сообщения адмистратора'])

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
                    <th class="px-4 py-3">Текст</th>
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
                            {{$msg->user_from->name}} ({{$msg->user_from->id}})
                        </td>
                        <td class="px-4 py-3">
                            {{$msg->user_to->name}} ({{$msg->user_to->id}})
                        </td>
                        <td class="px-4 py-3">
                            {{$msg->title}}
                            <div class="flex items-center text-sm">
                                <textarea cols="7" style="width:250px;">{{ $msg->text }}</textarea>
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
    </div><br>

    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block2">

        <form method="POST" action="{{ route('admin.admin-messages-post') }}" enctype="multipart/form-data">
            @csrf
            <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <h3 class="text-gray-700 dark:text-gray-400">Отправка сообщения</h3>
                <hr>
                <label for="ad_employer_id" class="block text-sm">
                    <input type="hidden" name="user_id" id="user_id" value="{{ $id_admin }}"/>

                    <span class="text-gray-700 dark:text-gray-400">Кому:</span>

                    <select name="to_user_id" id="to_user_id" class="block change_js mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->id }})</option>
                        @endforeach
                    </select>
                </label><br>

                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400">Заголовок</span>
                    <input name="title" id="title"
                           class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                           placeholder="Заголовок" value="{{ old('title') ?? '' }}"
                    />
                    @error('title')
                    <span class="text-xs text-red-600 dark:text-red-400">
                        {{ $message }}
                    </span>
                    @enderror
                </label><br>

                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400">Текст</span>
                    <textarea class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" name="text" placeholder="Текст" required
                              rows="4">{{ old('text') ?? '' }}</textarea>
                    @error('text')
                    <span class="text-xs text-red-600 dark:text-red-400">
                  {{ $message }}
            </span>
                    @enderror
                </label><br>


                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400">Файл</span>
                    <input type="file" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700
                                  focus:border-purple-400 focus:outline-none focus:shadow-outline-purple
                                  dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                           id="file" name="file">
                    @error('file')
                    <span class="text-xs text-red-600 dark:text-red-400">
                        {{ $message }}
                    </span>
                    @enderror
                </label><br>

                <div class="flex flex-col flex-wrap mb-4 space-y-4 md:flex-row md:items-end md:space-x-4">
                    <div>
                        <button type="submit" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                            Отправить
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
