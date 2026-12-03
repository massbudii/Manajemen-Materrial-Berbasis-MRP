@extends('layouts.app')

@section('title', 'Dashboard Monitoring Material Proyek')
@section('breadcrumb_parent', 'Utama')
@section('breadcrumb_current', 'Dashboard')
@section('search_placeholder', 'Cari material atau unit rumah...')

@section('content')
@php
    $role = $activeRole ?? session('ui_role', 'admin');
    $selectedKawasan = request('kawasan', 'all');
@endphp

    <!-- Header & Filter Kawasan (referensi_stich/dashboard_monitoring_material_proyek) -->
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Dashboard Monitoring Material Proyek</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Ringkasan stok kawasan, arus material masuk vs pemakaian unit, dan realisasi RAB proyek.</p>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-gutter-sm">
            <select name="kawasan" onchange="this.form.submit()" aria-label="Filter Kawasan"
                    class="rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-sm py-2 pl-3 pr-8">
                <option value="all" {{ $selectedKawasan === 'all' ? 'selected' : '' }}>Semua Kawasan Aktif (2 Kawasan)</option>
                <option value="KWS-01" {{ $selectedKawasan === 'KWS-01' ? 'selected' : '' }}>Medina Residence 1 — Cileunyi</option>
                <option value="KWS-02" {{ $selectedKawasan === 'KWS-02' ? 'selected' : '' }}>Medina Residence 2 — Jatinangor</option>
            </select>
            @if(in_array($role, ['admin', 'owner'], true))
                <a href="{{ route('rekomendasi_order.index') }}"
                   class="inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md whitespace-nowrap">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">shopping_cart_checkout</span>
                    <span>Rekomendasi Order</span>
                </a>
            @endif
        </form>
    </section>

    <!-- 4 Kartu Ringkasan KPI -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Material Aktif</span>
                <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">18</span>
                <span class="font-body text-body-sm text-success">15 jenis berstatus Stok Aman</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">inventory_2</span>
            </div>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant border-l-4 border-l-[#9B1B20] rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Status Wajib Order</span>
                <span class="font-headline text-headline-lg text-light-secondary tabular-nums">3</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Proyeksi stok akhir &lt; batas minimum</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">warning</span>
            </div>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Unit Rumah Berjalan</span>
                <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">12</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">Durasi standar 12 minggu / unit</span>
            </div>
            <div class="w-11 h-11 rounded bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">home_work</span>
            </div>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Laporan Menunggu</span>
                <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">2</span>
                <span class="font-body text-body-sm text-light-on-surface-variant">4 laporan periode disetujui</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-surface-container-low text-light-on-surface flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">summarize</span>
            </div>
        </div>
    </section>

    <!-- Baris Grafik -->
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg">
        <div class="xl:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-4">
                <div>
                    <h2 class="font-title text-title-lg text-light-on-surface">Arus Material Masuk vs. Pemakaian Unit</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Rekap volume transaksi material 6 minggu terakhir</p>
                </div>
                <div class="flex items-center gap-gutter-md font-label text-label-sm text-light-on-surface-variant">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-light-primary"></span> Material Masuk</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-success"></span> Material Terpakai</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="arusMaterialChart"></canvas>
            </div>
        </div>

        <div class="xl:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Proporsi Pemakaian per Tipe Rumah</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Distribusi realisasi pemakaian berdasarkan tipe unit</p>
            </div>
            <div class="h-52 my-3 flex items-center justify-center">
                <canvas id="tipeRumahChart"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center border-t border-light-outline-variant pt-3">
                <div>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Tipe 36/72</span>
                    <p class="font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">45%</p>
                </div>
                <div>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Tipe 45/90</span>
                    <p class="font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">35%</p>
                </div>
                <div>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Tipe 54/105</span>
                    <p class="font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">20%</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Baris 2 Tabel: Stok di Bawah Batas Minimum + Ringkasan RAB Unit Rumah -->
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg">
        <div class="xl:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div>
                    <h2 class="font-title text-title-lg text-light-on-surface">Stok di Bawah Batas Minimum</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Daftar material kawasan berstatus Wajib Order</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm">3 Wajib Order</span>
            </header>
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Material</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant text-right">Stok Kawasan</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant text-right">Batas Min.</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach($lowStockMaterials as $item)
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-3 py-3">
                                    <p class="font-title text-title-md text-light-on-surface">{{ $item['nama'] }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['kawasan'] }}</p>
                                </td>
                                <td class="px-3 py-3 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ $item['stok_kawasan'] }} {{ $item['satuan'] }}</td>
                                <td class="px-3 py-3 text-right font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $item['safety_stock'] }} {{ $item['satuan'] }}</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm whitespace-nowrap">Wajib Order</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="xl:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div>
                    <h2 class="font-title text-title-lg text-light-on-surface">Ringkasan RAB Unit Rumah (Semen 50kg)</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Data faktual Standar RAB, Total Terpakai, dan Sisa Kuota RAB</p>
                </div>
                <a href="{{ route('monitoring_rab.index') }}" class="font-label text-label-sm text-light-primary hover:underline">Lihat Detail &rarr;</a>
            </header>
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Blok / Unit</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Tipe</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant text-right">Standar RAB</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant text-right">Terpakai</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant text-right">Sisa Kuota</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach($unitRabSummary as $u)
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-3 py-3 font-title text-title-md text-light-primary">{{ $u['unit'] }}</td>
                                <td class="px-3 py-3 font-body text-body-sm text-light-on-surface-variant">{{ $u['tipe'] }}</td>
                                <td class="px-3 py-3 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ $u['standar'] }} Zak</td>
                                <td class="px-3 py-3 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ $u['terpakai'] }} Zak</td>
                                <td class="px-3 py-3 text-right font-mono text-mono-md text-success tabular-nums">{{ $u['sisa'] }} Zak</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    (function () {
        var flowEl = document.getElementById('arusMaterialChart');
        if (flowEl) {
            new Chart(flowEl, {
                type: 'bar',
                data: {
                    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5', 'Minggu 6'],
                    datasets: [
                        { label: 'Material Masuk', data: [420, 380, 510, 460, 390, 540], backgroundColor: '#0B4DA2', borderRadius: 6, barPercentage: 0.65 },
                        { label: 'Material Terpakai', data: [310, 355, 420, 445, 410, 485], backgroundColor: '#15803D', borderRadius: 6, barPercentage: 0.65 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { color: '#64748B', font: { size: 11 } } },
                        x: { grid: { display: false }, ticks: { color: '#64748B', font: { size: 11 } } }
                    }
                }
            });
        }

        var tipeEl = document.getElementById('tipeRumahChart');
        if (tipeEl) {
            new Chart(tipeEl, {
                type: 'doughnut',
                data: {
                    labels: ['Tipe 36/72', 'Tipe 45/90', 'Tipe 54/105'],
                    datasets: [{ data: [45, 35, 20], backgroundColor: ['#0B4DA2', '#255CB1', '#94A3B8'], borderWidth: 0 }]
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
            });
        }
    })();
</script>
@endpush
