@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card" style="height: 200px">
                <div class="card-header">@lang('Jogador 1')</div>
                <div class="card-body">
                    <a href="javascript:;" class="btn btn-primary btn-lg w-100 
                    h-100 d-inline-flex align-items-center 
                    justify-content-center fs-1">{{ $userCards->count() }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="height: 200px">
                <div class="card-header">@lang('Jogador 2')</div>
                <div class="card-body">
                    <a href="javascript:;" class="btn btn-danger btn-lg w-100 
                    h-100 d-inline-flex align-items-center 
                    justify-content-center fs-1">{{ $pcCards->count() }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-8 mt-5">
            <div class="card">
                <div class="d-grid">
                    <a href="{{ route('game.turn') }}" class="btn btn-primary btn-lg fs-4">@lang('PRÓXIMA RODADA')</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection