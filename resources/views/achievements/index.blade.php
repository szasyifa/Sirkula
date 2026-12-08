@extends('layouts.app')

@section('title', 'Pencapaian — Sirkula')
@section('breadcrumb', 'Pencapaian')

@section('content')
{{-- Menentukan hak akses tampilan pengelola untuk beralih antar siswa --}}
@php
    $isManager = auth()->user()->role === 'admin';
@endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Pencapaian siswa</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Pantau progres pencapaian berdasarkan poin setoran siswa.
            </p>
        </div>

        <div class="flex items-center gap-3">
            @if (! $isManager)
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
                    ← Dasbor saya
                </a>
            @endif
            @if ($selectableStudents->isNotEmpty())
                <form method="GET" action="{{ route('achievements.index') }}">
                    <select name="user_id" onchange="this.form.submit()" class="rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                        @foreach ($selectableStudents as $student)
                            <option value="{{ $student->id }}" {{ $selectedUser?->id === $student->id ? 'selected' : '' }}>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>
    </div>

    @if ($selectedUser)
        <div class="mt-7 bg-[#2E5244] text-white rounded-2xl px-7 py-7 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">
                    PENCAPAIAN {{ strtoupper($selectedUser->name) }}
                </p>
                <h2 class="mt-2 font-serif text-[32px] leading-tight">Progres pencapaian.</h2>
                <p class="mt-2 text-[13px] text-[#D8E5DF]">
                    {{ $selectedUser->rayon?->name ?? '—' }} • {{ number_format($selectedUser->total_points, 0, ',', '.') }} poin kontribusi
                </p>
            </div>

            <div class="font-serif text-[42px] leading-none text-[#FCFBF7] shrink-0">
                {{ str_pad((string) $unlockedCount, 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        {{-- Grid kartu lencana pencapaian beserta perhitungan sisa poin --}}
        <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($achievements as $index => $achievement)
                @php
                    $unlocked = $unlockedMap->get($achievement->id);
                    $remaining = max($achievement->required_points - $selectedUser->total_points, 0);
                    $progress = $achievement->required_points > 0
                        ? min(100, (int) round(($selectedUser->total_points / $achievement->required_points) * 100))
                        : 100;
                @endphp
                <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="font-serif text-[32px] leading-none text-[#2E5244]">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </div>
                        <h3 class="mt-4 font-serif text-[23px] leading-tight text-[#1F2D27]">
                            {{ $achievement->name }}
                        </h3>
                        <p class="mt-2 text-[13px] leading-relaxed text-[#66736C]">
                            {{ $achievement->description }}
                        </p>

                        <div class="mt-5 pt-4 border-t border-[#ECE8DC]">
                            @if ($unlocked)
                                <p class="text-[12.5px] font-semibold text-[#2E5244]">✓ Terbuka</p>
                                <p class="mt-1.5 text-[12px] text-[#66736C]">
                                    Terbuka pada {{ $unlocked->unlocked_at->translatedFormat('d F Y') }}
                                </p>
                            @else
                                <p class="text-[12.5px] font-semibold text-[#1F2D27]">
                                    {{ number_format($selectedUser->total_points, 0, ',', '.') }} / {{ number_format($achievement->required_points, 0, ',', '.') }} poin
                                </p>
                                <p class="mt-1.5 text-[12px] text-[#66736C]">
                                    Tersisa {{ number_format($remaining, 0, ',', '.') }} poin lagi
                                </p>
                            @endif

                            <div class="mt-3 w-full h-1.5 bg-[#E6EFEB] rounded-full overflow-hidden">
                                <div class="h-full bg-[#2E5244] rounded-full" style="width: {{ $unlocked ? 100 : $progress }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('eco-ledgers.index', ['user_id' => $selectedUser->id]) }}" class="text-[12.5px] font-medium text-[#2E5244] hover:underline">
                            Lihat pencapaian →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5 rounded-2xl bg-[#E6EFEB] border border-[#D4E1DB] px-6 py-4">
            <p class="text-[14px] font-semibold text-[#1F2D27]">Ketentuan pencapaian</p>
            <p class="mt-1 text-[12.5px] text-[#5D6B64]">
                Pencapaian terhubung ke pengguna dan mencatat waktu saat dibuka. Poin tetap berasal dari setoran, bukan dari membuka lencana.
            </p>
        </div>
    @endif
@endsection

