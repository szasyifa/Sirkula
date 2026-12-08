{{-- Halaman daftar dan peringkat poin kolektif seluruh rayon --}}
@extends('layouts.app')

@section('title', 'Rayon — Sirkula')
@section('breadcrumb', 'Rayon')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Data rayon</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Pantau poin kolektif dan pembimbing di setiap rayon.
        </p>
    </div>

    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Rayon aktif</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $rayons->count() }} rayon</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Terdaftar dalam program bank sampah</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Poin kolektif</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ number_format($totalCollectivePoints, 0, ',', '.') }} poin</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Akumulasi kontribusi seluruh rayon</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Rayon terdepan</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $topRayon ? $topRayon['rayon']->name : '—' }}</div>
            <p class="mt-2 text-[12px] text-[#66736C]">
                {{ $topRayon ? number_format($topRayon['points'], 0, ',', '.').' poin kolektif' : '—' }}
            </p>
        </div>
    </div>

    {{-- Kartu daftar rayon beserta pembimbing dan persentase progres poin --}}
    <div class="mt-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($rayons as $index => $item)
            @php
                $progress = min(100, (int) round(($item['points'] / $maxPoints) * 100));
            @endphp
            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12.5px] font-medium text-[#66736C] tabular-nums">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h2 class="font-serif text-[22px] leading-tight text-[#1F2D27]">
                            {{ $item['rayon']->name }}
                        </h2>
                    </div>

                    <p class="mt-3 text-[12.5px] text-[#66736C]">
                        Pembimbing: {{ $item['pembimbing_name'] }}
                    </p>

                    <div class="mt-4 font-serif text-[32px] leading-tight text-[#2E5244]">
                        {{ number_format($item['points'], 0, ',', '.') }} poin
                    </div>

                    <div class="mt-4 w-full h-1.5 bg-[#E6EFEB] rounded-full overflow-hidden">
                        <div class="h-full bg-[#2E5244] rounded-full" style="width: {{ $progress }}%"></div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between text-[12.5px]">
                    <span class="text-[#66736C]">{{ $item['student_count'] }} siswa</span>
                    <a href="{{ route('rayons.show', $item['rayon']) }}" class="text-[#2E5244] hover:underline font-medium">
                        Lihat rayon →
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection

