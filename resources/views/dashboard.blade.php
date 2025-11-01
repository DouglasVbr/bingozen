@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Dashboard</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">R$ {{ number_format(Auth::user()->balance, 2, ',', '.') }}</div>
            <div class="stat-label">Saldo Disponível</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ Auth::user()->bingoCards()->count() }}</div>
            <div class="stat-label">Cartelas Compradas</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ Auth::user()->prizes()->count() }}</div>
            <div class="stat-label">Prêmios Ganhos</div>
        </div>
    </div>

    <div style="margin-top: 2rem;">
        <h2>Jogos Disponíveis</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
            @php
                $games = \App\Models\Game::where('status', 'waiting')
                    ->orWhere('status', 'started')
                    ->latest()
                    ->take(6)
                    ->get();
            @endphp

            @forelse($games as $game)
                <div class="card">
                    <h3>{{ $game->name }}</h3>
                    <p><strong>Prêmio:</strong> R$ {{ number_format($game->prize_pool, 2, ',', '.') }}</p>
                    <p><strong>Jogadores:</strong> {{ $game->current_players }}/{{ $game->max_players }}</p>
                    <a href="{{ route('games.show', $game) }}" class="btn btn-primary">Entrar</a>
                </div>
            @empty
                <p>Nenhum jogo disponível no momento.</p>
            @endforelse
        </div>
    </div>

    <div style="margin-top: 2rem; display: flex; gap: 1rem;">
        <a href="{{ route('games.index') }}" class="btn btn-primary">Ver Todos os Jogos</a>
        <a href="{{ route('user.profile') }}" class="btn btn-gold">Meu Perfil</a>
    </div>
</div>
@endsection

