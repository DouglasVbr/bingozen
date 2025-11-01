<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Prize;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    /**
     * Mostra ranking de jogadores
     */
    public function index()
    {
        // Ranking por prêmios ganhos
        $topWinners = User::withCount(['prizes'])
            ->orderBy('prizes_count', 'desc')
            ->take(10)
            ->get();

        // Ranking por saldo total ganho em prêmios
        $topEarners = User::select('users.*')
            ->selectRaw('COALESCE(SUM(prizes.amount), 0) as total_prizes')
            ->leftJoin('prizes', 'users.id', '=', 'prizes.user_id')
            ->groupBy('users.id')
            ->orderBy('total_prizes', 'desc')
            ->take(10)
            ->get();

        // Ranking por mais cartelas compradas
        $topPlayers = User::withCount(['bingoCards'])
            ->orderBy('bingo_cards_count', 'desc')
            ->take(10)
            ->get();

        return view('ranking.index', compact('topWinners', 'topEarners', 'topPlayers'));
    }
}

