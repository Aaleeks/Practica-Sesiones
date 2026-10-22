<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Iniciar Sesión - {{ config('app.name', 'Laravel') }}</title>

        @fonts

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] flex p-6 lg:p-8 items-center justify-center min-h-screen flex-col font-sans">
        <!-- Header -->
        <header class="w-full max-w-md text-sm mb-6">
            <nav class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white transition-colors">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>
                    Volver al inicio
                </a>

                <div class="flex items-center gap-3">
                    @if (session()->has('token'))
                        <span class="text-sm font-medium">Hola, {{ session('name') }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-red-600 hover:text-red-700 dark:text-red-400 border border-red-300 dark:border-red-800 rounded px-2.5 py-1">
                                Cerrar sesión
                            </button>
                        </form>
                    @else
                        <a href="{{ route('register') }}" class="text-xs text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white">
                            Crear cuenta
                        </a>
                    @endif
                </div>
            </nav>
        </header>

        <!-- Login Card -->
        <main class="w-full max-w-md bg-white dark:bg-[#161615] rounded-xl shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] p-8">
            <div class="mb-6 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-50 dark:bg-red-950/40 text-[#f53003] dark:text-[#FF4433] mb-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white">Iniciar Sesión</h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mt-1">Introduce tus credenciales para acceder a la aplicación</p>
            </div>

            @if (session('status'))
                <div class="mb-5 p-3 rounded-lg bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-green-800 dark:text-green-300 text-xs flex items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-3 rounded-lg bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900 text-red-800 dark:text-red-300 text-xs">
                    <div class="font-medium mb-1">Se han encontrado errores:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                        Correo Electrónico
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="ejemplo@correo.com"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-transparent text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/20 focus:border-[#f53003] dark:text-white transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                        Contraseña
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-transparent text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/20 focus:border-[#f53003] dark:text-white transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#1b1b18] hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white text-white font-medium text-sm transition-all shadow-sm cursor-pointer mt-2"
                >
                    Iniciar Sesión
                </button>
            </form>

            <!-- Test credentials box -->
            <div class="mt-6 pt-5 border-t border-[#e3e3e0] dark:border-[#3E3E3A]/60">
                <div class="text-xs text-[#706f6c] dark:text-[#A1A09A] bg-[#f7f7f5] dark:bg-[#1b1b18] p-3 rounded-lg border border-[#e3e3e0]/60 dark:border-[#3E3E3A]">
                    <div class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] mb-1 flex items-center justify-between">
                        <span>Usuario de prueba para evaluar:</span>
                        <button
                            type="button"
                            onclick="document.getElementById('email').value='test@example.com'; document.getElementById('password').value='password';"
                            class="text-[11px] text-[#f53003] dark:text-[#FF4433] hover:underline cursor-pointer"
                        >
                            Autocompletar
                        </button>
                    </div>
                    <div>Email: <code class="text-xs font-mono bg-white dark:bg-black/40 px-1 py-0.5 rounded">test@example.com</code></div>
                    <div class="mt-0.5">Password: <code class="text-xs font-mono bg-white dark:bg-black/40 px-1 py-0.5 rounded">password</code></div>
                </div>
            </div>

            <div class="mt-6 text-center text-xs text-[#706f6c] dark:text-[#A1A09A]">
                ¿No tienes una cuenta aún?
                <a href="{{ route('register') }}" class="font-medium text-[#f53003] dark:text-[#FF4433] hover:underline ml-1">
                    Crear cuenta
                </a>
            </div>
        </main>
    </body>
</html>
