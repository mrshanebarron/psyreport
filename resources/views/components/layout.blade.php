<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} — PsyReport</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: { DEFAULT: '#0c0c10', card: '#14141a', border: '#1e1e28', hover: '#1a1a24' },
                        brand: { DEFAULT: '#7c5cfc', light: '#9b7ffd', dim: '#5a3fd4' },
                        clinical: { DEFAULT: '#38bdf8', warm: '#fbbf24', danger: '#f87171', success: '#34d399' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'Fira Code', 'monospace'],
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #2a2a36; border-radius: 2px; }
    </style>
</head>
<body class="h-full bg-dark text-gray-300" x-data="{ sidebarOpen: false }">

    <div class="flex h-full">

        {{-- Sidebar --}}
        <aside class="hidden lg:flex lg:flex-col w-64 bg-dark-card border-r border-dark-border">
            <div class="p-6 border-b border-dark-border">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-brand/20 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h1 class="text-white font-semibold text-sm">PsyReport</h1>
                        <p class="text-[10px] text-gray-600">AI-Assisted Clinical Docs</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 p-4 space-y-1">
                @php
                    $nav = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['route' => 'sessions', 'label' => 'Sessions', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['route' => 'reports', 'label' => 'Reports', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['route' => 'sessions.new', 'label' => 'New Session', 'icon' => 'M12 4v16m8-8H4'],
                    ];
                @endphp
                @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs($item['route']) ? 'bg-brand/10 text-brand' : 'text-gray-500 hover:text-gray-300 hover:bg-dark-hover' }}">
                    <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
                @endforeach
            </nav>
            <div class="p-4 border-t border-dark-border">
                <div class="flex items-center gap-3 px-3 py-2">
                    <div class="w-8 h-8 bg-brand/20 rounded-full flex items-center justify-center">
                        <span class="text-xs text-brand font-semibold">SM</span>
                    </div>
                    <div>
                        <p class="text-xs text-white font-medium">Dr. Sarah Mitchell</p>
                        <p class="text-[10px] text-gray-600">Psy.D. — Clinical Psychology</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Mobile sidebar overlay --}}
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-out duration-200" x-transition:leave="transition-opacity ease-in duration-150" class="fixed inset-0 bg-black/60 z-40 lg:hidden" @click="sidebarOpen = false"></div>
        <aside x-show="sidebarOpen" x-transition:enter="transition-transform ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 w-64 bg-dark-card border-r border-dark-border z-50 lg:hidden">
            <div class="p-6 border-b border-dark-border flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-brand/20 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h1 class="text-white font-semibold text-sm">PsyReport</h1>
                </div>
                <button @click="sidebarOpen = false" class="text-gray-500 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <nav class="p-4 space-y-1">
                @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs($item['route']) ? 'bg-brand/10 text-brand' : 'text-gray-500 hover:text-gray-300 hover:bg-dark-hover' }}">
                    <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
                @endforeach
            </nav>
        </aside>

        {{-- Main content --}}
        <main class="flex-1 overflow-y-auto scrollbar-thin">
            <header class="lg:hidden flex items-center justify-between px-6 py-4 border-b border-dark-border">
                <button @click="sidebarOpen = true" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="text-sm text-white font-medium">PsyReport</span>
                <div class="w-6"></div>
            </header>
            <div class="p-6 lg:p-10 max-w-7xl">
                {{ $slot }}
            </div>
        </main>
    </div>

</body>
</html>
