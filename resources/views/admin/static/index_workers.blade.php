@extends('layout.admin', ['title' => 'Админка - Работники статистика'])

@section('script')
    <script>
        $(document).ready(function() {
            $(document).on('change', '.change_js', function () {
                var user_id = $('#user_id');
                var user_id_value = user_id.val();
                var year_month = $('#year_month');
                var year_month_value = year_month.val();
                var ajax_block = $('#ajax_block');

                $.ajax({
                    type: "GET",
                    url: "{{ url()->full()}}",
                    data: "user_id=" + user_id_value + "&year_month=" + year_month_value,
                    success: function (data) {
                        console.log('Обновление таблицы работников ');
                        //data = JSON.parse(data);
                        console.log(data);
                        ajax_block.html(data);
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    error: function (data) {
                        console.log('Error: ' + data);
                    }
                });
            });
        });
    </script>
@endsection

@section('search')
   <!-- <div class="absolute inset-y-0 flex items-center pl-2">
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
                placeholder="Искать..."
                aria-label="Search"
            /></div>
        <div style="float: left">
            <button type="submit" class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple">Искать</button>
        </div>
    </form>-->
@endsection

@section('content')
    <div>
        <label for="user_id" class="block text-sm">
            <span class="text-gray-700 dark:text-gray-400">Пользователи</span>
        </label>
        <select name="user_id" id="user_id" class="block change_js mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
            <option value="0">Все</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ !empty($user->name) ? $user->name : $user->name_man }} ({{ $user->id }})</option>
            @endforeach
        </select>
        <label for="year_month" class="block text-sm">
            <span class="text-gray-700 dark:text-gray-400">Периоды</span>
        </label>
        <select name="year_month" id="year_month" class="block change_js mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
            <option value="0">Все</option>
            @foreach($periods as $period)
                <option value="{{ $period->year_month }}">{{ $period->year_month }}</option>
            @endforeach
        </select><br>
    </div>
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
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
</div>


@endsection
