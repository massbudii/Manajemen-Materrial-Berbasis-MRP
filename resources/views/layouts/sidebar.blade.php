@php
    $role = $activeRole ?? session('ui_role', 'admin');

    $linkOrHash = fn (string $name) => Route::has($name) ? route($name) : '#';

    // Struktur menu mengikuti referensi_stich, visibilitas mengikuti BLUEPRINT_ROLES.md
    $menuGroups = [
        [
            'title' => 'Utama',
            'roles' => ['admin', 'mandor', 'owner'],
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard', 'roles' => ['admin', 'mandor', 'owner']],
                ['label' => 'Rekomendasi Order', 'icon' => 'shopping_cart_checkout', 'route' => 'rekomendasi_order.index', 'pattern' => 'rekomendasi_order.*', 'roles' => ['admin', 'owner'], 'badge' => 3],
                ['label' => 'Monitoring RAB Unit', 'icon' => 'query_stats', 'route' => 'monitoring_rab.index', 'pattern' => 'monitoring_rab.*', 'roles' => ['admin', 'mandor', 'owner']],
            ],
        ],
        [
            'title' => $role === 'owner' ? 'Master Data (Pantau)' : 'Master Data',
            'roles' => ['admin', 'owner'],
            'items' => [
                ['label' => 'Kawasan', 'icon' => 'map', 'route' => 'kawasan.index', 'pattern' => 'kawasan.*', 'roles' => ['admin', 'owner']],
                ['label' => 'Blok', 'icon' => 'grid_view', 'route' => 'blok.index', 'pattern' => 'blok.*', 'roles' => ['admin', 'owner']],
                ['label' => 'Tipe Unit', 'icon' => 'apartment', 'route' => 'type.index', 'pattern' => 'type.*', 'roles' => ['admin', 'owner']],
                ['label' => 'Unit Rumah', 'icon' => 'home_work', 'route' => 'unit.index', 'pattern' => 'unit.*', 'roles' => ['admin', 'owner']],
                ['label' => 'Supplier', 'icon' => 'local_shipping', 'route' => 'supplier.index', 'pattern' => 'supplier.*', 'roles' => ['admin', 'owner']],
                ['label' => 'Material', 'icon' => 'inventory_2', 'route' => 'material.index', 'pattern' => 'material.*', 'roles' => ['admin', 'owner']],
                ['label' => 'Standar RAB', 'icon' => 'receipt_long', 'route' => 'rab.index', 'pattern' => 'rab.*', 'roles' => ['admin', 'owner']],
            ],
        ],
        [
            'title' => $role === 'mandor' ? 'Transaksi Lapangan' : 'Transaksi (Pantau)',
            'roles' => ['admin', 'mandor', 'owner'],
            'items' => [
                ['label' => 'Material Masuk', 'icon' => 'move_to_inbox', 'route' => 'material_masuk.index', 'pattern' => 'material_masuk.*', 'roles' => ['admin', 'mandor', 'owner']],
                ['label' => 'Material Terpakai', 'icon' => 'construction', 'route' => 'material_terpakai.index', 'pattern' => 'material_terpakai.*', 'roles' => ['admin', 'mandor', 'owner']],
            ],
        ],
        [
            'title' => 'Laporan & Akun',
            'roles' => ['admin', 'mandor', 'owner'],
            'items' => [
                ['label' => 'Pengajuan Laporan', 'icon' => 'summarize', 'route' => 'laporan.index', 'pattern' => 'laporan.index', 'roles' => ['admin', 'mandor', 'owner']],
                ['label' => 'Data Laporan', 'icon' => 'table_chart', 'route' => 'laporan.data', 'pattern' => 'laporan.data', 'roles' => ['admin', 'mandor', 'owner']],
                ['label' => 'Manajemen User', 'icon' => 'manage_accounts', 'route' => 'user.index', 'pattern' => 'user.*', 'roles' => ['admin']],
                ['label' => 'Profil Saya', 'icon' => 'account_circle', 'route' => 'profile.index', 'pattern' => 'profile.*', 'roles' => ['admin', 'mandor', 'owner']],
            ],
        ],
    ];
@endphp

<!-- Sidebar Kiri Tetap (referensi_stich) -->
<aside class="hidden lg:flex w-64 shrink-0 bg-light-surface-container-lowest border-r border-light-outline-variant min-h-screen flex-col justify-between">
    <div class="flex flex-col">
        <div class="h-16 px-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <img src="{{ asset('assets/images/logo/medina-logo.png') }}" alt="Logo PT. Medina Aqsa Arthatama" class="h-9 w-auto object-contain shrink-0">
            <div class="flex flex-col min-w-0">
                <span class="font-title text-title-md text-light-primary leading-tight">Medina Aqsa</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Material &amp; MRP</span>
            </div>
        </div>

        <nav class="p-gutter-md flex flex-col gap-gutter-lg" aria-label="Navigasi Utama">
            @foreach($menuGroups as $group)
                @continue(! in_array($role, $group['roles'], true))

                <div class="flex flex-col gap-1">
                    <span class="px-gutter-sm pb-1 font-label text-label-sm text-light-outline uppercase tracking-wider">{{ $group['title'] }}</span>

                    @foreach($group['items'] as $item)
                        @continue(! in_array($role, $item['roles'], true))

                        @php $isActive = request()->routeIs($item['pattern']); @endphp

                        @if($isActive)
                            <a href="{{ $linkOrHash($item['route']) }}" aria-current="page"
                               class="flex items-center justify-between gap-gutter-sm px-gutter-sm py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md">
                                <span class="flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">{{ $item['icon'] }}</span>
                                    <span>{{ $item['label'] }}</span>
                                </span>
                                @isset($item['badge'])
                                    <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-light-on-primary text-light-primary font-label text-label-sm tabular-nums">{{ $item['badge'] }}</span>
                                @endisset
                            </a>
                        @else
                            <a href="{{ $linkOrHash($item['route']) }}"
                               class="flex items-center justify-between gap-gutter-sm px-gutter-sm py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface font-body text-body-md transition-colors duration-state-change">
                                <span class="flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                                    <span>{{ $item['label'] }}</span>
                                </span>
                                @isset($item['badge'])
                                    <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm tabular-nums">{{ $item['badge'] }}</span>
                                @endisset
                            </a>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </nav>
    </div>

    <div class="p-gutter-md border-t border-light-outline-variant">
        <div class="p-gutter-sm rounded bg-light-surface-container-low flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">domain</span>
            <div class="flex flex-col">
                <span class="font-label text-label-sm text-light-on-surface">PT. Medina Aqsa Arthatama</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">2 Kawasan Aktif</span>
            </div>
        </div>
    </div>
</aside>
