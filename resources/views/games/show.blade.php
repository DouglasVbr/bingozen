@extends('layouts.app')

@section('title', $game->name)

@section('content')
<div class="game-room">
    <div class="card" style="grid-column: 1 / -1;">
        <div class="card-header">
            <h2 class="card-title">{{ $game->name }} - Sala: {{ $game->room_code }}</h2>
            <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <span class="game-status status-{{ $game->status }}">
                    @if($game->status == 'waiting')
                        ⏳ Aguardando
                    @elseif($game->status == 'started')
                        🎲 Em Andamento
                    @else
                        ✅ Finalizado
                    @endif
                </span>
            </div>
        </div>

        <div style="margin-top: 2rem;">
            <h3 style="color: var(--gold); margin-bottom: 1rem;">🎲 Números Sorteados</h3>
            <div class="drawn-numbers" id="drawn-numbers-container">
                @if($game->drawn_numbers)
                    @foreach($game->drawn_numbers as $number)
                        <div class="drawn-number">{{ $number }}</div>
                    @endforeach
                @else
                    <p>Nenhum número sorteado ainda.</p>
                @endif
            </div>
            <div style="margin-top: 1rem;">
                <strong>Total sorteados: <span id="total-drawn">{{ count($game->drawn_numbers ?? []) }}</span>/75</strong>
            </div>
        </div>
    </div>

    <div class="card" style="grid-column: 1 / -1;">
        <h3 style="color: var(--gold);">🎴 Suas Cartelas</h3>
        @forelse($userCards as $card)
            <div class="bingo-card-wrapper" data-card-id="{{ $card->id }}">
                @if($card->is_winner)
                    <div class="winner-badge">🏆 GANHADOR!</div>
                @endif
                <div class="bingo-card">
                    <div class="bingo-header">
                        <div class="bingo-letter">B</div>
                        <div class="bingo-letter">I</div>
                        <div class="bingo-letter">N</div>
                        <div class="bingo-letter">G</div>
                        <div class="bingo-letter">O</div>
                    </div>
                    @php
                        $cardNumbers = $card->card_numbers;
                        $markedNumbers = $card->marked_numbers ?? [];
                    @endphp
                    @for($row = 0; $row < 5; $row++)
                        @for($col = 0; $col < 5; $col++)
                            @php
                                $number = $cardNumbers[$col][$row] ?? null;
                                $isMarked = $number === 'FREE' || in_array($number, $markedNumbers);
                                $isFree = $number === 'FREE';
                            @endphp
                            <div class="bingo-cell {{ $isFree ? 'free' : '' }} {{ $isMarked ? 'marked' : '' }}" 
                                 data-number="{{ $number }}" 
                                 data-row="{{ $row }}" 
                                 data-col="{{ $col }}">
                                {{ $number }}
                            </div>
                        @endfor
                    @endfor
                </div>
            </div>
        @empty
            <p>Você não tem cartelas nesta partida.</p>
            <form action="{{ route('games.purchase-card', $game) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-gold">Comprar Cartela (R$ 10,00)</button>
            </form>
        @endforelse
    </div>

    <div class="card">
        <h3>ℹ️ Informações do Jogo</h3>
        <div style="margin-bottom: 1rem;">
            <p><strong>Prêmio:</strong> <span style="color: var(--gold); font-size: 1.2rem;">R$ {{ number_format($game->prize_pool, 2, ',', '.') }}</span></p>
            <p><strong>Jogadores:</strong> {{ $game->current_players }}/{{ $game->max_players }}</p>
            <p><strong>Status:</strong> 
                <span class="status-{{ $game->status }}">
                    {{ ucfirst($game->status) }}
                </span>
            </p>
            @if($game->started_at)
                <p><strong>Iniciado em:</strong> {{ $game->started_at->format('d/m/Y H:i') }}</p>
            @endif
        </div>

        @if(count($userCards) == 0)
            <form action="{{ route('games.purchase-card', $game) }}" method="POST" style="margin-top: 1rem;">
                @csrf
                <button type="submit" class="btn btn-gold" style="width: 100%;">Comprar Cartela (R$ 10,00)</button>
            </form>
        @endif

        <div style="margin-top: 2rem;">
            <a href="{{ route('ranking') }}" class="btn btn-primary" style="width: 100%;">Ver Ranking</a>
        </div>
    </div>

    <div class="card chat-container">
        <h3>💬 Chat da Sala</h3>
        <div class="chat-messages" id="chat-messages">
            <p style="color: var(--gray);">Carregando mensagens...</p>
        </div>
        <form id="chat-form" class="chat-form">
            @csrf
            <input type="hidden" name="game_id" value="{{ $game->id }}">
            <input type="text" name="message" id="chat-input" class="form-control" placeholder="Digite sua mensagem..." maxlength="500" required>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
const gameId = {{ $game->id }};
let lastMessageId = 0;

// Atualiza dados do jogo (números e cartelas)
function updateGameData() {
    fetch(`/games/${gameId}/data`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Atualiza números sorteados
                const drawnContainer = document.getElementById('drawn-numbers-container');
                if (data.game.drawn_numbers && data.game.drawn_numbers.length > 0) {
                    drawnContainer.innerHTML = data.game.drawn_numbers.map(num => 
                        `<div class="drawn-number">${num}</div>`
                    ).join('');
                    document.getElementById('total-drawn').textContent = data.game.drawn_numbers.length;
                }

                // Verifica se há novos ganhadores
                data.user_cards.forEach(cardData => {
                    const cardWrapper = document.querySelector(`[data-card-id="${cardData.id}"]`);
                    if (cardData.is_winner && cardWrapper && !cardWrapper.querySelector('.winner-badge')) {
                        const badge = document.createElement('div');
                        badge.className = 'winner-badge';
                        badge.textContent = '🏆 GANHADOR!';
                        cardWrapper.insertBefore(badge, cardWrapper.firstChild);
                        
                        // Notificação de vitória
                        alert('🎉 PARABÉNS! Você ganhou! Prêmio adicionado ao seu saldo!');
                    }
                });
            }
        })
        .catch(err => console.error('Erro ao atualizar dados do jogo:', err));
}

// Carrega mensagens do chat
function loadChatMessages() {
    fetch(`/chat/messages?game_id=${gameId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('chat-messages');
                container.innerHTML = '';
                
                if (data.messages.length === 0) {
                    container.innerHTML = '<p style="color: var(--gray);">Nenhuma mensagem ainda. Seja o primeiro!</p>';
                } else {
                    data.messages.forEach(msg => {
                        const msgDiv = document.createElement('div');
                        msgDiv.className = 'chat-message';
                        msgDiv.innerHTML = `<strong>${msg.user_name}:</strong> ${msg.message} <span style="font-size: 0.8rem; color: var(--gray);">${msg.created_at}</span>`;
                        container.appendChild(msgDiv);
                    });
                    container.scrollTop = container.scrollHeight;
                    if (data.messages.length > 0) {
                        lastMessageId = data.messages[data.messages.length - 1].id;
                    }
                }
            }
        })
        .catch(err => console.error('Erro ao carregar mensagens:', err));
}

// Envia mensagem no chat
document.getElementById('chat-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('/chat/send', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('chat-input').value = '';
            loadChatMessages();
        }
    })
    .catch(err => console.error('Erro ao enviar mensagem:', err));
});

// Atualizações periódicas
if ({{ $game->status === 'started' ? 'true' : 'false' }}) {
    setInterval(updateGameData, 3000);
}
setInterval(loadChatMessages, 2000);

// Carrega mensagens inicialmente
loadChatMessages();
</script>
@endpush
@endsection

