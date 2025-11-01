<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'status',
        'prize_pool',
        'max_players',
        'current_players',
        'started_at',
        'finished_at',
        'drawn_numbers',
        'room_code',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'prize_pool' => 'decimal:2',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'drawn_numbers' => 'array',
    ];

    /**
     * Status possíveis do jogo
     */
    const STATUS_WAITING = 'waiting';
    const STATUS_STARTED = 'started';
    const STATUS_FINISHED = 'finished';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Relacionamento com cartelas de bingo
     */
    public function bingoCards()
    {
        return $this->hasMany(BingoCard::class);
    }

    /**
     * Relacionamento com prêmios
     */
    public function prizes()
    {
        return $this->hasMany(Prize::class);
    }
}

