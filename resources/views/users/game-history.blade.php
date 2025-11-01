@extends('layouts.app')

@section('title', 'Histórico de Jogos')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Histórico de Jogos</h1>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: var(--light-gray);">
                <th style="padding: 1rem; text-align: left;">Jogo</th>
                <th style="padding: 1rem; text-align: left;">Data</th>
                <th style="padding: 1rem; text-align: left;">Valor Pago</th>
                <th style="padding: 1rem; text-align: left;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bingoCards as $card)
                <tr style="border-bottom: 1px solid var(--gray);">
                    <td style="padding: 1rem;">{{ $card->game->name ?? 'Jogo Removido' }}</td>
                    <td style="padding: 1rem;">{{ $card->created_at->format('d/m/Y H:i') }}</td>
                    <td style="padding: 1rem;">R$ {{ number_format($card->price, 2, ',', '.') }}</td>
                    <td style="padding: 1rem;">
                        @if($card->is_winner)
                            <span style="color: var(--gold); font-weight: bold;">🏆 Ganhou!</span>
                        @else
                            <span style="color: var(--gray);">Não ganhou</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding: 2rem; text-align: center; color: var(--gray);">
                        Nenhum jogo encontrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $bingoCards->links() }}
</div>
@endsection

