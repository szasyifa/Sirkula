{{-- Halaman pengelolaan daftar rombel / kelas terpisah dari rayon --}}
@extends('layouts.app')

@section('title', 'Data Rombel — Sirkula')
@section('breadcrumb', 'Rombel')

@section('content')
    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Data rombel / kelas</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Kelola rombel (kelas) untuk jadwal petugas harian, terpisah dari rayon.
        </p>
    </div>

    <x-alert :show-validation-errors="true" session="rombel_status" prefix="✓ " class="mt-5" />

    <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <form method="POST" action="{{ route('rombels.store') }}" class="lg:col-span-5 bg-white border border-[#E5E1D5] rounded-2xl p-7 space-y-4">
            {{-- Token CSRF: kunci agar penambahan rombel aman diproses --}}
            @csrf
            <div>
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Tambah rombel baru</h2>
                <p class="mt-1 text-[12.5px] text-[#66736C]">Contoh: PPLG XII-1, TJKT XI-2, DKV X-1.</p>
            </div>

            <div>
                <label for="name" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Nama rombel / kelas</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Mis. PPLG XII-3" required
                    class="w-full rounded-xl border @error('name') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                @error('name')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
                @error('rombel')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-3 text-[13.5px] font-medium transition cursor-pointer">
                + Tambah rombel
            </button>
        </form>

        <div class="lg:col-span-7 space-y-5">
            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Rombel terdaftar</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                                <th class="py-3 px-4 rounded-l-lg">NAMA ROMBEL</th>
                                <th class="py-3 px-4">ANGGOTA</th>
                                <th class="py-3 px-4 rounded-r-lg text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                            @forelse ($rombels as $rombel)
                                <tr class="hover:bg-[#FCFBF7]">
                                    <td class="py-3.5 px-4 font-medium text-[#1F2D27]">{{ $rombel->name }}</td>
                                    <td class="py-3.5 px-4 text-[#5D6B64]">{{ $rombel->students_count }} siswa</td>
                                    <td class="py-3.5 px-4 text-right">
                                        <form method="POST" action="{{ route('rombels.destroy', $rombel) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[13px] font-medium text-[#8E3A32] hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-6 px-4 text-center text-[#66736C]">Belum ada rombel terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl bg-[#F2EDE0] border border-[#E5E1D5] px-6 py-4">
                <p class="text-[13.5px] font-semibold text-[#1F2D27]">Rombel vs Rayon</p>
                <p class="mt-1 text-[12.5px] leading-relaxed text-[#5D6B64]">
                    Rombel digunakan guru untuk menjadwalkan petugas piket harian, sedangkan rayon digunakan untuk pembimbingan dan rekap poin kolektif.
                </p>
            </div>
        </div>
    </div>
@endsection
