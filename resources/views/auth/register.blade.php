@extends('layouts.app')

@section('title', 'Registrar')

@section('content')
<div class="card" style="max-width: 500px; margin: 2rem auto;">
    <div class="card-header">
        <h2 class="card-title">Criar Conta</h2>
    </div>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Nome</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">E-mail</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Senha</label>
            <input type="password" id="password" name="password" class="form-control" required>
            @error('password')
                <div style="color: red; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password_confirmation">Confirmar Senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-gold" style="width: 100%;">Criar Conta</button>
    </form>

    <p style="text-align: center; margin-top: 1rem;">
        Já tem uma conta? <a href="{{ route('login') }}" style="color: var(--baby-blue);">Entrar</a>
    </p>
</div>
@endsection

