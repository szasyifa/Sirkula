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
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Memanggil komponen navigasi samping --}}
        <x-sidebar />

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Memanggil komponen bilah atas (breadcrumb & badge peran) --}}
            <x-navbar />

            <main class="flex-1 px-6 lg:px-10 py-8 max-w-[1140px] w-full">
                {{-- Menampilkan pesan error validasi global apabila ada input yang gagal diverifikasi --}}
                <x-alert :show-validation-errors="true" />

                {{-- @yield sebagai placeholder untuk menampung konten dinamis, yang nilainya akan diisi ketika file layout tersebut digunakan --}}
                @yield('content')
            </main>

            {{-- Memanggil komponen footer --}}
            <x-footer />
        </div>
    </div>

    {{-- Placeholder script JavaScript khusus dari halaman turunan (@push('scripts')) --}}
    @stack('scripts')
</body>

</html>
