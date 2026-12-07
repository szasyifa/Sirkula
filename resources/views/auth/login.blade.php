<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Sirkula</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FCFBF7] text-[#1F2D27] antialiased">
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
    <section class="bg-[#F2EDE0] px-8 sm:px-14 py-12 flex flex-col justify-between">
        <div>
            <div>
                <span class="block text-[28px] font-bold tracking-tight text-[#2E5244] leading-none">sirkula.</span>
                <span class="block mt-2 text-[10px] font-medium tracking-[0.12em] uppercase text-[#66736C]">BANK SAMPAH RAYON</span>
            </div>

            <div class="mt-16 max-w-md">
                <p class="text-[11px] font-semibold tracking-[0.12em] uppercase text-[#2E5244]">
                    BANK SAMPAH SEKOLAH • SMK WIKRAMA BOGOR
                </p>

                <h1 class="mt-4 font-serif text-[44px] sm:text-[52px] leading-[1.08] tracking-tight text-[#1F2D27]">
                    Pengelolaan Sampah &amp; Poin Rayon.
                </h1>

                <p class="mt-5 text-[15px] leading-relaxed text-[#5D6B64]">
                    Catat setoran sampah terpilah, pantau stok perlengkapan, dan rekap poin setiap rayon dalam satu sistem.
                </p>
            </div>

            <div class="mt-12 bg-[#FCFBF7] border border-[#E5E1D5] rounded-2xl p-6 max-w-[500px]">
                <div class="text-[10.5px] font-semibold tracking-[0.1em] uppercase text-[#2E5244]">
                    ALUR PENGELOLAAN
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <div class="font-serif text-[26px] text-[#2E5244] leading-none">01</div>
                        <div class="mt-2.5 text-[13.5px] font-semibold text-[#1F2D27]">Pilah sampah</div>
                        <div class="mt-1 text-[11.5px] text-[#66736C]">Pisahkan sesuai jenis</div>
                    </div>
                    <div>
                        <div class="font-serif text-[26px] text-[#2E5244] leading-none">02</div>
                        <div class="mt-2.5 text-[13.5px] font-semibold text-[#1F2D27]">Catat setoran</div>
                        <div class="mt-1 text-[11.5px] text-[#66736C]">Timbang dengan teliti</div>
                    </div>
                    <div>
                        <div class="font-serif text-[26px] text-[#2E5244] leading-none">03</div>
                        <div class="mt-2.5 text-[13.5px] font-semibold text-[#1F2D27]">Tumbuhkan dampak</div>
                        <div class="mt-1 text-[11.5px] text-[#66736C]">Poin dan karbon tercatat</div>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-12 text-[12.5px] text-[#5D6B64]">
            Sirkula • Tahun Ajaran 2026/2027
        </p>
    </section>

    <section class="bg-[#FCFBF7] px-8 sm:px-14 py-12 flex items-center justify-center">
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

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-[#E5C7C3] bg-[#FBF2F1] px-4 py-3 text-[13px] text-[#8E3A32]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-7 space-y-4">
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
                        class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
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
                        class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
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
    </section>
</div>
</body>
</html>

