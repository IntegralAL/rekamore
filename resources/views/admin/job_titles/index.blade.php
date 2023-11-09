@extends('layout.admin', ['title' => 'Админка - Справочник Должности'])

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
                placeholder="Искать..."
                aria-label="Search"
            /></div>
        <div style="float: left">
            <button type="submit" class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple">Искать</button>
        </div>
    </form>-->
@endsection

@section('content')
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">
        <div class="w-full overflow-x-auto">
            <a class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple" href="{{ route('admin.job-titles.create') }}">Создать должность</a><br><br>
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Родитель</th>
                    <th class="px-4 py-3">Должность</th>
                    <th class="px-4 py-3">Сортировка</th>
                    <th class="px-4 py-3">Дата создания</th>
                    <th class="px-4 py-3">Изменить</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($Jobs as $job)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3 text-xs">
                            {{$job->id}}
                        </td>
                        <td class="px-4 py-3 text-xs">
                         @if (empty($job->parent->id))
                             Не задан
                         @else
                             {{ mb_strimwidth($job->parent->name, 0, 35, "...") }}({{$job->parent->id}})
                         @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ mb_strimwidth($job->name, 0, 35, "...") }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{$job->sort}}
                        </td>
                        <td class="px-4 py-3 text-sm text-xs">
                            {{ $job->created_at }}
                        </td>
                        <td class="px-4 py-3 text-sm_ text-xs">
                            <form action="{{ route('admin.job-titles.destroy', ['job_title' => $job->id]) }}" method="POST">
                                <a href="{{ route('admin.job-titles.edit', ['job_title' => $job->id]) }}">Изменить</a> |
                                @csrf
                                @method('DELETE')
                                <input class="btn btn-danger" type="submit" value="Удалить"/>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <?=$Jobs->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection
