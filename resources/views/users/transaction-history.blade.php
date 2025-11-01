@extends('layouts.app')

@section('title', 'Histórico de Transações')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Histórico de Transações</h1>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: var(--light-gray);">
                <th style="padding: 1rem; text-align: left;">Tipo</th>
                <th style="padding: 1rem; text-align: left;">Valor</th>
                <th style="padding: 1rem; text-align: left;">Status</th>
                <th style="padding: 1rem; text-align: left;">Data</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr style="border-bottom: 1px solid var(--gray);">
                    <td style="padding: 1rem;">
                        @if($transaction->type == 'deposit')
                            <span style="color: var(--baby-blue);">💰 Depósito</span>
                        @elseif($transaction->type == 'withdraw')
                            <span style="color: var(--gray);">💸 Saque</span>
                        @elseif($transaction->type == 'purchase')
                            <span style="color: var(--gold);">🛒 Compra</span>
                        @else
                            <span style="color: var(--gold);">🏆 Prêmio</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        <span style="font-weight: bold; {{ $transaction->type == 'deposit' || $transaction->type == 'prize' ? 'color: green;' : 'color: red;' }}">
                            {{ $transaction->type == 'deposit' || $transaction->type == 'prize' ? '+' : '-' }}
                            R$ {{ number_format($transaction->amount, 2, ',', '.') }}
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        @if($transaction->status == 'completed')
                            <span style="color: green;">✓ Concluído</span>
                        @elseif($transaction->status == 'pending')
                            <span style="color: orange;">⏳ Pendente</span>
                        @else
                            <span style="color: red;">✗ Cancelado</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding: 2rem; text-align: center; color: var(--gray);">
                        Nenhuma transação encontrada.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $transactions->links() }}
</div>
@endsection

