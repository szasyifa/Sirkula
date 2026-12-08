{{-- Halaman formulir tambah barang inventaris baru --}}
@extends('layouts.app')

@section('title', 'Tambah Barang Inventaris — Sirkula')
@section('breadcrumb', 'Inventaris')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Tambah barang inventaris</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">Daftarkan perlengkapan baru beserta batas stok minimum.</p>
        </div>
        <a href="{{ route('inventory-items.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
            ← Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('inventory-items.store') }}" class="mt-7 max-w-2xl bg-white border border-[#E5E1D5] rounded-2xl p-7 space-y-5">
        {{-- Token CSRF: kunci pengaman agar data barang baru diproses controller --}}
        @csrf
        <div>
            <label for="name" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Nama barang</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-xl border @error('name') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
            @error('name')
                <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="inventory_category_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Kategori</label>
                <select id="inventory_category_id" name="inventory_category_id" required class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('inventory_category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="unit" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Satuan (unit)</label>
                <input id="unit" name="unit" type="text" value="{{ old('unit', 'pcs') }}" required class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="stock" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Stok awal</label>
                <input id="stock" name="stock" type="number" min="0" max="1000000" value="{{ old('stock', 0) }}" required class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
            </div>
            <div>
                <label for="minimum_stock" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Batas minimum</label>
                <input id="minimum_stock" name="minimum_stock" type="number" min="0" max="1000000" value="{{ old('minimum_stock', 5) }}" required class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
            </div>
        </div>

        <div class="pt-4 border-t border-[#ECE8DC] flex justify-end gap-3">
            <a href="{{ route('inventory-items.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-6 py-2.5 text-[13.5px] font-medium text-[#1F2D27]">Batal</a>
            <button type="submit" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-6 py-2.5 text-[13.5px] font-medium cursor-pointer">Simpan barang</button>
        </div>
    </form>
@endsection

