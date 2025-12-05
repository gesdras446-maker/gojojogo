@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card" style="height: 200px">
                <div class="card-body">
                    <a href="{{ route('game.initialize') }}" class="btn btn-primary btn-lg w-100 
                    h-100 d-inline-flex align-items-center 
                    justify-content-center fs-2">@lang('JOGAR')</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="height: 200px">
                <div class="card-body">
                    <a href="{{ route('cards') }}" class="btn btn-primary btn-lg w-100 
                    h-100 d-inline-flex align-items-center 
                    justify-content-center fs-2">@lang('CARTAS')</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
