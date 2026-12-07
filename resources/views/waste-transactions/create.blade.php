@extends('layouts.app')

@section('title', 'Catat Setoran Sampah — Sirkula')
@section('breadcrumb', 'Transaksi sampah')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Catat setoran sampah</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Timbang, pilih kategori, lalu catat kontribusi siswa.
        </p>
    </div>

    <div class="mt-7 flex items-center gap-5 text-[12.5px]">
        <span class="font-semibold text-[#1F2D27]">01 Informasi setoran</span>
        <span class="w-14 h-px bg-[#DCD7C9]"></span>
        <span class="text-[#66736C]">02 Bukti &amp; dampak</span>
    </div>

    @php
        $initialStudentLabel = old('student_query');
        if (! $initialStudentLabel && $selectedStudent) {
            $initialStudentLabel = $selectedStudent->name.' • '.($selectedStudent->nis ?? '—').' • '.($selectedStudent->rayon?->name ?? '—');
        }
    @endphp

    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <form method="POST" action="{{ route('waste-transactions.store') }}" class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-7">
            @csrf
            <h2 class="text-[16px] font-semibold text-[#1F2D27]">Informasi setoran</h2>
            <p class="mt-1 text-[13px] text-[#66736C]">Pastikan sampah sudah dipilah dan ditimbang.</p>

            <div class="mt-5 pt-5 border-t border-[#ECE8DC] space-y-5">
                <div class="relative">
                    <label for="student_search" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Siswa (ketik nama atau NIS)</label>
                    <input type="hidden" id="student_id" name="student_id" value="{{ old('student_id') }}">
                    <input
                        type="text"
                        id="student_search"
                        name="student_query"
                        value="{{ $initialStudentLabel }}"
                        placeholder="Ketik nama atau NIS siswa..."
                        autocomplete="off"
                        required
                        class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                    <div
                        id="student-suggestions"
                        class="hidden absolute z-20 left-0 right-0 mt-1.5 rounded-xl border border-[#DCD7C9] bg-white shadow-sm max-h-60 overflow-y-auto divide-y divide-[#ECE8DC]"
                    ></div>

                    <div
                        id="selected-student-summary"
                        class="{{ $selectedStudent ? '' : 'hidden' }} mt-2.5 rounded-xl border border-[#CBDAD3] bg-[#E6EFEB] px-4 py-2.5 text-[12.5px] text-[#2E5244]"
                    >
                        @if ($selectedStudent)
                            Siswa terpilih: <strong>{{ $selectedStudent->name }}</strong> • NIS {{ $selectedStudent->nis ?? '—' }} • Rayon {{ $selectedStudent->rayon?->name ?? '—' }} ({{ number_format($selectedStudent->total_points, 0, ',', '.') }} poin)
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="waste_category_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Kategori sampah</label>
                        <select
                            id="waste_category_id"
                            name="waste_category_id"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-unit="{{ $category->unit ?? 'kg' }}"
                                    data-points="{{ $category->points_per_kg }}"
                                    data-carbon="{{ (float) $category->carbon_factor }}"
                                    {{ old('waste_category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }} ({{ $category->unit ?? 'kg' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label id="weight-label" for="weight" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Jumlah bersih (kg)</label>
                        <input
                            id="weight"
                            name="weight"
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="9999.99"
                            value="{{ old('weight', '2.50') }}"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="deposited_at" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Tanggal setoran</label>
                        <input
                            id="deposited_at"
                            name="deposited_at"
                            type="date"
                            max="{{ now()->format('Y-m-d') }}"
                            value="{{ old('deposited_at', now()->format('Y-m-d')) }}"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                    </div>

                    <div>
                        <label class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Petugas</label>
                        <input
                            type="text"
                            value="{{ auth()->user()->name }}"
                            readonly
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#F6F4EC] px-4 py-3 text-[13.5px] text-[#5D6B64]"
                        >
                    </div>
                </div>

                <p class="text-[12px] text-[#66736C]">
                    Poin dan karbon dihitung otomatis dari kategori sampah.
                </p>
            </div>

            <div class="mt-6 pt-5 border-t border-[#ECE8DC] flex items-center justify-between gap-4">
                <a href="{{ route('waste-transactions.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-8 py-3 text-[13.5px] font-medium text-[#1F2D27] transition">
                    Batal
                </a>

                <button type="submit" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-7 py-3 text-[13.5px] font-medium inline-flex items-center gap-2 transition cursor-pointer">
                    <span>Simpan setoran</span>
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </form>

        <div class="lg:col-span-4 space-y-4">
            <div class="bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl p-6">
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Ringkasan kontribusi</h2>
                <p id="summary-subtitle" class="mt-3 text-[13px] text-[#5D6B64]">—</p>

                <div class="mt-4 pt-4 border-t border-[#DCD7C9]">
                    <p class="text-[12px] text-[#66736C]">Poin didapat</p>
                    <div id="summary-points" class="mt-1 font-serif text-[38px] leading-tight text-[#2E5244]">+0 poin</div>
                    <p id="summary-formula" class="mt-1 text-[12px] text-[#66736C]">—</p>
                </div>

                <div class="mt-5 pt-4 border-t border-[#DCD7C9] flex items-center justify-between text-[13px]">
                    <span class="text-[#5D6B64]">Karbon dihemat</span>
                    <span id="summary-carbon" class="font-semibold text-[#1F2D27]">0,00 kg CO<sub>2</sub>e</span>
                </div>
            </div>

            <div class="bg-[#E6EFEB] border border-[#D4E1DB] rounded-2xl p-6">
                <h3 class="text-[14px] font-semibold text-[#1F2D27]">Sebelum menyimpan</h3>
                <ol class="mt-4 space-y-2.5 text-[12.5px] text-[#394841]">
                    <li class="flex gap-3"><span class="text-[#2E5244] font-medium">01</span><span>Pilih siswa dari daftar saran atau ketik NIS persis.</span></li>
                    <li class="flex gap-3"><span class="text-[#2E5244] font-medium">02</span><span>Gunakan berat/volume tanpa wadah.</span></li>
                    <li class="flex gap-3"><span class="text-[#2E5244] font-medium">03</span><span>Pastikan kategori sudah sesuai.</span></li>
                </ol>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const searchUrl = @json(route('waste-transactions.students.search'));
            const studentIdInput = document.getElementById('student_id');
            const studentSearchInput = document.getElementById('student_search');
            const suggestionsBox = document.getElementById('student-suggestions');
            const selectedSummary = document.getElementById('selected-student-summary');

            let searchTimer = null;

            function hideSuggestions() {
                suggestionsBox.classList.add('hidden');
                suggestionsBox.innerHTML = '';
            }

            function selectStudent(student) {
                studentIdInput.value = String(student.id);
                studentSearchInput.value = student.label;
                selectedSummary.innerHTML = '';

                const prefix = document.createTextNode('Siswa terpilih: ');
                const strong = document.createElement('strong');
                strong.textContent = student.name;
                const suffix = document.createTextNode(` • NIS ${student.nis} • Rayon ${student.rayon_name} (${Number(student.total_points).toLocaleString('id-ID')} poin)`);
                selectedSummary.append(prefix, strong, suffix);
                selectedSummary.classList.remove('hidden');

                hideSuggestions();
            }

            function renderSuggestions(items) {
                suggestionsBox.innerHTML = '';

                if (!Array.isArray(items) || items.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'px-4 py-3 text-[12.5px] text-[#66736C]';
                    empty.textContent = 'Siswa tidak ditemukan.';
                    suggestionsBox.appendChild(empty);
                    suggestionsBox.classList.remove('hidden');
                    return;
                }

                items.forEach((student) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'w-full text-left px-4 py-2.5 text-[13px] text-[#1F2D27] hover:bg-[#F6F2E7] transition cursor-pointer';
                    btn.textContent = student.label;
                    btn.addEventListener('click', () => selectStudent(student));
                    suggestionsBox.appendChild(btn);
                });

                suggestionsBox.classList.remove('hidden');
            }

            async function fetchStudents(query) {
                try {
                    const res = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    renderSuggestions(data);
                } catch (_) {
                    hideSuggestions();
                }
            }

            if (studentSearchInput) {
                studentSearchInput.addEventListener('input', () => {
                    studentIdInput.value = '';
                    selectedSummary.classList.add('hidden');

                    clearTimeout(searchTimer);
                    const q = studentSearchInput.value.trim();
                    searchTimer = setTimeout(() => fetchStudents(q), 150);
                });

                studentSearchInput.addEventListener('focus', () => {
                    if (!studentIdInput.value) {
                        fetchStudents(studentSearchInput.value.trim());
                    }
                });

                document.addEventListener('click', (event) => {
                    if (!suggestionsBox.contains(event.target) && event.target !== studentSearchInput) {
                        hideSuggestions();
                    }
                });
            }

            const categorySelect = document.getElementById('waste_category_id');
            const weightInput = document.getElementById('weight');
            const weightLabel = document.getElementById('weight-label');
            const subtitle = document.getElementById('summary-subtitle');
            const pointsEl = document.getElementById('summary-points');
            const formulaEl = document.getElementById('summary-formula');
            const carbonEl = document.getElementById('summary-carbon');

            function formatIdNumber(num, decimals = 2) {
                return num.toLocaleString('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                });
            }

            function updateSummary() {
                const option = categorySelect.options[categorySelect.selectedIndex];
                if (!option) return;
                const name = option.dataset.name || '';
                const unit = option.dataset.unit || 'kg';
                const pointsPerKg = parseFloat(option.dataset.points || '0');
                const carbonFactor = parseFloat(option.dataset.carbon || '0');
                const weight = Math.max(0, parseFloat(weightInput.value || '0'));

                const totalPoints = Math.round(weight * pointsPerKg);
                const totalCarbon = weight * carbonFactor;

                if (weightLabel) {
                    weightLabel.textContent = unit === 'liter' ? 'Volume bersih (liter)' : 'Berat bersih (kg)';
                }

                subtitle.textContent = `${name} × ${formatIdNumber(weight)} ${unit}`;
                pointsEl.textContent = `+${totalPoints.toLocaleString('id-ID')} poin`;
                formulaEl.textContent = `${pointsPerKg} poin × ${formatIdNumber(weight)} ${unit}`;
                carbonEl.innerHTML = `${formatIdNumber(totalCarbon)} kg CO<sub>2</sub>e`;
            }

            categorySelect.addEventListener('change', updateSummary);
            weightInput.addEventListener('input', updateSummary);
            updateSummary();
        })();
    </script>
@endsection
