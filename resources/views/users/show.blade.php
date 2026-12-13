@extends('layouts.app')

@section('title', $user->name.' — Sirkula')
@section('breadcrumb', 'Pengguna')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">{{ $user->name }}</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                {{ ucfirst($user->role) }} • {{ $user->email }}
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('users.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
                ← Semua pengguna
            </a>
            <a href="{{ route('users.edit', $user) }}" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-2.5 text-[13px] font-medium transition">
                Ubah akun
            </a>
        </div>
    </div>

    <x-alert session="status" prefix="✓ " class="mt-5" />

    <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-[#2E5244] text-white rounded-2xl p-6">
            <p class="text-[11px] uppercase tracking-[0.1em] text-[#C3D6CE]">TOTAL POIN</p>
            <div class="mt-2 font-serif text-[28px] leading-tight">
                {{ $user->role === 'siswa' ? number_format($user->total_points, 0, ',', '.').' poin' : '—' }}
            </div>
        </div>
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Rayon</p>
            <div class="mt-2 font-serif text-[26px] leading-tight text-[#1F2D27]">{{ $user->rayon?->name ?? '—' }}</div>
        </div>
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Rombel / kelas</p>
            <div class="mt-2 font-serif text-[26px] leading-tight text-[#1F2D27]">{{ $user->rombel?->name ?? '—' }}</div>
        </div>
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">NIS</p>
            <div class="mt-2 font-serif text-[26px] leading-tight text-[#1F2D27]">{{ $user->nis ?? '—' }}</div>
        </div>
    </div>

    @if ($user->role === 'siswa')
        <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('eco-ledgers.index', ['user_id' => $user->id]) }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27]">
                Lihat eco ledger →
            </a>
            <a href="{{ route('achievements.index', ['user_id' => $user->id]) }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27]">
                Lihat pencapaian →
            </a>
        </div>

        <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Setoran terakhir</h2>
            <div class="mt-4 divide-y divide-[#ECE8DC] text-[13.5px]">
                @forelse ($user->wasteTransactions as $tx)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <span class="font-medium text-[#1F2D27]">{{ $tx->wasteCategory->name }}</span>
                            <span class="text-[#66736C]"> • {{ number_format((float) $tx->weight, 2, ',', '.') }} {{ $tx->wasteCategory->unit ?? 'kg' }}</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-[#2E5244] font-medium">+{{ $tx->points }} poin</span>
                            <a href="{{ route('waste-transactions.show', $tx) }}" class="text-[#2E5244] hover:underline">Bukti →</a>
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-[#66736C]">Belum ada setoran tercatat.</p>
                @endforelse
            </div>
        </div>
    @endif
@endsection

