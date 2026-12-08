{{-- Halaman utama daftar stok barang inventaris --}}
@extends('layouts.app')

@section('title', 'Inventaris Barang — Sirkula')
@section('breadcrumb', 'Inventaris')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Inventaris barang</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Pantau ketersediaan perlengkapan di seluruh rayon.
            </p>
        </div>

        <a href="{{ route('inventory-mutations.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium px-6 py-3 transition shrink-0">
            + Catat mutasi
        </a>
    </div>

    {{-- Notifikasi flash saat barang atau mutasi baru berhasil disimpan --}}
    <x-alert session="status" prefix="✓ " class="mt-5" />

    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Jenis barang</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $items->count() }} barang</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Dalam {{ $categoryCount }} kategori</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Stok perlu perhatian</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $lowStockItems->count() }} barang</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Di bawah batas minimum</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Mutasi bulan ini</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $monthlyMutationCount }} aktivitas</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Masuk dan keluar tercatat</p>
        </div>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-3">
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('waste-categories.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] inline-flex items-center gap-1.5 transition">
                    <span>Kelola kategori</span>
                    <span aria-hidden="true">↗</span>
                </a>
                <a href="{{ route('inventory-items.create') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
                    + Tambah barang
                </a>
            @endif
        </div>

        <a href="{{ route('inventory-mutations.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] inline-flex items-center gap-1.5 transition">
            <span>Lihat riwayat</span>
            <span aria-hidden="true">→</span>
        </a>
    </div>

    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Daftar inventaris</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">NAMA BARANG</th>
                        <th class="py-3 px-4">KATEGORI</th>
                        <th class="py-3 px-4">STOK / UNIT</th>
                        <th class="py-3 px-4">MINIMUM</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-4 rounded-r-lg">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    {{-- Looping daftar barang inventaris beserta indikator status stok minimum --}}
                    @forelse ($items as $item)
                        @php $isLow = $item->stock < $item->minimum_stock; @endphp
                        <tr>
                            <td class="py-4 px-4 font-medium text-[#1F2D27]">{{ $item->name }}</td>
                            <td class="py-4 px-4 text-[#394841]">{{ $item->category->name }}</td>
                            <td class="py-4 px-4 text-[#1F2D27] tabular-nums">{{ $item->stock }} {{ $item->unit }}</td>
                            <td class="py-4 px-4 text-[#66736C] tabular-nums">{{ $item->minimum_stock }} {{ $item->unit }}</td>
                            <td class="py-4 px-4">
                                @if ($isLow)
                                    <span class="text-[#8E622A] font-medium">Stok rendah</span>
                                @else
                                    <span class="text-[#2E5244] font-medium">Aman</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <a href="{{ route('inventory-items.show', $item) }}" class="text-[#2E5244] hover:underline font-medium">
                                    Detail barang →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-[#66736C]">Belum ada data barang inventaris.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($lowStockItems->isNotEmpty())
        <div class="mt-4 rounded-xl bg-[#F2EDE0] border border-[#E5E1D5] px-5 py-3.5 text-[13px] text-[#8E622A]">
            ! Stok rendah: {{ $lowStockItems->pluck('name')->map(fn ($n) => strtolower($n))->join(' & ', ' & ') }}
        </div>
    @endif
@endsection

