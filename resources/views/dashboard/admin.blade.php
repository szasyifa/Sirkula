{{-- Halaman utama dashboard untuk administrator pengelola --}}
@extends('layouts.app')

@section('title', 'Dashboard Pengelola — Sirkula')
@section('breadcrumb', 'Dashboard')

@section('content')
    {{-- Menentukan salam pembuka sesuai jam waktu setempat --}}
    @php
        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Ringkasan hari ini</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                {{ $greeting }}, {{ $user->name }}. Berikut ringkasan aktivitas bank sampah.
            </p>
        </div>

        <a href="{{ route('waste-transactions.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium px-6 py-3 transition shrink-0">
            <span>+ Catat setoran</span>
        </a>
    </div>

    <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Sampah terkumpul</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ number_format($totalKg, 2, ',', '.') }} kg
            </div>
            <p class="mt-2 text-[12px] text-[#2E5244]">+ {{ number_format($totalLiter, 2, ',', '.') }} liter minyak</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Poin tersalurkan</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ number_format($totalPoints, 0, ',', '.') }}
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Dari seluruh setoran</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Karbon dihemat</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ number_format($totalCarbon, 2, ',', '.') }} kg
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Estimasi CO<sub>2</sub>e terkumpul</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Siswa berkontribusi</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                {{ $contributingStudents }} siswa
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Dari {{ $activeRayonsCount }} rayon aktif</p>
        </div>
    </div>

    {{-- Grafik batang akumulasi setoran bulanan dan panel pengurangan emisi karbon --}}
    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-6 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Grafik setoran bulan ini</h2>
                    <p class="mt-1 text-[12.5px] text-[#66736C]">
                        Akumulasi sampah • {{ $chartReference->translatedFormat('F Y') }}
                    </p>
                </div>
                <span class="text-[10.5px] font-medium tracking-[0.08em] uppercase text-[#66736C]">KILOGRAM</span>
            </div>

            <div class="mt-8 grid grid-cols-6 gap-4 items-end h-[168px] px-2">
                @foreach ($chartBars as $bar)
                    @php
                        $heightPx = $bar['weight'] > 0
                            ? max(24, (int) round(($bar['weight'] / $maxBarWeight) * 136))
                            : 12;
                    @endphp
                    <div class="flex flex-col items-center justify-end h-full">
                        <div
                            title="{{ number_format($bar['weight'], 2, ',', '.') }} kg"
                            class="w-full max-w-[46px] rounded-t-lg transition-all {{ $bar['is_latest'] ? 'bg-[#2E5244]' : 'bg-[#BDD0C8]' }}"
                            style="height: {{ $heightPx }}px"
                        ></div>
                        <span class="mt-2.5 text-[11px] text-[#66736C]">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4 bg-[#2E5244] text-white rounded-2xl p-7 flex flex-col justify-between">
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">
                    EMISI BULAN INI
                </p>
                <h2 class="mt-3 font-serif text-[30px] leading-snug">
                    Karbon yang berhasil dikurangi.
                </h2>
            </div>

            <div class="mt-6">
                <div class="font-serif text-[34px] leading-none">
                    {{ number_format($monthCarbon, 2, ',', '.') }} kg CO<sub>2</sub>e
                </div>
                <p class="mt-3 text-[12.5px] leading-relaxed text-[#D8E5DF]">
                    Estimasi emisi yang berhasil dihindari melalui pemilahan sampah bulan ini.
                </p>
            </div>
        </div>
    </div>

    {{-- Daftar setoran terbaru dan peringkat rayon terdepan --}}
    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Setoran terbaru</h2>
                <a href="{{ route('waste-transactions.index') }}" class="text-[12.5px] font-medium text-[#2E5244] hover:underline">
                    Lihat semua →
                </a>
            </div>

            <div class="mt-4 divide-y divide-[#ECE8DC] text-[13.5px]">
                @forelse ($recentTransactions as $tx)
                    <div class="py-3.5 grid grid-cols-12 items-center gap-3">
                        <div class="col-span-4 font-medium text-[#1F2D27]">{{ $tx->student->name }}</div>
                        <div class="col-span-3 text-[#66736C]">{{ $tx->wasteCategory->name }}</div>
                        <div class="col-span-2 text-[#394841] tabular-nums">{{ number_format((float) $tx->weight, 2, ',', '.') }} {{ $tx->wasteCategory->unit ?? 'kg' }}</div>
                        <div class="col-span-1 text-[#2E5244] font-medium tabular-nums">+{{ $tx->points }}</div>
                        <div class="col-span-2 text-right">
                            <a href="{{ route('waste-transactions.show', $tx) }}" class="text-[#2E5244] hover:underline font-medium">Detail →</a>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-[#66736C]">Belum ada setoran tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-4 bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Rayon terdepan</h2>

            <div class="mt-4 space-y-3.5 text-[13.5px]">
                @foreach ($topRayons as $index => $entry)
                    <a href="{{ route('rayons.show', $entry['rayon']) }}" class="flex items-center justify-between py-1.5 hover:text-[#2E5244] transition">
                        <div class="flex items-center gap-3">
                            <span class="text-[12px] text-[#66736C] tabular-nums">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="font-medium text-[#1F2D27]">{{ $entry['rayon']->name }}</span>
                        </div>
                        <span class="text-[#394841] tabular-nums">{{ number_format($entry['points'], 0, ',', '.') }} poin</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection

