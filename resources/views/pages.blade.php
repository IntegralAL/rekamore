@extends('layout.frontend', ['title' => $page->name.'- РекаМоре'])

@section('scripts')
@endsection

@section('content')
    <section class="thing">
        <div class="container">
            <div class="thing__body">
                <ul class="breadcrumbs thing__breadcrumbs">
                    <li><a href="{{ route('index') }}">Главная</a></li>
                    <li><b>{{ $page->name }}</b></li>
                </ul>
                @isset($page->image)
                    <img src=" {{ asset(Storage::url($page->image)) }}" alt="" class="thing__pic thing__pic_two">
                @endif
                <h1 class="thing__title">{{ $page->name }}</h1>
                <p class="thing__text">{!! $page->anons !!}</p>
                @if ($slug == 'Usloviya-razmescheniya')
                <div class="thing__buttons">
                    <a href="{{ route('shipping_companies') }}" class="button">Список компаний</a>
                </div>
                @endif
            </div>
        </div>
    </section>
    @if ($page->slug !== 'Usloviya-razmescheniya')
    <main class="main">
        <div class="container">
            <div class="main__content">
                <div class="main__content-item">
                        {!! $page->text2 !!}
                </div>
            </div>
        </div>
    </main>
    @else
        <main class="main">
            <div class="container">
                <div class="main__cond">
                    <div class="main__cond-label">
                        На рынке мы с 2020 года.
                        <br>Мы молодая компания, которой важно сделать хороший и востребованный продукт!
                    </div>
                    <div>
                        <h3>За это время нам удалось:</h3>
                        <ul class="main__cond-icons">
                            <li>
                                <span><img src="{{ asset('images/svg/1.svg') }}" alt=""></span>
                                Создать самое крупное сообщество Вконтакте по поиску работы на речноми морском флоте
                            </li>
                            <li>
                                <span><img src="{{ asset('images/svg/2.svg') }}" alt=""></span>
                                Создать самый крупный телеграм канал по поиску работы на речноми морском флоте
                            </li>
                            <li>
                                <span><img src="{{ asset('images/svg/3.svg') }}" alt=""></span>
                                Создать действительно эффективную и удобную базу анкет
                            </li>
                            <li>
                                <span><img src="{{ asset('images/svg/4.svg') }}" alt=""></span>
                                Разместить свою рекламу во многих учебных заведениях нашей страны. Колледжи,вузы, утц, медицинские центры охотно размещают нашу рекламу в своих заведениях
                            </li>
                            <li>
                                <span><img src="{{ asset('images/svg/5.svg') }}" alt=""></span>
                                Подключить к нашему сервису более 120 судоходных компаний России
                            </li>
                            <li>
                                <span><img src="{{ asset('images/svg/6.svg') }}" alt=""></span>
                                Оправдать доверие и ожидание, так как компании заключившие с нами договорв первый раз в 95% случаев остаются довольны сотрудничеством и продлевают договор
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3>Форма обратной связи</h3>
                        <p>Все поля обязательны для заполнения.</p>
                        <form class="callback main__cond-callback" method="POST" action="{{ route('form_feedback') }}">
                            @csrf
                            <div class="callback__body">
                                <input type="text" class="input" name="name" id="name" placeholder="Ваше имя" value="{{ old('name') ?? '' }}" required="">
                                @error('name')
                                <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                @enderror
                                <input type="text" class="input" name="name_company" id="name_company" value="{{ old('name_company') ?? '' }}" placeholder="Название судоходной компании" required="">
                                @error('name_company')
                                <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                @enderror
                                <input type="tel" class="input" name="telephone" id="telephone" value="{{ old('teelphone') ?? '' }}" placeholder="Телефон" required="">
                                @error('telephone')
                                <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                @enderror
                                <input type="email" class="input" name="email" id="email" value="{{ old('email') ?? '' }}" placeholder="Электронная почта" required="">
                                @error('email')
                                <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                @enderror
                            </div>
                            <textarea class="textarea callback__textarea" name="text" id="text" placeholder="Текст сообщения" required="">{{ old('text') ?? '' }}</textarea>
                            <div class="callback__bottom">
                                <label class="checkbox">
                                    <input type="checkbox" name="politik" id="politik" class="checkbox__input" required="">
                                    <span class="checkbox__icon">
                                        <svg>
                                            <use xlink:href="{{ asset('images/sprite.svg#v') }}"></use>
                                        </svg>
                                    </span>
                                    <span class="checkbox__text">
                                        <span>
                                            Я согласен(на) с
                                            <a href="{{ route('page', ['pages' => 'Politika-konfidencialnosti']) }}">Политикой конфиденциальности</a>
                                        </span>
                                    </span>
                                    @error('politik')
                                    <span class="text-xs text-red-600">
                                          {{ $message }}
                                    </span>
                                    @enderror
                                </label>
                                <button type="submit" class="button">Отправить</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    @endif
    </div>
@endsection
