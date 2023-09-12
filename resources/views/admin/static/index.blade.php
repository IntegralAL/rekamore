@extends('layout.admin', ['title' => 'Админка - Страница статистики'])

@section('content')

    <!-- Таблицы -->
    <div class="w-full overflow-hidden rounded-lg shadow-xs">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                <tr
                    class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800"
                >
                    <th class="px-4 py-3">Название</th>
                    <th class="px-4 py-3">Ссылка</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                <tr class="text-gray-700 dark:text-gray-400">
                    <td class="px-4 py-3">
                        <div class="flex items-center text-sm">
                            <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                                <div
                                    class="absolute inset-0 rounded-full shadow-inner"
                                    aria-hidden="true"
                                ></div>
                            </div>
                            <div>
                                <p class="font-semibold">Статистика пользователей</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    Информация о просмотрах и сообщениях пользователей разбитая по месяцам
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <a href="{{ route('admin.static-workers') }}">Ссылка</a>
                    </td>
                </tr>
                <tr class="text-gray-700 dark:text-gray-400">
                    <td class="px-4 py-3">
                        <div class="flex items-center text-sm">
                            <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                                <div
                                    class="absolute inset-0 rounded-full shadow-inner"
                                    aria-hidden="true"
                                ></div>
                            </div>
                            <div>
                                <p class="font-semibold">Статистика вакансий</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    Информация о просмотрах и отликах о вакансиях (по месяцам)
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <a href="{{ route('admin.static-ads') }}">Ссылка</a>
                    </td>
                </tr>

                </tbody>
            </table>
        </div>
    </div>
@endsection
