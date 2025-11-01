@extends('layouts.app')

@section('title', 'Ranking de Jogadores')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">🏆 Ranking de Jogadores</h1>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <!-- Ranking por Prêmios Ganhos -->
        <div class="card">
            <h2 style="color: var(--gold); margin-bottom: 1rem;">🥇 Mais Prêmios</h2>
            <ol style="list-style: none; padding: 0;">
                @forelse($topWinners as $index => $user)
                    <li style="padding: 1rem; margin-bottom: 0.5rem; background: var(--light-gray); border-radius: 5px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-weight: bold; color: var(--gold); font-size: 1.2rem;">#{{ $index + 1 }}</span>
                            <strong>{{ $user->name }}</strong>
                        </div>
                        <span style="color: var(--baby-blue); font-weight: bold;">{{ $user->prizes_count }} prêmios</span>
                    </li>
                @empty
                    <li style="color: var(--gray);">Nenhum jogador ainda.</li>
                @endforelse
            </ol>
        </div>

        <!-- Ranking por Valor Ganho -->
        <div class="card">
            <h2 style="color: var(--gold); margin-bottom: 1rem;">💰 Maiores Ganhadores</h2>
            <ol style="list-style: none; padding: 0;">
                @forelse($topEarners as $index => $user)
                    <li style="padding: 1rem; margin-bottom: 0.5rem; background: var(--light-gray); border-radius: 5px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-weight: bold; color: var(--gold); font-size: 1.2rem;">#{{ $index + 1 }}</span>
                            <strong>{{ $user->name }}</strong>
                        </div>
                        <span style="color: var(--gold); font-weight: bold;">R$ {{ number_format($user->total_prizes ?? 0, 2, ',', '.') }}</span>
                    </li>
                @empty
                    <li style="color: var(--gray);">Nenhum jogador ainda.</li>
                @endforelse
            </ol>
        </div>

        <!-- Ranking por Participação -->
        <div class="card">
            <h2 style="color: var(--gold); margin-bottom: 1rem;">🎮 Mais Ativos</h2>
            <ol style="list-style: none; padding: 0;">
                @forelse($topPlayers as $index => $user)
                    <li style="padding: 1rem; margin-bottom: 0.5rem; background: var(--light-gray); border-radius: 5px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-weight: bold; color: var(--gold); font-size: 1.2rem;">#{{ $index + 1 }}</span>
                            <strong>{{ $user->name }}</strong>
                        </div>
                        <span style="color: var(--baby-blue); font-weight: bold;">{{ $user->bingo_cards_count }} cartelas</span>
                    </li>
                @empty
                    <li style="color: var(--gray);">Nenhum jogador ainda.</li>
                @endforelse
            </ol>
        </div>
    </div>

    <div style="margin-top: 2rem; text-align: center;">
        <a href="{{ route('games.index') }}" class="btn btn-primary">Voltar para os Jogos</a>
    </div>
</div>
@endsection

