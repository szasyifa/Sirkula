{{-- Halaman daftar transaksi setoran sampah beserta pencarian dan filter periode --}}
@extends('layouts.app')

@section('title', 'Transaksi Sampah — Sirkula')
@section('breadcrumb', 'Transaksi sampah')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Transaksi sampah</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Seluruh setoran tercatat rapi dan mudah ditelusuri.
            </p>
        </div>

        <a href="{{ route('waste-transactions.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium px-6 py-3 transition shrink-0">
            + Catat setoran
        </a>
    </div>

    {{-- Formulir pencarian siswa/ID transaksi serta filter rayon dan bulan --}}
    <form method="GET" action="{{ route('waste-transactions.index') }}"
        class="mt-7 bg-white border border-[#E5E1D5] rounded-2xl p-5">
        <label class="block text-[12.5px] font-medium text-[#394841] mb-2.5">Siswa / ID transaksi</label>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari siswa atau ID transaksi"
                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-2.5 pr-10 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                <button type="submit"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#66736C] hover:text-[#1F2D27] cursor-pointer"
                    aria-label="Cari">
                    ⌕
                </button>
            </div>

            <div class="md:col-span-2">
                <select name="rayon_id" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    <option value="all" {{ $rayonId === 'all' ? 'selected' : '' }}>Semua rayon</option>
                    @foreach ($rayons as $rayon)
                        <option value="{{ $rayon->id }}"
                            {{ (string) $rayonId === (string) $rayon->id ? 'selected' : '' }}>
                            {{ $rayon->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="month" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    <option value="all" {{ $month === 'all' ? 'selected' : '' }}>Semua bulan</option>
                    @foreach ($months as $ym)
                        <option value="{{ $ym }}" {{ $month === $ym ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('reports.index') }}"
                        class="w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-4 py-2.5 text-[13.5px] font-medium text-[#1F2D27] inline-flex items-center justify-center gap-1.5 transition">
                        <span>Lihat laporan</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-4 py-2.5 text-[13.5px] font-medium text-[#1F2D27] inline-flex items-center justify-center gap-1.5 transition">
                        <span>← Dasbor piket</span>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">
            Daftar setoran •
            {{ $month !== 'all' && $month !== '' ? \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') : 'Semua periode' }}
        </h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">ID / TANGGAL</th>
                        <th class="py-3 px-4">SISWA</th>
                        <th class="py-3 px-4">RAYON</th>
                        <th class="py-3 px-4">KATEGORI</th>
                        <th class="py-3 px-4">JUMLAH</th>
                        <th class="py-3 px-4">POIN</th>
                        <th class="py-3 px-4 rounded-r-lg">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    {{-- Looping daftar transaksi setoran sampah --}}
                    @forelse ($transactions as $tx)
                        <tr class="{{ $tx->isVoided() ? 'opacity-60' : '' }}">
                            <td class="py-3.5 px-4 font-medium text-[#1F2D27] whitespace-nowrap">
                                WS-{{ str_pad((string) $tx->id, 3, '0', STR_PAD_LEFT) }} •
                                {{ $tx->deposited_at->translatedFormat('d M') }}
                                @if ($tx->isVoided())
                                    <span class="ml-1.5 text-[11px] font-semibold text-[#8E3A32]">(Dibatalkan)</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-[#1F2D27]">{{ $tx->student->name }}</td>
                            <td class="py-3.5 px-4 text-[#394841]">{{ $tx->rayon->name }}</td>
                            <td class="py-3.5 px-4 text-[#394841]">{{ $tx->wasteCategory->name }}</td>
                            <td class="py-3.5 px-4 text-[#394841] tabular-nums">
                                {{ number_format((float) $tx->weight, 2, ',', '.') }}
                                {{ $tx->wasteCategory->unit ?? 'kg' }}</td>
                            <td class="py-3.5 px-4 text-[#2E5244] font-medium tabular-nums">
                                +{{ number_format($tx->points, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('waste-transactions.show', $tx) }}"
                                    class="text-[#2E5244] hover:underline font-medium">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-[#66736C]">
                                Tidak ada transaksi yang cocok dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="mt-4 pt-3 border-t border-[#ECE8DC]">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[12px] text-[#66736C]">
        <div>
            @if ($activeRayon)
                Filter aktif: {{ $activeRayon->name }} • {{ $transactions->total() }} transaksi ditampilkan
            @else
                Menampilkan {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }} dari
                {{ $transactions->total() }} transaksi
            @endif
        </div>
        @if ($sampleTransaction)
            <a href="{{ route('waste-transactions.show', $sampleTransaction) }}"
                class="text-[#2E5244] hover:underline font-medium">
                Pilih setoran {{ $sampleTransaction->student->name }} untuk melihat contoh bukti →
            </a>
        @endif
    </div>
@endsection
