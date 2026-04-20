@extends('layouts.app')

@section('header_tag', 'INVENTORY MANAGEMENT')

@section('content')
<div class="space-y-8">
    
    <!-- Top Actions -->
    <div class="flex justify-between items-center bg-slate-900/40 p-6 rounded-3xl border border-white/5 backdrop-blur-md">
        <div>
            <h2 class="text-2xl font-extrabold text-white tracking-tight">Kelola Inventaris</h2>
            <p class="text-slate-400 text-sm mt-1">Total {{ $products->count() }} item terdaftar dalam sistem.</p>
        </div>
        <button onclick="openCreateModal()" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-indigo-600/20 transition-all active:scale-95 flex items-center gap-2">
            <span>+</span> Tambah Barang
        </button>
    </div>

    <!-- Inventory Table -->
    <div class="overflow-hidden bg-slate-900/40 rounded-3xl border border-white/5 backdrop-blur-md">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 uppercase text-[10px] font-bold tracking-widest text-slate-500 border-b border-white/5">
                    <th class="px-8 py-5">Nama Item</th>
                    <th class="px-8 py-5">Kategori</th>
                    <th class="px-8 py-5">Lokasi</th>
                    <th class="px-8 py-5 text-center">Stok (A/T)</th>
                    <th class="px-8 py-5">Kondisi</th>
                    <th class="px-8 py-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($products as $product)
                    <tr class="group hover:bg-white/[0.02] transition-colors">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-200">{{ $product->name }}</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">ID: #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 bg-slate-800 text-slate-400 rounded-lg text-[10px] font-bold">{{ $product->category }}</span>
                        </td>
                        <td class="px-8 py-6 text-sm text-slate-400 font-medium">
                            {{ $product->location }}
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex flex-col items-center">
                                <span class="text-sm font-black {{ $product->quantity < 2 ? 'text-rose-400' : 'text-emerald-400' }}">
                                    {{ $product->quantity }}
                                </span>
                                <div class="w-12 h-1 bg-slate-800 rounded-full mt-1.5 overflow-hidden">
                                    <div class="h-full bg-indigo-500" style="width: {{ ($product->quantity / $product->total_quantity) * 100 }}%"></div>
                                </div>
                                <span class="text-[10px] text-slate-600 mt-1 font-bold">{{ $product->total_quantity }} TOTAL</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-[11px] font-semibold italic text-slate-500">{{ $product->condition }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-end gap-2">
                                <button onclick="openEditModal({{ json_encode($product) }})" class="p-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl transition-all active:scale-95 group/btn">
                                    Edit
                                </button>
                                <form action="/products/{{ $product->id }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2.5 bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white rounded-xl transition-all active:scale-95">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Create/Edit -->
<div id="itemModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-sm">
    <div class="w-full max-w-xl bg-slate-900 rounded-[2.5rem] border border-white/10 shadow-2xl overflow-hidden scale-95 opacity-0 transition-all duration-300 transform-gpu" id="modalContainer">
        <div class="p-10">
            <div class="flex justify-between items-center mb-10">
                <h3 id="modalTitle" class="text-2xl font-black text-white tracking-tight">Judul Modal</h3>
                <button onclick="closeModal()" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-white/10 transition-colors">&times;</button>
            </div>

            <form id="itemForm" method="POST" class="space-y-6">
                @csrf
                <div id="methodField"></div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="col-span-2 space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Nama Barang / Ruangan</label>
                        <input type="text" name="name" id="field_name" required class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-sm focus:outline-none focus:border-indigo-500/50 transition-colors">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Kategori</label>
                        <select name="category" id="field_category" required class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-sm focus:outline-none focus:border-indigo-500/50 transition-colors appearance-none">
                            <option value="Barang">Barang</option>
                            <option value="Ruangan">Ruangan</option>
                            <option value="Elektronik">Elektronik</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Lokasi</label>
                        <input type="text" name="location" id="field_location" required class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-sm focus:outline-none focus:border-indigo-500/50 transition-colors">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Stok Total</label>
                        <input type="number" name="total_quantity" id="field_total_quantity" required min="1" class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-sm focus:outline-none focus:border-indigo-500/50 transition-colors">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Tersedia</label>
                        <input type="number" name="quantity" id="field_quantity" required min="0" class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-sm focus:outline-none focus:border-indigo-500/50 transition-colors">
                    </div>

                    <div class="col-span-2 space-y-2">
                        <label class="text-[10px] uppercase font-bold tracking-widest text-slate-500 ml-2">Kondisi</label>
                        <input type="text" name="condition" id="field_condition" required class="w-full px-5 py-4 bg-slate-800/50 border border-white/5 rounded-2xl text-sm focus:outline-none focus:border-indigo-500/50 transition-colors">
                    </div>
                </div>

                <input type="hidden" name="status" value="Available">

                <div class="pt-6 flex gap-4">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-2xl font-bold transition-all">Batal</button>
                    <button type="submit" class="flex-[2] py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl font-bold shadow-lg shadow-indigo-600/20 transition-all active:scale-95">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('itemModal');
    const container = document.getElementById('modalContainer');
    const form = document.getElementById('itemForm');
    const methodField = document.getElementById('methodField');

    function openCreateModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Inventaris Baru';
        form.action = '/products';
        methodField.innerHTML = '';
        form.reset();
        showModal();
    }

    function openEditModal(product) {
        document.getElementById('modalTitle').innerText = 'Edit Inventaris';
        form.action = '/products/' + product.id;
        methodField.innerHTML = '<input type="hidden" name="_method" value="PATCH">';
        
        document.getElementById('field_name').value = product.name;
        document.getElementById('field_category').value = product.category;
        document.getElementById('field_location').value = product.location;
        document.getElementById('field_total_quantity').value = product.total_quantity;
        document.getElementById('field_quantity').value = product.quantity;
        document.getElementById('field_condition').value = product.condition;
        
        showModal();
    }

    function showModal() {
        modal.classList.remove('hidden');
        setTimeout(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal() {
        container.classList.add('scale-95', 'opacity-0');
        container.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
@endsection
