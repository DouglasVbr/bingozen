<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Adicionar middleware de admin aqui
    }

    /**
     * Dashboard administrativo
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_games' => Game::count(),
            'active_games' => Game::where('status', Game::STATUS_STARTED)->count(),
            'total_transactions' => Transaction::count(),
        ];

        $recentGames = Game::latest()->take(10)->get();
        $recentTransactions = Transaction::latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentGames', 'recentTransactions'));
    }

    /**
     * Lista todos os jogos
     */
    public function games()
    {
        $games = Game::withCount('bingoCards')->latest()->paginate(20);
        return view('admin.games', compact('games'));
    }

    /**
     * Lista todos os usuários
     */
    public function users()
    {
        $users = User::withCount(['bingoCards', 'transactions'])->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    /**
     * Lista todas as transações
     */
    public function transactions()
    {
        $transactions = Transaction::with('user')->latest()->paginate(20);
        return view('admin.transactions', compact('transactions'));
    }

    /**
     * Inicia sorteio de números
     */
    public function drawNumber(Request $request, Game $game)
    {
        if ($game->status !== Game::STATUS_STARTED && $game->status !== Game::STATUS_WAITING) {
            return response()->json([
                'success' => false,
                'message' => 'Jogo não está ativo.',
            ], 400);
        }

        // Se ainda não começou, inicia o jogo
        if ($game->status === Game::STATUS_WAITING) {
            $game->update([
                'status' => Game::STATUS_STARTED,
                'started_at' => now(),
            ]);
        }

        $drawnNumbers = $game->drawn_numbers ?? [];
        
        // Gera número aleatório de 1 a 75
        if (count($drawnNumbers) >= 75) {
            return response()->json([
                'success' => false,
                'message' => 'Todos os números já foram sorteados.',
            ], 400);
        }

        do {
            $number = rand(1, 75);
        } while (in_array($number, $drawnNumbers));

        $drawnNumbers[] = $number;
        $game->update(['drawn_numbers' => $drawnNumbers]);

        // Atualiza números marcados nas cartelas e verifica ganhadores
        $bingoService = new \App\Services\BingoService();
        $bingoService->updateMarkedNumbers($game);

        return response()->json([
            'success' => true,
            'number' => $number,
            'drawn_numbers' => $drawnNumbers,
        ]);
    }

    /**
     * Finaliza jogo e verifica ganhadores
     */
    public function finishGame(Game $game)
    {
        // Verifica ganhadores finais antes de encerrar
        $bingoService = new \App\Services\BingoService();
        $bingoService->updateMarkedNumbers($game);

        $game->update([
            'status' => Game::STATUS_FINISHED,
            'finished_at' => now(),
        ]);

        return back()->with('success', 'Jogo finalizado com sucesso!');
    }
}

