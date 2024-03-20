@if ($message = Session::get('success'))
    <div class="notify">
        <svg>
            <use xlink:href="{{ asset('images/sprite.svg#i') }}"></use>
        </svg>
        <span>{{ $message }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="notify">
        <svg>
            <use xlink:href="{{ asset('images/sprite.svg#i') }}"></use>
        </svg>
        <span id="mess_arr" name="mess_arr">
            @foreach ($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </span>
    </div>
@endif


