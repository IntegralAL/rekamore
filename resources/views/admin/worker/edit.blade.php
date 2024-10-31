<?php
use Illuminate\Support\Facades\Storage;
?>
@extends('layout.admin', ['title' => 'Админка - Редактирование соискателя'])

@section('content')
    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Соискатель-пользователь: <a style="text-decoration: underline;" href="{{ route('admin.user-profile', ['user' => $worker->user_id]) }}">"{{$worker->users->surname}} {{$worker->users->name_man}} {{$worker->users->surname2}} ({{$worker->user_id}})"</a>
    </h4>
    <form method="POST" action="">
        @csrf
        <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="tabs">
                <input type="radio" name="tab-btn" id="tab-btn-1" value="" checked>
                <label for="tab-btn-1">Общие настройки</label>
                <input type="radio" name="tab-btn" id="tab-btn-2" value="">
                <label for="tab-btn-2">Анкета</label>
                <div id="content-1">

                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Должность</span>
                        <select
                            name="positions_work[]"
                            id="positions_work[]"
                            data-placeholder="Выберите должность"
                            {{--multiple="multiple"--}}
                            class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                        >
                            <option value="{{ null }}">
                                Не выбрано
                            </option>
                            @foreach($job_titles as $job_title)
                                <option value="{{ $job_title->id }}"
                                    @if ($worker?->positions_work && in_array($job_title->id , $worker->positions_work))
                                        selected
                                    @endif
                                >
                                    {{ $job_title->name }} ({{ $job_title->id }})
                                </option>
                            @endforeach
                        </select>
                        @error('positions_work')
                        <span class="text-xs text-red-600 dark:text-red-400">
                            {{ $message }}
                        </span>
                        @enderror
                    </label>
                    <br>
                    <label class="block text-sm">
                        <p class="text-gray-700 dark:text-gray-400" style="float:left; margin-right: 10px">Избранный кандидат </p>
                        <input type="hidden" name="favorite_user" value="0" />
                        <input name="favorite_user" <?= $worker->favorite_user ? "checked" : '';?>
                        class="block  mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray "
                               placeholder="" type="checkbox" value="1"
                        /><br>

                        <p class="text-gray-700 dark:text-gray-400" style="float:left; margin-right: 10px">Срочный кандидат</p>
                        <input type="hidden" name="sroch_user" value="0" />
                        <input name="sroch_user" id="sroch_user" <?= $worker->sroch_user ? "checked" : '';?>
                        class="block  mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray "
                               placeholder=""  type="checkbox" value="1"
                        /><br>

                    </label>
                    <br>
                    <label class="block text-sm">
                        <p class="text-gray-700 dark:text-gray-400" style="float:left; margin-right: 10px">Анкета действительна до <span style="color:#333">{{ $time_end_anketa }}</span></p>

                    </label>
                    <br>
                </div>
                <div id="content-2">
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Email</span>
                        <input name="email" id="email"
                               class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                               placeholder="Почта" value="{{ old('email') ?? $worker->email ?? '' }}"
                        />
                        @error('email')
                        <span class="text-xs text-red-600 dark:text-red-400">
                            {{ $message }}
                        </span>
                        @enderror
                    </label><br>

                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Телефон</span>
                        <input name="telephone" id="telephone"
                               class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                               placeholder="Телефон" value="{{ old('telephone') ?? $worker->telephone ?? '' }}"
                        />
                        @error('telephone')
                        <span class="text-xs text-red-600 dark:text-red-400">
                            {{ $message }}
                        </span>
                        @enderror
                    </label><br>

                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Адрес</span>
                        <input name="address" id="address"
                               class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                               placeholder="Адрес" value="{{ old('address') ?? $worker->address ?? '' }}"
                        />
                        @error('address')
                        <span class="text-xs text-red-600 dark:text-red-400">
                             {{ $message }}
                        </span>
                        @enderror
                    </label><br>

                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Город</span>
                        <input name="city" id="city"
                               class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                               placeholder="Город" value="{{ old('city') ?? $worker->city ?? '' }}"
                        />
                        @error('city')
                        <span class="text-xs text-red-600 dark:text-red-400">
                            {{ $message }}
                        </span>
                        @enderror
                    </label><br>

                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Фото</span>

                        <input name="photo" id="photo" type="file"
                               class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                               placeholder="Фото" value=""
                        />
                        @isset($worker->photo)
                            <img src="<?=asset(Storage::url($worker->photo))?>" width="150"/>
                        @endisset
                        @error('logo')
                        <span class="text-xs text-red-600 dark:text-red-400">
                            {{ $message }}
                        </span>
                        @enderror
                    </label><br>

                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Согласие на рассылку</span>
                        <input type="hidden" name="email_data" value="0" />
                        <input name="email_data" id="email_data" @php if ($worker->email_data) echo "checked"; @endphp
                               placeholder=""
                               type="checkbox"
                               value="1"
                        />
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Об соискателе</span>
                        <textarea name="text" id="text"
                                  class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                                  rows="3"
                                  placeholder="О соискателе"
                        >{{ old('text') ?? $worker->text ?? '' }}</textarea>
                    </label>
                </div>
            </div>
            <br>
            <div class="flex flex-col flex-wrap mb-4 space-y-4 md:flex-row md:items-end md:space-x-4">
                <div>
                    <button type="submit" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Сохранить
                    </button>
                    <a href="{{ route('admin.workers') }}"
                       class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                       style="display: -webkit-inline-box; height: 30px!important;"
                    >Назад</a>
                </div>
            </div>
        </div>
    </form>
@endsection
