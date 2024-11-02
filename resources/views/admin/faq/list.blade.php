@extends('layout.admin', ['title' => 'Админка - Страница статистики'])

@section('content')

    <a href="{{ route('admin.faq.create') }}" style="width: 200px" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
        Добавить вопрос/ответ
    </a>
    <br>
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">

        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Вопрос</th>
                        <th class="px-4 py-3">Дата создания</th>
                        <th class="px-4 py-3"></th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach($questions as $question)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3">
                                {{$question->id}}
                            </td>
                            <td class="px-4 py-3">
                                {{$question->question}}
                            </td>
                            <td class="px-4 py-3">
                                {{$question->created_at}}
                            </td>
                            <td class="px-4 py-3 text-sm_">
                                <a href="{{ route('admin.faq.edit', ['id' => $question->id]) }}">Изменить</a>
                            </td>
                            <td class="px-4 py-3 text-sm_">
                                <a href="{{ route('admin.faq.destroy', ['id' => $question->id]) }}">Удалить</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
