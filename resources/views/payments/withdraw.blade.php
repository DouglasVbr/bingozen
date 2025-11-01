@extends('layouts.app')

@section('title', 'Solicitar Saque')

@section('content')
<div class="card" style="max-width: 600px; margin: 2rem auto;">
    <div class="card-header">
        <h2 class="card-title">Solicitar Saque</h2>
    </div>

    <form action="{{ route('payment.withdraw') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="amount">Valor (Mínimo: R$ 20,00)</label>
            <input type="number" id="amount" name="amount" class="form-control" step="0.01" min="20" max="{{ Auth::user()->balance }}" required>
            @error('amount')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="payment_method">Método de Recebimento</label>
            <select id="payment_method" name="payment_method" class="form-control" required>
                <option value="">Selecione...</option>
                <option value="pix">PIX</option>
                <option value="bank_transfer">Transferência Bancária</option>
            </select>
            @error('payment_method')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-secondary" style="width: 100%;">Solicitar Saque</button>
    </form>

    <div style="margin-top: 2rem; padding: 1rem; background: var(--light-gray); border-radius: 5px;">
        <h3>Saldo Disponível</h3>
        <p style="font-size: 1.5rem; font-weight: bold; color: var(--gold);">
            R$ {{ number_format(Auth::user()->balance, 2, ',', '.') }}
        </p>
    </div>
</div>
@endsection

