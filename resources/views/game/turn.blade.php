@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">@lang('Carta')</div>
                <div class="card-body">
                    <img src="{{ asset('storage/' . $card->filepath) }}" alt="{{ $card->name }}" width="100%" height="100%">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">@lang('Escolha o Atributo')</div>
                <div class="card-body">
                    <form action="{{ route('game.battle') }}" method="POST" id="battleForm">
                        @csrf
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault1" value="1">
                            <label class="form-check-label" for="radioDefault1">
                                @lang('Altura'): {{ $card->height }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault2" value="2">
                            <label class="form-check-label" for="radioDefault2">
                                @lang('Peso'): {{ $card->weight }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault3" value="3">
                            <label class="form-check-label" for="radioDefault3">
                                @lang('Força'): {{ $card->strength }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="radioDefault" id="radioDefault4" value="4">
                            <label class="form-check-label" for="radioDefault4">
                                @lang('Magia'): {{ $card->sorcery }}
                            </label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8 mt-5">
            <div class="card">
                <div class="d-grid">
                    <a href="javascript:;" class="btn btn-primary btn-lg fs-4" onclick="document.getElementById('battleForm').submit()">@lang('BATALHAR')</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection