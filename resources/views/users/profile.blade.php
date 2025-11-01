@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Meu Perfil</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">R$ {{ number_format($user->balance, 2, ',', '.') }}</div>
            <div class="stat-label">Saldo Disponível</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $user->bingoCards()->count() }}</div>
            <div class="stat-label">Cartelas Compradas</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $user->prizes()->count() }}</div>
            <div class="stat-label">Prêmios Ganhos</div>
        </div>
    </div>

    <div class="card" style="margin-top: 2rem;">
        <h2>Informações da Conta</h2>
        <form action="{{ route('user.update-profile') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Nome</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="avatar">Avatar</label>
                <input type="file" id="avatar" name="avatar" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Atualizar Perfil</button>
        </form>
    </div>

    <div style="margin-top: 2rem; display: flex; gap: 1rem;">
        <a href="{{ route('payment.deposit') }}" class="btn btn-gold">Adicionar Créditos</a>
        <a href="{{ route('payment.withdraw') }}" class="btn btn-secondary">Solicitar Saque</a>
        <a href="{{ route('user.game-history') }}" class="btn btn-primary">Histórico de Jogos</a>
        <a href="{{ route('user.transaction-history') }}" class="btn btn-primary">Histórico de Transações</a>
    </div>
</div>
@endsection

