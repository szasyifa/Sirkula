{{-- Halaman laporan rekapitulasi setoran sampah per rayon dan kategori --}}
@extends('layouts.app')

@section('title', 'Laporan — Sirkula')
@section('breadcrumb', 'Laporan')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Laporan bank sampah</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Ringkasan setoran, poin, dan karbon yang dihemat.
        </p>
    </div>

    {{-- Filter periode bulan laporan --}}
    <div class="mt-7 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-4">
            <form method="GET" action="{{ route('reports.index') }}">
                <select name="month" onchange="this.form.submit()" class="rounded-xl border border-[#DCD7C9] bg-white px-5 py-2.5 text-[13.5px] font-medium text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    <option value="all" {{ $month === 'all' ? 'selected' : '' }}>Semua periode</option>
                    @foreach ($months as $ym)
                        <option value="{{ $ym }}" {{ $month === $ym ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
            </form>

            <span class="text-[13px] text-[#66736C]">
                {{ $rayonRows->count() }} rayon • {{ $contributingStudents }} siswa berkontribusi • {{ $transactionCount }} setoran
            </span>
        </div>

        <span class="text-[12.5px] font-medium text-[#2E5244]">
            Periode: {{ $periodLabel }}
        </span>
    </div>

    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Sampah terpilah</p>
            <div class="mt-2 font-serif text-[30px] leading-tight text-[#1F2D27]">
                {{ number_format($totalKg, 2, ',', '.') }} kg
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">
                {{ number_format($totalLiter, 2, ',', '.') }} liter • {{ $transactionCount }} setoran
            </p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Poin kontribusi</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ number_format($totalPoints, 0, ',', '.') }} poin
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Tercatat pada eco ledger</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Karbon dihemat</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ number_format($totalCarbon, 2, ',', '.') }} kg CO<sub>2</sub>e
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Akumulasi hasil kategori × berat</p>
        </div>
    </div>

    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Kontribusi per rayon</h2>
            <span class="text-[12px] text-[#66736C]">Diurutkan berdasarkan poin tertinggi</span>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">NO</th>
                        <th class="py-3 px-4">RAYON</th>
                        <th class="py-3 px-4">PEMBIMBING</th>
                        <th class="py-3 px-4">SISWA</th>
                        <th class="py-3 px-4">BERAT (KG)</th>
                        <th class="py-3 px-4">VOLUME (LITER)</th>
                        <th class="py-3 px-4">TOTAL POIN</th>
                        <th class="py-3 px-4 rounded-r-lg">KONTRIBUSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    @forelse ($rayonRows as $index => $row)
                        <tr>
                            <td class="py-4 px-4 text-[#66736C] tabular-nums">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-4 px-4 font-medium text-[#1F2D27]">
                                <a href="{{ route('rayons.show', $row['rayon']) }}" class="hover:underline">{{ $row['rayon']->name }}</a>
                            </td>
                            <td class="py-4 px-4 text-[#394841]">{{ $row['pembimbing'] }}</td>
                            <td class="py-4 px-4 text-[#394841]">{{ $row['student_count'] }} siswa</td>
                            <td class="py-4 px-4 text-[#394841] tabular-nums">{{ number_format($row['weight_kg'], 2, ',', '.') }} kg</td>
                            <td class="py-4 px-4 text-[#394841] tabular-nums">{{ number_format($row['weight_liter'], 2, ',', '.') }} liter</td>
                            <td class="py-4 px-4 text-[#1F2D27] font-medium tabular-nums">{{ number_format($row['points'], 0, ',', '.') }} poin</td>
                            <td class="py-4 px-4 text-[#394841] tabular-nums">
                                <div class="flex items-center gap-3">
                                    <div class="w-20 h-1.5 bg-[#E6EFEB] rounded-full overflow-hidden hidden sm:block">
                                        <div class="h-full bg-[#2E5244] rounded-full" style="width: {{ min(100, (int) round($row['percentage'])) }}%"></div>
                                    </div>
                                    <span>{{ number_format($row['percentage'], 2, ',', '.') }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-4 text-center text-[#66736C]">Belum ada data rayon pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel ringkasan kontribusi yang dikelompokkan per kategori sampah --}}
    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Ringkasan per kategori sampah</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">KATEGORI</th>
                        <th class="py-3 px-4">SETORAN</th>
                        <th class="py-3 px-4">TOTAL JUMLAH</th>
                        <th class="py-3 px-4">TOTAL POIN</th>
                        <th class="py-3 px-4 rounded-r-lg">KARBON DIHEMAT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    @forelse ($categoryRows as $cat)
                        <tr>
                            <td class="py-3.5 px-4 font-medium text-[#1F2D27]">{{ $cat['name'] }}</td>
                            <td class="py-3.5 px-4 text-[#394841] tabular-nums">{{ $cat['transaction_count'] }} kali</td>
                            <td class="py-3.5 px-4 text-[#394841] tabular-nums">{{ number_format($cat['weight'], 2, ',', '.') }} {{ $cat['unit'] ?? 'kg' }}</td>
                            <td class="py-3.5 px-4 text-[#2E5244] font-medium tabular-nums">{{ number_format($cat['points'], 0, ',', '.') }} poin</td>
                            <td class="py-3.5 px-4 text-[#394841] tabular-nums">{{ number_format($cat['carbon'], 2, ',', '.') }} kg CO<sub>2</sub>e</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-4 text-center text-[#66736C]">Belum ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
        <div class="lg:col-span-8 bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl px-6 py-4">
            <p class="text-[14px] font-semibold text-[#1F2D27]">Dari data yang saling terhubung</p>
            <p class="mt-1 text-[12px] text-[#66736C]">
                Setoran → berat, poin &amp; karbon • Rayon → poin kolektif<br>
                Inventaris → barang, stok &amp; mutasi • Pengguna → peran &amp; keanggotaan
            </p>
        </div>

        <div class="lg:col-span-4">
            <a href="{{ route('waste-transactions.index') }}" class="w-full rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium py-3.5 px-6 inline-flex items-center justify-center gap-2 transition">
                <span>Telusuri transaksi</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
@endsection
