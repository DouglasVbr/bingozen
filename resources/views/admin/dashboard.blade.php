@extends('layouts.app')

@section('title', 'Painel Administrativo')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Painel Administrativo</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Total de Usuários</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_games'] }}</div>
            <div class="stat-label">Total de Jogos</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['active_games'] }}</div>
            <div class="stat-label">Jogos Ativos</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_transactions'] }}</div>
            <div class="stat-label">Total de Transações</div>
        </div>
    </div>

    <div style="margin-top: 2rem; display: flex; gap: 1rem;">
        <a href="{{ route('admin.games') }}" class="btn btn-primary">Gerenciar Jogos</a>
        <a href="{{ route('admin.users') }}" class="btn btn-primary">Gerenciar Usuários</a>
        <a href="{{ route('admin.transactions') }}" class="btn btn-primary">Ver Transações</a>
    </div>
</div>
@endsection

