{{-- Halaman catatan mutasi poin (Eco Ledger) per siswa beserta ekspor PDF --}}
@extends('layouts.app')

@section('title', 'Eco Ledger — Sirkula')
@section('breadcrumb', 'Eco ledger')

@section('content')
{{-- Menentukan apakah pengguna hanya dapat melihat catatan poin pribadinya --}}
@php
    $isPersonalRole = in_array(auth()->user()->role, ['siswa', 'petugas'], true);
@endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Catatan poin (Eco Ledger)</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Catatan perubahan poin yang transparan untuk setiap pengguna.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @if ($isPersonalRole)
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
                    ← Dasbor saya
                </a>
            @elseif ($selectableStudents->isNotEmpty())
                <form method="GET" action="{{ route('eco-ledgers.index') }}">
                    <select name="user_id" onchange="this.form.submit()" class="rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                        @foreach ($selectableStudents as $student)
                            <option value="{{ $student->id }}" {{ $selectedUser?->id === $student->id ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->rayon?->name ?? '—' }})
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif

            @if ($selectedUser)
                <a
                    href="{{ route('eco-ledgers.export-pdf', ['user_id' => $selectedUser->id]) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-2.5 text-[13px] font-medium transition"
                >
                    <span>↓ Export PDF</span>
                </a>
            @endif
        </div>
    </div>

    @if ($selectedUser)
        <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-[#2E5244] text-white rounded-2xl p-6">
                <p class="text-[10.5px] font-semibold tracking-[0.1em] uppercase text-[#C3D6CE]">PENGGUNA TERPILIH</p>
                <div class="mt-2 font-serif text-[30px] leading-tight">{{ $selectedUser->name }}</div>
                <p class="mt-2 text-[12px] text-[#D8E5DF]">
                    {{ $selectedUser->rayon?->name ?? '—' }} • {{ $selectedUser->email }}
                </p>
            </div>

            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                <p class="text-[12.5px] text-[#66736C]">Total poin pengguna</p>
                <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                    {{ number_format($selectedUser->total_points, 0, ',', '.') }} poin
                </div>
                <p class="mt-2 text-[12px] text-[#66736C]">
                    @if ($latestLedger?->waste_transaction_id)
                        Saldo setelah setoran WS-{{ str_pad((string) $latestLedger->waste_transaction_id, 3, '0', STR_PAD_LEFT) }}
                    @else
                        Saldo poin tercatat
                    @endif
                </p>
            </div>

            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                <p class="text-[12.5px] text-[#66736C]">Setoran terakhir</p>
                <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">
                    {{ $lastPoints >= 0 ? '+' : '' }}{{ number_format($lastPoints, 0, ',', '.') }} poin
                </div>
                <p class="mt-2 text-[12px] text-[#66736C]">
                    @if ($latestLedger)
                        {{ $latestLedger->created_at->translatedFormat('d M Y') }}
                        @if ($latestLedger->wasteTransaction?->wasteCategory)
                            • {{ $latestLedger->wasteTransaction->wasteCategory->name }}
                        @endif
                    @else
                        Belum ada setoran
                    @endif
                </p>
            </div>
        </div>

        <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Riwayat eco ledger • {{ $selectedUser->name }}</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                            <th class="py-3 px-4 rounded-l-lg">TANGGAL / WAKTU</th>
                            <th class="py-3 px-4">JENIS</th>
                            <th class="py-3 px-4">JUMLAH</th>
                            <th class="py-3 px-4">DESKRIPSI</th>
                            <th class="py-3 px-4 rounded-r-lg">PENGGUNA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                        {{-- Looping seluruh entri riwayat perubahan poin pengguna terpilih --}}
                        @forelse ($ledgers as $entry)
                            <tr>
                                <td class="py-3.5 px-4 font-medium text-[#1F2D27] whitespace-nowrap">
                                    {{ $entry->created_at->translatedFormat('d M • H.i') }}
                                </td>
                                <td class="py-3.5 px-4 text-[#394841]">{{ ucfirst($entry->type) }}</td>
                                <td class="py-3.5 px-4 font-medium tabular-nums {{ $entry->points < 0 ? 'text-[#8E3A32]' : 'text-[#2E5244]' }}">
                                    {{ $entry->points >= 0 ? '+' : '' }}{{ number_format($entry->points, 0, ',', '.') }} poin
                                </td>
                                <td class="py-3.5 px-4 text-[#394841]">{{ $entry->description }}</td>
                                <td class="py-3.5 px-4 text-[#5D6B64]">{{ $selectedUser->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-4 text-center text-[#66736C]">Belum ada catatan eco ledger.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5 bg-[#F2EDE0] border border-[#E5E1D5] rounded-2xl p-6">
            <h3 class="text-[15px] font-semibold text-[#1F2D27]">Poin yang bisa ditelusuri</h3>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                <div class="sm:col-span-3">
                    <div class="font-serif text-[30px] leading-none text-[#2E5244]">{{ number_format($previousBalance, 0, ',', '.') }}</div>
                    <p class="mt-1.5 text-[12px] text-[#66736C]">
                        @if ($latestLedger?->waste_transaction_id)
                            Poin sebelum WS-{{ str_pad((string) $latestLedger->waste_transaction_id, 3, '0', STR_PAD_LEFT) }}
                        @else
                            Saldo sebelumnya
                        @endif
                    </p>
                </div>

                <div class="sm:col-span-1 text-[22px] text-[#5D6B64]">+</div>

                <div class="sm:col-span-3">
                    <div class="font-serif text-[30px] leading-none text-[#2E5244]">{{ number_format($lastPoints, 0, ',', '.') }}</div>
                    <p class="mt-1.5 text-[12px] text-[#66736C]">Poin dari setoran terbaru</p>
                </div>

                <div class="sm:col-span-1 text-[22px] text-[#5D6B64]">=</div>

                <div class="sm:col-span-4">
                    <div class="font-serif text-[30px] leading-none text-[#2E5244]">{{ number_format($selectedUser->total_points, 0, ',', '.') }} poin</div>
                    <p class="mt-1.5 text-[12px] text-[#66736C]">Total poin saat ini</p>
                </div>
            </div>
        </div>
    @else
        <div class="mt-7 bg-white border border-[#E5E1D5] rounded-2xl p-8 text-center text-[#66736C]">
            Belum ada siswa untuk ditampilkan.
        </div>
    @endif
@endsection

