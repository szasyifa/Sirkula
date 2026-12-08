{{-- Menggunakan template utama halaman tamu (tanpa sidebar) --}}
@extends('layouts.guest')

@section('title', 'Masuk — Sirkula')

@section('content')
    <div class="w-full max-w-[400px]">
        <p class="text-[10.5px] font-semibold tracking-[0.12em] uppercase text-[#2E5244]">
            AKSES PENGGUNA
        </p>
        <h2 class="mt-3 font-serif text-[34px] leading-tight text-[#1F2D27]">
            Masuk ke Sirkula.
        </h2>
        <p class="mt-2 text-[13.5px] text-[#66736C]">
            Gunakan email dan kata sandi akun sekolah Anda.
        </p>

        {{-- Menampilkan pesan error apabila kredensial tidak valid --}}
        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-[#E5C7C3] bg-[#FBF2F1] px-4 py-3 text-[13px] text-[#8E3A32]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-7 space-y-4">
            {{-- Token CSRF: kunci pengaman agar data form dapat diproses oleh controller --}}
            @csrf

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

            <div>
                <label for="password" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Kata sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-xl border @error('password') border-[#8E3A32] @else border-[#DCD7C9] @enderror bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                >
                @error('password')
                    <small class="mt-1 block text-[12px] text-[#8E3A32]">{{ $message }}</small>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 text-[12.5px] text-[#5D6B64] cursor-pointer select-none">
                <input type="checkbox" name="remember" value="1" class="rounded border-[#DCD7C9] text-[#2E5244] focus:ring-0">
                <span>Ingat sesi saya</span>
            </label>

            <button
                type="submit"
                class="w-full mt-2 rounded-xl bg-[#2E5244] hover:bg-[#254337] text-white text-[13.5px] font-medium py-3 px-5 inline-flex items-center justify-center gap-2 transition cursor-pointer"
            >
                <span>Masuk</span>
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="mt-6 text-center text-[13px] text-[#66736C]">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-[#2E5244] hover:underline">Daftar sekarang</a>
        </p>
    </div>
@endsection
