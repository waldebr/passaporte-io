<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passaporte.io</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 min-h-screen">
    <div class="navbar bg-base-100 shadow">
        <div class="container mx-auto">
            <a href="{{ route('home') }}" class="btn btn-ghost text-xl">Passaporte.io</a>

            <div class="ml-auto flex gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Cadastro</a>
                @endguest

                @auth
                    @if(auth()->user()->isParticipant())
                        <a href="{{ route('subscriptions.index') }}" class="btn btn-outline">Minhas Inscrições</a>
                    @endif

                    @if(auth()->user()->isOrganizer())
                        <a href="{{ route('organizer.events.index') }}" class="btn btn-outline">Painel</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-error text-white">Sair</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <main class="container mx-auto py-8">
        @if(session('success'))
            <div class="alert alert-success mb-4">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error mb-4">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
