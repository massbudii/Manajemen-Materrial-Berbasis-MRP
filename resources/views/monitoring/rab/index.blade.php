@extends('layouts.app')

@section('title', 'Monitoring Pemakaian vs RAB per Unit')
@section('breadcrumb_parent', 'Utama')
@section('breadcrumb_current', 'Monitoring RAB Unit')
@section('search_placeholder', 'Cari unit atau material...')

@section('content')
    <!-- Header (referensi_stich/monitoring_pemakaian_rab_per_unit_rumah — HANYA angka faktual) -->
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Monitoring Pemakaian vs RAB per Unit Rumah</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Data faktual perbandingan Standar RAB, Total Terpakai, dan Sisa Kuota RAB tiap unit rumah.</p>
        </div>
        <span class="px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-mono text-mono-md text-light-on-surface-variant">
            Sisa Kuota RAB = Standar RAB &minus; Total Terpakai
        </span>
    </section>

    <!-- Baris Filter -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-wrap items-center gap-gutter-md">
        <select aria-label="Filter Kawasan" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
            <option value="">Semua Kawasan</option>
            <option>Medina Residence 1 — Cileunyi</option>
            <option>Medina Residence 2 — Jatinangor</option>
        </select>
        <select aria-label="Filter Unit" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
            <option value="">Semua Unit Rumah</option>
            <option>Unit A-01</option>
            <option>Unit A-02</option>
            <option>Unit B-01</option>
        </select>
    </section>

    <!-- Tabel Faktual Monitoring RAB -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kawasan / Blok / Unit</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Tipe Unit</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Material &amp; Satuan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Standar RAB</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Total Terpakai</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Sisa Kuota RAB</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($monitoringRab as $row)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5">
                                <p class="font-title text-title-md text-light-on-surface">{{ $row['unit'] }} <span class="font-body text-body-sm text-light-on-surface-variant">({{ $row['blok'] }})</span></p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $row['kawasan'] }}</p>
                            </td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $row['tipe_unit'] }}</td>
                            <td class="px-3 py-3.5">
                                <span class="font-title text-title-md text-light-on-surface">{{ $row['material'] }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">({{ $row['satuan'] }})</span>
                            </td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ number_format($row['standar_rab'], 0, ',', '.') }} {{ $row['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-primary tabular-nums">{{ number_format($row['total_terpakai'], 0, ',', '.') }} {{ $row['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold {{ $row['sisa_kuota'] < 0 ? 'text-light-secondary' : 'text-success' }} tabular-nums">
                                {{ number_format($row['sisa_kuota'], 0, ',', '.') }} {{ $row['satuan'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
