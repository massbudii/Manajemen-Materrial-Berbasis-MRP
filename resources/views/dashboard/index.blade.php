@extends('layouts.app')

@section('title', 'Dashboard Monitoring Material Proyek')
@section('page_title', 'Dashboard Monitoring Material Proyek')
@section('page_subtitle', 'Ringkasan stok kawasan, arus material masuk vs pemakaian, dan realisasi RAB unit rumah')

@section('content')
@php
    $selectedKawasan = request('kawasan', 'all');
@endphp

<!-- Filter Kawasan Bar (Adapted from referensi_stich/dashboard_monitoring_material_proyek) -->
<div class="medina-card p-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-lg text-white" style="background-color: #0B4DA2;">
            <iconify-icon icon="heroicons-outline:map" class="text-xl"></iconify-icon>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-900">Filter Kawasan Proyek</p>
            <p class="text-xs text-slate-500">Pilih kawasan untuk menyaring metrik stok dan arus material</p>
        </div>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
        <select name="kawasan" onchange="this.form.submit()" class="medina-select w-64">
            <option value="all" {{ $selectedKawasan === 'all' ? 'selected' : '' }}>Semua Kawasan Aktif (2 Kawasan)</option>
            <option value="KWS-01" {{ $selectedKawasan === 'KWS-01' ? 'selected' : '' }}>Medina Residence 1 — Cileunyi</option>
            <option value="KWS-02" {{ $selectedKawasan === 'KWS-02' ? 'selected' : '' }}>Medina Residence 2 — Jatinangor</option>
        </select>
    </form>
</div>

<!-- 4 KPI Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="medina-card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Material Aktif</p>
                <p class="mt-2 text-2xl font-mono-num font-bold text-slate-900">18 <span class="text-xs font-sans font-medium text-slate-500">Jenis</span></p>
                <p class="mt-1 text-xs font-medium text-emerald-700">15 jenis berstatus Stok Aman</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl" style="background-color:#D8E2FF;color:#0B4DA2;">
                <iconify-icon icon="heroicons-outline:cube" class="text-2xl"></iconify-icon>
            </div>
        </div>
    </div>

    <div class="medina-card p-5 border-l-4" style="border-left-color: #9B1B20;">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Wajib Order</p>
                <p class="mt-2 text-2xl font-mono-num font-bold" style="color: #9B1B20;">3 <span class="text-xs font-sans font-medium text-slate-500">Material</span></p>
                <p class="mt-1 text-xs text-slate-500">Proyeksi stok akhir &lt; batas minimum</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl" style="background-color:#FFDAD7;color:#9B1B20;">
                <iconify-icon icon="heroicons-outline:exclamation" class="text-2xl"></iconify-icon>
            </div>
        </div>
    </div>

    <div class="medina-card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Unit Rumah Berjalan</p>
                <p class="mt-2 text-2xl font-mono-num font-bold text-slate-900">12 <span class="text-xs font-sans font-medium text-slate-500">Unit</span></p>
                <p class="mt-1 text-xs text-slate-500">Durasi standar 12 minggu / unit</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl" style="background-color:#DCFCE7;color:#15803D;">
                <iconify-icon icon="heroicons-outline:home-modern" class="text-2xl"></iconify-icon>
            </div>
        </div>
    </div>

    <div class="medina-card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Menunggu</p>
                <p class="mt-2 text-2xl font-mono-num font-bold text-slate-900">2 <span class="text-xs font-sans font-medium text-slate-500">Dokumen</span></p>
                <p class="mt-1 text-xs text-slate-500">4 laporan periode sudah disetujui</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                <iconify-icon icon="heroicons-outline:document-check" class="text-2xl"></iconify-icon>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: 2 Charts (Adapted from Stitch Dashboard) -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-6">
    <div class="xl:col-span-8 medina-card p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base font-display font-bold text-slate-900">Arus Material Masuk vs. Pemakaian Unit</h2>
                <p class="text-xs text-slate-500">Perbandingan volume material masuk kawasan dan terpakai unit (6 minggu terakhir)</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="inline-flex items-center gap-1.5 text-slate-600">
                    <span class="h-2.5 w-2.5 rounded-full" style="background-color:#0B4DA2;"></span> Material Masuk
                </span>
                <span class="inline-flex items-center gap-1.5 text-slate-600">
                    <span class="h-2.5 w-2.5 rounded-full" style="background-color:#15803D;"></span> Material Terpakai
                </span>
            </div>
        </div>
        <div class="h-64">
            <canvas id="arusMaterialChart"></canvas>
        </div>
    </div>

    <div class="xl:col-span-4 medina-card p-5 flex flex-col justify-between">
        <div>
            <h2 class="text-base font-display font-bold text-slate-900">Proporsi Pemakaian per Tipe Rumah</h2>
            <p class="text-xs text-slate-500">Distribusi total pemakaian material berdasarkan tipe unit</p>
        </div>
        <div class="h-52 my-3 flex items-center justify-center">
            <canvas id="tipeRumahChart"></canvas>
        </div>
        <div class="grid grid-cols-3 gap-2 text-center border-t border-slate-100 pt-3 text-xs">
            <div>
                <p class="text-slate-500">Tipe 36/72</p>
                <p class="font-mono-num font-bold text-slate-900">45%</p>
            </div>
            <div>
                <p class="text-slate-500">Tipe 45/90</p>
                <p class="font-mono-num font-bold text-slate-900">35%</p>
            </div>
            <div>
                <p class="text-slate-500">Tipe 54/105</p>
                <p class="font-mono-num font-bold text-slate-900">20%</p>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: 2 Tables (Stok di Bawah Batas Minimum + Ringkasan RAB Unit Rumah) -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Tabel Stok di Bawah Batas Minimum -->
    <div class="xl:col-span-6 medina-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-display font-bold text-slate-900">Stok Kawasan di Bawah Batas Minimum</h2>
                <p class="text-xs text-slate-500">Material yang memerlukan pengadaan berdasarkan batas minimum</p>
            </div>
            <span class="badge-wajib-order">3 Wajib Order</span>
        </div>
        <div class="overflow-x-auto">
            <table class="medina-table">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th class="text-right">Stok Kawasan</th>
                        <th class="text-right">Batas Minimum</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockMaterials as $item)
                        <tr>
                            <td>
                                <p class="font-semibold text-slate-900">{{ $item['nama'] }}</p>
                                <p class="text-[11px] text-slate-500">{{ $item['kawasan'] }}</p>
                            </td>
                            <td class="text-right font-mono-num font-bold text-slate-900">{{ $item['stok_kawasan'] }} {{ $item['satuan'] }}</td>
                            <td class="text-right font-mono-num text-slate-600">{{ $item['safety_stock'] }} {{ $item['satuan'] }}</td>
                            <td>
                                <span class="badge-wajib-order">Wajib Order</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Ringkasan RAB Unit Rumah (Faktual, Tanpa Label Penilaian) -->
    <div class="xl:col-span-6 medina-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-display font-bold text-slate-900">Ringkasan RAB Unit Rumah (Semen 50kg)</h2>
                <p class="text-xs text-slate-500">Data faktual Standar RAB, Total Terpakai, dan Sisa Kuota RAB</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="medina-table">
                <thead>
                    <tr>
                        <th>Blok / Unit</th>
                        <th>Tipe</th>
                        <th class="text-right">Standar RAB</th>
                        <th class="text-right">Terpakai</th>
                        <th class="text-right">Sisa Kuota</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unitRabSummary as $u)
                        <tr>
                            <td class="font-bold" style="color:#0B4DA2;">{{ $u['unit'] }}</td>
                            <td class="text-slate-600 text-xs">{{ $u['tipe'] }}</td>
                            <td class="text-right font-mono-num text-slate-800">{{ $u['standar'] }} Zak</td>
                            <td class="text-right font-mono-num font-semibold text-slate-900">{{ $u['terpakai'] }} Zak</td>
                            <td class="text-right font-mono-num font-bold text-emerald-700">{{ $u['sisa'] }} Zak</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/chart.umd.js') }}"></script>
<script>
    const flowEl = document.getElementById('arusMaterialChart');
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

    const tipeEl = document.getElementById('tipeRumahChart');
    if (tipeEl) {
        new Chart(tipeEl, {
            type: 'doughnut',
            data: {
                labels: ['Tipe 36/72', 'Tipe 45/90', 'Tipe 54/105'],
                datasets: [{
                    data: [45, 35, 20],
                    backgroundColor: ['#0B4DA2', '#255CB1', '#94A3B8'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { display: false } }
            }
        });
    }
</script>
@endpush
