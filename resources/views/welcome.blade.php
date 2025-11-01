@extends('layouts.app')

@section('title', 'Bem-vindo ao BingoZen')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">🎲 Bem-vindo ao BingoZen!</h1>
    </div>
    <div style="text-align: center; padding: 2rem;">
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">
            O jogo de bingo online mais divertido! Ganhe prêmios incríveis e se divirta com outros jogadores.
        </p>
        
        @guest
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('register') }}" class="btn btn-gold">Criar Conta</a>
                <a href="{{ route('login') }}" class="btn btn-primary">Entrar</a>
            </div>
        @else
            <a href="{{ route('games.index') }}" class="btn btn-gold" style="font-size: 1.2rem; padding: 1rem 2rem;">
                Começar a Jogar!
            </a>
        @endguest
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ \App\Models\Game::where('status', 'started')->count() }}</div>
        <div class="stat-label">Jogos Ativos</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ \App\Models\User::count() }}</div>
        <div class="stat-label">Jogadores</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">R$ {{ number_format(\App\Models\Game::sum('prize_pool'), 2, ',', '.') }}</div>
        <div class="stat-label">Prêmios Disponíveis</div>
    </div>
</div>
@endsection

