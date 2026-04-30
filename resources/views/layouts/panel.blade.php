<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Jüri Sistemi') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-purple-50 text-gray-800 min-h-screen flex flex-col">

    <header class="bg-purple-700 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center font-bold text-lg">J</div>
                <div>
                    <div class="font-semibold leading-tight">Jüri Sistemi</div>
                    <div class="text-xs text-purple-200 leading-tight">Konferans Proje Yarışması</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-1">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-purple-900' : 'hover:bg-purple-800' }}">
                            Panel
                        </a>
                        <a href="{{ route('admin.juries.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.juries.*') ? 'bg-purple-900' : 'hover:bg-purple-800' }}">
                            Jüriler
                        </a>
                        <a href="{{ route('admin.projects.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.projects.*') ? 'bg-purple-900' : 'hover:bg-purple-800' }}">
                            Projeler
                        </a>
                        <a href="{{ route('admin.criteria.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.criteria.*') ? 'bg-purple-900' : 'hover:bg-purple-800' }}">
                            Kriterler
                        </a>
                        <a href="{{ route('admin.results.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.results.*') ? 'bg-purple-900' : 'hover:bg-purple-800' }}">
                            Sonuçlar
                        </a>
                    @else
                        <a href="{{ route('jury.projects.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('jury.projects.*') ? 'bg-purple-900' : 'hover:bg-purple-800' }}">
                            Projeler
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-4">
                @auth
                    <div class="hidden sm:block text-right text-sm">
                        <div class="font-medium">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-purple-200">{{ auth()->user()->isAdmin() ? 'Yönetici' : 'Jüri' }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-2 rounded-md text-sm font-medium bg-white/10 hover:bg-white/20">
                            Çıkış
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-purple-100 border border-purple-300 text-purple-900 px-4 py-3 rounded-md text-sm">
                {{ session('status') }}
            </div>
        </div>
    @endif

    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        @isset($header)
            <div class="mb-6">{{ $header }}</div>
        @endisset

        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="bg-white border-t border-purple-100 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} Jüri Sistemi
        </div>
    </footer>
</body>
</html>
