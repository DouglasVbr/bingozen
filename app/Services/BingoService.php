<?php

namespace App\Services;

use App\Models\BingoCard;
use App\Models\Game;
use App\Models\Prize;

class BingoService
{
    /**
     * Atualiza números marcados em todas as cartelas do jogo
     */
    public function updateMarkedNumbers(Game $game)
    {
        $drawnNumbers = $game->drawn_numbers ?? [];
        
        if (empty($drawnNumbers)) {
            return;
        }

        $bingoCards = BingoCard::where('game_id', $game->id)
            ->where('is_winner', false)
            ->get();

        foreach ($bingoCards as $card) {
            $cardNumbers = $card->card_numbers;
            $markedNumbers = [];
            
            // Percorre todos os números da cartela
            foreach ($cardNumbers as $column) {
                foreach ($column as $number) {
                    if ($number !== 'FREE' && in_array($number, $drawnNumbers)) {
                        $markedNumbers[] = $number;
                    }
                }
            }
            
            // Se o espaço livre existe, conta como marcado
            if (isset($cardNumbers[2][2]) && $cardNumbers[2][2] === 'FREE') {
                // O FREE já é considerado marcado automaticamente
            }
            
            $card->update(['marked_numbers' => array_unique($markedNumbers)]);
            
            // Verifica se há ganhador
            $this->checkWinner($card, $drawnNumbers);
        }
    }

    /**
     * Verifica se a cartela é vencedora
     */
    public function checkWinner(BingoCard $card, array $drawnNumbers)
    {
        $cardNumbers = $card->card_numbers;
        $winningType = null;
        $prizeAmount = 0;

        // Verifica linha horizontal completa
        for ($row = 0; $row < 5; $row++) {
            $complete = true;
            for ($col = 0; $col < 5; $col++) {
                $number = $cardNumbers[$col][$row] ?? null;
                if ($number !== 'FREE' && !in_array($number, $drawnNumbers)) {
                    $complete = false;
                    break;
                }
            }
            if ($complete && $row === 2) {
                // Linha do meio (com FREE no centro)
                $winningType = Prize::TYPE_LINE;
                $prizeAmount = $card->game->prize_pool * 0.3; // 30% do prêmio
                break;
            } elseif ($complete) {
                // Outras linhas
                $winningType = Prize::TYPE_LINE;
                $prizeAmount = $card->game->prize_pool * 0.3; // 30% do prêmio
                break;
            }
        }

        // Verifica coluna vertical completa
        if (!$winningType) {
            for ($col = 0; $col < 5; $col++) {
                $complete = true;
                for ($row = 0; $row < 5; $row++) {
                    $number = $cardNumbers[$col][$row] ?? null;
                    if ($number !== 'FREE' && !in_array($number, $drawnNumbers)) {
                        $complete = false;
                        break;
                    }
                }
                if ($complete) {
                    $winningType = Prize::TYPE_LINE;
                    $prizeAmount = $card->game->prize_pool * 0.3;
                    break;
                }
            }
        }

        // Verifica diagonal principal
        if (!$winningType) {
            $complete = true;
            for ($i = 0; $i < 5; $i++) {
                $number = $cardNumbers[$i][$i] ?? null;
                if ($number !== 'FREE' && !in_array($number, $drawnNumbers)) {
                    $complete = false;
                    break;
                }
            }
            if ($complete) {
                $winningType = Prize::TYPE_LINE;
                $prizeAmount = $card->game->prize_pool * 0.3;
            }
        }

        // Verifica diagonal secundária
        if (!$winningType) {
            $complete = true;
            for ($i = 0; $i < 5; $i++) {
                $number = $cardNumbers[$i][4 - $i] ?? null;
                if ($number !== 'FREE' && !in_array($number, $drawnNumbers)) {
                    $complete = false;
                    break;
                }
            }
            if ($complete) {
                $winningType = Prize::TYPE_LINE;
                $prizeAmount = $card->game->prize_pool * 0.3;
            }
        }

        // Verifica BINGO COMPLETO (todas as casas)
        if (!$winningType) {
            $complete = true;
            for ($col = 0; $col < 5; $col++) {
                for ($row = 0; $row < 5; $row++) {
                    $number = $cardNumbers[$col][$row] ?? null;
                    if ($number !== 'FREE' && !in_array($number, $drawnNumbers)) {
                        $complete = false;
                        break 2;
                    }
                }
            }
            if ($complete) {
                $winningType = Prize::TYPE_FULL_HOUSE;
                $prizeAmount = $card->game->prize_pool; // Prêmio completo
            }
        }

        // Se encontrou ganhador, marca cartela e cria prêmio
        if ($winningType) {
            $card->update([
                'is_winner' => true,
                'won_at' => now(),
            ]);

            Prize::create([
                'game_id' => $card->game_id,
                'user_id' => $card->user_id,
                'bingo_card_id' => $card->id,
                'amount' => $prizeAmount,
                'type' => $winningType,
                'description' => $winningType === Prize::TYPE_FULL_HOUSE 
                    ? 'Bingo Completo!' 
                    : 'Linha Completa!',
                'paid_at' => now(),
            ]);

            // Adiciona prêmio ao saldo do usuário
            $card->user->increment('balance', $prizeAmount);

            // Cria transação de prêmio
            \App\Models\Transaction::create([
                'user_id' => $card->user_id,
                'type' => \App\Models\Transaction::TYPE_PRIZE,
                'amount' => $prizeAmount,
                'description' => 'Prêmio de bingo: ' . $winningType,
                'status' => \App\Models\Transaction::STATUS_COMPLETED,
                'reference' => 'PRIZE' . time() . rand(1000, 9999),
            ]);
        }

        return $winningType;
    }
}

