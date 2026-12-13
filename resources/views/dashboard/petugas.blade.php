{{-- Halaman utama dashboard petugas piket harian bagi siswa pada rombel yang terjadwal --}}
@extends('layouts.app')

@section('title', 'Dashboard Petugas — Sirkula')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Tugas piket hari ini</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Halo, {{ explode(' ', $user->name)[0] }}. Rombel {{ $user->rombel?->name ?? '—' }} bertugas piket hari ini — catat setoran siswa dan pantau perlengkapan operasional.
            </p>
        </div>

        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('inventory-mutations.create') }}" class="inline-flex items-center justify-center rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13.5px] font-medium px-5 py-3 transition">
                + Catat mutasi
            </a>
            <a href="{{ route('waste-transactions.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium px-6 py-3 transition">
                + Catat setoran
            </a>
        </div>
    </div>

    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-[#2E5244] text-white rounded-2xl p-6">
            <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-[#C3D6CE]">SETORAN HARI INI</p>
            <div class="mt-2 font-serif text-[32px] leading-tight">
                {{ $todayCount }} transaksi
            </div>
            <p class="mt-2 text-[12px] text-[#D8E5DF]">Total keseluruhan: {{ $totalTransactions }} setoran</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Stok perlu perhatian</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ $lowStockCount }} barang
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Di bawah batas minimum</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Mutasi hari ini</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ $recentMutationsCount }} aktivitas
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Barang masuk &amp; keluar</p>
        </div>
    </div>

    {{-- Daftar transaksi setoran terbaru dan panel pintasan akses petugas --}}
    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Setoran terbaru</h2>
                <a href="{{ route('waste-transactions.index') }}" class="text-[12.5px] font-medium text-[#2E5244] hover:underline">
                    Lihat semua →
                </a>
            </div>

            <div class="mt-4 divide-y divide-[#ECE8DC] text-[13.5px]">
                @forelse ($recentTransactions as $tx)
                    <div class="py-3.5 flex flex-col sm:grid sm:grid-cols-12 sm:items-center gap-2 sm:gap-3">
                        <div class="sm:col-span-4">
                            <div class="font-medium text-[#1F2D27]">{{ $tx->student->name }}</div>
                            <div class="text-[11.5px] text-[#66736C]">{{ $tx->student->rombel?->name ?? '—' }} • {{ $tx->rayon->name }}</div>
                        </div>
                        <div class="sm:col-span-3 text-[#66736C]">{{ $tx->wasteCategory->name }}</div>
                        <div class="sm:col-span-2 text-[#394841] tabular-nums">
                            {{ number_format((float) $tx->weight, 2, ',', '.') }} {{ $tx->wasteCategory->unit ?? 'kg' }}
                        </div>
                        <div class="sm:col-span-1 text-[#2E5244] font-medium tabular-nums">+{{ $tx->points }}</div>
                        <div class="sm:col-span-2 sm:text-right">
                            <a href="{{ route('waste-transactions.show', $tx) }}" class="text-[#2E5244] hover:underline font-medium">Detail →</a>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-[#66736C]">Belum ada setoran tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-4 bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl p-6 flex flex-col justify-between">
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#2E5244]">
                    AKSES PETUGAS HARIAN
                </p>
                <h2 class="mt-2.5 font-serif text-[26px] leading-snug text-[#1F2D27]">
                    Fokus operasional piket.
                </h2>
                <p class="mt-3 text-[13px] leading-relaxed text-[#5D6B64]">
                    Rombel {{ $user->rombel?->name ?? '—' }} (Rayon {{ $user->rayon?->name ?? '—' }}) ditugaskan guru untuk mencatat setoran siswa, memantau stok, dan mencatat mutasi perlengkapan hari ini.
                </p>
            </div>

            <div class="mt-6 flex flex-col gap-2.5">
                <a href="{{ route('inventory-items.index') }}" class="w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#FCFBF7] text-[#1F2D27] text-[13px] font-medium py-2.5 px-4 text-center transition">
                    Cek stok inventaris
                </a>
                <a href="{{ route('eco-ledgers.index') }}" class="w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#FCFBF7] text-[#1F2D27] text-[13px] font-medium py-2.5 px-4 text-center transition">
                    Lihat eco ledger saya
                </a>
            </div>
        </div>
    </div>
@endsection
