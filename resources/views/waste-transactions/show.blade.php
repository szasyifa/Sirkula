{{-- Halaman bukti detail transaksi setoran sampah dan pembatalan (void) oleh admin --}}
@extends('layouts.app')

@section('title', 'Bukti Setoran — Sirkula')
@section('breadcrumb', 'Transaksi sampah')

@section('content')
{{-- Menentukan akses tampilan siswa serta kode unik bukti transaksi --}}
@php
    $isSiswa = auth()->user()->role === 'siswa';
    $receiptCode = '#WS-'.$wasteTransaction->deposited_at->format('ymd').'-'.str_pad((string) $wasteTransaction->id, 3, '0', STR_PAD_LEFT);
@endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Setoran berhasil dicatat</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Detail transaksi dan perhitungan poin setoran siswa.
            </p>
        </div>

        @if ($isSiswa)
            <a href="{{ route('dashboard') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition shrink-0">
                ← Dasbor saya
            </a>
        @endif
    </div>

    {{-- Notifikasi flash saat status transaksi berubah --}}
    <x-alert session="status" prefix="✓ " class="mt-5" />

        <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 bg-white border border-[#E5E1D5] rounded-2xl p-7">
            @if ($wasteTransaction->isVoided())
                <p class="text-[10.5px] font-semibold tracking-[0.1em] uppercase text-[#8E3A32]">
                    ✕ DIBATALKAN PADA {{ $wasteTransaction->voided_at->translatedFormat('d M Y, H.i') }}
                </p>
                <h2 class="mt-3 font-serif text-[32px] leading-tight text-[#1F2D27]">
                    Transaksi ini telah dibatalkan.
                </h2>
                <p class="mt-2 text-[13px] text-[#66736C]">
                    Poin siswa telah dikoreksi dan setoran tidak lagi dihitung pada laporan maupun peringkat rayon.
                </p>
            @else
                <p class="text-[10.5px] font-semibold tracking-[0.1em] uppercase text-[#2E5244]">
                    ✓ BERHASIL DICATAT
                </p>
                <h2 class="mt-3 font-serif text-[32px] leading-tight text-[#1F2D27]">
                    Terima kasih sudah memilah.
                </h2>
                <p class="mt-2 text-[13px] text-[#66736C]">
                    Setoran tersimpan dan poin siswa telah diperbarui.
                </p>
            @endif

            <div class="mt-6 pt-6 border-t border-[#ECE8DC]">
                <p class="text-[11px] font-semibold tracking-[0.08em] uppercase text-[#2E5244]">
                    BUKTI SETORAN {{ $receiptCode }}
                </p>

                <dl class="mt-4 space-y-3 text-[13.5px]">
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Nama siswa</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">{{ $wasteTransaction->student->name }}</dd>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Rayon</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">{{ $wasteTransaction->rayon->name }}</dd>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Kategori / jumlah</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">
                            {{ $wasteTransaction->wasteCategory->name }} / {{ number_format((float) $wasteTransaction->weight, 2, ',', '.') }} {{ $wasteTransaction->wasteCategory->unit ?? 'kg' }}
                        </dd>
                    </div>
                    <div class="grid grid-cols-12 gap-2">
                        <dt class="col-span-5 text-[#66736C]">Petugas / waktu</dt>
                        <dd class="col-span-7 font-medium text-[#1F2D27]">
                            {{ $wasteTransaction->officer->name }} / {{ $wasteTransaction->deposited_at->translatedFormat('d M Y, H.i') }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="mt-6 bg-[#E6EFEB] rounded-xl p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <div class="font-serif text-[30px] leading-none text-[#2E5244]">
                        +{{ number_format($wasteTransaction->points, 0, ',', '.') }} poin
                    </div>
                    <p class="mt-2 text-[12px] text-[#5D6B64]">
                        Total poin {{ explode(' ', $wasteTransaction->student->name)[0] }}: {{ number_format($wasteTransaction->student->total_points, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <div class="font-serif text-[30px] leading-none text-[#2E5244]">
                        {{ number_format((float) $wasteTransaction->carbon, 2, ',', '.') }} kg CO<sub>2</sub>e
                    </div>
                    <p class="mt-2 text-[12px] text-[#5D6B64]">
                        Karbon berhasil dihemat
                    </p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                @if ($isSiswa)
                    <a href="{{ route('eco-ledgers.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-3 text-[13.5px] font-medium text-[#1F2D27] text-center transition">
                        Riwayat poin saya
                    </a>
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-3 text-[13.5px] font-medium text-center transition">
                        Kembali ke dasbor
                    </a>
                @else
                    <a href="{{ route('waste-transactions.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-3 text-[13.5px] font-medium text-[#1F2D27] text-center transition">
                        Lihat semua transaksi
                    </a>
                    <a href="{{ route('waste-transactions.create') }}" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-3 text-[13.5px] font-medium text-center transition">
                        + Setoran berikutnya
                    </a>
                @endif
            </div>

            {{-- Form pembatalan transaksi (void) khusus admin agar poin siswa dikoreksi --}}
            @if (auth()->user()->role === 'admin' && ! $wasteTransaction->isVoided())
                <form
                    method="POST"
                    action="{{ route('waste-transactions.void', $wasteTransaction) }}"
                    onsubmit="return confirm('Batalkan transaksi ini dan koreksi poin siswa?')"
                    class="mt-4 pt-4 border-t border-[#ECE8DC] flex justify-end"
                >
                    {{-- Token CSRF: memastikan aksi pembatalan dikirim secara sah --}}
                    @csrf
                    <button type="submit" class="rounded-xl border border-[#E5C7C3] bg-[#FBF2F1] hover:bg-[#F6E2DF] text-[#8E3A32] px-5 py-2.5 text-[13px] font-medium transition cursor-pointer">
                        Batalkan transaksi
                    </button>
                </form>
            @endif
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div class="bg-[#2E5244] text-white rounded-2xl p-6">
                <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">
                    RIWAYAT POIN
                </p>
                <h3 class="mt-3 font-serif text-[30px] leading-tight">
                    Tercatat di Eco Ledger.
                </h3>
                <p class="mt-3 text-[13px] leading-relaxed text-[#D8E5DF]">
                    Poin siswa dan poin kolektif rayon diperbarui otomatis dari transaksi ini.
                </p>
                <a href="{{ route('eco-ledgers.index', ['user_id' => $wasteTransaction->student_id]) }}" class="mt-6 w-full rounded-xl bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13px] font-medium py-3 px-4 inline-flex items-center justify-center gap-2 transition">
                    <span>Lihat eco ledger</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                <h3 class="text-[15px] font-semibold text-[#1F2D27]">Jejak yang utuh</h3>
                <p class="mt-2.5 text-[12.5px] leading-relaxed text-[#66736C]">
                    Siswa → kategori → petugas<br>
                    Semua tersimpan dalam satu transaksi.
                </p>

                @if ($isSiswa)
                    <a href="{{ route('dashboard') }}" class="mt-5 w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13px] font-medium py-2.5 px-4 inline-flex items-center justify-center transition">
                        Kembali ke dasbor saya
                    </a>
                @elseif (auth()->user()->role === 'admin')
                    <a href="{{ route('rayons.show', $wasteTransaction->rayon_id) }}" class="mt-5 w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13px] font-medium py-2.5 px-4 inline-flex items-center justify-center transition">
                        Lihat rayon siswa
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="mt-5 w-full rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] text-[#1F2D27] text-[13px] font-medium py-2.5 px-4 inline-flex items-center justify-center transition">
                        Kembali ke dasbor
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection

