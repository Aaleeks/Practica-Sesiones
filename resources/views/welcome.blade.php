<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Práctica Sesiones - {{ config('app.name', 'Laravel') }}</title>

        @fonts

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col font-sans">
        <!-- Header con lógica de sesión requerida -->
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
            <nav class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="font-semibold text-base tracking-tight text-[#1b1b18] dark:text-white flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#f53003]"></span>
                    Práctica Sesiones
                </a>

                <div class="flex items-center gap-4">
                    {{--
                        En el header, los botones de iniciar sesión y crear cuenta solo están cuando no hay token en la sesión.
                        Si hay token, en el header aparece un texto de "Hola, " + el nombre de usuario y un botón para cerrar la sesión.
                    --}}
                    @if (session()->has('token'))
                        <span class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Hola, {{ session('name') }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button
                                type="submit"
                                class="inline-block px-4 py-1.5 text-xs text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 border border-red-300 hover:border-red-400 dark:border-red-800 dark:hover:border-red-700 rounded-md leading-normal cursor-pointer bg-transparent transition-colors font-medium"
                            >
                                Cerrar sesión
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-4 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-[#19140035] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-md text-xs leading-normal transition-colors"
                        >
                            Iniciar sesión
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="inline-block px-4 py-1.5 text-white bg-[#1b1b18] hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white rounded-md text-xs leading-normal font-medium transition-colors"
                        >
                            Crear cuenta
                        </a>
                    @endif
                </div>
            </nav>
        </header>

        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row shadow-sm rounded-xl overflow-hidden border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <!-- Panel izquierdo principal -->
                <div class="text-[13px] leading-[20px] flex-1 p-6 lg:p-12 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] flex flex-col justify-between">
                    <div>
                        @if (session('status'))
                            <div class="mb-5 p-3 rounded-lg bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-green-800 dark:text-green-300 text-xs flex items-center gap-2">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0">
                                    <path d="M20 6 9 17l-5-5"/>
                                </svg>
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif

                        <h1 class="text-xl lg:text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white mb-2">
                            Gestión de Sesiones con Token
                        </h1>

                        @if (session()->has('token'))
                            <!-- Estado: Sesión iniciada con token -->
                            <div class="mt-4 p-4 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/60 text-emerald-900 dark:text-emerald-200">
                                <div class="flex items-center gap-2 font-semibold text-sm mb-2 text-emerald-800 dark:text-emerald-300">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Sesión activa en el servidor
                                </div>
                                <div class="space-y-1.5 text-xs">
                                    <div><strong class="font-medium text-emerald-950 dark:text-emerald-100">Usuario conectado:</strong> {{ session('name') }}</div>
                                    <div class="break-all">
                                        <strong class="font-medium text-emerald-950 dark:text-emerald-100">Token guardado en sesión:</strong>
                                        <span class="font-mono bg-white/80 dark:bg-black/40 px-1.5 py-0.5 rounded text-[11px] block mt-1 text-[#1b1b18] dark:text-gray-200 border border-emerald-200 dark:border-emerald-800/40">
                                            {{ session('token') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-medium cursor-pointer transition shadow-sm"
                                    >
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                            <polyline points="16 17 21 12 16 7"/>
                                            <line x1="21" y1="12" x2="9" y2="12"/>
                                        </svg>
                                        Cerrar sesión ahora
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Estado: Sesión NO iniciada -->
                            <p class="text-[#706f6c] dark:text-[#A1A09A] mb-4">
                                Actualmente no hay token almacenado en la sesión. Inicia sesión o crea una cuenta para comprobar el flujo.
                            </p>

                            <div class="flex flex-wrap gap-3 mt-4 mb-6">
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#1b1b18] hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white text-white font-medium text-xs transition shadow-sm"
                                >
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                        <polyline points="10 17 15 12 10 7"/>
                                        <line x1="15" y1="12" x2="3" y2="12"/>
                                    </svg>
                                    Iniciar sesión
                                </a>

                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-gray-50 dark:hover:bg-[#1f1f1d] text-[#1b1b18] dark:text-[#EDEDEC] font-medium text-xs transition"
                                >
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <line x1="19" y1="8" x2="19" y2="14"/>
                                        <line x1="22" y1="11" x2="16" y2="11"/>
                                    </svg>
                                    Crear cuenta
                                </a>
                            </div>

                            <div class="p-3.5 rounded-lg bg-[#f7f7f5] dark:bg-[#1b1b18] border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs space-y-1 text-[#706f6c] dark:text-[#A1A09A]">
                                <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] block mb-1">Credenciales de prueba:</span>
                                <div>Email: <code class="font-mono bg-white dark:bg-black/40 px-1 py-0.5 rounded text-[#1b1b18] dark:text-white">test@example.com</code></div>
                                <div>Password: <code class="font-mono bg-white dark:bg-black/40 px-1 py-0.5 rounded text-[#1b1b18] dark:text-white">password</code></div>
                            </div>
                        @endif
                    </div>

                    <div class="pt-6 mt-6 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex items-center justify-between text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        <span>Laravel v{{ app()->version() }} &bull; PHP v{{ PHP_VERSION }}</span>
                        <span>Práctica de Sesiones</span>
                    </div>
                </div>

                <!-- Panel derecho decorativo / resumen de requisitos -->
                <div class="bg-[#f9fafb] dark:bg-[#121211] p-6 lg:p-10 w-full lg:w-[380px] shrink-0 border-b lg:border-b-0 lg:border-l border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-col justify-center">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-4">
                        Requisitos Implementados
                    </h2>

                    <ul class="space-y-3 text-xs">
                        <li class="flex items-start gap-2.5">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 shrink-0 text-[10px]">✓</span>
                            <span><strong>Login con token:</strong> Genera token único y guarda <code class="font-mono text-[11px] bg-white dark:bg-black/50 px-1 rounded">token</code> y <code class="font-mono text-[11px] bg-white dark:bg-black/50 px-1 rounded">name</code> en la sesión.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 shrink-0 text-[10px]">✓</span>
                            <span><strong>Logout:</strong> Invalida sesión, regenera token CSRF y redirige a <code class="font-mono text-[11px] bg-white dark:bg-black/50 px-1 rounded">/login</code>.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 shrink-0 text-[10px]">✓</span>
                            <span><strong>Hash::check:</strong> Comprobación segura de contraseñas con el modelo <code class="font-mono text-[11px] bg-white dark:bg-black/50 px-1 rounded">User</code>.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 shrink-0 text-[10px]">✓</span>
                            <span><strong>Header dinámico:</strong> Botones de acceso cuando no hay sesión; saludo personalizado y botón de salida cuando hay token.</span>
                        </li>
                    </ul>
                </div>
            </main>
        </div>
    </body>
</html>
