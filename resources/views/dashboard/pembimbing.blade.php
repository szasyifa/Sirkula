{{-- Halaman utama dashboard untuk pembimbing rayon --}}
@extends('layouts.app')

@section('title', 'Dashboard Pembimbing — Sirkula')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Dashboard pembimbing</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Pantau setoran siswa dan rekap poin Rayon {{ $rayon?->name ?? 'dampingan' }}.
        </p>
    </div>

    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Rayon dampingan</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $rayon?->name ?? '—' }}</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Pembimbing: {{ $user->name }}</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Poin kolektif rayon</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ number_format($rayonPoints, 0, ',', '.') }} poin</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Peringkat {{ str_pad((string) $rayonRank, 2, '0', STR_PAD_LEFT) }} dari {{ $totalRayons }} rayon</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Anggota rayon</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $rayonStudentCount }} siswa</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Terdaftar di rayon ini</p>
        </div>
    </div>

    <div class="mt-5 bg-[#2E5244] text-white rounded-2xl px-7 py-7 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="max-w-lg">
            <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">
                PERINGKAT RAYON
            </p>
            <h2 class="mt-2.5 font-serif text-[30px] leading-snug">
                Posisi {{ $rayon?->name ?? 'rayon' }} saat ini.
            </h2>
            <p class="mt-2.5 text-[13.5px] text-[#D8E5DF]">
                Pantau keaktifan siswa dan cetak laporan per murid melalui halaman Eco Ledger.
            </p>
        </div>

        <div class="font-serif text-[44px] leading-none text-[#FCFBF7] shrink-0">
            {{ str_pad((string) $rayonRank, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $totalRayons, 2, '0', STR_PAD_LEFT) }}
        </div>
    </div>

    {{-- Tabel riwayat kontribusi siswa pada rayon dampingan --}}
    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Kontribusi terbaru {{ $rayon?->name }}</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">SISWA</th>
                        <th class="py-3 px-4">KATEGORI</th>
                        <th class="py-3 px-4">BERAT</th>
                        <th class="py-3 px-4">POIN</th>
                        <th class="py-3 px-4 rounded-r-lg">TANGGAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    @forelse ($recentTransactions as $tx)
                        <tr>
                            <td class="py-4 px-4 font-medium text-[#1F2D27]">{{ $tx->student->name }}</td>
                            <td class="py-4 px-4 text-[#394841]">{{ $tx->wasteCategory->name }}</td>
                            <td class="py-4 px-4 text-[#394841]">{{ number_format((float) $tx->weight, 2, ',', '.') }} {{ $tx->wasteCategory->unit ?? 'kg' }}</td>
                            <td class="py-4 px-4 text-[#2E5244] font-medium">+{{ number_format($tx->points, 0, ',', '.') }} poin</td>
                            <td class="py-4 px-4 text-[#66736C]">{{ $tx->deposited_at->translatedFormat('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-4 text-center text-[#66736C]">Belum ada kontribusi di rayon ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($rayon)
        <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('rayons.show', $rayon) }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-6 py-3 text-[13px] font-medium text-[#1F2D27] transition">
                Lihat anggota rayon
            </a>
            <a href="{{ route('achievements.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-6 py-3 text-[13px] font-medium text-[#1F2D27] transition">
                Lihat pencapaian siswa
            </a>
        </div>
    @endif
@endsection

