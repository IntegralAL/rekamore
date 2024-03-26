@foreach ($BigFlot as $key => $flot)
    <div class="vacancies__list-col">
        @include('block_real', ['flot' => $flot, 'position' => $Position[$key]])
    </div>
@endforeach
