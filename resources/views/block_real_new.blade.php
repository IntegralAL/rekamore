@php $colors = Array('#F4C4C2', '#FBF1C8', '#ECFDEF', '#F3ECF6', '#ECFDEF');
 $i = 0;
 $k = 0;
@endphp
@if (count($it_main) > 0)
    @foreach ($it_main as $cat)
       @if ($k == 0)
           <div class="vacancies__list-label">{{ $category }}</div>
       @endif

           <a href="{{ route('list-vacancies', ['job' => $cat['id_job']]) }}" class="vacancies__item">
                <span style="border-color:{{$colors[$i]}}">
                    <b>{{ $cat['jn'] }}</b>
                    <i>Вакансий: <span>{{ $cat['cnt'] }}</span></i>
                </span>
            </a>

        @php
            $i++;
            $k++;
            if ($i > 4) {$i = 0;}
        @endphp
    @endforeach
@else
    <div class="vacancies__list-label">{{ $category }}</div>
    <a class="vacancies__item">
        <span style="border-color:{{$colors[1]}}">
            <b>Тут нет информации</b>
        </span>
    </a>
@endif
