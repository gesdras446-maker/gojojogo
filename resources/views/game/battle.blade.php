@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">@lang('Jogador 1')</div>
                <div class="card-body">
                    <img src="{{ asset('storage/' . $userCard->filepath) }}" alt="{{ $userCard->name }}" width="100%" height="100%">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">@lang('Jogador 2')</div>
                <div class="card-body">
                    <img src="{{ asset('storage/' . $pcCard->filepath) }}" alt="{{ $pcCard->name }}" width="100%" height="100%">
                </div>
            </div>
        </div>
        <div class="col-md-8 mt-5">
            <div class="card">
                <div class="d-grid">
                    <a href="javascript:;" class="btn btn-info btn-lg fs-4">
                        @if($userWin)
                            JOGADOR VENCEU ESTA!!!
                        @elseif(!$draw)
                            JOGADOR PERDEU ESTA!!!
                        @else
                            EMPATE!!!
                        @endif
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-8 mt-5">
            <div class="card">
                <div class="d-grid">
                    <a href="{{ route('game') }}" class="btn btn-primary btn-lg fs-4">@lang('CONTINUAR')</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection