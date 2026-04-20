@extends('layouts.app')

@section('header_title', 'Daftar Inventaris')

@section('content')
<div style="display: flex; flex-direction: column; gap: 2rem;">
    <div class="grid">
        @foreach($products as $product)
            <div class="card" style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="height: 140px; background: rgba(255,255,255,0.03); border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span style="font-size: 2.5rem;">🏢</span>
                    @endif
                </div>
                <div>
                    <h3 style="margin: 0;">{{ $product->name }}</h3>
                    <p style="color: var(--text-dim); font-size: 0.85rem; margin-top: 5px;">{{ $product->location }} • {{ $product->category }}</p>
                </div>
                <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center;">
                    <span class="badge" style="background: rgba(255,255,255,0.1);">{{ $product->status }}</span>
                    <a href="/dashboard" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;">Cek Jadwal</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
