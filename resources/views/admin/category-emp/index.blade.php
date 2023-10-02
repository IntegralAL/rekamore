@extends('layout.admin', ['title' => 'Админка - Категории работодателей'])

@section('script')

@endsection

@section('search')

@endsection

@section('content')

    <a href="{{ route('admin.category-emp.create') }}" style="width: 175px" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
        Добавить категорию
    </a>
    <br>
    <div class="w-full overflow-hidden rounded-lg shadow-xs" id="ajax_block">

        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">№</th>
                    <th class="px-4 py-3">Название категории</th>
                    <th class="px-4 py-3">Дата создания</th>
                    <th class="px-4 py-3">Редактировать</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                @foreach($category as $cat)
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            {{$cat->id}}
                        </td>
                        <td class="px-4 py-3">
                            {{$cat->name}}
                        </td>
                        <td class="px-4 py-3">
                            {{$cat->created_at}}
                        </td>
                        <td class="px-4 py-3 text-sm_">
                            <form action="{{ route('admin.category-emp.destroy', ['category_emp' => $cat->id]) }}" method="POST">
                                <a href="{{ route('admin.category-emp.edit', ['category_emp' => $cat->id]) }}">Изменить</a> |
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
            <?=$category->appends($_GET)->links('admin.pagginate'); ?>
        </div>
    </div>
@endsection
