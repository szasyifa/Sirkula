{{-- Halaman pencatatan mutasi barang masuk/keluar inventaris --}}
@extends('layouts.app')

@section('title', 'Catat Mutasi Barang — Sirkula')
@section('breadcrumb', 'Inventaris')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Catat mutasi barang</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Kelola barang masuk dan keluar dengan lebih tertib.
        </p>
    </div>

    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <form method="POST" action="{{ route('inventory-mutations.store') }}" class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-7">
            {{-- Token CSRF: memastikan permintaan mutasi stok dikirim dari formulir aplikasi --}}
            @csrf
            <h2 class="text-[16px] font-semibold text-[#1F2D27]">Detail pergerakan barang</h2>

            <input type="hidden" id="mutation_type" name="type" value="{{ old('type', $type) }}">

            <div class="mt-5 grid grid-cols-2 gap-3">
                <button
                    type="button"
                    data-type-btn="masuk"
                    class="rounded-xl px-5 py-3 text-[13.5px] font-medium transition cursor-pointer"
                >
                    Barang masuk
                </button>
                <button
                    type="button"
                    data-type-btn="keluar"
                    class="rounded-xl px-5 py-3 text-[13.5px] font-medium transition cursor-pointer"
                >
                    Barang keluar
                </button>
            </div>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="inventory_item_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Nama barang</label>
                    <select
                        id="inventory_item_id"
                        name="inventory_item_id"
                        required
                        class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                        @foreach ($items as $item)
                            <option
                                value="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-stock="{{ $item->stock }}"
                                data-unit="{{ $item->unit }}"
                                data-min="{{ $item->minimum_stock }}"
                                {{ old('inventory_item_id', $selectedItemId) == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label id="quantity-label" for="quantity" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Jumlah (pcs)</label>
                        <input
                            id="quantity"
                            name="quantity"
                            type="number"
                            min="1"
                            max="1000000"
                            value="{{ old('quantity', 20) }}"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                    </div>

                    <div id="rayon-wrapper">
                        <label for="rayon_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Rayon tujuan</label>
                        <select
                            id="rayon_id"
                            name="rayon_id"
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                            @foreach ($rayons as $rayon)
                                <option value="{{ $rayon->id }}" {{ old('rayon_id') == $rayon->id ? 'selected' : '' }}>
                                    {{ $rayon->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="warehouse-wrapper" class="hidden">
                        <label class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Lokasi penerimaan</label>
                        <input
                            type="text"
                            value="Gudang pusat"
                            readonly
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#F6F4EC] px-4 py-3 text-[13.5px] text-[#5D6B64]"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="mutated_at" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Tanggal</label>
                        <input
                            id="mutated_at"
                            name="mutated_at"
                            type="date"
                            max="{{ now()->format('Y-m-d') }}"
                            value="{{ old('mutated_at', now()->format('Y-m-d')) }}"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                    </div>

                    <div>
                        <label class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Dicatat oleh</label>
                        <input
                            type="text"
                            value="{{ auth()->user()->name }}"
                            readonly
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#F6F4EC] px-4 py-3 text-[13.5px] text-[#5D6B64]"
                        >
                    </div>
                </div>

                <div>
                    <label for="note" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Catatan</label>
                    <input
                        id="note"
                        name="note"
                        type="text"
                        value="{{ old('note') }}"
                        placeholder="Distribusi kantong pilah untuk kegiatan rayon."
                        class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-[#ECE8DC] flex items-center justify-between gap-4">
                <a href="{{ route('inventory-items.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-8 py-3 text-[13.5px] font-medium text-[#1F2D27] transition">
                    Batal
                </a>

                <button type="submit" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-7 py-3 text-[13.5px] font-medium inline-flex items-center gap-2 transition cursor-pointer">
                    <span>Simpan mutasi</span>
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </form>

        <div class="lg:col-span-4 space-y-4">
            <div class="bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl p-6">
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Stok setelah mutasi</h2>
                <p id="preview-item-name" class="mt-3 text-[13px] text-[#5D6B64]">—</p>

                <div class="mt-4 space-y-2.5 text-[13px]">
                    <div class="flex items-center justify-between">
                        <span class="text-[#5D6B64]">Stok sebelumnya</span>
                        <span id="preview-before" class="font-medium text-[#1F2D27]">0 pcs</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span id="preview-change-label" class="text-[#5D6B64]">Barang keluar</span>
                        <span id="preview-change" class="font-medium text-[#1F2D27]">−0 pcs</span>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-[#DCD7C9]">
                    <div id="preview-after" class="font-serif text-[36px] leading-tight text-[#2E5244]">0 pcs</div>
                    <p id="preview-status" class="mt-1.5 text-[12px] text-[#5D6B64]">—</p>
                </div>
            </div>

            <div class="bg-[#E6EFEB] border border-[#D4E1DB] rounded-2xl p-6">
                <h3 class="text-[14px] font-semibold text-[#1F2D27]">Catatan yang tertib</h3>
                <p class="mt-2.5 text-[12.5px] leading-relaxed text-[#394841]">
                    Barang keluar tidak boleh melebihi stok yang tersedia. Setiap mutasi menyimpan nama petugas, rayon, dan waktu pencatatan.
                </p>
            </div>
        </div>
    </div>
@endsection

{{-- Script pengaturan toggle barang masuk/keluar dan pratinjau sisa stok otomatis --}}
@push('scripts')
    <script>
        (function () {
            const typeInput = document.getElementById('mutation_type');
            const buttons = document.querySelectorAll('[data-type-btn]');
            const itemSelect = document.getElementById('inventory_item_id');
            const quantityInput = document.getElementById('quantity');
            const quantityLabel = document.getElementById('quantity-label');
            const rayonWrapper = document.getElementById('rayon-wrapper');
            const warehouseWrapper = document.getElementById('warehouse-wrapper');

            const previewName = document.getElementById('preview-item-name');
            const previewBefore = document.getElementById('preview-before');
            const previewChangeLabel = document.getElementById('preview-change-label');
            const previewChange = document.getElementById('preview-change');
            const previewAfter = document.getElementById('preview-after');
            const previewStatus = document.getElementById('preview-status');

            function syncUI() {
                const type = typeInput.value;
                const option = itemSelect.options[itemSelect.selectedIndex];
                if (!option) return;
                const name = option.dataset.name || '';
                const stock = parseInt(option.dataset.stock || '0', 10);
                const unit = option.dataset.unit || 'pcs';
                const minStock = parseInt(option.dataset.min || '0', 10);
                const qty = Math.max(0, parseInt(quantityInput.value || '0', 10));

                buttons.forEach((btn) => {
                    const isActive = btn.dataset.typeBtn === type;
                    btn.className = isActive
                        ? 'rounded-xl px-5 py-3 text-[13.5px] font-medium transition cursor-pointer bg-[#2E5244] text-white'
                        : 'rounded-xl px-5 py-3 text-[13.5px] font-medium transition cursor-pointer bg-white border border-[#DCD7C9] text-[#1F2D27] hover:bg-[#F6F2E7]';
                });

                if (type === 'masuk') {
                    rayonWrapper.classList.add('hidden');
                    warehouseWrapper.classList.remove('hidden');
                } else {
                    rayonWrapper.classList.remove('hidden');
                    warehouseWrapper.classList.add('hidden');
                }

                quantityLabel.textContent = `Jumlah (${unit})`;

                const after = type === 'masuk' ? stock + qty : stock - qty;
                previewName.textContent = name;
                previewBefore.textContent = `${stock} ${unit}`;
                previewChangeLabel.textContent = type === 'masuk' ? 'Barang masuk' : 'Barang keluar';
                previewChange.textContent = `${type === 'masuk' ? '+' : '−'}${qty} ${unit}`;
                previewAfter.textContent = `${after} ${unit}`;

                if (after < 0) {
                    previewAfter.className = 'font-serif text-[36px] leading-tight text-[#8E3A32]';
                    previewStatus.textContent = 'Melebihi stok tersedia';
                } else if (after < minStock) {
                    previewAfter.className = 'font-serif text-[36px] leading-tight text-[#8E622A]';
                    previewStatus.textContent = `Stok rendah • batas minimum ${minStock} ${unit}`;
                } else {
                    previewAfter.className = 'font-serif text-[36px] leading-tight text-[#2E5244]';
                    previewStatus.textContent = `Aman • batas minimum ${minStock} ${unit}`;
                }
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    typeInput.value = btn.dataset.typeBtn;
                    syncUI();
                });
            });

            itemSelect.addEventListener('change', syncUI);
            quantityInput.addEventListener('input', syncUI);
            syncUI();
        })();
    </script>
@endpush

