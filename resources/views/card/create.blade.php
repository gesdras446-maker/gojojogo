@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('cards') }}" class="btn btn-primary mb-2">@lang('Voltar')</a>
            <div class="card">
                <div class="card-header">{{ isset($card) ? __('Editar Carta') : __('Criar Nova Carta') }}</div>

                <div class="card-body">
                    <form enctype="multipart/form-data" method="POST">
                        @csrf
                        @isset($card)
                            @method('PATCH')
                        @endisset
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                @lang('Nome da Carta')</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $card->name ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="height" class="form-label">
                                @lang('Altura')</label>
                            <input type="number" step="0.01" class="form-control" id="height" name="height" value="{{ old('height', $card->height ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="weight" class="form-label">
                                @lang('Peso')</label>
                            <input type="number" step="0.01" class="form-control" id="weight" name="weight" value="{{ old('weight', $card->weight ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="strength" class="form-label">
                                @lang('Força')</label>
                            <input type="number" class="form-control" id="strength" name="strength" value="{{ old('strength', $card->strength ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="sorcery" class="form-label">
                                @lang('Magia')</label>
                            <input type="number" class="form-control" id="sorcery" name="sorcery" value="{{ old('sorcery', $card->sorcery ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">@lang('Imagem da Carta')</label>
                            <input class="form-control" type="file" id="file" name="file">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">@lang('Salvar')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
