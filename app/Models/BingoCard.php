<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BingoCard extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'game_id',
        'card_numbers',
        'marked_numbers',
        'price',
        'is_winner',
        'won_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'card_numbers' => 'array',
        'marked_numbers' => 'array',
        'price' => 'decimal:2',
        'is_winner' => 'boolean',
        'won_at' => 'datetime',
    ];

    /**
     * Relacionamento com usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacionamento com jogo
     */
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}

