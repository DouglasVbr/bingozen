@extends('layouts.app')

@section('title', 'Jogos Disponíveis')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Jogos Disponíveis</h1>
    </div>

    @forelse($games as $game)
        <div class="card" style="margin-bottom: 1rem;">
            <h3>{{ $game->name }}</h3>
            <p><strong>Sala:</strong> {{ $game->room_code }}</p>
            <p><strong>Prêmio:</strong> R$ {{ number_format($game->prize_pool, 2, ',', '.') }}</p>
            <p><strong>Jogadores:</strong> {{ $game->current_players }}/{{ $game->max_players }}</p>
            <p><strong>Status:</strong> 
                @if($game->status == 'waiting')
                    <span style="color: var(--baby-blue);">Aguardando</span>
                @elseif($game->status == 'started')
                    <span style="color: var(--gold);">Em Andamento</span>
                @else
                    <span style="color: var(--gray);">Finalizado</span>
                @endif
            </p>
            <a href="{{ route('games.show', $game) }}" class="btn btn-primary">Entrar na Sala</a>
        </div>
    @empty
        <p>Nenhum jogo disponível no momento.</p>
    @endforelse

    {{ $games->links() }}
</div>
@endsection

