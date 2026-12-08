{{-- Halaman detail barang inventaris dan riwayat mutasinya --}}
@extends('layouts.app')

@section('title', $inventoryItem->name.' — Sirkula')
@section('breadcrumb', 'Inventaris')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">{{ $inventoryItem->name }}</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Kategori {{ $inventoryItem->category->name }} • Batas minimum {{ $inventoryItem->minimum_stock }} {{ $inventoryItem->unit }}
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('inventory-items.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
                ← Semua barang
            </a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('inventory-items.edit', $inventoryItem) }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
                    Ubah aturan stok
                </a>
            @endif
            <a href="{{ route('inventory-mutations.create', ['item_id' => $inventoryItem->id]) }}" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-2.5 text-[13px] font-medium transition">
                + Catat mutasi
            </a>
        </div>
    </div>

    {{-- Notifikasi flash saat perubahan detail barang berhasil disimpan --}}
    <x-alert session="status" prefix="✓ " class="mt-5" />

    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-[#2E5244] text-white rounded-2xl p-6">
            <p class="text-[11px] uppercase tracking-[0.1em] text-[#C3D6CE]">STOK SAAT INI</p>
            <div class="mt-2 font-serif text-[36px] leading-tight">{{ $inventoryItem->stock }} {{ $inventoryItem->unit }}</div>
        </div>
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Batas minimum</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $inventoryItem->minimum_stock }} {{ $inventoryItem->unit }}</div>
        </div>
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Status ketersediaan</p>
            <div class="mt-2 font-serif text-[32px] leading-tight {{ $inventoryItem->stock < $inventoryItem->minimum_stock ? 'text-[#8E622A]' : 'text-[#2E5244]' }}">
                {{ $inventoryItem->stock < $inventoryItem->minimum_stock ? 'Stok rendah' : 'Aman' }}
            </div>
        </div>
    </div>

    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Riwayat mutasi barang ini</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">TANGGAL</th>
                        <th class="py-3 px-4">TIPE</th>
                        <th class="py-3 px-4">JUMLAH</th>
                        <th class="py-3 px-4">STOK AKHIR</th>
                        <th class="py-3 px-4">RAYON / LOKASI</th>
                        <th class="py-3 px-4 rounded-r-lg">PETUGAS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    {{-- Looping riwayat keluar/masuk barang --}}
                    @forelse ($inventoryItem->mutations as $mutation)
                        <tr>
                            <td class="py-3.5 px-4 text-[#1F2D27]">{{ $mutation->mutated_at->translatedFormat('d M • H.i') }}</td>
                            <td class="py-3.5 px-4">{{ ucfirst($mutation->type) }}</td>
                            <td class="py-3.5 px-4 font-medium {{ $mutation->type === 'masuk' ? 'text-[#2E5244]' : 'text-[#394841]' }}">
                                {{ $mutation->type === 'masuk' ? '+' : '−' }}{{ $mutation->quantity }} {{ $inventoryItem->unit }}
                            </td>
                            <td class="py-3.5 px-4">{{ $mutation->stock_after }} {{ $inventoryItem->unit }}</td>
                            <td class="py-3.5 px-4">{{ $mutation->rayon?->name ?? 'Gudang pusat' }}</td>
                            <td class="py-3.5 px-4 text-[#2E5244]">{{ $mutation->officer->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-[#66736C]">Belum ada mutasi tercatat untuk barang ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

