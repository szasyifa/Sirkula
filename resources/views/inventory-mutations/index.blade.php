{{-- Halaman riwayat seluruh mutasi barang inventaris (masuk/keluar) --}}
@extends('layouts.app')

@php
    $pageTitle = match ($type) {
        'masuk' => 'Riwayat barang masuk',
        'keluar' => 'Riwayat barang keluar',
        default => 'Riwayat inventaris',
    };
@endphp

@section('title', $pageTitle.' — Sirkula')
@section('breadcrumb', 'Inventaris')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">{{ $pageTitle }}</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Jejak pergerakan barang, dari masuk hingga digunakan.
            </p>
        </div>

        <a href="{{ route('inventory-mutations.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium px-6 py-3 transition shrink-0">
            + Catat mutasi
        </a>
    </div>

    {{-- Navigasi filter jenis mutasi --}}
    <div class="mt-7 flex flex-wrap gap-3">
        <a href="{{ route('inventory-mutations.index', ['type' => 'all']) }}" class="rounded-xl px-6 py-2.5 text-[13px] font-medium transition {{ $type === 'all' ? 'bg-[#2E5244] text-white' : 'bg-white border border-[#DCD7C9] text-[#1F2D27] hover:bg-[#F6F2E7]' }}">
            Semua mutasi
        </a>
        <a href="{{ route('inventory-mutations.index', ['type' => 'masuk']) }}" class="rounded-xl px-6 py-2.5 text-[13px] font-medium transition {{ $type === 'masuk' ? 'bg-[#2E5244] text-white' : 'bg-white border border-[#DCD7C9] text-[#1F2D27] hover:bg-[#F6F2E7]' }}">
            Barang masuk
        </a>
        <a href="{{ route('inventory-mutations.index', ['type' => 'keluar']) }}" class="rounded-xl px-6 py-2.5 text-[13px] font-medium transition {{ $type === 'keluar' ? 'bg-[#2E5244] text-white' : 'bg-white border border-[#DCD7C9] text-[#1F2D27] hover:bg-[#F6F2E7]' }}">
            Barang keluar
        </a>
    </div>

    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Aktivitas inventaris</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">TANGGAL</th>
                        <th class="py-3 px-4">NAMA BARANG</th>
                        <th class="py-3 px-4">TIPE</th>
                        <th class="py-3 px-4">JUMLAH</th>
                        <th class="py-3 px-4">RAYON</th>
                        <th class="py-3 px-4 rounded-r-lg">PETUGAS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    {{-- Looping riwayat mutasi inventaris dengan pagination --}}
                    @forelse ($mutations as $mutation)
                        <tr>
                            <td class="py-3.5 px-4 font-medium text-[#1F2D27] whitespace-nowrap">
                                <a href="{{ route('inventory-mutations.show', $mutation) }}" class="hover:underline">
                                    {{ $mutation->mutated_at->translatedFormat('d M • H.i') }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-[#1F2D27]">{{ $mutation->item->name }}</td>
                            <td class="py-3.5 px-4 text-[#394841]">{{ ucfirst($mutation->type) }}</td>
                            <td class="py-3.5 px-4 font-medium tabular-nums {{ $mutation->type === 'masuk' ? 'text-[#2E5244]' : 'text-[#394841]' }}">
                                {{ $mutation->type === 'masuk' ? '+' : '−' }}{{ $mutation->quantity }} {{ $mutation->item->unit }}
                            </td>
                            <td class="py-3.5 px-4 text-[#394841]">{{ $mutation->rayon?->name ?? 'Gudang pusat' }}</td>
                            <td class="py-3.5 px-4 text-[#2E5244]">{{ $mutation->officer->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-[#66736C]">Belum ada riwayat mutasi inventaris.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($mutations->hasPages())
            <div class="mt-4 pt-3 border-t border-[#ECE8DC]">
                {{ $mutations->links() }}
            </div>
        @endif
    </div>

    @if ($latestMutation)
        <div class="mt-4 rounded-xl bg-[#E6EFEB] border border-[#D4E1DB] px-5 py-4">
            <p class="text-[10.5px] font-semibold tracking-[0.08em] uppercase text-[#2E5244]">MUTASI TERBARU</p>
            <p class="mt-1 text-[13px] text-[#394841]">
                {{ $latestMutation->note ?: ($latestMutation->item->name.' ('.$latestMutation->quantity.' '.$latestMutation->item->unit.')') }}
                Dicatat oleh {{ $latestMutation->officer->name }}.
            </p>
        </div>
    @endif
@endsection

