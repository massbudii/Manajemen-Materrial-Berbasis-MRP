@php
    $role = $activeRole ?? session('ui_role', 'admin');

    $profiles = [
        'admin'  => ['name' => 'Budi Santoso', 'initials' => 'BS', 'label' => 'Admin Proyek'],
        'mandor' => ['name' => 'Hendra Wijaya', 'initials' => 'HW', 'label' => 'Mandor Lapangan'],
        'owner'  => ['name' => 'Ahmad Rasyid', 'initials' => 'AR', 'label' => 'Owner'],
    ];
    $currentUser = $profiles[$role] ?? $profiles['admin'];
@endphp

<!-- Top Navbar (referensi_stich) -->
<header class="h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-lg flex items-center justify-between gap-gutter-md sticky top-0 z-20">
    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm min-w-0">
        <span class="font-body text-body-sm text-light-on-surface-variant">Home</span>
        @hasSection('breadcrumb_parent')
            <span class="material-symbols-outlined text-light-outline text-title-md" aria-hidden="true">chevron_right</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">@yield('breadcrumb_parent')</span>
        @endif
        <span class="material-symbols-outlined text-light-outline text-title-md" aria-hidden="true">chevron_right</span>
        <span class="font-label text-label-md text-light-primary truncate">@yield('breadcrumb_current', 'Dashboard')</span>
    </nav>

    <div class="flex items-center gap-gutter-md">
        {{-- Pencarian --}}
        <label class="relative hidden sm:flex items-center w-64 lg:w-72">
            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-outline text-title-lg pointer-events-none">search</span>
            <input id="header-search-input" type="search" placeholder="@yield('search_placeholder', 'Cari data...')"
                   class="w-full pl-9 pr-gutter-md py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary">
        </label>

        {{-- Role Switcher (Preview UI Tahap 1) --}}
        <div class="hidden xl:flex items-center gap-1 p-1 rounded-full border border-light-outline-variant bg-light-surface" role="group" aria-label="Preview Peran">
            @foreach(['admin' => 'Admin', 'mandor' => 'Mandor', 'owner' => 'Owner'] as $rKey => $rLabel)
                <a href="{{ route('ui.switch_role', $rKey) }}"
                   class="px-3 py-1 rounded-full font-label text-label-sm whitespace-nowrap transition-colors duration-state-change {{ $role === $rKey ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                    {{ $rLabel }}
                </a>
            @endforeach
        </div>

        {{-- Notifikasi --}}
        <div class="relative">
            <button type="button" aria-label="Notifikasi"
                    onclick="document.getElementById('notif-panel').classList.toggle('hidden'); document.getElementById('profile-panel').classList.add('hidden');"
                    class="relative inline-flex items-center justify-center w-10 h-10 rounded text-light-on-surface-variant bg-light-surface-container-lowest border border-light-outline-variant hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">notifications</span>
                <span class="absolute -top-1 -right-1 inline-flex items-center justify-center w-4 h-4 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm tabular-nums" aria-hidden="true">2</span>
            </button>

            <div id="notif-panel" class="hidden absolute right-0 mt-2 w-80 rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm overflow-hidden z-30">
                <div class="px-gutter-md py-3 border-b border-light-outline-variant flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface">Notifikasi</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">2 Baru</span>
                </div>
                <div class="divide-y divide-light-outline-variant">
                    <a href="#" class="block px-gutter-md py-3 hover:bg-light-surface-container-low">
                        <p class="font-label text-label-md text-light-on-surface">Stok di Bawah Batas Minimum</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Semen Portland 50kg berstatus Wajib Order.</p>
                        <p class="font-mono text-mono-md text-light-outline mt-1">15 menit lalu</p>
                    </a>
                    <a href="#" class="block px-gutter-md py-3 hover:bg-light-surface-container-low">
                        <p class="font-label text-label-md text-light-on-surface">Pengajuan Laporan Baru</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Hendra Wijaya mengajukan laporan periode 01–15 Nov 2026.</p>
                        <p class="font-mono text-mono-md text-light-outline mt-1">1 jam lalu</p>
                    </a>
                </div>
            </div>
        </div>

        {{-- Profil User --}}
        <div class="relative">
            <button type="button"
                    onclick="document.getElementById('profile-panel').classList.toggle('hidden'); document.getElementById('notif-panel').classList.add('hidden');"
                    class="flex items-center gap-gutter-sm pl-gutter-sm border-l border-light-outline-variant text-left">
                <div class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-label text-label-md">{{ $currentUser['initials'] }}</div>
                <div class="hidden md:flex flex-col">
                    <span class="font-label text-label-md text-light-on-surface leading-tight">{{ $currentUser['name'] }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant leading-tight">{{ $currentUser['label'] }}</span>
                </div>
            </button>

            <div id="profile-panel" class="hidden absolute right-0 mt-2 w-52 rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm py-1 z-30">
                <div class="xl:hidden px-gutter-md py-2 border-b border-light-outline-variant">
                    <p class="font-label text-label-sm text-light-outline mb-1.5">Preview Peran</p>
                    <div class="flex gap-1">
                        @foreach(['admin' => 'Admin', 'mandor' => 'Mandor', 'owner' => 'Owner'] as $rKey => $rLabel)
                            <a href="{{ route('ui.switch_role', $rKey) }}"
                               class="flex-1 text-center px-2 py-1 rounded-full font-label text-label-sm {{ $role === $rKey ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }}">{{ $rLabel }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('profile.index') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2 font-body text-body-md text-light-on-surface hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant" aria-hidden="true">account_circle</span>
                    <span>Profil Saya</span>
                </a>
                <a href="{{ route('login') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2 font-body text-body-md text-light-secondary hover:bg-light-secondary-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
    </div>
</header>
