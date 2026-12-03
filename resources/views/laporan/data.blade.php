@extends('layouts.app')

@section('title', 'Rekap Data Laporan')
@section('breadcrumb_parent', 'Laporan & Akun')
@section('breadcrumb_current', 'Data Laporan')
@section('search_placeholder', 'Cari material rekap...')

@section('content')
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Rekap Data Laporan &amp; Stok Kawasan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Rekapitulasi mutasi material masuk, terpakai, serta posisi Stok Kawasan berdasarkan periode.</p>
        </div>
        <a href="{{ route('laporan.print', 1) }}" target="_blank"
           class="inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
            <span class="material-symbols-outlined text-title-md">print</span>
            <span>Preview Cetak Kop Surat</span>
        </a>
    </section>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md">
        <form novalidate class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-end">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Kawasan</span>
                <select class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option>Medina Residence 1 — Cileunyi</option>
                    <option>Medina Residence 2 — Jatinangor</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tanggal Mulai</span>
                <input type="date" value="2026-11-01" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tanggal Selesai</span>
                <input type="date" value="2026-11-30" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <button type="button" onclick="window.showToast('success', 'Filter Diterapkan', 'Rekap mutasi material berhasil diperbarui.')"
                    class="px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                Terapkan Filter
            </button>
        </form>
    </section>

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kode</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Material</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Satuan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Total Masuk</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Total Terpakai</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Stok Kawasan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Batas Minimum</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($rekapLaporan as $r)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-mono text-mono-md font-semibold text-light-primary">{{ $r['kode'] }}</td>
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $r['material'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $r['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ number_format($r['masuk'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ number_format($r['terpakai'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">{{ number_format($r['stok'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ number_format($r['safety_stock'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5">
                                @if($r['stok'] < $r['safety_stock'])
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm whitespace-nowrap">Wajib Order</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm whitespace-nowrap">Stok Aman</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
