<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutinan RW 2 Pucanglaban</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #1e3a5f 100%);
        }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.15); }
        .nav-link { transition: all 0.2s ease; }
        .nav-link:hover { background: rgba(255,255,255,0.1); border-radius: 8px; }
        .nav-link.active { background: rgba(255,255,255,0.2); border-radius: 8px; }
        .confetti { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 9999; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Sidebar + Layout --}}
    <div class="flex">
        {{-- Sidebar --}}
        <aside class="fixed left-0 top-0 h-full w-64 gradient-bg text-white shadow-xl z-50">
            <div class="p-6 border-b border-white/10">
                <h1 class="text-xl font-extrabold tracking-tight">🏠 Rutinan RW 2</h1>
                <p class="text-xs text-white/60 mt-1">Pucanglaban, Kamis Malam</p>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="nav-link flex items-center gap-3 px-4 py-3 text-sm font-medium {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('residents.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 text-sm font-medium {{ request()->routeIs('residents.*') ? 'active' : '' }}">
                    👥 Warga
                </a>
                <a href="{{ route('events.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 text-sm font-medium {{ request()->routeIs('events.*') ? 'active' : '' }}">
                    📅 Acara
                </a>
                <a href="{{ route('roulette.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 text-sm font-medium {{ request()->routeIs('roulette.*') ? 'active' : '' }}">
                    🎡 Roulette
                </a>
            </nav>
        </aside>

        {{-- Main Content --}}
        <main class="ml-64 flex-1 min-h-screen">
            {{-- Top Header --}}
            <header class="bg-white shadow-sm sticky top-0 z-40 px-8 py-4 flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-800">@yield('title', 'Dashboard')</h2>
                <div class="text-sm text-gray-500">{{ now()->locale('id')->translatedFormat('dddd, d F Y') }}</div>
            </header>

            {{-- Page Content --}}
            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
                        ✅ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @yield('scripts')
</body>
</html>