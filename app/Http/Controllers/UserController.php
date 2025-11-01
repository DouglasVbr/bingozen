<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Mostra perfil do usuário
     */
    public function profile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    /**
     * Atualiza perfil do usuário
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Perfil atualizado com sucesso!');
    }

    /**
     * Mostra histórico de jogos
     */
    public function gameHistory()
    {
        $user = Auth::user();
        $bingoCards = $user->bingoCards()
            ->with('game')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('users.game-history', compact('bingoCards'));
    }

    /**
     * Mostra histórico de transações
     */
    public function transactionHistory()
    {
        $user = Auth::user();
        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('users.transaction-history', compact('transactions'));
    }
}

