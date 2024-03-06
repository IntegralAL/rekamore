@if ($Docs->count())
    @php $i = 0; @endphp
    @foreach($Docs as $it)
        <div style="margin-bottom: 20px" class="cabinet__body-item">
            @if ($i == 0)
                <h3 class="cabinet__subtitle">Сертификаты / документы</h3>
            @endif
            <h4 class="cabinet__h4">Сертификат {{ $i+1 }}</h4>
            <div class="cabinet__inputs">
                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                    <label class="form-group__label">Название сертификата</label>
                    <div class="form-group__item">
                        <input type="text" class="input" value="{{ $it->name }}" disabled>
                    </div>
                </div>
                <div class="cabinet__inputs-item cabinet__inputs-item_fullwidth form-group">
                    <label class="form-group__label">Название сертификата</label>
                    <div class="form-group__item">
                        <input type="text" class="input" value="{{ $it->date_begin }} - {{ $it->end_begin }}" disabled>
                    </div>
                </div>
                <button type="button" class="button button_light">
                    <svg>
                        <use xlink:href="{{ asset('images/sprite.svg#del') }}"></use>
                    </svg>
                    Удалить
                </button>
            </div>
        </div>
        @php $i++ @endphp
    @endforeach
@else
    <div style="margin-bottom: 20px" class="cabinet__body-item">
        <h3 class="cabinet__subtitle">Сертификаты / документы</h3>
        Нет сертификатов
    </div>
@endif
