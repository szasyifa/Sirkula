<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sirkula — Bank Sampah Rayon')</title>

    {{-- Memuat font dan aset CSS/JS utama melalui Vite --}}
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Placeholder style tambahan khusus dari halaman turunan --}}
    @stack('styles')
</head>

<body class="min-h-screen bg-[#FCFBF7] text-[#1F2D27] antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        {{-- Panel kiri berisi identitas Sirkula dan ringkasan alur pengelolaan sampah --}}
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

        {{-- Panel kanan untuk menampung formulir login atau registrasi --}}
        <section class="bg-[#FCFBF7] px-8 sm:px-14 py-12 flex items-center justify-center">
            @yield('content')
        </section>
    </div>

    {{-- Placeholder script tambahan khusus dari halaman turunan --}}
    @stack('scripts')
</body>

</html>
