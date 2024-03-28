@extends('layout.frontend', ['title' => 'Редактирование вакансии РекаМоре'])

@section('scripts')
    <script>
        console.log('Приближаемся к системе, нас рой тут...');
        $(document).on('change', '#position_id', function() {
            var this_ = $(this);
            var val_ = this_.val();
            var ajax_ = $('#job_title_id');

            console.log('Создания списка людей, которые поднимутся на корабль...');

            $.ajax({
                type: "GET",
                url: "{{ route('employer.selected_people') }}",
                data: "id="+val_,
                success: function (data) {
                    console.log('Ответка пришла');
                    console.log('Список избранных людей создан');
                    ajax_.html(data);
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                error: function (data) {
                    console.log('Обрыв связи');
                    console.log('Error: ' + data);
                }
            });
        });
    </script>
@endsection
@section('content')
    <section class="cabinet">
        <div class="container">
            <ul class="breadcrumbs cabinet__breadcrumbs">
                <li><a href="{{ route('index') }}">Главная</a></li>
                <li><b>Личный кабинет</b></li>
            </ul>
            <div class="cabinet__wrapper">
                <div class="cabinet__side">
                    <div class="cabinet__side-toper">

                            @include('employers.emblema')

                    </div>

                    @include('employers.menu', ['item' => 0])

                </div>

                <form class="cabinet__body" action="{{ route('employer.vacancy_save_me', ['ad_employer' => $Employer->id]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="employer_id" value="{{ $Employer->id }}"/>
                    <div class="cabinet__body-item">
                        <div class="cabinet__descr">
                            <h2 class="title cabinet__title">Редактировать вакансию</h2>
                            <p class="cabinet__text"><b>Данные по вакансии</b></p>
                            <p class="cabinet__text">Все поля обязательны для заполнения *</p>
                        </div>
                    </div>
                    <div class="cabinet__body-item">
                            <h4>Поля для вакансии</h4>
                            <div class="cabinet__inputs">
                                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                    <label class="form-group__label">Название вакансии</label>
                                    <div class="form-group__item">
                                        <input type="text" class="input" name="name" id="name" placeholder="Работа в море" value="{{ old('name') ?? $ad_employer->name ?? '' }}" required>
                                        @error('name')
                                        <span class="text-xs text-red-600 dark:text-red-400">
                                          {{ $message }}
                                    </span>
<<<<<<< HEAD
                                    @enderror
                                </div>
                            </div>

                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Позиция на корабле</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2" name="position_id" id="position_id">
                                            @foreach ($Positions as $it)
                                                <option value="{{ $it->id }}">{{ $it->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('postion_id')
                                        <span class="text-xs text-red-600 dark:text-red-400">
                                              {{ $message }}
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Должность соискателя</label>
                                <div class="form-group__item">
                                    <div class="select">
                                        <select class="js-select2" name="job_title_id" id="job_title_id">
                                            <option value="0"> Выберите должность из списка</option>

                                            @if ($jobs->count())
                                                @foreach($jobs as $j)
                                                    <option value="{{ $j->id }}" @if ($j->id == $ad_employer->id) selected @endif>{{ $j->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('job_title_id')
                                        <span class="text-xs text-red-600">
                                              {{ $message }}
                                        </span>
=======
>>>>>>> 9f5b1d0112e53e85197df30673ccf1f2f4923df1
                                        @enderror
                                    </div>
                                </div>

                                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                    <label class="form-group__label">Телефон</label>
                                    <div class="form-group__item">
                                        <input type="text" class="input" name="telephone" id="telephone" value="{{ old('telephone') ?? $ad_employer->telephone ?? '' }}" placeholder="Свой телефон">
                                        @error('telephone')
                                        <span class="text-xs text-red-600 dark:text-red-400">
                                          {{ $message }}
                                    </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                    <label class="form-group__label">Емайл</label>
                                    <div class="form-group__item">
                                        <input type="text" class="input" name="email" id="email" value="{{ old('email') ?? $ad_employer->email ?? '' }}" placeholder="Своя почту">
                                        @error('email')
                                        <span class="text-xs text-red-600 dark:text-red-400">
                                          {{ $message }}
                                    </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                    <label class="form-group__label">Зарплата среднестатистическая для вакансии</label>
                                    <div class="form-group__item">
                                        <input type="text" class="input" name="salary" id="salary" value="{{ old('salary') ?? $ad_employer->salary ??'' }}" placeholder="Среднестатистическая зарплата">
                                        @error('salary')
                                        <span class="text-xs text-red-600 dark:text-red-400">
                                          {{ $message }}
                                    </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                    <label class="form-group__label">Город посадки</label>
                                    <div class="form-group__item">
                                        <input type="text" class="input" name="city" id="city" value="{{ old('city') ?? $ad_employer->city ?? '' }}" placeholder="Севастополь">
                                        @error('city')
                                        <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                    <label class="form-group__label">Категория (локация)</label>
                                    <div class="form-group__item">
                                        <div class="select">
                                            <select class="js-select2" name="category_id" id="category_id">
                                                @php $i = 1 @endphp
                                                @if ($categories->count())
                                                    @foreach($categories as $j)
                                                        @if ($i == 1) <option> Выберите категорию из списка</option>
                                                        @else
                                                            <option value="{{ $j->id }}" @if ($ad_employer->category_id == $j->id) selected @endif>{{ $j->name }}</option>
                                                        @endif
                                                        @php $i++ @endphp
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('category_id')
                                            <span class="text-xs text-red-600 dark:text-red-400">
                                              {{ $message }}
                                        </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                    <label class="form-group__label">Описание вакансии</label>
                                    <div class="form-group__item">
                                        <textarea class="textarea" name="text" id="text">{{ old('text') ?? $ad_employer->text ?? '' }}</textarea>
                                        @error('text')
                                        <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                        <a class="button cabinet__submit" href="{{ route('employer.vacancy_list') }}">Назад</a>
                        <button type="submit" class="button cabinet__submit">Опубликовать</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    </div>
@endsection
