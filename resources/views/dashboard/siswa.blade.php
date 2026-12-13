@extends('layouts.app')

@section('title', 'Dashboard Siswa — Sirkula')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Dashboard siswa</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Halo, {{ explode(' ', $user->name)[0] }} ({{ $user->rombel?->name ?? '—' }} • Rayon {{ $rayon?->name ?? '—' }}). Berikut ringkasan setoran dan poinmu.
        </p>
    </div>

    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-[#2E5244] text-white rounded-2xl p-7 flex flex-col justify-between">
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">
                    TOTAL POIN SAYA
                </p>
                <div class="mt-3 font-serif text-[42px] leading-none">
                    {{ number_format($user->total_points, 0, ',', '.') }} poin
                </div>
                <p class="mt-3 text-[13.5px] text-[#D8E5DF]">
                    Akumulasi poin dari seluruh setoran sampah yang tercatat.
                </p>
            </div>

            <div class="mt-7">
                <a href="{{ route('eco-ledgers.index') }}" class="w-full rounded-xl bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13.5px] font-medium py-3 px-5 inline-flex items-center justify-center gap-2 transition">
                    <span>Lihat riwayat poin</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl p-7 flex flex-col justify-between">
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#2E5244]">
                    ROMBEL {{ strtoupper($user->rombel?->name ?? '—') }}
                </p>
                <div class="mt-3 font-serif text-[34px] leading-tight text-[#1F2D27]">
                    {{ number_format($rayonPoints, 0, ',', '.') }} poin bersama
                </div>
                <p class="mt-2.5 text-[13px] text-[#5D6B64]">
                    Rayon {{ $rayon?->name ?? '—' }} • {{ $rayonStudentCount }} siswa • Pembimbing: {{ $rayon?->pembimbing?->name ?? '—' }}
                </p>
            </div>

            <p class="mt-7 text-[12.5px] font-medium text-[#2E5244]">
                Peringkat {{ str_pad((string) $rayonRank, 2, '0', STR_PAD_LEFT) }} dari {{ $totalRayons }} rayon
            </p>
        </div>
    </div>

    {{-- Ringkasan setoran terakhir dan progres pencapaian berikutnya --}}
    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 bg-white border border-[#E5E1D5] rounded-2xl p-7 flex flex-col justify-between">
            <div>
                <h2 class="text-[15px] font-semibold text-[#1F2D27]">Setoran terakhirmu</h2>

                @if ($latestTransaction)
                    <p class="mt-2 text-[12.5px] text-[#66736C]">
                        {{ $latestTransaction->deposited_at->translatedFormat('d M Y • H.i') }}
                    </p>

                    <div class="mt-4 font-serif text-[28px] leading-tight text-[#1F2D27]">
                        {{ $latestTransaction->wasteCategory->name }} / {{ number_format((float) $latestTransaction->weight, 2, ',', '.') }} {{ $latestTransaction->wasteCategory->unit ?? 'kg' }}
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-6 font-serif text-[22px] text-[#2E5244]">
                        <span>+{{ number_format($latestTransaction->points, 0, ',', '.') }} poin</span>
                        <span>{{ number_format((float) $latestTransaction->carbon, 2, ',', '.') }} kg CO<sub>2</sub>e</span>
                    </div>

                    <p class="mt-4 text-[12.5px] text-[#66736C]">
                        Dicatat oleh {{ $latestTransaction->officer->name }} • WS-{{ str_pad((string) $latestTransaction->id, 3, '0', STR_PAD_LEFT) }}
                    </p>
                @else
                    <p class="mt-4 text-[13.5px] text-[#66736C]">
                        Belum ada setoran sampah yang tercatat.
                    </p>
                @endif
            </div>

            @if ($latestTransaction)
                <div class="mt-6">
                    <a href="{{ route('waste-transactions.show', $latestTransaction) }}" class="w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13px] font-medium py-3 px-4 inline-flex items-center justify-center transition">
                        Lihat bukti setoran
                    </a>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 bg-white border border-[#E5E1D5] rounded-2xl p-7 flex flex-col justify-between">
            <div>
                @if ($nextAchievement)
                    {{-- Menghitung sisa poin dan persentase progres menuju target lencana berikutnya --}}
                    @php
                        $remaining = max($nextAchievement->required_points - $user->total_points, 0);
                        $progress = $nextAchievement->required_points > 0
                            ? min(100, (int) round(($user->total_points / $nextAchievement->required_points) * 100))
                            : 100;
                    @endphp
                    <h2 class="font-serif text-[28px] leading-tight text-[#1F2D27]">{{ $nextAchievement->name }}</h2>
                    <p class="mt-2 text-[13px] text-[#66736C]">
                        @if ($remaining > 0)
                            {{ number_format($remaining, 0, ',', '.') }} poin lagi menuju pencapaian berikutnya.
                        @else
                            Semua pencapaian telah berhasil kamu buka.
                        @endif
                    </p>

                    <div class="mt-5 w-full h-2 bg-[#E6EFEB] rounded-full overflow-hidden">
                        <div class="h-full bg-[#2E5244] rounded-full" style="width: {{ $progress }}%"></div>
                    </div>

                    <p class="mt-2.5 text-[12px] text-[#394841]">
                        {{ number_format($user->total_points, 0, ',', '.') }} / {{ number_format($nextAchievement->required_points, 0, ',', '.') }} poin
                    </p>
                @endif

                @if ($unlockedAchievements->isNotEmpty())
                    <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-[12px] text-[#2E5244]">
                        @foreach ($unlockedAchievements as $badge)
                            <span>✓ {{ $badge->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-6">
                <a href="{{ route('achievements.index') }}" class="w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13px] font-medium py-3 px-4 inline-flex items-center justify-center transition">
                    Lihat pencapaian saya
                </a>
            </div>
        </div>
    </div>

    <p class="mt-6 text-[12.5px] text-[#66736C]">
        Setoran hanya menerima cangkang telur dan minyak jelantah. Saat rombelmu bertugas, kamu dapat mencatat setoran untuk teman satu rombel.
    </p>
@endsection

