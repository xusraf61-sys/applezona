<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APPLE ZONE - Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#0B0B0B] text-white font-inter flex h-screen overflow-hidden">
    
    @auth('admin')
    <!-- Sidebar -->
    <aside class="w-64 bg-[#111111] border-r border-white/10 flex-shrink-0 flex flex-col h-full hidden md:flex">
        <div class="h-20 flex items-center px-6 border-b border-white/10 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-wider text-white">APPLE<span class="text-[#D89B00]">ZONE</span> <span class="text-xs text-gray-500 font-normal ml-1">Admin</span></a>
        </div>
        
        <div class="flex-1 overflow-y-auto py-4">
            <nav class="space-y-1 px-4">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-[#D89B00]/10 text-[#D89B00]' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors">
                    <svg class="{{ request()->routeIs('admin.dashboard') ? 'text-[#D89B00]' : 'text-gray-400 group-hover:text-white' }} flex-shrink-0 -ml-1 mr-3 h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'bg-[#D89B00]/10 text-[#D89B00]' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors">
                    <svg class="{{ request()->routeIs('admin.categories.*') ? 'text-[#D89B00]' : 'text-gray-400 group-hover:text-white' }} flex-shrink-0 -ml-1 mr-3 h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Kategoriyalar
                </a>
                
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'bg-[#D89B00]/10 text-[#D89B00]' : 'text-gray-400 hover:bg-white/5 hover:text-white' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors">
                    <svg class="{{ request()->routeIs('admin.products.*') ? 'text-[#D89B00]' : 'text-gray-400 group-hover:text-white' }} flex-shrink-0 -ml-1 mr-3 h-5 w-5 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Mahsulotlar
                </a>
            </nav>
        </div>
        
        <div class="p-4 border-t border-white/10 shrink-0">
            <div class="flex items-center gap-3 px-3 py-2 bg-[#1A1A1A] rounded-xl border border-white/5">
                <div class="w-8 h-8 rounded-full bg-[#D89B00] flex items-center justify-center text-black font-bold">
                    A
                </div>
                <div class="flex-1 overflow-hidden">
                    <p class="text-sm font-medium text-white truncate">Admin</p>
                </div>
            </div>
            
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full flex justify-center py-2 text-sm text-gray-400 hover:text-white transition group">
                    <svg class="h-5 w-5 mr-2 text-gray-500 group-hover:text-red-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Chiqish
                </button>
            </form>
        </div>
    </aside>
    @endauth

    <!-- Main Content wrapper -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        @auth('admin')
        <!-- Header -->
        <header class="h-20 bg-[#111111] border-b border-white/10 flex items-center justify-between px-6 shrink-0 md:hidden">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-wider text-white">APPLE<span class="text-[#D89B00]">ZONE</span></a>
            <!-- Mobile menu button can be here -->
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-400 hover:text-white">Chiqish</button>
            </form>
        </header>
        @endauth

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto bg-[#0B0B0B] p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-xl flex justify-between items-center">
                        {{ session('success') }}
                        <button @click="show = false" class="text-green-400 hover:text-green-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
