@extends('layouts.app')

@section('title', 'Rekomendasi Order Material (MRP)')
@section('breadcrumb_parent', 'Utama')
@section('breadcrumb_current', 'Rekomendasi Order')
@section('search_placeholder', 'Cari material...')

@section('content')
    <!-- Header (referensi_stich/rekomendasi_mrp_kalkulasi_kebutuhan & rekomendasi_pengadaan_material_metode_mrp) -->
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Rekomendasi Order Material (MRP)</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Perhitungan kebutuhan mingguan, proyeksi stok akhir kawasan, status pengadaan, dan batas waktu pemesanan berdasarkan Lead Time pemasok.</p>
        </div>
        <span class="px-3 py-1.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">
            Minggu Acuan: 07–13 Des 2026
        </span>
    </section>

    <!-- 3 Kartu Ringkasan Status Stok -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Total Material Dipantau</span>
                <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ count($rekomendasiOrders) }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-primary-container text-light-primary flex items-center justify-center"><span class="material-symbols-outlined text-headline-sm">inventory_2</span></div>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant border-l-4 border-l-[#9B1B20] rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Status Wajib Order</span>
                <span class="font-headline text-headline-lg text-light-secondary tabular-nums">{{ collect($rekomendasiOrders)->where('status', 'Wajib Order')->count() }}</span>
            </div>
            <span class="px-3 py-1 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm">Wajib Order</span>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant border-l-4 border-l-emerald-600 rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Status Stok Aman</span>
                <span class="font-headline text-headline-lg text-success tabular-nums">{{ collect($rekomendasiOrders)->where('status', 'Stok Aman')->count() }}</span>
            </div>
            <span class="px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Stok Aman</span>
        </div>
    </section>

    <!-- Baris Filter -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-sm">
            <select aria-label="Filter Kawasan" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                <option>Medina Residence 1 — Cileunyi</option>
                <option>Medina Residence 2 — Jatinangor</option>
            </select>
            <select aria-label="Filter Status Stok" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                <option value="">Semua Status Stok</option>
                <option value="Wajib Order">Wajib Order</option>
                <option value="Stok Aman">Stok Aman</option>
            </select>
        </div>
        <span class="font-body text-body-sm text-light-on-surface-variant">Proyeksi Stok Akhir = Stok Kawasan &minus; Kebutuhan Minggu Ini</span>
    </section>

    <!-- Tabel 8 Kolom Persis Sesuai PRD Bagian 4.4 -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Material &amp; Satuan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Kebutuhan Minggu Ini</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Stok Kawasan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Proyeksi Stok Akhir</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Batas Minimum (Safety Stock)</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status Stok</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Rekomendasi Order</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Batas Waktu Pesan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($rekomendasiOrders as $row)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5">
                                <p class="font-title text-title-md text-light-on-surface">{{ $row['material'] }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Satuan: {{ $row['satuan'] }} &bull; Lead Time: {{ $row['lead_time'] }} hari</p>
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ number_format($row['kebutuhan_minggu_ini'], 0, ',', '.') }} {{ $row['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">{{ number_format($row['stok_kawasan'], 0, ',', '.') }} {{ $row['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold {{ $row['proyeksi_stok_akhir'] < $row['safety_stock'] ? 'text-light-secondary' : 'text-success' }} tabular-nums">
                                {{ number_format($row['proyeksi_stok_akhir'], 0, ',', '.') }} {{ $row['satuan'] }}
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ number_format($row['safety_stock'], 0, ',', '.') }} {{ $row['satuan'] }}</td>
                            <td class="px-3 py-3.5">
                                @if($row['status'] === 'Wajib Order')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm whitespace-nowrap">Wajib Order</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm whitespace-nowrap">Stok Aman</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 font-mono text-mono-md font-semibold {{ $row['status'] === 'Wajib Order' ? 'text-light-secondary' : 'text-light-on-surface-variant' }}">
                                {{ $row['rekomendasi_order'] }}
                            </td>
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface whitespace-nowrap">
                                {{ $row['batas_waktu_pesan'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
