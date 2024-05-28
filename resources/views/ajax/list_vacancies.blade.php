@php $i = ($Query->currentPage() * $Query->perPage() - $Query->count() - 1) @endphp

@foreach ($Query as $Q)
    @foreach ($Reclama as $Rec)
        @if ($Rec->position == $i)
            <div class="main__vacancies-thing">
                @if (!empty($Rec->image))
                    <img src="{{ asset(Storage::url($Rec->image)) }}" alt="{{ $Rec->title }}" class="main__vacancies-thing-pic">
                @else
                    <img src="{{ asset('images/default_ship.jpg') }}" alt="{{ $Rec->title }}" class="main__vacancies-thing-pic">
                @endif
                <div class="main__vacancies-thing-body">
                    <h2>{{ $Rec->title }}</h2>
                    <div class="main__vacancies-thing-scroll">
                        {!! $Rec->text !!}
                    </div>
                    <a href="{{ $Rec->link }}" class="button">Узнать больше</a>
                </div>
            </div>
        @endif
    @endforeach
    <div class="main__vacancies-item main__employer-page-two-item">

        <a href="{{ route('list-vacancies', ['categories' => $categories->id]) }}" class="back main__employer-page-two-item-back">
            <svg>
                <use xlink:href="{{ asset('images/sprite.svg#back') }}"></use>
            </svg>
            <span>
                                Вернуться к списку вакансий
                        </span>
        </a>

        <div class="main__employer-page-two-item-toper">
            @if (!empty($Q->employer->logo))
                <img src="{{ asset(Storage::url($Q->employer->logo)) }}" alt="{{ $Q->employer->name }}">
            @else
                <img src="{{ asset('images/default_ship.jpg') }}" alt="{{ $Rec->title }}" class="main__vacancies-thing-pic">
            @endif
            <span>@if (isset($Q->employer->name_company)) {{ $Q->employer->name_company }} @else Не определена @endif</span>
        </div>

        <div class="main__employer-page-two-item-text">
            <div class="main__employer-page-two-item-text-name">
                <h3>@if (!empty($Q->name)) {{ $Q->name }}@else Не указано @endif </h3>
            </div>
            <!--Судоходная компания ведет набор
            специалистов на следующие должности:</div>
        <div class="main__employer-page-two-item-text-links">
        if (isset($Q->jobs))
            foreach ($Q->jobs as $key => $j)
                <a>“{ $j->name }}” <!--– з/п от if (isset($Q->jobs_code[$key]->min_salary)) { $Q->jobs_code[$key]->min_salary }} endif - if (isset($Q->jobs_code[$key]->max_salary)) { $Q->jobs_code[$key]->max_salary }} endif рублей (на руки)-->
            <!--  </a>
          endforeach
      endif
     </div>-->
        </div>

        <div class="main__employer-page-two-item-text">
            <div class="main__employer-page-two-item-text-name">Мы предлагаем:</div>
            <div class="main__employer-page-two-item-text-body">
                {!! $Q->text !!}
            </div>
        </div>
        <!--<div class="main__employer-page-two-item-text">
            <div class="main__employer-page-two-item-text-name">Наши ожидания:</div>
            <div class="main__employer-page-two-item-text-body">
                !! $Q->description !!}
            </div>
        </div>
        <div class="main__employer-page-two-item-text">
            <div class="main__employer-page-two-item-text-name">Резюме направляйте на почту:</div>
            <div class="main__employer-page-two-item-text-body">
                !! $Q->contacts_emails !!}
            </div>
        </div>
        <div class="main__employer-page-two-item-text">
            <div class="main__employer-page-two-item-text-name">Или звоните:</div>
            <div class="main__employer-page-two-item-text-body">
                !! $Q->contacts_telephones !!}
            </div>
        </div>
        -->

        <div class="main__employer-page-two-item-tags">
            @if (!empty($Q->jobs_code[0]->position_ship))
                <span class="main__employer-page-two-item-tag"> #{{ $Q->jobs_code[0]->position_ship }}</span>
            @else
                @if (isset($Q->jobs))
                    @foreach ($Q->jobs as $key => $j)
                        <span class="main__employer-page-two-item-tag"> #{{ $j->name }}</span>
                    @endforeach
                @endif
            @endif
        </div>

        <div class="main__employer-page-two-item-buttons">
            @guest
                <button type="button" data-fancybox data-src="#question" data-options='{"touch":false,"autoFocus":false}'
                        class="button main__employer-page-two-item-button">Откликнуться</button>
            @else
                @if (App\Classes\StatusUser::Status()==1)
                    <button type="button" data-fancybox data-src="#send" data-vacancy="{{ $Q->id }}" data-uid="{{ $uid }}" data-tuid="{{ $Q->employer->user_id }}"  data-options='{"touch":false,"autoFocus":false}'
                            class="button main__employer-page-two-item-button js_send_it_button">Откликнуться</button>
                @else
                    <button type="button" data-fancybox data-src="#send2" data-vacancy="{{ $Q->id }}" data-uid="{{ $uid }}" data-tuid="{{ $Q->employer->user_id }}"  data-options='{"touch":false,"autoFocus":false}'
                            class="button main__employer-page-two-item-button js_send_it_button">Откликнуться</button>
                @endif
            @endguest
            <a href="{{ route('vacancie', ['vacancy' => $Q->id]) }}" class="button button_light main__employer-page-two-item-button">Подробнее</a>
        </div>
        <div class="main__employer-page-two-item-bottom">
            <div class="main__employer-page-two-item-bottom-date">{{ date('d.m.Y H:i:s', strtotime($Q->created_at)) }}</div>
            <button type="button" data-val="{{ $Q->id }}"  class="like main__employer-page-two-item-bottom-like js-toggle js_vacancy_favorites <?=App\Classes\Cookies_vacancy::selected_vacancy($Q->id);?>">
                <svg>
                    <use xlink:href="{{ asset('images/sprite.svg#heart') }}"></use>
                </svg>
            </button>
        </div>
    </div>
    @php $i++ @endphp
@endforeach
<div style="margin-top: 20px">
    {{ $Query->appends($_GET)->links('paginate') }}
</div><!-- конец -->
