@extends('layouts.app')

@section('title', 'Gerenciar Usuários')

@section('content')
<div class="card">
    <div class="card-header">
        <h1 class="card-title">Gerenciar Usuários</h1>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: var(--light-gray);">
                <th style="padding: 1rem; text-align: left;">Nome</th>
                <th style="padding: 1rem; text-align: left;">E-mail</th>
                <th style="padding: 1rem; text-align: left;">Saldo</th>
                <th style="padding: 1rem; text-align: left;">Cartelas</th>
                <th style="padding: 1rem; text-align: left;">Transações</th>
                <th style="padding: 1rem; text-align: left;">Cadastro</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr style="border-bottom: 1px solid var(--gray);">
                    <td style="padding: 1rem;">{{ $user->name }}</td>
                    <td style="padding: 1rem;">{{ $user->email }}</td>
                    <td style="padding: 1rem;">R$ {{ number_format($user->balance, 2, ',', '.') }}</td>
                    <td style="padding: 1rem;">{{ $user->bingo_cards_count }}</td>
                    <td style="padding: 1rem;">{{ $user->transactions_count }}</td>
                    <td style="padding: 1rem;">{{ $user->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 2rem; text-align: center; color: var(--gray);">
                        Nenhum usuário encontrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection

