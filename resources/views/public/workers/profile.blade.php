@extends('layouts.app', ['title' => 'Профиль пользователя - '.$worker->users->name_man.'('.$worker->users->id.')'])

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Профиль пользователя - {{$worker->users->name_man}}({{$worker->users->id}})</div>
                    <div class="card-body">
                        <p>Имя: {{ $worker->users->name_man }}</p>
                        <p>Фамилия: {{ $worker->users->surname }}</p>
                        <p>Отчество: {{ $worker->users->surname2 }}</p>
                        <br>

                        @if (isset($stat[0]))

                            <p>Количество просмотров: {{ $stat[0]->lookin}}</p>
                            <p>Количество сообщений: {{ $stat[0]->message}}</p>

                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
