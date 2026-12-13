{{-- Halaman formulir pencatatan setoran sampah baru --}}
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
            $initialStudentLabel = implode(' • ', [
                $selectedStudent->name,
                $selectedStudent->nis ?? '—',
                $selectedStudent->rombel?->name ?? '—',
                $selectedStudent->rayon?->name ?? '—',
            ]);
        }
    @endphp

    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <form method="POST" action="{{ route('waste-transactions.store') }}"
            class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-7">
            {{-- Token CSRF: kunci agar data formulir dapat diproses controller --}}
            @csrf
            <h2 class="text-[16px] font-semibold text-[#1F2D27]">Informasi setoran</h2>
            <p class="mt-1 text-[13px] text-[#66736C]">Pastikan sampah sudah dipilah dan ditimbang.</p>

            <div class="mt-5 pt-5 border-t border-[#ECE8DC] space-y-5">
                {{-- Pencarian & pemilihan siswa tunggal yang datanya langsung diambil dari database --}}
                <div class="relative">
                    <label for="student_search" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Siswa (pilih dari daftar atau ketik nama / NIS)</label>
                    <input type="hidden" id="student_id" name="student_id" value="{{ old('student_id', $selectedStudent?->id) }}">

                    <div class="relative">
                        <input type="text" id="student_search" name="student_query" value="{{ $initialStudentLabel }}"
                            placeholder="{{ $students->isEmpty() ? 'Belum ada siswa tersedia di database' : 'Klik untuk memilih atau ketik nama / NIS siswa...' }}"
                            autocomplete="off" required
                            class="w-full rounded-xl border @error('student_query') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-[#FCFBF7] px-4 py-3 pr-10 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                        <button type="button" id="student-dropdown-toggle" aria-label="Tampilkan daftar siswa"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-[#66736C] hover:text-[#1F2D27] cursor-pointer px-1">
                            ▾
                        </button>
                    </div>

                    <div id="student-suggestions"
                        class="hidden absolute z-20 left-0 right-0 mt-1.5 rounded-xl border border-[#DCD7C9] bg-white shadow-lg max-h-64 overflow-y-auto divide-y divide-[#ECE8DC]">
                        @forelse ($students as $student)
                            @php
                                $nis = $student->nis ?? '—';
                                $rombelName = $student->rombel?->name ?? '—';
                                $rayonName = $student->rayon?->name ?? '—';
                                $label = "{$student->name} • {$nis} • {$rombelName} • {$rayonName}";
                            @endphp
                            <button type="button"
                                data-student-option
                                data-id="{{ $student->id }}"
                                data-name="{{ $student->name }}"
                                data-nis="{{ $nis }}"
                                data-rombel="{{ $rombelName }}"
                                data-rayon="{{ $rayonName }}"
                                data-points="{{ $student->total_points }}"
                                data-label="{{ $label }}"
                                data-search="{{ strtolower($student->name.' '.$nis.' '.$rombelName.' '.$rayonName) }}"
                                class="w-full text-left px-4 py-3 hover:bg-[#F6F2E7] transition cursor-pointer flex items-center justify-between gap-3">
                                <div>
                                    <div class="text-[13.5px] font-medium text-[#1F2D27]">{{ $student->name }}</div>
                                    <div class="text-[11.5px] text-[#66736C] mt-0.5">NIS {{ $nis }} • {{ number_format($student->total_points, 0, ',', '.') }} poin</div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="px-2.5 py-1 rounded-md bg-[#E6EFEB] text-[11px] font-medium text-[#2E5244]">{{ $rombelName }}</span>
                                    <span class="px-2.5 py-1 rounded-md bg-[#F2EDE0] text-[11px] font-medium text-[#5D6B64]">{{ $rayonName }}</span>
                                </div>
                            </button>
                        @empty
                            <div class="px-4 py-3 text-[12.5px] text-[#66736C]">Belum ada siswa terdaftar di database.</div>
                        @endforelse

                        <div id="student-empty-filter" class="hidden px-4 py-3 text-[12.5px] text-[#66736C]">
                            Siswa tidak ditemukan.
                        </div>
                    </div>

                    @error('student_query')
                        <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                    @enderror

                    <div id="selected-student-summary"
                        class="{{ $selectedStudent ? '' : 'hidden' }} mt-2.5 rounded-xl border border-[#CBDAD3] bg-[#E6EFEB] px-4 py-2.5 text-[12.5px] text-[#2E5244]">
                        @if ($selectedStudent)
                            Siswa terpilih: <strong>{{ $selectedStudent->name }}</strong> • NIS
                            {{ $selectedStudent->nis ?? '—' }} • Rombel {{ $selectedStudent->rombel?->name ?? '—' }} • Rayon {{ $selectedStudent->rayon?->name ?? '—' }}
                            ({{ number_format($selectedStudent->total_points, 0, ',', '.') }} poin)
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="waste_category_id"
                            class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Kategori sampah</label>
                        <select id="waste_category_id" name="waste_category_id" required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" data-name="{{ $category->name }}"
                                    data-unit="{{ $category->unit ?? 'kg' }}" data-points="{{ $category->points_per_kg }}"
                                    data-carbon="{{ (float) $category->carbon_factor }}"
                                    {{ old('waste_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->unit ?? 'kg' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label id="weight-label" for="weight"
                            class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Jumlah bersih (kg)</label>
                        <input id="weight" name="weight" type="number" step="0.01" min="0.01" max="9999.99"
                            value="{{ old('weight', '2.50') }}" required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="deposited_at" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Tanggal
                            setoran</label>
                        <input id="deposited_at" name="deposited_at" type="date" max="{{ now()->format('Y-m-d') }}"
                            value="{{ old('deposited_at', now()->format('Y-m-d')) }}" required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    </div>

                    <div>
                        <label class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Pencatat</label>
                        <input type="text" value="{{ auth()->user()->name }}" readonly
                            class="w-full rounded-xl border border-[#DCD7C9] bg-[#F6F4EC] px-4 py-3 text-[13.5px] text-[#5D6B64]">
                    </div>
                </div>

                <p class="text-[12px] text-[#66736C]">
                    Poin dan karbon dihitung otomatis dari kategori sampah.
                </p>
            </div>

            <div class="mt-6 pt-5 border-t border-[#ECE8DC] flex items-center justify-between gap-4">
                <a href="{{ route('waste-transactions.index') }}"
                    class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-8 py-3 text-[13.5px] font-medium text-[#1F2D27] transition">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-7 py-3 text-[13.5px] font-medium inline-flex items-center gap-2 transition cursor-pointer">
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
                    <li class="flex gap-3"><span class="text-[#2E5244] font-medium">01</span><span>Pilih nama siswa dari
                            daftar yang tersedia atau ketik nama / NIS.</span></li>
                    <li class="flex gap-3"><span class="text-[#2E5244] font-medium">02</span><span>Gunakan berat/volume
                            tanpa wadah.</span></li>
                    <li class="flex gap-3"><span class="text-[#2E5244] font-medium">03</span><span>Pastikan kategori sudah
                            sesuai.</span></li>
                </ol>
            </div>
        </div>
    </div>
@endsection

{{-- Script penyaringan daftar siswa langsung dari DOM dan kalkulasi estimasi poin & karbon --}}
@push('scripts')
    <script>
        (function() {
            const studentIdInput = document.getElementById('student_id');
            const studentSearchInput = document.getElementById('student_search');
            const dropdownToggle = document.getElementById('student-dropdown-toggle');
            const suggestionsBox = document.getElementById('student-suggestions');
            const selectedSummary = document.getElementById('selected-student-summary');
            const emptyFilterMsg = document.getElementById('student-empty-filter');
            const optionButtons = Array.from(document.querySelectorAll('[data-student-option]'));

            function filterAndShowSuggestions(query) {
                if (!suggestionsBox) return;
                const q = query.trim().toLowerCase();
                let visibleCount = 0;

                optionButtons.forEach((btn) => {
                    const haystack = btn.dataset.search || '';
                    const isMatch = q === '' || haystack.includes(q);
                    btn.classList.toggle('hidden', !isMatch);
                    if (isMatch) visibleCount++;
                });

                if (emptyFilterMsg) {
                    emptyFilterMsg.classList.toggle('hidden', visibleCount > 0 || optionButtons.length === 0);
                }

                suggestionsBox.classList.remove('hidden');
            }

            function hideSuggestions() {
                if (suggestionsBox) {
                    suggestionsBox.classList.add('hidden');
                }
            }

            function selectStudent(btn) {
                studentIdInput.value = btn.dataset.id || '';
                studentSearchInput.value = btn.dataset.label || '';

                selectedSummary.innerHTML = '';
                const prefix = document.createTextNode('Siswa terpilih: ');
                const strong = document.createElement('strong');
                strong.textContent = btn.dataset.name || '';
                const points = Number(btn.dataset.points || '0').toLocaleString('id-ID');
                const suffix = document.createTextNode(
                    ` • NIS ${btn.dataset.nis || '—'} • Rombel ${btn.dataset.rombel || '—'} • Rayon ${btn.dataset.rayon || '—'} (${points} poin)`
                );
                selectedSummary.append(prefix, strong, suffix);
                selectedSummary.classList.remove('hidden');

                hideSuggestions();
            }

            optionButtons.forEach((btn) => {
                btn.addEventListener('click', () => selectStudent(btn));
            });

            if (studentSearchInput) {
                studentSearchInput.addEventListener('focus', () => {
                    filterAndShowSuggestions(studentIdInput.value ? '' : studentSearchInput.value);
                });

                studentSearchInput.addEventListener('input', () => {
                    studentIdInput.value = '';
                    selectedSummary.classList.add('hidden');
                    filterAndShowSuggestions(studentSearchInput.value);
                });
            }

            if (dropdownToggle) {
                dropdownToggle.addEventListener('click', () => {
                    if (suggestionsBox.classList.contains('hidden')) {
                        filterAndShowSuggestions(studentIdInput.value ? '' : studentSearchInput.value);
                        studentSearchInput.focus();
                    } else {
                        hideSuggestions();
                    }
                });
            }

            document.addEventListener('click', (event) => {
                if (suggestionsBox && !suggestionsBox.contains(event.target)
                    && event.target !== studentSearchInput
                    && event.target !== dropdownToggle) {
                    hideSuggestions();
                }
            });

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
@endpush
