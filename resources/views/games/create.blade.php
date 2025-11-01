@extends('layouts.app')

@section('title', 'Criar Novo Jogo')

@section('content')
<div class="card" style="max-width: 600px; margin: 2rem auto;">
    <div class="card-header">
        <h2 class="card-title">Criar Novo Jogo</h2>
    </div>

    <form action="{{ route('games.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Nome do Jogo</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="prize_pool">Valor do Prêmio (R$)</label>
            <input type="number" id="prize_pool" name="prize_pool" class="form-control" step="0.01" min="0" value="{{ old('prize_pool') }}" required>
            @error('prize_pool')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="max_players">Máximo de Jogadores</label>
            <input type="number" id="max_players" name="max_players" class="form-control" min="2" value="{{ old('max_players', 50) }}" required>
            @error('max_players')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-gold" style="width: 100%;">Criar Jogo</button>
    </form>
</div>
@endsection

