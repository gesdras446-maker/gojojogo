@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <a href="{{ route('home') }}" class="btn btn-primary">@lang('Tela Inicial')</a>
            <a href="{{ route('card.create') }}" class="btn btn-primary">@lang('Criar Nova Carta')</a>
            <div class="card mt-2">
                <div class="card-header">{{ __('Cartas Cadastradas') }} ({{ $cards->count() }})</div>

                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">@lang('Carta')</th>
                                <th scope="col">@lang('Altura')</th>
                                <th scope="col">@lang('Peso')</th>
                                <th scope="col">@lang('Força')</th>
                                <th scope="col">@lang('Magia')</th>
                                <th scope="col">@lang('Ativa?')</th>
                                <th scope="col">@lang('Ações')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cards as $card)
                                <tr>
                                    <th scope="row">
                                        <img height="150" 
                                        src="{{ asset('storage/' . $card->filepath) }}" 
                                        alt="{{ $card->name }}">
                                    </th>
                                    <td>{{ $card->name }}</td>
                                    <td>{{ $card->height }}</td>
                                    <td>{{ $card->weight }}</td>
                                    <td>{{ $card->strength }}</td>
                                    <td>{{ $card->sorcery }}</td>
                                    <td>{{ $card->active ? 'Sim' : 'Não' }}</td>
                                    <td>
                                        {{-- cores botões Bootstrap
                                        primary: Azul
                                        danger: Vermelho
                                        warning: Amarelo
                                        success: Verde
                                        info: Azul Claro --}}
                                        <a href="{{ route('card.update', ['card' => $card->id]) }}" class="btn btn-primary">@lang('Editar')</a>
                                        <form action="{{ route('card.delete', ['card' => $card->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">@lang('Excluir')</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection