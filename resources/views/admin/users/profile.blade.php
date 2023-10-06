@extends('layout.admin', ['title' => 'Админка - Профиль '.$user->name])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Личные данные пользователя "{{$user->name}} ({{$user->id}})"
    </h4>
    <form method="POST" action="">
        @csrf
        <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Имя/Псевдоним/Имя компании</span>
                <input name="name" id="name"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                       placeholder="Псевдоним для админки" value="{{ old('name') ?? $user->name ?? '' }}"
                />
                @error('name')
                <span class="text-xs text-red-600 dark:text-red-400">
                  {{ $message }}
            </span>
                @enderror
            </label><br>

            <!--<label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Email</span>
                <input name="email" id="email"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                       placeholder="Почта" value="{{ old('email') ?? $user->email ?? '' }}"
                />
                @error('email')
                <span class="text-xs text-red-600 dark:text-red-400">
                  {{ $message }}
            </span>
                @enderror
            </label><br>-->

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Телефон</span>
                <input name="telephone" id="telephone"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                       placeholder="Телефон" value="{{ old('telephone') ?? $user->telephone ?? '' }}"
                />
                @error('telephone')
                <span class="text-xs text-red-600 dark:text-red-400">
                  {{ $message }}
            </span>
                @enderror
            </label><br>

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Фамилия</span>
                <input name="surname" id="surname"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                       placeholder="Фамилия" value="{{ old('surname') ?? $user->surname ?? '' }}"
                />
                @error('surname')
                <span class="text-xs text-red-600 dark:text-red-400">
                  {{ $message }}
            </span>
                @enderror
            </label><br>

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Имя человека</span>
                <input name="name_man" id="name_man"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                       placeholder="Имя человека" value="{{ old('name_man') ?? $user->name_man ?? '' }}"
                />
                @error('name_man')
                <span class="text-xs text-red-600 dark:text-red-400">
                  {{ $message }}
            </span>
                @enderror
            </label><br>

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Отчество</span>
                <input name="surname2" id="surname2"
                       class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                       placeholder="Отчество" value="{{ old('surname2') ?? $user->surname2 ?? '' }}"
                />
                @error('surname2')
                <span class="text-xs text-red-600 dark:text-red-400">
                  {{ $message }}
            </span>
                @enderror
            </label><br>



            <div class="flex flex-col flex-wrap mb-4 space-y-4 md:flex-row md:items-end md:space-x-4">
                <div>
                    <button type="submit" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Сохранить
                    </button>
                    <!--<a href="{{ route('admin.users') }}"
                       class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                       style="display: -webkit-inline-box; height: 30px!important;"
                    >Назад</a>-->
                    @if ($visible==true)
                        <a href="{{$link}}"
                           class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                           style="display: -webkit-inline-box; height: 30px!important;">
                            {{ $caption }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>
@endsection
