<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\BingoCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    /**
     * Mostra lista de jogos disponíveis
     */
    public function index()
    {
        $games = Game::where('status', Game::STATUS_WAITING)
            ->orWhere('status', Game::STATUS_STARTED)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('games.index', compact('games'));
    }

    /**
     * Mostra sala de jogo específica
     */
    public function show(Game $game)
    {
        $userCards = BingoCard::where('user_id', Auth::id())
            ->where('game_id', $game->id)
            ->get();

        // Atualiza números marcados nas cartelas do usuário
        if ($game->drawn_numbers && count($game->drawn_numbers) > 0) {
            $bingoService = new \App\Services\BingoService();
            $bingoService->updateMarkedNumbers($game);
            // Recarrega as cartelas atualizadas
            $userCards = BingoCard::where('user_id', Auth::id())
                ->where('game_id', $game->id)
                ->get();
        }

        return view('games.show', compact('game', 'userCards'));
    }

    /**
     * API: Retorna dados atualizados do jogo
     */
    public function getGameData(Game $game)
    {
        $userCards = BingoCard::where('user_id', Auth::id())
            ->where('game_id', $game->id)
            ->get();

        // Atualiza números marcados
        if ($game->drawn_numbers && count($game->drawn_numbers) > 0) {
            $bingoService = new \App\Services\BingoService();
            $bingoService->updateMarkedNumbers($game);
            $userCards = BingoCard::where('user_id', Auth::id())
                ->where('game_id', $game->id)
                ->get();
        }

        $game->refresh();

        return response()->json([
            'success' => true,
            'game' => [
                'id' => $game->id,
                'status' => $game->status,
                'drawn_numbers' => $game->drawn_numbers ?? [],
                'current_players' => $game->current_players,
            ],
            'user_cards' => $userCards->map(function($card) {
                return [
                    'id' => $card->id,
                    'card_numbers' => $card->card_numbers,
                    'marked_numbers' => $card->marked_numbers ?? [],
                    'is_winner' => $card->is_winner,
                ];
            }),
        ]);
    }

    /**
     * Cria nova partida (admin)
     */
    public function create()
    {
        return view('games.create');
    }

    /**
     * Armazena nova partida
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'prize_pool' => 'required|numeric|min:0',
            'max_players' => 'required|integer|min:2',
        ]);

        $game = Game::create([
            'name' => $validated['name'],
            'prize_pool' => $validated['prize_pool'],
            'max_players' => $validated['max_players'],
            'current_players' => 0,
            'status' => Game::STATUS_WAITING,
            'room_code' => $this->generateRoomCode(),
            'drawn_numbers' => [],
        ]);

        return redirect()->route('games.show', $game)->with('success', 'Jogo criado com sucesso!');
    }

    /**
     * Compra cartela para o jogo
     */
    public function purchaseCard(Request $request, Game $game)
    {
        $user = Auth::user();
        $cardPrice = 10.00; // Preço padrão da cartela

        if ($user->balance < $cardPrice) {
            return back()->with('error', 'Saldo insuficiente para comprar cartela.');
        }

        if ($game->status !== Game::STATUS_WAITING && $game->status !== Game::STATUS_STARTED) {
            return back()->with('error', 'Este jogo não está mais aceitando novas cartelas.');
        }

        if ($game->current_players >= $game->max_players) {
            return back()->with('error', 'Jogo lotado. Não é possível comprar mais cartelas.');
        }

        $cardNumbers = $this->generateCardNumbers();
        $bingoCard = BingoCard::create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'card_numbers' => $cardNumbers,
            'marked_numbers' => [],
            'price' => $cardPrice,
            'is_winner' => false,
        ]);

        // Deduz saldo do usuário
        $user->decrement('balance', $cardPrice);

        // Cria transação de compra
        \App\Models\Transaction::create([
            'user_id' => $user->id,
            'type' => \App\Models\Transaction::TYPE_PURCHASE,
            'amount' => $cardPrice,
            'description' => 'Compra de cartela - Jogo: ' . $game->name,
            'status' => \App\Models\Transaction::STATUS_COMPLETED,
            'reference' => 'CARD' . time() . rand(1000, 9999),
        ]);

        // Atualiza contador de jogadores
        $game->increment('current_players');

        return back()->with('success', 'Cartela comprada com sucesso!');
    }

    /**
     * Gera números aleatórios para cartela
     */
    private function generateCardNumbers()
    {
        $numbers = [];
        $columns = [
            range(1, 15),   // B
            range(16, 30),  // I
            range(31, 45),  // N
            range(46, 60),  // G
            range(61, 75),  // O
        ];

        foreach ($columns as $index => $column) {
            $selected = array_rand($column, 5);
            $columnNumbers = [];
            foreach ($selected as $key) {
                $columnNumbers[] = $column[$key];
            }
            $numbers[] = $columnNumbers;
        }

        // Posição central sempre marcada (N - coluna 2, linha 2)
        $numbers[2][2] = 'FREE';

        return $numbers;
    }

    /**
     * Gera código único da sala
     */
    private function generateRoomCode()
    {
        return strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
    }
}
