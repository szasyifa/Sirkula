{{-- Halaman pengelolaan jadwal giliran rombel/kelas oleh guru --}}
@extends('layouts.app')

@section('title', 'Jadwal Giliran — Sirkula')
@section('breadcrumb', 'Jadwal giliran')

@section('content')
    @php
        $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
    @endphp

    <div>
        <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Jadwal giliran rombel</h1>
        <p class="mt-1.5 text-[14px] text-[#66736C]">
            Atur rombel / kelas yang bertugas menjadi petugas piket pada hari dan minggu tertentu.
        </p>
    </div>

    {{-- Menampilkan notifikasi perubahan jadwal dan pesan validasi --}}
    <x-alert :show-validation-errors="true" session="schedule_status" prefix="✓ " class="mt-5" />

    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-[#2E5244] text-white rounded-2xl p-6">
            <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#C3D6CE]">GILIRAN HARI INI</p>
            <div class="mt-2 font-serif text-[30px] leading-tight">
                {{ $todaySchedule?->rombel->name ?? 'Belum diatur' }}
            </div>
            <p class="mt-2 text-[12px] text-[#D8E5DF]">
                {{ $days[today()->dayOfWeekIso] }} • {{ today()->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Minggu berjalan</p>
            <div class="mt-2 font-serif text-[30px] leading-tight text-[#1F2D27]">
                Minggu {{ ucfirst($todayWeekType) }}
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Minggu ke-{{ today()->isoWeek }} dalam kalender akademik</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Jadwal tersimpan</p>
            <div class="mt-2 font-serif text-[30px] leading-tight text-[#1F2D27]">
                {{ $schedules->count() }} jadwal
            </div>
            <p class="mt-2 text-[12px] text-[#66736C]">Dari {{ $rombels->count() }} rombel terdaftar</p>
        </div>
    </div>

    <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <form method="POST" action="{{ route('weekly-rombel-schedules.store') }}" class="lg:col-span-5 bg-white border border-[#E5E1D5] rounded-2xl p-7 space-y-4">
            {{-- Token CSRF: kunci agar pengaturan jadwal aman diproses --}}
            @csrf
            <div>
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Atur jadwal</h2>
                <p class="mt-1 text-[12.5px] text-[#66736C]">Pilih hari, pola minggu, dan rombel yang bertugas.</p>
            </div>

            <div>
                <label for="day_of_week" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Hari</label>
                <select id="day_of_week" name="day_of_week" required
                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    @foreach ($days as $number => $day)
                        <option value="{{ $number }}" {{ (int) old('day_of_week', today()->dayOfWeekIso) === $number ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="week_type" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Jenis minggu</label>
                <select id="week_type" name="week_type" required
                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    <option value="ganjil" {{ old('week_type', $todayWeekType) === 'ganjil' ? 'selected' : '' }}>Minggu ganjil</option>
                    <option value="genap" {{ old('week_type', $todayWeekType) === 'genap' ? 'selected' : '' }}>Minggu genap</option>
                </select>
            </div>

            <div>
                <label for="rombel_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Rombel / kelas</label>
                <select id="rombel_id" name="rombel_id" required
                    class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
                    @foreach ($rombels as $rombel)
                        <option value="{{ $rombel->id }}" {{ old('rombel_id') == $rombel->id ? 'selected' : '' }}>{{ $rombel->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-5 py-3 text-[13.5px] font-medium transition cursor-pointer">
                Simpan jadwal
            </button>
        </form>

        <div class="lg:col-span-7 space-y-5">
            <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
                <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Jadwal terdaftar</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                                <th class="py-3 px-4 rounded-l-lg">HARI</th>
                                <th class="py-3 px-4">MINGGU</th>
                                <th class="py-3 px-4">ROMBEL</th>
                                <th class="py-3 px-4 rounded-r-lg text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                            @forelse ($schedules as $schedule)
                                @php
                                    $isToday = $schedule->day_of_week === today()->dayOfWeekIso && $schedule->week_type === $todayWeekType;
                                @endphp
                                <tr class="{{ $isToday ? 'bg-[#F4F8F6]' : 'hover:bg-[#FCFBF7]' }}">
                                    <td class="py-3.5 px-4 font-medium text-[#1F2D27]">
                                        {{ $days[$schedule->day_of_week] }}
                                        @if ($isToday)
                                            <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-md bg-[#E6EFEB] text-[11px] font-medium text-[#2E5244]">Hari ini</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium {{ $schedule->week_type === 'ganjil' ? 'bg-[#F2EDE0] text-[#5D6B64]' : 'bg-[#E6EFEB] text-[#2E5244]' }}">
                                            Minggu {{ ucfirst($schedule->week_type) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-medium text-[#1F2D27]">{{ $schedule->rombel->name }}</td>
                                    <td class="py-3.5 px-4 text-right">
                                        <form method="POST" action="{{ route('weekly-rombel-schedules.destroy', $schedule) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[13px] font-medium text-[#8E3A32] hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 px-4 text-center text-[#66736C]">Belum ada jadwal tersimpan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl bg-[#E6EFEB] border border-[#D4E1DB] px-6 py-4">
                <p class="text-[14px] font-semibold text-[#1F2D27]">Cara kerja akses giliran rombel</p>
                <p class="mt-1 text-[12.5px] leading-relaxed text-[#5D6B64]">
                    Siswa pada rombel yang terjadwal otomatis masuk ke dashboard petugas saat login pada hari dan minggu tersebut. Rombel berbeda dengan rayon — rayon tetap digunakan untuk rekap poin kelompok.
                </p>
            </div>
        </div>
    </div>
@endsection
