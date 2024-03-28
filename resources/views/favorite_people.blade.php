@foreach ($favorite_people as $it)
    <option value="{{ $it->id }}">{{ $it->name }}</option>
@endforeach
