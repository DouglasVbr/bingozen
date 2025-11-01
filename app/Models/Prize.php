<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prize extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'game_id',
        'user_id',
        'bingo_card_id',
        'amount',
        'type',
        'description',
        'paid_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Tipos de prêmio
     */
    const TYPE_LINE = 'line';
    const TYPE_FULL_HOUSE = 'full_house';
    const TYPE_SPECIAL = 'special';

    /**
     * Relacionamento com jogo
     */
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Relacionamento com usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacionamento com cartela
     */
    public function bingoCard()
    {
        return $this->belongsTo(BingoCard::class);
    }
}

