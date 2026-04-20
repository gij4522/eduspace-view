<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - EduSpace</title>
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
            position: fixed; top: -20%; right: -10%;
            width: 55%; height: 55%;
            background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 65%);
            border-radius: 50%; pointer-events: none;
        }
        .glow-orb-2 {
            position: fixed; bottom: -20%; left: -10%;
            width: 55%; height: 55%;
            background: radial-gradient(circle, rgba(139,92,246,0.14) 0%, transparent 65%);
            border-radius: 50%; pointer-events: none;
        }
        .input-field {
            width: 100%; padding: 11px 16px;
            background: rgba(30, 41, 59, 0.6);
            border: 0.5px solid rgba(255, 255, 255, 0.07);
            border-radius: 12px;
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
        .select-field {
            width: 100%; padding: 11px 16px;
            background: rgba(30, 41, 59, 0.6);
            border: 0.5px solid rgba(255, 255, 255, 0.07);
            border-radius: 12px;
            font-size: 13px; color: rgba(148, 163, 184, 0.7);
            appearance: none; outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2364748b' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
        }
        .select-field:focus {
            border-color: rgba(99, 102, 241, 0.5);
            background-color: rgba(30, 41, 59, 0.85);
        }
        .select-field option { background: #1e293b; color: white; }
        .pill-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(99,102,241,0.12);
            border: 0.5px solid rgba(99,102,241,0.25);
            border-radius: 20px; padding: 4px 12px 4px 8px;
            font-size: 10px; font-weight: 700;
            color: #818cf8; letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 14px;
        }
        .pill-dot { width: 6px; height: 6px; border-radius: 50%; background: #818cf8; }
    </style>
</head>
<body class="min-h-screen bg-[#020617] relative overflow-y-auto overflow-x-hidden">

    <div class="fixed inset-0 -z-10 bg-[#020617]">
        <div class="glow-orb-1"></div>
        <div class="glow-orb-2"></div>
    </div>

    <!-- Wrapper scroll-safe, centered -->
    <div class="flex items-center justify-center min-h-screen py-8 px-6">
        <div class="w-full max-w-md">
            <div class="glass p-8 rounded-[28px] shadow-[0_32px_64px_rgba(0,0,0,0.5)]">

                <div class="flex flex-col items-center mb-6">
                    <div class="pill-badge">
                        <span class="pill-dot"></span>
                        Daftar Sistem EduSpace
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center shadow-[0_12px_32px_rgba(99,102,241,0.4)] mb-3">
                        <span class="text-white font-black text-lg">E</span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-white tracking-tight">Buat Akun</h1>
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.25em] mt-1">Create your account</p>
                </div>

                @if($errors->any())
                    <div class="mb-5 p-3.5 bg-rose-500/10 border border-rose-500/20 rounded-xl text-rose-400 text-xs font-semibold leading-relaxed">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="/register" method="POST" class="space-y-3">
                    @csrf

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] pl-1">Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe" class="input-field">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] pl-1">Email Address</label>
                        <input type="email" name="email" required placeholder="name@company.com" class="input-field">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] pl-1">Password</label>
                            <input type="password" name="password" required placeholder="••••••••" class="input-field">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] pl-1">Confirm</label>
                            <input type="password" name="password_confirmation" required placeholder="••••••••" class="input-field">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] pl-1">Access Role</label>
                        <select name="role" required class="select-field">
                            <option value="user">User (Peminjam)</option>
                            <option value="admin">Admin (Pengelola)</option>
                        </select>
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                            class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-500 active:scale-[0.98] text-white rounded-[14px] font-black text-xs shadow-[0_8px_24px_rgba(79,70,229,0.35)] hover:shadow-[0_12px_28px_rgba(99,102,241,0.45)] transition-all uppercase tracking-[0.2em]">
                            Create Account →
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center pt-6 border-t border-white/[0.06]">
                    <p class="text-slate-500 text-xs">Sudah punya akun?
                        <a href="/login" class="text-indigo-400 font-bold hover:text-indigo-300 transition-colors">Masuk Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>