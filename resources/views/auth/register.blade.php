@extends('layouts.guest')

@section('title', 'Daftar — Sirkula')

@section('content')
    <div class="w-full max-w-[420px]">
        <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#2E5244]">
            PENDAFTARAN SISWA
        </p>
        <h2 class="mt-3 font-serif text-[34px] leading-tight text-[#1F2D27]">
            Daftar akun siswa.
        </h2>
        <p class="mt-2 text-[13.5px] text-[#66736C]">
            Buat akun siswa dan pilih rayon untuk melihat poin setoran.
        </p>

        {{-- Menampilkan seluruh daftar pesan error validasi apabila ada input yang tidak sesuai --}}
        <x-alert :show-validation-errors="true" class="mt-5 mb-0" />

        <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
            {{-- Token CSRF: kunci pengaman agar data pendaftaran dapat diproses oleh controller --}}
            @csrf

            <div>
                <label for="name" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Nama lengkap</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    autocomplete="name"
                    required
                    class="w-full rounded-xl border @error('name') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                >
                @error('name')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="nama@smkwikrama.sch.id"
                    autocomplete="email"
                    required
                    class="w-full rounded-xl border @error('email') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                >
                @error('email')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nis" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">NIS (opsional)</label>
                    <input
                        id="nis"
                        name="nis"
                        type="text"
                        value="{{ old('nis') }}"
                        placeholder="12209010"
                        class="w-full rounded-xl border @error('nis') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                    @error('nis')
                        <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label for="rayon_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Rayon</label>
                    <select
                        id="rayon_id"
                        name="rayon_id"
                        required
                        class="w-full rounded-xl border @error('rayon_id') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                        <option value="">Pilih rayon</option>
                        @foreach ($rayons as $rayon)
                            <option value="{{ $rayon->id }}" {{ old('rayon_id') == $rayon->id ? 'selected' : '' }}>
                                {{ $rayon->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('rayon_id')
                        <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Kata sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-xl border @error('password') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                    @error('password')
                        <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Konfirmasi sandi</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        placeholder="Ulangi kata sandi"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
                </div>
            </div>

            <button
                type="submit"
                class="w-full mt-2 rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium py-3 px-5 inline-flex items-center justify-center gap-2 transition cursor-pointer"
            >
                <span>Daftar akun</span>
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="mt-6 text-center text-[13px] text-[#66736C]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-[#2E5244] hover:underline">Masuk sekarang</a>
        </p>
    </div>
@endsection
