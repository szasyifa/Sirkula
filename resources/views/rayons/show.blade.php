@extends('layouts.app')

@section('title', 'Rayon '.$rayon->name.' — Sirkula')
@section('breadcrumb', 'Rayon')

@section('content')
@php
    $isPembimbing = auth()->user()->role === 'pembimbing';
@endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Rayon {{ $rayon->name }}</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Rekap poin kolektif dan aktivitas setoran anggota rayon.
            </p>
        </div>

        <a href="{{ $isPembimbing ? route('dashboard') : route('rayons.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition shrink-0">
            {{ $isPembimbing ? '← Dasbor saya' : '← Semua rayon' }}
        </a>
    </div>

    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-5 bg-[#2E5244] text-white rounded-2xl p-7 flex flex-col justify-between">
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">
                    PERINGKAT {{ str_pad((string) $rank, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $totalRayons, 2, '0', STR_PAD_LEFT) }}
                </p>
                <div class="mt-3 font-serif text-[36px] leading-tight">{{ $rayon->name }}</div>
                <p class="mt-3 text-[13.5px] text-[#D8E5DF]">
                    Pembimbing: {{ $rayon->pembimbing?->name ?? '—' }}
                </p>
            </div>

            <p class="mt-7 text-[12.5px] text-[#C3D6CE]">
                {{ $students->count() }} siswa • Tahun ajaran 2026/2027
            </p>
        </div>

        <div class="lg:col-span-7 bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl p-7 flex flex-col justify-between">
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#66736C]">
                    POIN KOLEKTIF RAYON
                </p>
                <div class="mt-3 font-serif text-[40px] leading-none text-[#2E5244]">
                    {{ number_format($collectivePoints, 0, ',', '.') }} poin
                </div>
                <p class="mt-3 text-[13.5px] leading-relaxed text-[#5D6B64]">
                    Poin dari kontribusi anggota rayon,<br>bukan saldo akun pembimbing.
                </p>
            </div>

            @if ($students->isNotEmpty())
                <div class="mt-6">
                    <a href="{{ route('eco-ledgers.index', ['user_id' => $students->first()->id]) }}" class="inline-flex items-center justify-center rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#FCFBF7] px-7 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
                        Lihat jejak poin
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Anggota &amp; kontribusi</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">NAMA SISWA</th>
                        <th class="py-3 px-4">ROMBEL</th>
                        <th class="py-3 px-4">EMAIL</th>
                        <th class="py-3 px-4">TOTAL POIN</th>
                        <th class="py-3 px-4">SETORAN TERAKHIR</th>
                        <th class="py-3 px-4 rounded-r-lg">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    @forelse ($students as $student)
                        @php $lastTx = $student->wasteTransactions->first(); @endphp
                        <tr>
                            <td class="py-3.5 px-4 font-medium text-[#1F2D27] whitespace-nowrap">{{ $student->name }}</td>
                            <td class="py-3.5 px-4 text-[#394841] whitespace-nowrap">{{ $student->rombel?->name ?? '—' }}</td>
                            <td class="py-3.5 px-4 text-[#5D6B64]">{{ $student->email }}</td>
                            <td class="py-3.5 px-4 text-[#1F2D27] tabular-nums whitespace-nowrap">{{ number_format($student->total_points, 0, ',', '.') }} poin</td>
                            <td class="py-3.5 px-4 text-[#394841] whitespace-nowrap">
                                @if ($lastTx)
                                    {{ $lastTx->deposited_at->translatedFormat('d M') }} • {{ $lastTx->wasteCategory->name }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <a href="{{ route('eco-ledgers.index', ['user_id' => $student->id]) }}" class="text-[#2E5244] hover:underline font-medium">
                                    Profil siswa →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-[#66736C]">Belum ada siswa di rayon ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5 rounded-2xl bg-[#E6EFEB] border border-[#D4E1DB] px-6 py-4">
        <p class="text-[14px] font-semibold text-[#1F2D27]">Poin rayon adalah kontribusi bersama</p>
        <p class="mt-1 text-[12.5px] text-[#5D6B64]">
            Setoran siswa menghubungkan pengguna, kategori sampah, dan pencatat. Total poin rayon mengikuti kontribusi anggotanya.
        </p>
    </div>
@endsection

