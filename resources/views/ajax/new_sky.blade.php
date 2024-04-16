@foreach($Main_Job as $key => $it_main)
    <div class="vacancies__list-col">
        @include('block_real_new', ['it_main' => $it_main, 'category' => $key])
    </div>
@endforeach
