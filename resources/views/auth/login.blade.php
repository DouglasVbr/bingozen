@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card" style="max-width: 500px; margin: 2rem auto;">
    <div class="card-header">
        <h2 class="card-title">Entrar</h2>
    </div>
    <form action="{{ route('login') }}" method="POST">
        @csrf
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
            <label>
                <input type="checkbox" name="remember">
                Lembrar-me
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Entrar</button>
    </form>

    <p style="text-align: center; margin-top: 1rem;">
        Não tem uma conta? <a href="{{ route('register') }}" style="color: var(--baby-blue);">Registre-se</a>
    </p>
</div>
@endsection

