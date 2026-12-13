{{-- Komponen navigasi samping (sidebar) berdasarkan peran pengguna dan jadwal piket hari ini --}}
@php
    $authUser = auth()->user();
    $isScheduledOfficer = $authUser->isScheduledOfficerToday();

    $roleLabels = [
        'admin' => 'Administrator',
        'guru' => 'Guru',
        'pembimbing' => 'Pembimbing',
        'siswa' => $isScheduledOfficer ? 'Petugas Piket ('.($authUser->rombel?->name ?? 'Rombel').')' : 'Siswa',
    ];

    $spaceLabel = match (true) {
        $isScheduledOfficer => 'RUANG PETUGAS',
        $authUser->role === 'siswa' => 'RUANG SISWA',
        $authUser->role === 'pembimbing' => 'RUANG PEMBIMBING',
        $authUser->role === 'guru' => 'RUANG GURU',
        default => 'RUANG PENGELOLA',
    };

    $navItems = match (true) {
        $authUser->role === 'admin' => [
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['num' => '02', 'label' => 'Transaksi sampah', 'url' => route('waste-transactions.index'), 'active' => request()->routeIs('waste-transactions.*')],
            ['num' => '03', 'label' => 'Inventaris', 'url' => route('inventory-items.index'), 'active' => request()->routeIs('inventory-items.*', 'inventory-mutations.*')],
            ['num' => '04', 'label' => 'Pengguna', 'url' => route('users.index'), 'active' => request()->routeIs('users.*')],
            ['num' => '05', 'label' => 'Rayon', 'url' => route('rayons.index'), 'active' => request()->routeIs('rayons.*')],
            ['num' => '06', 'label' => 'Rombel / kelas', 'url' => route('rombels.index'), 'active' => request()->routeIs('rombels.*')],
            ['num' => '07', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => '08', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
            ['num' => '09', 'label' => 'Laporan', 'url' => route('reports.index'), 'active' => request()->routeIs('reports.*')],
            ['num' => '10', 'label' => 'Kategori & aturan', 'url' => route('waste-categories.index'), 'active' => request()->routeIs('waste-categories.*', 'inventory-categories.*')],
        ],
        $authUser->role === 'pembimbing' => array_values(array_filter([
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            $authUser->rayon_id
                ? ['num' => '02', 'label' => 'Rayon dampingan', 'url' => route('rayons.show', $authUser->rayon_id), 'active' => request()->routeIs('rayons.*')]
                : null,
            ['num' => $authUser->rayon_id ? '03' : '02', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => $authUser->rayon_id ? '04' : '03', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
        ])),
        $authUser->role === 'guru' => [
            ['num' => '01', 'label' => 'Jadwal giliran', 'url' => route('weekly-rombel-schedules.index'), 'active' => request()->routeIs('weekly-rombel-schedules.*')],
        ],
        $isScheduledOfficer => [
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['num' => '02', 'label' => 'Transaksi sampah', 'url' => route('waste-transactions.index'), 'active' => request()->routeIs('waste-transactions.*')],
            ['num' => '03', 'label' => 'Inventaris', 'url' => route('inventory-items.index'), 'active' => request()->routeIs('inventory-items.*', 'inventory-mutations.*')],
            ['num' => '04', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => '05', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
        ],
        default => [
            ['num' => '01', 'label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['num' => '02', 'label' => 'Eco ledger', 'url' => route('eco-ledgers.index'), 'active' => request()->routeIs('eco-ledgers.*')],
            ['num' => '03', 'label' => 'Pencapaian', 'url' => route('achievements.index'), 'active' => request()->routeIs('achievements.*')],
        ],
    };
@endphp

<aside class="w-full lg:w-[244px] shrink-0 bg-[#F2EDE0] border-b lg:border-b-0 lg:border-r border-[#E5E1D5] flex flex-col justify-between px-5 py-6">
    <div>
        {{-- Identitas aplikasi dan tautan kembali ke dashboard --}}
        <a href="{{ route('dashboard') }}" class="block px-2 mb-7">
            <span class="block text-[26px] font-bold tracking-tight text-[#2E5244] leading-none">sirkula.</span>
            <span class="block mt-2 text-[10px] font-medium tracking-[0.12em] uppercase text-[#66736C]">BANK SAMPAH RAYON</span>
        </a>

        {{-- Penanda ruang akses sesuai peran pengguna --}}
        <div class="px-2 mb-3 text-[10px] font-semibold tracking-[0.12em] uppercase text-[#66736C]">
            {{ $spaceLabel }}
        </div>

        {{-- Daftar tautan menu utama --}}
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

        {{-- Informasi akun aktif dan tombol logout --}}
        <div class="px-1">
            <div class="text-[13.5px] font-semibold text-[#1F2D27]">{{ $authUser->name }}</div>
            <div class="text-[12px] text-[#66736C] mt-0.5">{{ $roleLabels[$authUser->role] ?? ucfirst($authUser->role) }}</div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                {{-- Token CSRF: memastikan permintaan keluar dikirim dari aplikasi yang sah --}}
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-[#2E5244] hover:text-[#1F2D27] cursor-pointer">
                    <span>Keluar akun</span>
                    <span aria-hidden="true">↗</span>
                </button>
            </form>
        </div>
    </div>
</aside>
