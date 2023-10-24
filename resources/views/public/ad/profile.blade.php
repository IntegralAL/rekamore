@extends('layouts.app', ['title' => 'Вакансия работодателя - '])

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Вакансия работодателя - {{$ad_employer->name}}({{$ad_employer->id}})</div>
                    <div class="card-body">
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
