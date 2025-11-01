@extends('layouts.app')

@section('title', 'Gerenciar Jogos')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Gerenciar Jogos</h1>
        <a href="{{ route('games.create') }}" class="btn btn-gold">Criar Novo Jogo</a>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: var(--light-gray);">
                <th style="padding: 1rem; text-align: left;">Nome</th>
                <th style="padding: 1rem; text-align: left;">Sala</th>
                <th style="padding: 1rem; text-align: left;">Prêmio</th>
                <th style="padding: 1rem; text-align: left;">Jogadores</th>
                <th style="padding: 1rem; text-align: left;">Status</th>
                <th style="padding: 1rem; text-align: left;">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($games as $game)
                <tr style="border-bottom: 1px solid var(--gray);">
                    <td style="padding: 1rem;">{{ $game->name }}</td>
                    <td style="padding: 1rem;">{{ $game->room_code }}</td>
                    <td style="padding: 1rem;">R$ {{ number_format($game->prize_pool, 2, ',', '.') }}</td>
                    <td style="padding: 1rem;">{{ $game->current_players }}/{{ $game->max_players }}</td>
                    <td style="padding: 1rem;">{{ ucfirst($game->status) }}</td>
                    <td style="padding: 1rem;">
                        <a href="{{ route('games.show', $game) }}" class="btn btn-primary" style="padding: 0.5rem 1rem;">Ver</a>
                        @if($game->status == 'started')
                            <button onclick="drawNumber({{ $game->id }})" class="btn btn-gold" style="padding: 0.5rem 1rem;">Sortear Número</button>
                            <form action="{{ route('admin.games.finish', $game) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Finalizar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 2rem; text-align: center; color: var(--gray);">
                        Nenhum jogo encontrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $games->links() }}
</div>

@push('scripts')
<script>
function drawNumber(gameId) {
    fetch(`/admin/games/${gameId}/draw-number`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Número sorteado: ' + data.number);
            location.reload();
        }
    });
}
</script>
@endpush
@endsection

