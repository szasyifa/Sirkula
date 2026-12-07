@extends('layouts.app')

@section('title', 'Kategori & Aturan — Sirkula')
@section('breadcrumb', 'Kategori & aturan')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Kategori &amp; aturan</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Atur jenis sampah, perhitungan dampak, dan kelompok barang.
        </p>
    </div>

    @if (session('waste_category_status'))
        <div class="mt-5 rounded-xl border border-[#CBDAD3] bg-[#E6EFEB] px-4 py-3 text-[13px] text-[#2E5244]">
            ✓ {{ session('waste_category_status') }}
        </div>
    @endif

    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 space-y-5">
            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Kategori sampah</h2>
                    <button
                        type="button"
                        id="toggle-waste-cat-form"
                        class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-4 py-2 text-[12.5px] font-medium text-[#1F2D27] transition cursor-pointer"
                    >
                        + Tambah kategori sampah
                    </button>
                </div>

                <form id="waste-cat-form" method="POST" action="{{ route('waste-categories.store') }}" class="hidden mt-4 p-4 rounded-xl border border-[#E5E1D5] bg-[#FCFBF7] space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input
                            type="text"
                            name="name"
                            placeholder="Nama kategori sampah"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-white px-3.5 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                        <input
                            type="text"
                            name="unit"
                            value="{{ old('unit', 'kg') }}"
                            placeholder="Satuan (mis. kg, liter)"
                            list="waste-unit-options"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-white px-3.5 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input
                            type="number"
                            name="points_per_kg"
                            min="1"
                            max="100000"
                            placeholder="Poin per satuan"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-white px-3.5 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                        <input
                            type="number"
                            name="carbon_factor"
                            step="0.01"
                            min="0"
                            max="9999.99"
                            placeholder="Pengali karbon"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-white px-3.5 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                    </div>
                    <button type="submit" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-2.5 text-[13px] font-medium cursor-pointer">
                        Simpan kategori sampah
                    </button>
                </form>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                                <th class="py-3 px-4 rounded-l-lg">KATEGORI</th>
                                <th class="py-3 px-4">SATUAN</th>
                                <th class="py-3 px-4">POIN / SATUAN</th>
                                <th class="py-3 px-4 rounded-r-lg">CO<sub>2</sub>e / SATUAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                            @foreach ($wasteCategories as $cat)
                                <tr class="{{ $selectedCategory?->id === $cat->id ? 'bg-[#F8F6EE]' : 'hover:bg-[#FCFBF7]' }}">
                                    <td class="py-4 px-4 font-medium text-[#1F2D27]">
                                        <a href="{{ route('waste-categories.index', ['edit' => $cat->id]) }}" class="block hover:text-[#2E5244]">
                                            {{ $cat->name }}
                                        </a>
                                    </td>
                                    <td class="py-4 px-4 text-[#66736C]">{{ $cat->unit ?? 'kg' }}</td>
                                    <td class="py-4 px-4 text-[#394841]">{{ $cat->points_per_kg }} poin</td>
                                    <td class="py-4 px-4 text-[#394841]">{{ number_format((float) $cat->carbon_factor, 2, ',', '.') }} kg</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($selectedCategory)
                <form method="POST" action="{{ route('waste-categories.update', $selectedCategory) }}" class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                    @csrf
                    @method('PUT')
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Ubah kategori sampah</h2>
                        <span class="text-[11px] font-medium text-[#66736C]">
                            ID: WC-{{ str_pad((string) $selectedCategory->id, 3, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cat_name" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Nama kategori</label>
                                <input
                                    id="cat_name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $selectedCategory->name) }}"
                                    required
                                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                                >
                            </div>

                            <div>
                                <label for="cat_unit" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Satuan</label>
                                <input
                                    id="cat_unit"
                                    name="unit"
                                    type="text"
                                    value="{{ old('unit', $selectedCategory->unit ?? 'kg') }}"
                                    placeholder="kg atau liter"
                                    list="waste-unit-options"
                                    required
                                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="points_per_kg" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Poin per satuan</label>
                                <input
                                    id="points_per_kg"
                                    name="points_per_kg"
                                    type="number"
                                    min="1"
                                    max="100000"
                                    value="{{ old('points_per_kg', $selectedCategory->points_per_kg) }}"
                                    required
                                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                                >
                            </div>

                            <div>
                                <label for="carbon_factor" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Pengali karbon (kg CO<sub>2</sub>e / satuan)</label>
                                <input
                                    id="carbon_factor"
                                    name="carbon_factor"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    max="9999.99"
                                    value="{{ old('carbon_factor', (float) $selectedCategory->carbon_factor) }}"
                                    required
                                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                                >
                            </div>
                        </div>

                        <p id="category-formula-preview" class="text-[12px] text-[#5D6B64]">
                            2,50 {{ $selectedCategory->unit ?? 'kg' }} × {{ $selectedCategory->points_per_kg }} = {{ number_format(2.5 * $selectedCategory->points_per_kg, 0, ',', '.') }} poin •
                            2,50 {{ $selectedCategory->unit ?? 'kg' }} × {{ number_format((float) $selectedCategory->carbon_factor, 2, ',', '.') }} = {{ number_format(2.5 * (float) $selectedCategory->carbon_factor, 2, ',', '.') }} kg CO<sub>2</sub>e
                        </p>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <span class="text-[11.5px] text-[#66736C]">Kategori yang digunakan tidak dapat dihapus.</span>
                        <button type="submit" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-7 py-3 text-[13.5px] font-medium transition cursor-pointer">
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Kategori inventaris</h2>

                <ul class="mt-4 space-y-3 text-[13.5px] text-[#394841]">
                    @foreach ($inventoryCategories as $invCat)
                        <li>{{ $invCat->name }}</li>
                    @endforeach
                </ul>

                <button
                    type="button"
                    id="toggle-inv-cat-form"
                    class="mt-5 w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-4 py-3 text-[13px] font-medium text-[#1F2D27] transition cursor-pointer"
                >
                    + Tambah kategori
                </button>

                <form id="inv-cat-form" method="POST" action="{{ route('inventory-categories.store') }}" class="hidden mt-3 space-y-2.5">
                    @csrf
                    <input
                        type="text"
                        name="name"
                        placeholder="Nama kategori inventaris"
                        required
                        class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-3.5 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                    <button type="submit" class="w-full rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-4 py-2.5 text-[13px] font-medium cursor-pointer">
                        Simpan kategori
                    </button>
                </form>

                @if (session('inventory_category_added'))
                    <p class="mt-3 text-[12.5px] font-medium text-[#2E5244]">
                        ✓ {{ session('inventory_category_added') }} • berhasil ditambahkan
                    </p>
                @endif
            </div>

            <div class="bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl p-6">
                <p class="text-[10.5px] font-semibold tracking-[0.1em] uppercase text-[#2E5244]">
                    RUMUS PERHITUNGAN
                </p>
                <h3 class="mt-3 font-serif text-[28px] leading-tight text-[#1F2D27]">
                    Poin &amp; pengurangan<br>emisi karbon.
                </h3>

                <div class="mt-4 space-y-2.5 text-[12.5px] leading-relaxed text-[#5D6B64]">
                    <p>Poin = jumlah × poin per satuan</p>
                    <p>Karbon = jumlah × pengali karbon</p>
                    <p class="pt-1">Transaksi menyimpan hasil perhitungan saat setoran dicatat.</p>
                </div>
            </div>
        </div>
    </div>

    <datalist id="waste-unit-options">
        <option value="kg">
        <option value="liter">
    </datalist>

    <script>
        (function () {
            const toggleBtn = document.getElementById('toggle-inv-cat-form');
            const invForm = document.getElementById('inv-cat-form');
            if (toggleBtn && invForm) {
                toggleBtn.addEventListener('click', () => {
                    invForm.classList.toggle('hidden');
                });
            }

            const toggleWasteBtn = document.getElementById('toggle-waste-cat-form');
            const wasteForm = document.getElementById('waste-cat-form');
            if (toggleWasteBtn && wasteForm) {
                toggleWasteBtn.addEventListener('click', () => {
                    wasteForm.classList.toggle('hidden');
                });
            }

            const unitInput = document.getElementById('cat_unit');
            const pointsInput = document.getElementById('points_per_kg');
            const carbonInput = document.getElementById('carbon_factor');
            const preview = document.getElementById('category-formula-preview');
            if (pointsInput && carbonInput && preview) {
                const updateFormula = () => {
                    const unit = unitInput ? unitInput.value : 'kg';
                    const p = parseFloat(pointsInput.value || '0');
                    const c = parseFloat(carbonInput.value || '0');
                    const pts = Math.round(2.5 * p).toLocaleString('id-ID');
                    const carb = (2.5 * c).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    const cFmt = c.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    preview.innerHTML = `2,50 ${unit} × ${p} = ${pts} poin • 2,50 ${unit} × ${cFmt} = ${carb} kg CO<sub>2</sub>e`;
                };
                if (unitInput) unitInput.addEventListener('input', updateFormula);
                pointsInput.addEventListener('input', updateFormula);
                carbonInput.addEventListener('input', updateFormula);
            }
        })();
    </script>
@endsection

