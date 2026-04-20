<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - EduSpace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 0.5px solid rgba(255, 255, 255, 0.08);
        }
        .glow-orb-1 {
            position: absolute; top: -20%; left: -10%;
            width: 55%; height: 55%;
            background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 65%);
            border-radius: 50%; pointer-events: none;
        }
        .glow-orb-2 {
            position: absolute; bottom: -20%; right: -10%;
            width: 55%; height: 55%;
            background: radial-gradient(circle, rgba(139,92,246,0.14) 0%, transparent 65%);
            border-radius: 50%; pointer-events: none;
        }
        .input-field {
            width: 100%; padding: 13px 18px;
            background: rgba(30, 41, 59, 0.6);
            border: 0.5px solid rgba(255, 255, 255, 0.07);
            border-radius: 14px;
            font-size: 13px; color: white;
            transition: border-color 0.2s, background 0.2s;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .input-field::placeholder { color: rgba(148, 163, 184, 0.35); }
        .input-field:focus {
            border-color: rgba(99, 102, 241, 0.5);
            background: rgba(30, 41, 59, 0.85);
        }
        .pill-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(99,102,241,0.12);
            border: 0.5px solid rgba(99,102,241,0.25);
            border-radius: 20px; padding: 4px 12px 4px 8px;
            font-size: 10px; font-weight: 700;
            color: #818cf8; letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 16px;
        }
        .pill-dot { width: 6px; height: 6px; border-radius: 50%; background: #818cf8; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 bg-[#020617] relative overflow-hidden">

    <div class="fixed inset-0 -z-10 bg-[#020617]">
        <div class="glow-orb-1"></div>
        <div class="glow-orb-2"></div>
    </div>

    <div class="w-full max-w-sm">
        <div class="glass p-9 rounded-[28px] shadow-[0_32px_64px_rgba(0,0,0,0.5)] relative">

            <div class="flex flex-col items-center mb-8">
                <div class="pill-badge">
                    <span class="pill-dot"></span>
                    Inventory System
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center shadow-[0_12px_32px_rgba(99,102,241,0.4)] mb-4">
                    <span class="text-white font-black text-xl">E</span>
                </div>
                <h1 class="text-[26px] font-extrabold text-white tracking-tight">EduSpace</h1>
                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.25em] mt-1.5">Welcome back</p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 rounded-2xl text-rose-400 text-xs font-semibold leading-relaxed">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] pl-1">Email Address</label>
                    <input type="email" name="email" required placeholder="name@company.com" class="input-field">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] pl-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••" class="input-field">
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-[14px] bg-indigo-600 hover:bg-indigo-500 active:scale-[0.98] text-white rounded-[14px] font-black text-xs shadow-[0_8px_24px_rgba(79,70,229,0.35)] hover:shadow-[0_12px_28px_rgba(99,102,241,0.45)] transition-all uppercase tracking-[0.2em]">
                        Sign In Now →
                    </button>
                </div>
            </form>

            <div class="mt-7 text-center pt-7 border-t border-white/[0.06]">
                <p class="text-slate-500 text-xs">Belum punya akun?
                    <a href="/register" class="text-indigo-400 font-bold hover:text-indigo-300 transition-colors">Daftar Akun</a>
                </p>
            </div>
        </div>

        <p class="text-center mt-7 text-slate-700 text-[10px] font-bold uppercase tracking-widest">
            &copy; 2026 EduSpace Management
        </p>
    </div>
</body>
</html>