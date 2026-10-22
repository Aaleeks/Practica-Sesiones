<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Crear Cuenta - {{ config('app.name', 'Laravel') }}</title>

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
                        <a href="{{ route('login') }}" class="text-xs text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white">
                            Iniciar sesión
                        </a>
                    @endif
                </div>
            </nav>
        </header>

        <!-- Register Card -->
        <main class="w-full max-w-md bg-white dark:bg-[#161615] rounded-xl shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] p-8">
            <div class="mb-6 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-50 dark:bg-red-950/40 text-[#f53003] dark:text-[#FF4433] mb-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <line x1="19" y1="8" x2="19" y2="14"/>
                        <line x1="22" y1="11" x2="16" y2="11"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white">Crear Cuenta</h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mt-1">Regístrate para probar el sistema de sesiones</p>
            </div>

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

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-medium uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                        Nombre Completo
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Tu Nombre"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-transparent text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/20 focus:border-[#f53003] dark:text-white transition"
                    >
                </div>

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
                        autocomplete="email"
                        placeholder="tu@correo.com"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-transparent text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/20 focus:border-[#f53003] dark:text-white transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                        Contraseña (mínimo 6 caracteres)
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-transparent text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/20 focus:border-[#f53003] dark:text-white transition"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                        Confirmar Contraseña
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-transparent text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/20 focus:border-[#f53003] dark:text-white transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#1b1b18] hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white text-white font-medium text-sm transition-all shadow-sm cursor-pointer mt-2"
                >
                    Crear Cuenta
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-[#706f6c] dark:text-[#A1A09A] pt-5 border-t border-[#e3e3e0] dark:border-[#3E3E3A]/60">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}" class="font-medium text-[#f53003] dark:text-[#FF4433] hover:underline ml-1">
                    Iniciar sesión
                </a>
            </div>
        </main>
    </body>
</html>
