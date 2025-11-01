@extends('layouts.app')

@section('title', 'Adicionar Créditos')

@section('content')
<div class="card" style="max-width: 600px; margin: 2rem auto;">
    <div class="card-header">
        <h2 class="card-title">Adicionar Créditos</h2>
    </div>

    <form action="{{ route('payment.deposit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="amount">Valor (Mínimo: R$ 10,00)</label>
            <input type="number" id="amount" name="amount" class="form-control" step="0.01" min="10" required>
            @error('amount')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="payment_method">Método de Pagamento</label>
            <select id="payment_method" name="payment_method" class="form-control" required>
                <option value="">Selecione...</option>
                <option value="credit_card">Cartão de Crédito</option>
                <option value="debit_card">Cartão de Débito</option>
                <option value="pix">PIX</option>
                <option value="bank_transfer">Transferência Bancária</option>
            </select>
            @error('payment_method')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-gold" style="width: 100%;">Confirmar Depósito</button>
    </form>

    <div style="margin-top: 2rem; padding: 1rem; background: var(--light-gray); border-radius: 5px;">
        <h3>Saldo Atual</h3>
        <p style="font-size: 1.5rem; font-weight: bold; color: var(--gold);">
            R$ {{ number_format(Auth::user()->balance, 2, ',', '.') }}
        </p>
    </div>
</div>
@endsection

