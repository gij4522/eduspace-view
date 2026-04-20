@extends('layouts.app')

@section('header_tag', 'ADMIN MONITORING')

@section('content')
<div class="space-y-12">
    
    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total -->
        <div class="p-8 bg-slate-900/40 border border-white/5 rounded-[2.5rem] backdrop-blur-md">
            <div class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4">Total Request</div>
            <div class="flex items-end gap-2">
                <span class="text-4xl font-black text-white leading-none">{{ $stats['total'] }}</span>
                <span class="text-xs font-bold text-slate-600 mb-1">Entries</span>
            </div>
        </div>
        <!-- Pending -->
        <div class="p-8 bg-amber-500/5 border border-amber-500/10 rounded-[2.5rem] backdrop-blur-md relative overflow-hidden group">
            <div class="relative z-10">
                <div class="text-[10px] font-black text-amber-500/60 uppercase tracking-widest mb-4">Waiting Approval</div>
                <div class="flex items-end gap-2">
                    <span class="text-4xl font-black text-amber-500 leading-none">{{ $stats['pending'] }}</span>
                    <span class="text-xs font-bold text-amber-600/60 mb-1">Pending</span>
                </div>
            </div>
        </div>
        <!-- Ongoing -->
        <div class="p-8 bg-indigo-500/5 border border-indigo-500/10 rounded-[2.5rem] backdrop-blur-md relative overflow-hidden group">
            <div class="relative z-10">
                <div class="text-[10px] font-black text-indigo-500/60 uppercase tracking-widest mb-4">Active Borrowing</div>
                <div class="flex items-end gap-2">
                    <span class="text-4xl font-black text-indigo-400 leading-none">{{ $stats['ongoing'] }}</span>
                    <span class="text-xs font-bold text-indigo-600/60 mb-1">Ongoing</span>
                </div>
</div>
        </div>
    </div>

    <!-- Monitoring Table -->
    <section>
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-black text-white tracking-tight">Daftar Semua Peminjaman</h2>
            <button class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/5 transition-all">Export JSON</button>
        </div>

        <div class="overflow-hidden bg-slate-900/40 rounded-[2.5rem] border border-white/5 backdrop-blur-md">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 uppercase text-[10px] font-bold tracking-widest text-slate-500 border-b border-white/5">
                        <th class="px-8 py-6">Borrower</th>
                        <th class="px-8 py-6">Item & Code</th>
                        <th class="px-8 py-6">Timeline</th>
                        <th class="px-8 py-6 text-center">Status</th>
                        <th class="px-8 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($allBorrowings as $borrowing)
                        <tr class="group hover:bg-white/[0.01] transition-colors">
                            <td class="px-8 py-7">
                                <div class="flex items-center gap-4">
                                    <div class="w-9 h-9 rounded-full bg-slate-800 border border-white/5 flex items-center justify-center text-xs font-bold text-indigo-400 uppercase">
                                        {{ substr($borrowing->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white">{{ $borrowing->user->name }}</div>
                                        <div class="text-[10px] text-slate-500 uppercase font-black tracking-tighter">{{ $borrowing->user->role }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-7">
                                <span class="font-mono text-[11px] font-bold text-indigo-400 bg-indigo-500/5 border border-indigo-500/10 px-2 py-0.5 rounded-md">{{ $borrowing->borrowing_code }}</span>
                                <div class="text-sm font-bold text-slate-300 mt-1.5">{{ $borrowing->product->name }}</div>
                            </td>
                            <td class="px-8 py-7">
                                <div class="text-[11px] font-bold text-slate-400">{{ $borrowing->start_date->format('d/m H:i') }}</div>
                                <div class="text-[10px] text-slate-600 mt-1">To {{ $borrowing->end_date->format('d/m H:i') }}</div>
                            </td>
                            <td class="px-8 py-7 text-center">
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter border
                                    @if($borrowing->status === 'Pending') bg-amber-500/10 text-amber-500 border-amber-500/20 
                                    @elseif($borrowing->status === 'Approved') bg-emerald-500/10 text-emerald-500 border-emerald-500/20 
                                    @elseif($borrowing->status === 'Ongoing') bg-indigo-500/10 text-indigo-500 border-indigo-500/20 
                                    @elseif($borrowing->status === 'Rejected') bg-rose-500/10 text-rose-500 border-rose-500/20 
                                    @elseif($borrowing->status === 'Completed') bg-slate-700/20 text-slate-400 border-white/10 
                                    @endif">
                                    {{ $borrowing->status }}
                                </span>
                            </td>
                            <td class="px-8 py-7">
                                <div class="flex justify-end gap-2">
                                    @if($borrowing->status === 'Pending')
                                        <form action="/borrowings/approve/{{ $borrowing->id }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-[10px] font-bold transition-all active:scale-95 shadow-lg shadow-emerald-500/10 uppercase tracking-wider">Approve</button>
                                        </form>
                                        <button onclick="openRejectModal({{ $borrowing->id }})" class="px-4 py-2 bg-slate-800 hover:bg-rose-600 text-slate-400 hover:text-white rounded-xl text-[10px] font-bold border border-white/5 transition-all active:scale-95 uppercase tracking-wider">Reject</button>
                                    @else
                                        <form action="/borrowings/{{ $borrowing->id }}" method="POST" onsubmit="return confirm('Hapus riwayat permanen?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-rose-500/5 hover:bg-rose-500 text-rose-500/40 hover:text-white rounded-xl text-[10px] font-bold transition-all active:scale-95 uppercase tracking-wider border border-rose-500/10">Delete Log</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center text-slate-600 font-medium">Belum ada pengajuan peminjaman masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Modal Reject -->
<div id="rejectModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-sm">
    <div class="w-full max-w-md bg-slate-900 rounded-[2.5rem] border border-white/10 shadow-2xl overflow-hidden scale-95 opacity-0 transition-all duration-300 transform-gpu" id="modalContainer">
        <div class="p-10">
            <h3 class="text-2xl font-black text-white tracking-tight mb-2">Tolak Pengajuan</h3>
            <p class="text-slate-500 text-xs mb-8 uppercase font-bold tracking-widest">Berikan alasan penolakan sistem</p>

            <form id="rejectForm" method="POST" class="space-y-6">
                @csrf @method('PATCH')
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Alasan Penolakan</label>
                    <textarea name="reason" rows="4" placeholder="Contoh: Barang sedang dalam tahap perbaikan rutin atau maintenance..." required class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-xs text-white focus:outline-none focus:border-indigo-500/50 transition-colors resize-none"></textarea>
                </div>
                
                <div class="flex gap-4">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 py-4 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-2xl font-bold transition-all text-sm">Batal</button>
                    <button type="submit" class="flex-1 py-4 bg-rose-600 hover:bg-rose-500 text-white rounded-2xl font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95 text-sm uppercase tracking-widest">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('rejectModal');
    const container = document.getElementById('modalContainer');

    function openRejectModal(id) {
        document.getElementById('rejectForm').action = '/borrowings/reject/' + id;
        modal.classList.remove('hidden');
        setTimeout(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeRejectModal() {
        container.classList.add('scale-95', 'opacity-0');
        container.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
@endsection
