<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Envia mensagem no chat
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'game_id' => 'nullable|exists:games,id',
        ]);

        $message = Message::create([
            'user_id' => Auth::id(),
            'game_id' => $validated['game_id'] ?? null,
            'message' => $validated['message'],
            'is_global' => empty($validated['game_id']),
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'user_name' => $message->user->name,
                'message' => $message->message,
                'created_at' => $message->created_at->format('H:i:s'),
            ],
        ]);
    }

    /**
     * Busca mensagens do chat
     */
    public function getMessages(Request $request)
    {
        $gameId = $request->get('game_id');
        
        $query = Message::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(50);

        if ($gameId) {
            $query->where(function($q) use ($gameId) {
                $q->where('game_id', $gameId)
                  ->orWhere('is_global', true);
            });
        } else {
            $query->where('is_global', true);
        }

        $messages = $query->get()->reverse()->values();

        return response()->json([
            'success' => true,
            'messages' => $messages->map(function($msg) {
                return [
                    'id' => $msg->id,
                    'user_name' => $msg->user->name,
                    'message' => $msg->message,
                    'created_at' => $msg->created_at->format('H:i:s'),
                ];
            }),
        ]);
    }
}

