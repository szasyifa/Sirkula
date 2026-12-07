<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — Sirkula</title>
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

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-[#E5C7C3] bg-[#FBF2F1] px-4 py-3 text-[13px] text-[#8E3A32]">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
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
                        class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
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
                        class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                    >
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
                            class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                    </div>

                    <div>
                        <label for="rayon_id" class="block text-[12.5px] font-medium text-[#394841] mb-1.5">Rayon</label>
                        <select
                            id="rayon_id"
                            name="rayon_id"
                            required
                            class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
                            <option value="">Pilih rayon</option>
                            @foreach ($rayons as $rayon)
                                <option value="{{ $rayon->id }}" {{ old('rayon_id') == $rayon->id ? 'selected' : '' }}>
                                    {{ $rayon->name }}
                                </option>
                            @endforeach
                        </select>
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
                            class="w-full rounded-xl border border-[#DCD7C9] bg-white px-4 py-2.5 text-[14px] text-[#1F2D27] focus:outline-none focus:border-[#2E5244]"
                        >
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
    </section>
</div>

</body>
</html>
