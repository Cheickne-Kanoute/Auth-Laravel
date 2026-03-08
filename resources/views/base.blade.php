<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <!-- Tailwind Play CDN for quick modern styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <style>
        :root { --brand: #6366F1; }
        body { font-family: 'Instrument Sans', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
    </style>
</head>

<body class="min-h-screen bg-gray-50 text-gray-800">

    <header class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="text-xl font-semibold text-gray-900">{{ config('app.name', 'Mon App') }}</a>
            <nav class="space-x-4 text-sm">
                <a href="/" class="text-gray-600 hover:text-gray-900">Accueil</a>
                @auth
                    <a href="/dashboard" class="text-gray-600 hover:text-gray-900">Tableau de bord</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">Se déconnecter</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Connexion</a>
                    <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900">Inscription</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-8">

        @if (session('success') || session('succes') || session('error'))
            <div class="mb-6">
                @if (session('success') || session('succes'))
                    <div class="p-4 rounded-lg bg-green-50 border border-green-100 text-green-800">{{ session('success') ?? session('succes') }}</div>
                @endif
                @if (session('error'))
                    <div class="p-4 rounded-lg bg-red-50 border border-red-100 text-red-800">{{ session('error') }}</div>
                @endif
            </div>
        @endif

        @yield('content')

    </main>

</body>

</html>