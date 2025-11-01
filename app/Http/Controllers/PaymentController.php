<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Mostra página de compra de créditos
     */
    public function showDeposit()
    {
        return view('payments.deposit');
    }

    /**
     * Processa depósito
     */
    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10',
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();

        // Cria transação pendente
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_DEPOSIT,
            'amount' => $validated['amount'],
            'description' => 'Depósito de créditos',
            'status' => Transaction::STATUS_PENDING,
            'payment_method' => $validated['payment_method'],
            'reference' => 'TXN' . time() . rand(1000, 9999),
        ]);

        // Aqui integraria com gateway de pagamento
        // Por enquanto, simula aprovação
        $transaction->update(['status' => Transaction::STATUS_COMPLETED]);
        $user->increment('balance', $validated['amount']);

        return redirect()->route('user.profile')->with('success', 'Créditos adicionados com sucesso!');
    }

    /**
     * Mostra página de saque
     */
    public function showWithdraw()
    {
        return view('payments.withdraw');
    }

    /**
     * Processa saque
     */
    public function withdraw(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:20',
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();

        if ($user->balance < $validated['amount']) {
            return back()->with('error', 'Saldo insuficiente para saque.');
        }

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_WITHDRAW,
            'amount' => $validated['amount'],
            'description' => 'Saque solicitado',
            'status' => Transaction::STATUS_PENDING,
            'payment_method' => $validated['payment_method'],
            'reference' => 'WTH' . time() . rand(1000, 9999),
        ]);

        $user->decrement('balance', $validated['amount']);

        return redirect()->route('user.profile')->with('success', 'Saque solicitado com sucesso! Aguarde processamento.');
    }
}

