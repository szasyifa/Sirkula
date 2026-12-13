@extends('layouts.app')

@section('title', 'Pengguna — Sirkula')
@section('breadcrumb', 'Pengguna')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Data pengguna</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">
                Kelola akun, peran, dan keanggotaan rayon.
            </p>
        </div>

        <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium px-6 py-3 transition shrink-0">
            + Tambah pengguna
        </a>
    </div>

    <x-alert session="user_added" prefix="✓ " class="mt-5" />

    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Siswa berkontribusi</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $studentCount }} siswa</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Tersebar di {{ $rayons->count() }} rayon aktif</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Pembimbing rayon</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $pembimbingCount }} pembimbing</div>
            <p class="mt-2 text-[12px] text-[#66736C]">Setiap rayon memiliki pembimbing</p>
        </div>

        <div class="bg-white border border-[#E5E1D5] rounded-2xl p-6">
            <p class="text-[12.5px] text-[#66736C]">Pengelola</p>
            <div class="mt-2 font-serif text-[32px] leading-tight text-[#1F2D27]">{{ $managerUsers->count() }} pengelola</div>
            <p class="mt-2 text-[12px] text-[#66736C]">{{ $managerUsers->pluck('name')->join(' dan ') }}</p>
        </div>
    </div>

    {{-- Filter data pengguna berdasarkan peran dan rayon --}}
    <form method="GET" action="{{ route('users.index') }}" class="mt-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('users.index', array_filter(['rayon_id' => $rayonId])) }}" class="rounded-xl px-5 py-2.5 text-[13px] font-medium transition {{ $role === 'all' ? 'bg-[#2E5244] text-white' : 'bg-white border border-[#DCD7C9] text-[#1F2D27] hover:bg-[#F6F2E7]' }}">
            Semua peran
        </a>
        @foreach (['admin' => 'Admin', 'guru' => 'Guru', 'pembimbing' => 'Pembimbing', 'siswa' => 'Siswa'] as $roleVal => $roleLabel)
            <a href="{{ route('users.index', array_filter(['role' => $roleVal, 'rayon_id' => $rayonId])) }}" class="rounded-xl px-5 py-2.5 text-[13px] font-medium transition {{ $role === $roleVal ? 'bg-[#2E5244] text-white' : 'bg-white border border-[#DCD7C9] text-[#1F2D27] hover:bg-[#F6F2E7]' }}">
                {{ $roleLabel }}
            </a>
        @endforeach

        @if ($role !== 'all')
            <input type="hidden" name="role" value="{{ $role }}">
        @endif
        <select name="rayon_id" onchange="this.form.submit()" class="rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[13px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]">
            <option value="">Semua rayon</option>
            @foreach ($rayons as $r)
                <option value="{{ $r->id }}" {{ (string) $rayonId === (string) $r->id ? 'selected' : '' }}>
                    {{ $r->name }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="mt-5 bg-white border border-[#E5E1D5] rounded-2xl p-6">
        <h2 class="text-[15.5px] font-semibold text-[#1F2D27]">Daftar pengguna</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2EDE0] text-[11px] font-medium tracking-[0.06em] uppercase text-[#66736C]">
                        <th class="py-3 px-4 rounded-l-lg">NAMA</th>
                        <th class="py-3 px-4">EMAIL</th>
                        <th class="py-3 px-4">PERAN</th>
                        <th class="py-3 px-4">RAYON</th>
                        <th class="py-3 px-4">ROMBEL</th>
                        <th class="py-3 px-4">TOTAL POIN</th>
                        <th class="py-3 px-4 rounded-r-lg">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECE8DC] text-[13.5px]">
                    {{-- Looping daftar pengguna beserta pagination --}}
                    @forelse ($users as $item)
                        <tr>
                            <td class="py-3.5 px-4 font-medium text-[#1F2D27] whitespace-nowrap">{{ $item->name }}</td>
                            <td class="py-3.5 px-4 text-[#5D6B64]">{{ $item->email }}</td>
                            <td class="py-3.5 px-4 text-[#394841] whitespace-nowrap">{{ ucfirst($item->role) }}</td>
                            <td class="py-3.5 px-4 text-[#394841] whitespace-nowrap">{{ $item->rayon?->name ?? '—' }}</td>
                            <td class="py-3.5 px-4 text-[#394841] whitespace-nowrap">{{ $item->rombel?->name ?? '—' }}</td>
                            <td class="py-3.5 px-4 text-[#1F2D27] tabular-nums whitespace-nowrap">
                                {{ $item->role === 'siswa' ? number_format($item->total_points, 0, ',', '.') : '—' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <a href="{{ route('users.show', $item) }}" class="text-[#2E5244] hover:underline font-medium">
                                    Lihat akun →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 px-4 text-center text-[#66736C]">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="mt-4 pt-3 border-t border-[#ECE8DC]">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <p class="mt-4 text-[12px] text-[#66736C]">
        Email unik untuk setiap pengguna • Peran menentukan akses • Rayon terhubung ke keanggotaan siswa
    </p>
@endsection

