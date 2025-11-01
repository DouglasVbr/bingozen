<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BingoZen') - Jogo de Bingo Online</title>
    <link rel="stylesheet" href="{{ asset('css/bingozen.css') }}">
    @stack('styles')
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="{{ route('home') }}" class="logo">🎲 BingoZen</a>
            <ul class="nav-links">
                @auth
                    <li><a href="{{ route('games.index') }}">Jogos</a></li>
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('ranking') }}">Ranking</a></li>
                    <li><a href="{{ route('user.profile') }}">Perfil</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Sair</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Entrar</a></li>
                    <li><a href="{{ route('register') }}">Registrar</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer style="text-align: center; padding: 2rem; color: var(--gray); margin-top: 3rem;">
        <p>&copy; {{ date('Y') }} BingoZen. Todos os direitos reservados.</p>
    </footer>

    @stack('scripts')
</body>
</html>

