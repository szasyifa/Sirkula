<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sirkula — Bank Sampah Rayon')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FCFBF7] text-[#1F2D27] antialiased">
@php
    $authUser = auth()->user();
    $roleLabels = [
        'admin' => 'Administrator',
        'petugas' => 'Petugas Piket',
        'pembimbing' => 'Pembimbing',
        'siswa' => 'Siswa',
    ];
    $roleBadge = [
        'admin' => 'Admin',
        'petugas' => 'Petugas',
        'pembimbing' => 'Pembimbing',
        'siswa' => 'Siswa',
    ];
    $spaceLabel = match ($authUser->role) {
        'siswa' => 'RUANG SISWA',
        'pembimbing' => 'RUANG PEMBIMBING',
        'petugas' => 'RUANG PETUGAS',
        default => 'RUANG PENGELOLA',
    };
    $breadcrumbSpace = match ($authUser->role) {
        'siswa' => 'Ruang siswa',
        'pembimbing' => 'Ruang pembimbing',
        'petugas' => 'Ruang petugas',
        default => 'Ruang pengelola',
    };
    $isAdmin = $authUser->role === 'admin';
    $navItems = match (true) {
        $isAdmin => [
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['num' => '02', 'label' => 'Transaksi sampah', 'url' => route('waste-transactions.index'), 'active' => request()->routeIs('waste-transactions.*')],
            ['num' => '03', 'label' => 'Inventaris', 'url' => route('inventory-items.index'), 'active' => request()->routeIs('inventory-items.*', 'inventory-mutations.*')],
            ['num' => '04', 'label' => 'Pengguna', 'url' => route('users.index'), 'active' => request()->routeIs('users.*')],
            ['num' => '05', 'label' => 'Rayon', 'url' => route('rayons.index'), 'active' => request()->routeIs('rayons.*')],
            ['num' => '06', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => '07', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
            ['num' => '08', 'label' => 'Laporan', 'url' => route('reports.index'), 'active' => request()->routeIs('reports.*')],
            ['num' => '09', 'label' => 'Kategori & aturan', 'url' => route('waste-categories.index'), 'active' => request()->routeIs('waste-categories.*', 'inventory-categories.*')],
        ],
        $authUser->role === 'petugas' => [
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['num' => '02', 'label' => 'Transaksi sampah', 'url' => route('waste-transactions.index'), 'active' => request()->routeIs('waste-transactions.*')],
            ['num' => '03', 'label' => 'Inventaris', 'url' => route('inventory-items.index'), 'active' => request()->routeIs('inventory-items.*', 'inventory-mutations.*')],
            ['num' => '04', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => '05', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
        ],
        $authUser->role === 'pembimbing' => array_values(array_filter([
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            $authUser->rayon_id
                ? ['num' => '02', 'label' => 'Rayon dampingan', 'url' => route('rayons.show', $authUser->rayon_id), 'active' => request()->routeIs('rayons.*')]
                : null,
            ['num' => $authUser->rayon_id ? '03' : '02', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => $authUser->rayon_id ? '04' : '03', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
        ])),
        default => [
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['num' => '02', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => '03', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
        ],
    };
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">
    <aside class="w-full lg:w-[244px] shrink-0 bg-[#F2EDE0] border-b lg:border-b-0 lg:border-r border-[#E5E1D5] flex flex-col justify-between px-5 py-6">
        <div>
            <a href="{{ route('dashboard') }}" class="block px-2 mb-7">
                <span class="block text-[26px] font-bold tracking-tight text-[#2E5244] leading-none">sirkula.</span>
                <span class="block mt-2 text-[10px] font-medium tracking-[0.12em] uppercase text-[#66736C]">BANK SAMPAH RAYON</span>
            </a>

            <div class="px-2 mb-3 text-[10px] font-semibold tracking-[0.12em] uppercase text-[#66736C]">
                {{ $spaceLabel }}
            </div>

            <nav class="space-y-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] transition {{ $item['active'] ? 'bg-[#C3D6CE] text-[#1F2D27] font-medium' : 'text-[#394841] hover:bg-[#E8E2D2]' }}"
                    >
                        <span class="text-[11px] tabular-nums {{ $item['active'] ? 'text-[#2E5244]' : 'text-[#66736C]' }}">{{ $item['num'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="mt-8 pt-6 space-y-5">
            <div class="bg-[#E3ECE8] rounded-xl px-4 py-3.5 text-[12px] leading-relaxed text-[#385247]">
                SMK Wikrama Bogor<br>Bank Sampah Rayon
            </div>

            <div class="px-1">
                <div class="text-[13.5px] font-semibold text-[#1F2D27]">{{ $authUser->name }}</div>
                <div class="text-[12px] text-[#66736C] mt-0.5">{{ $roleLabels[$authUser->role] ?? ucfirst($authUser->role) }}</div>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-[#2E5244] hover:text-[#1F2D27] cursor-pointer">
                        <span>Keluar akun</span>
                        <span aria-hidden="true">↗</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 border-b border-[#E5E1D5] bg-[#FCFBF7] px-6 lg:px-10 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-[12.5px] text-[#66736C]">
                <span>{{ $breadcrumbSpace }}</span>
                <span>/</span>
                <span class="text-[#394841]">@yield('breadcrumb', 'Dashboard')</span>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden sm:inline text-[12.5px] text-[#66736C]">
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-[#E6EFEB] border border-[#CBDAD3] text-[12px] font-medium text-[#2E5244]">
                    {{ $roleBadge[$authUser->role] ?? ucfirst($authUser->role) }}
                </span>
            </div>
        </header>

        <main class="flex-1 px-6 lg:px-10 py-8 max-w-[1140px] w-full">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-[#E5C7C3] bg-[#FBF2F1] px-4 py-3 text-[13px] text-[#8E3A32]">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-6 lg:px-10 py-5 text-[11.5px] text-[#66736C] flex flex-col sm:flex-row sm:items-center justify-between gap-2 max-w-[1140px] w-full">
            <div>© 2026 Sirkula • SMK Wikrama Bogor</div>
            <div>Bank Sampah Rayon • Tahun ajaran 2026/2027</div>
        </footer>
    </div>
</div>
</body>
</html>

