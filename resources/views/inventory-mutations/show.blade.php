{{-- Halaman detail bukti pencatatan mutasi barang inventaris --}}
@extends('layouts.app')

@section('title', 'Mutasi Berhasil Dicatat — Sirkula')
@section('breadcrumb', 'Inventaris')

@section('content')
{{-- Kode referensi mutasi dan informasi unit barang --}}
@php
    $code = 'INV-'.$inventoryMutation->mutated_at->format('ymd').'-'.str_pad((string) $inventoryMutation->id, 3, '0', STR_PAD_LEFT);
    $unit = $inventoryMutation->item->unit;
    $isMasuk = $inventoryMutation->type === 'masuk';
@endphp

    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Mutasi berhasil dicatat</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Stok dan riwayat inventaris telah diperbarui.
        </p>
    </div>

    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-7">
            <p class="text-[10.5px] font-semibold tracking-[0.1em] uppercase text-[#2E5244]">
                ✓ MUTASI TERSIMPAN
            </p>
            <h2 class="mt-3 font-serif text-[32px] leading-tight text-[#1F2D27]">
                Perlengkapan siap<br>menemani aksi baik.
            </h2>
            <p class="mt-2.5 text-[12.5px] text-[#66736C]">
                {{ $code }} • {{ $inventoryMutation->mutated_at->translatedFormat('d F Y, H.i') }}
            </p>

            <div class="mt-5 pt-5 border-t border-[#ECE8DC]">
                <dl class="space-y-3 text-[13.5px]">
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Nama barang</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">{{ $inventoryMutation->item->name }}</dd>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Jenis / jumlah</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">
                            {{ $isMasuk ? 'Barang masuk' : 'Barang keluar' }} / {{ $inventoryMutation->quantity }} {{ $unit }}
                        </dd>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">{{ $isMasuk ? 'Lokasi penerimaan' : 'Rayon tujuan' }}</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">{{ $inventoryMutation->rayon?->name ?? 'Gudang pusat' }}</dd>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Dicatat oleh</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">{{ $inventoryMutation->officer->name }}</dd>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Catatan</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">{{ $inventoryMutation->note ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('inventory-mutations.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-3 text-[13.5px] font-medium text-[#1F2D27] text-center transition">
                    Lihat riwayat
                </a>
                <a href="{{ route('inventory-items.index') }}" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-3 text-[13.5px] font-medium text-center transition">
                    Kembali ke inventaris
                </a>
            </div>
        </div>

        {{-- Panel ringkasan perubahan stok sebelum dan sesudah mutasi --}}
        <div class="lg:col-span-4 bg-[#2E5244] text-white rounded-2xl p-6">
            <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">
                STOK {{ strtoupper($inventoryMutation->item->name) }}
            </p>
            <div class="mt-3 font-serif text-[32px] leading-tight">
                {{ $inventoryMutation->stock_before }} {{ $isMasuk ? '+' : '−' }} {{ $inventoryMutation->quantity }} = {{ $inventoryMutation->stock_after }} {{ $unit }}
            </div>
            <p class="mt-3 text-[13px] text-[#D8E5DF]">
                @if ($inventoryMutation->stock_after >= $inventoryMutation->item->minimum_stock)
                    Stok akhir masih di atas minimum {{ $inventoryMutation->item->minimum_stock }} {{ $unit }}.
                @else
                    Stok akhir di bawah minimum {{ $inventoryMutation->item->minimum_stock }} {{ $unit }}.
                @endif
            </p>
            <a href="{{ route('inventory-mutations.create') }}" class="mt-6 w-full rounded-xl bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13px] font-medium py-3 px-4 inline-flex items-center justify-center transition">
                + Catat mutasi lagi
            </a>
        </div>
    </div>
@endsection

