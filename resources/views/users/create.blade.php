@extends('layouts.app')

@section('title', 'Tambah Pengguna — Sirkula')
@section('breadcrumb', 'Pengguna')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-[34px] leading-tight text-[#1F2D27]">Tambah pengguna</h1>
            <p class="mt-1.5 text-[14px] text-[#66736C]">Daftarkan akun siswa, guru, pembimbing, atau admin.</p>
        </div>

        <a href="{{ route('users.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-5 py-2.5 text-[13px] font-medium text-[#1F2D27] transition">
            ← Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('users.store') }}" class="mt-7 max-w-2xl bg-white border border-[#E5E1D5] rounded-2xl p-7 space-y-5">
        {{-- Token CSRF: kunci agar data form dapat diterima controller --}}
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-xl border @error('name') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
                @error('name')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@smkwikrama.sch.id" required class="w-full rounded-xl border @error('email') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
                @error('email')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="role" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Peran</label>
                <select id="role" name="role" required class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
                    <option value="siswa" {{ old('role', 'siswa') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="guru" {{ old('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="pembimbing" {{ old('role') === 'pembimbing' ? 'selected' : '' }}>Pembimbing</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div>
                <label for="rayon_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Rayon</label>
                <select id="rayon_id" name="rayon_id" class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
                    <option value="">Tidak terhubung rayon</option>
                    @foreach ($rayons as $rayon)
                        <option value="{{ $rayon->id }}" {{ old('rayon_id') == $rayon->id ? 'selected' : '' }}>
                            {{ $rayon->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="rombel_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Rombel / kelas siswa</label>
            <select id="rombel_id" name="rombel_id" class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
                <option value="">Pilih rombel untuk akun siswa</option>
                @foreach ($rombels as $rombel)
                    <option value="{{ $rombel->id }}" {{ old('rombel_id') == $rombel->id ? 'selected' : '' }}>{{ $rombel->name }}</option>
                @endforeach
            </select>
            @error('rombel_id')
                <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="nis" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">NIS (opsional)</label>
                <input id="nis" name="nis" type="text" value="{{ old('nis') }}" class="w-full rounded-xl border border-[#DCD7C9] bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
            </div>
            <div>
                <label for="password" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Kata sandi</label>
                <input id="password" name="password" type="password" value="{{ old('password', 'password') }}" placeholder="Minimal 8 karakter" required class="w-full rounded-xl border @error('password') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-[#FCFBF7] px-4 py-3 text-[13.5px] focus:outline-none focus:border-[#2E5244]">
                @error('password')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="pt-4 border-t border-[#ECE8DC] flex justify-end gap-3">
            <a href="{{ route('users.index') }}" class="rounded-xl border border-[#DCD7C9] bg-white hover:bg-[#F6F2E7] px-6 py-2.5 text-[13.5px] font-medium text-[#1F2D27]">Batal</a>
            <button type="submit" class="rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white px-6 py-2.5 text-[13.5px] font-medium cursor-pointer">Simpan pengguna</button>
        </div>
    </form>
@endsection

