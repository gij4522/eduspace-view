@extends('layouts.app')

@section('header_tag', 'PEMINJAMAN DASHBOARD')

@section('content')
<div class="space-y-12">
    <!-- Error/Validadion Display -->
    @if($errors->any())
        <div class="p-6 bg-rose-500/10 border border-rose-500/20 rounded-[2rem] animate-fade-in">
            <h4 class="text-rose-400 text-sm font-bold mb-2">Terdapat masalah pada pengajuan Anda:</h4>
            <ul class="list-disc list-inside text-rose-400/80 text-xs space-y-1 font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Available Items Section -->
    <section>
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-black text-white tracking-tight">Inventaris Tersedia</h2>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-slate-800 text-slate-500 rounded-lg text-[10px] font-bold uppercase tracking-widest">Live Status</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="group relative bg-slate-900/40 rounded-[2rem] border border-white/5 p-6 hover:bg-slate-900/60 hover:border-indigo-500/30 transition-all duration-300 backdrop-blur-md flex flex-col">
                    <div class="relative h-48 mb-6 bg-slate-950/50 rounded-2xl overflow-hidden border border-white/5 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="text-4xl opacity-20 transition-all duration-500 group-hover:scale-110 group-hover:opacity-40">
                                {{ $product->category === 'Ruangan' ? '🏢' : '📦' }}
                            </div>
                        @endif
                        <div class="absolute top-4 right-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter backdrop-blur-md border border-white/10 {{ $product->quantity > 0 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                {{ $product->quantity > 0 ? 'Tersedia' : 'Penuh' }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-white group-hover:text-indigo-300 transition-colors">{{ $product->name }}</h3>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $product->category }}</span>
                            <span class="w-1 h-1 bg-slate-700 rounded-full"></span>
                            <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $product->location }}</span>
                        </div>
                    </div>

                    <div class="mt-auto pt-6 border-t border-white/5 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">Kapasitas</span>
                            <span class="text-lg font-black text-slate-300">{{ $product->quantity }}<small class="text-slate-600 font-medium ml-1">/{{ $product->total_quantity }}</small></span>
                        </div>
                        <button onclick="openBorrowModal({{ $product->id }}, '{{ $product->name }}')" {{ $product->quantity <= 0 ? 'disabled' : '' }} class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-20 disabled:cursor-not-allowed text-white rounded-xl font-bold text-xs shadow-lg shadow-indigo-600/10 transition-all active:scale-95">
                            Pinjam
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center glass rounded-[3rem]">
                    <p class="text-slate-500 font-medium">Belum ada barang yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- My Borrowings Section -->
    <section>
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-black text-white tracking-tight">Status Peminjaman</h2>
        </div>
        
        <div class="overflow-hidden bg-slate-900/40 rounded-[2.5rem] border border-white/5 backdrop-blur-md">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 uppercase text-[10px] font-bold tracking-widest text-slate-500 border-b border-white/5 font-sans">
                        <th class="px-10 py-6">Reference Code</th>
                        <th class="px-10 py-6">Item Detail</th>
                        <th class="px-10 py-6">Time Schedule</th>
                        <th class="px-10 py-6 text-center">Status</th>
                        <th class="px-10 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($myBorrowings as $borrowing)
                        <tr class="group hover:bg-white/[0.01] transition-colors">
                            <td class="px-10 py-7">
                                <span class="font-mono text-sm font-bold text-indigo-400 tracking-wider bg-indigo-400/5 px-3 py-1 rounded-lg border border-indigo-400/10">{{ $borrowing->borrowing_code }}</span>
                            </td>
                            <td class="px-10 py-7">
                                <div class="text-sm font-bold text-white">{{ $borrowing->product->name }}</div>
                                <div class="text-[10px] text-slate-500 mt-0.5 tracking-wide">{{ $borrowing->product->location }}</div>
                            </td>
                            <td class="px-10 py-7">
                                <div class="text-[11px] font-bold text-slate-400">{{ $borrowing->start_date->format('d M, H:i') }}</div>
                                <div class="text-[10px] text-slate-600 flex items-center gap-1.5 mt-1">
                                    <div class="h-2 w-[1px] bg-slate-700"></div>
                                    <span>Until {{ $borrowing->end_date->format('d M, H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-7 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter border
                                    @if($borrowing->status === 'Pending') bg-amber-500/10 text-amber-500 border-amber-500/20 
                                    @elseif($borrowing->status === 'Approved') bg-emerald-500/10 text-emerald-500 border-emerald-500/20 
                                    @elseif($borrowing->status === 'Ongoing') bg-indigo-500/10 text-indigo-500 border-indigo-500/20 
                                    @elseif($borrowing->status === 'Completed') bg-slate-700/20 text-slate-400 border-white/5 
                                    @elseif($borrowing->status === 'Overdue') bg-rose-500/10 text-rose-500 border-rose-500/20 
                                    @endif">
                                    {{ $borrowing->status }}
                                </span>
                            </td>
                            <td class="px-10 py-7">
                                <div class="flex justify-end gap-3">
                                    @if($borrowing->status === 'Approved')
                                        <form action="/borrowings/check-in/{{ $borrowing->id }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-lg shadow-emerald-500/10">Check-in</button>
                                        </form>
                                    @elseif($borrowing->status === 'Ongoing')
                                        <form action="/borrowings/check-out/{{ $borrowing->id }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-lg shadow-amber-500/10">Check-out</button>
                                        </form>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-700 uppercase tracking-widest italic">— No Action</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-10 py-20 text-center text-slate-600 font-medium">Anda belum memiliki riwayat peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Modal Peminjaman -->
<div id="borrowModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-sm">
    <div class="w-full max-w-xl bg-slate-900 rounded-[2.5rem] border border-white/10 shadow-2xl overflow-hidden scale-95 opacity-0 transition-all duration-300 transform-gpu" id="modalContainer">
        <div class="p-10">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h3 id="modalProductName" class="text-2xl font-black text-white tracking-tight">Pinjam Barang</h3>
                    <p class="text-slate-500 text-xs mt-1 uppercase font-bold tracking-widest">Lengkapi formulir peminjaman</p>
                </div>
                <button onclick="closeBorrowModal()" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-white/10 transition-colors">&times;</button>
            </div>

            <form action="/borrowings" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" id="modalProductId">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Mulai Peminjaman</label>
                        <input type="datetime-local" name="start_date" required class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-xs text-white focus:outline-none focus:border-indigo-500/50 transition-colors">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Sampai Dengan</label>
                        <input type="datetime-local" name="end_date" required class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-xs text-white focus:outline-none focus:border-indigo-500/50 transition-colors">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Keperluan / Keterangan</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan secara singkat tujuan peminjaman barang ini..." class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-xs text-white focus:outline-none focus:border-indigo-500/50 transition-colors resize-none"></textarea>
                </div>
                
                <div class="pt-4 flex gap-4">
                    <button type="button" onclick="closeBorrowModal()" class="flex-1 py-4 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-2xl font-bold transition-all text-sm">Batal</button>
                    <button type="submit" class="flex-[2] py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl font-bold shadow-lg shadow-indigo-600/20 transition-all active:scale-95 text-sm">Ajukan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('borrowModal');
    const container = document.getElementById('modalContainer');

    function openBorrowModal(id, name) {
        document.getElementById('modalProductId').value = id;
        document.getElementById('modalProductName').innerText = 'Pinjam ' + name;
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeBorrowModal() {
        container.classList.add('scale-95', 'opacity-0');
        container.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    window.onclick = function(event) {
        if (event.target == modal) closeBorrowModal();
    }
</script>
@endsection
