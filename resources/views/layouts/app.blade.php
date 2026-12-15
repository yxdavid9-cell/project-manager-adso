<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ProjectManager ADSO') }}</title>

    {{-- Vite compila Tailwind y Alpine. Requiere "npm run dev" activo. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">

    {{-- Barra de navegación --}}
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">

            <div class="flex items-center gap-6">
                <a href="{{ route('proyectos.index') }}" class="font-semibold">ProjectManager ADSO</a>
                {{-- Siempre visible: la protección la hace el middleware, no este enlace --}}
                <a href="{{ route('proyectos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Proyectos</a>
            </div>

            <div class="flex items-center gap-4 text-sm">
                {{-- Solo con sesión activa --}}
                @auth
                    <span>Hola, {{ auth()->user()->name }}</span>
                    <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-900">Perfil</a>

                    {{-- Logout: POST + @csrf (nunca un enlace GET) --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">Salir</button>
                    </form>
                @endauth

                {{-- Solo para visitantes --}}
                @guest
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900">Registrarse</a>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Encabezado opcional: las vistas lo envían con <x-slot name="header"> --}}
    @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-6xl mx-auto px-4 py-4">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="max-w-6xl mx-auto px-4 py-6">
        {{-- Mensaje flash de éxito (with('ok', ...) en el controlador) --}}
        @if (session('ok'))
            <div class="mb-4 rounded-md bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                {{ session('ok') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>