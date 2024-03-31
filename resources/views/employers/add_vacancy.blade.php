@extends('layout.frontend', ['title' => 'Добавление вакансии РекаМоре'])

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

                    @include('employers.menu', ['item' => 2])

                </div>

                <form class="cabinet__body" action="{{ route('employer.vac_save') }}" method="POST">
                    @csrf
                    <input type="hidden" name="employer_id" value="{{ $Employer[0]->id }}"/>
                    <div class="cabinet__body-item">
                        <div class="cabinet__descr">
                            <h2 class="title cabinet__title">Разместить вакансию</h2>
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
                                    <input type="text" class="input" name="name" id="name" placeholder="Работа в море" value="{{ old('name') ?? $Employer[0]->name ?? '' }}" required>
                                    @error('name')
                                    <span class="text-xs text-red-600 dark:text-red-400">
                                          {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                                <label class="form-group__label">Телефон</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" name="telephone" id="telephone" value="{{ old('telephone') ?? $Employer[0]->telephone ?? '' }}" placeholder="Свой телефон">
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
                                    <input type="text" class="input" name="email" id="email" value="{{ old('email') ?? $Employer[0]->email ?? '' }}" placeholder="Своя почту">
                                    @error('email')
                                    <span class="text-xs text-red-600 dark:text-red-400">
                                          {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group" style="display:none">
                                <label class="form-group__label">Зарплата среднестатистическая для вакансии</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" name="salary" id="salary" value="0" placeholder="Среднестатистическая зарплата">
                                    @error('salary')
                                    <span class="text-xs text-red-600 dark:text-red-400">
                                          {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group" style="display:none">
                                <label class="form-group__label">Город посадки</label>
                                <div class="form-group__item">
                                    <input type="text" class="input" name="city" id="city" value="{{ old('city') ?? $Employer[0]->city ?? '' }}" placeholder="Севастополь">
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
                                                    @if ($i == 1) <option selected> Выберите категорию из списка</option>
                                                    @else
                                                        <option value="{{ $j->id }}">{{ $j->name }}</option>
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
                                    <textarea class="textarea" name="text" id="text">{{ $Employer[0]->text ?? '' }}</textarea>
                                    @error('text')
                                    <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="button cabinet__submit">Опубликовать</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    </div>
@endsection
