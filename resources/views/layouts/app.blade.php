<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'EduSpace' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f5f7ff',
                            100: '#ebf0fe',
                            200: '#dee5fd',
                            300: '#c3d0fb',
                            400: '#97aef7',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .sidebar-item-active {
            background: linear-gradient(to right, rgba(99, 102, 241, 0.1), transparent);
            color: #818cf8;
            border-left: 3px solid #6366f1;
        }

        /* Animated Mesh Background */
        .mesh-gradient {
            background-color: #020617;
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(139, 92, 246, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(244, 114, 182, 0.1) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(79, 70, 229, 0.1) 0px, transparent 50%);
            background-attachment: fixed;
        }

        .orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.15;
            pointer-events: none;
            animation: orb-float 20s infinite alternate ease-in-out;
        }

        @keyframes orb-float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(100px, 100px) scale(1.2); }
        }
    </style>
</head>
<body class="h-full font-sans text-slate-200 antialiased overflow-hidden mesh-gradient">
    <!-- Background Orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="orb w-[500px] h-[500px] bg-indigo-600 top-[-10%] left-[-10%]"></div>
        <div class="orb w-[400px] h-[400px] bg-purple-600 bottom-[-10%] right-[-10%] animate-delay-1000" style="animation-duration: 25s;"></div>
    </div>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 flex-shrink-0 flex flex-col glass border-r border-slate-800/50">
            <div class="p-8">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <span class="text-white font-bold text-lg">E</span>
                    </div>
                    <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">EduSpace</span>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('dashboard') ? 'sidebar-item-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                    <span class="text-sm font-semibold">Dashboard</span>
                </a>
                <a href="/products" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('products*') ? 'sidebar-item-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                    <span class="text-sm font-semibold">Inventaris</span>
                </a>
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <div class="pt-6 pb-2 px-4 uppercase text-[10px] font-bold tracking-widest text-slate-500">Administrator</div>
                    <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/dashboard') ? 'sidebar-item-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/50' }}">
                        <span class="text-sm font-semibold">Monitoring</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800/50">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-rose-400 hover:text-rose-300 hover:bg-rose-500/5 transition-all duration-200 group">
                        <span class="text-sm font-semibold">Keluar Aplikasi</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden relative">
            <!-- Header -->
            <header class="h-20 flex-shrink-0 flex items-center justify-between px-10 border-b border-slate-800/50 glass z-20 sticky top-0">
                <div>
                    <h1 class="text-sm font-bold text-slate-400 tracking-wider">@yield('header_tag', 'EDUSPACE SYSTEM')</h1>
                </div>
                
                <div class="flex items-center gap-6">
                    <div class="flex flex-col items-end">
                        <span class="text-sm font-bold text-white">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] uppercase font-bold text-indigo-400 tracking-tighter">{{ Auth::user()->role }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-700 flex items-center justify-center text-indigo-400 font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Scrollable Area -->
            <div class="flex-1 overflow-y-auto p-10 custom-scrollbar">
                @if(session('success'))
                    <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center gap-3 animate-fade-in">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-8 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #475569; }
        
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fade-in 0.3s ease-out; }
    </style>
    @stack('scripts')
</body>
</html>
