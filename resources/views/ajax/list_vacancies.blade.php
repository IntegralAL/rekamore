@if ($Query->count())
@foreach ($Query as $Q)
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
        @if (isset($Q->employer))
            <img src="{{ asset(Storage::url($Q->employer->logo)) }}" alt="{{ $Q->employer->name }}">
        @endif
        <span>@if (!empty($Q->name)) {{ $Q->name }} @endif</span>
    </div>
    <div class="main__employer-page-two-item-text">
        <div class="main__employer-page-two-item-text-name">Судоходная компания ведет набор
            специалистов на следующие должности:</div>
        <div class="main__employer-page-two-item-text-links">
            @if (isset($Q->jobs))
                @foreach ($Q->jobs as $key => $j)
                    <a>“{{ $j->name }}” – з/п от @if (isset($Q->jobs_code[$key]->min_salary)) {{ $Q->jobs_code[$key]->min_salary }} @endif - @if (isset($Q->jobs_code[$key]->max_salary)) {{ $Q->jobs_code[$key]->max_salary }} @endif рублей (на руки)</a>
                @endforeach
            @endif
        </div>
    </div>
    <div class="main__employer-page-two-item-text">
        <div class="main__employer-page-two-item-text-name">Мы предлагаем:</div>
        <div class="main__employer-page-two-item-text-body">
            {!! $Q->text !!}
        </div>
    </div>
    <div class="main__employer-page-two-item-text">
        <div class="main__employer-page-two-item-text-name">Наши ожидания:</div>
        <div class="main__employer-page-two-item-text-body">
            {!! $Q->description !!}
        </div>
    </div>
    <div class="main__employer-page-two-item-text">
        <div class="main__employer-page-two-item-text-name">Резюме направляйте на почту:</div>
        <div class="main__employer-page-two-item-text-body">
            {!! $Q->contacts_emails !!}
        </div>
    </div>
    <div class="main__employer-page-two-item-text">
        <div class="main__employer-page-two-item-text-name">Или звоните:</div>
        <div class="main__employer-page-two-item-text-body">
            {!! $Q->contacts_telephones !!}
        </div>
    </div>
    <div class="main__employer-page-two-item-tags">
        @if (isset($Q->jobs))
            @foreach ($Q->jobs as $key => $j)
                <span class="main__employer-page-two-item-tag">#{{ $j->name }}</span>
            @endforeach
        @endif
    </div>
    <div class="main__employer-page-two-item-buttons">
        <button type="button"
                class="button main__employer-page-two-item-button">Откликнуться</button>
        <a href="{{ route('vacancie', ['vacancy' => $Q->id]) }}" class="button button_light main__employer-page-two-item-button">Подробнее</a>
    </div>
    <div class="main__employer-page-two-item-bottom">
        <div class="main__employer-page-two-item-bottom-date">{{ date('d.m.Y H:i:s', strtotime($Q->created_at)) }}</div>
        <button type="button" data-val="{{ $Q->id }}"  class="like main__employer-page-two-item-bottom-like js-toggle <?=App\Classes\Cookies_vacancy::selected_vacancy($Q->id);?>">
            <svg>
                <use xlink:href="{{ asset('images/sprite.svg#heart') }}"></use>
            </svg>
        </button>
    </div>
</div>
@endforeach
<div style="margin-top: 20px">
    {{ $Query->appends($_GET)->links('paginate') }}
</div>
@else
    <div class="main__vacancies-item main__employer-page-two-item">
           Нет вакансий по данному запросу
    </div>
@endif
