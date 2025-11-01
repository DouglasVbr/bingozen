@extends('layouts.app')

@section('title', 'Transações')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Todas as Transações</h1>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: var(--light-gray);">
                <th style="padding: 1rem; text-align: left;">Usuário</th>
                <th style="padding: 1rem; text-align: left;">Tipo</th>
                <th style="padding: 1rem; text-align: left;">Valor</th>
                <th style="padding: 1rem; text-align: left;">Status</th>
                <th style="padding: 1rem; text-align: left;">Referência</th>
                <th style="padding: 1rem; text-align: left;">Data</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr style="border-bottom: 1px solid var(--gray);">
                    <td style="padding: 1rem;">{{ $transaction->user->name }}</td>
                    <td style="padding: 1rem;">{{ ucfirst($transaction->type) }}</td>
                    <td style="padding: 1rem;">R$ {{ number_format($transaction->amount, 2, ',', '.') }}</td>
                    <td style="padding: 1rem;">{{ ucfirst($transaction->status) }}</td>
                    <td style="padding: 1rem;">{{ $transaction->reference }}</td>
                    <td style="padding: 1rem;">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 2rem; text-align: center; color: var(--gray);">
                        Nenhuma transação encontrada.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $transactions->links() }}
</div>
@endsection

