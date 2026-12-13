{{-- Komponen bilah atas (navbar) yang menampilkan breadcrumb halaman, tanggal, dan lencana peran --}}
@php
    $authUser = auth()->user();
    $isScheduledOfficer = $authUser->isScheduledOfficerToday();

    $roleBadge = [
        'admin' => 'Admin',
        'guru' => 'Guru',
        'pembimbing' => 'Pembimbing',
        'siswa' => $isScheduledOfficer ? 'Petugas' : 'Siswa',
    ];

    $breadcrumbSpace = match (true) {
        $isScheduledOfficer => 'Ruang petugas',
        $authUser->role === 'siswa' => 'Ruang siswa',
        $authUser->role === 'pembimbing' => 'Ruang pembimbing',
        $authUser->role === 'guru' => 'Ruang guru',
        default => 'Ruang pengelola',
    };
@endphp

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
