@extends('layouts.app')

@section('title', 'Material Masuk')
@section('breadcrumb_parent', 'Transaksi Lapangan')
@section('breadcrumb_current', 'Material Masuk')
@section('search_placeholder', 'Cari material atau supplier...')

@section('content')
@php $isMandor = ($activeRole ?? session('ui_role', 'admin')) === 'mandor'; @endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Penerimaan Material Masuk (Level Kawasan)</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Pencatatan penerimaan material dari supplier ke gudang kawasan proyek yang berstatus aktif.</p>
        </div>
        @if(!$isMandor)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md">visibility</span>
                <span>Mode Pantau (Read-Only)</span>
            </span>
        @endif
    </section>

    @if($isMandor)
    <!-- Form Catat Material Masuk (Khusus Mandor) -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg">move_to_inbox</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Catat Penerimaan Material Baru</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Transaksi material masuk kawasan berhasil dicatat." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Kawasan (Aktif)</span>
                <select name="kawasan_id" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Kawasan --</option>
                    <option value="1">Medina Residence 1 — Cileunyi</option>
                    <option value="2">Medina Residence 2 — Jatinangor</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Material</span>
                <select name="material_id" data-required="Pilih material terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Material --</option>
                    <option value="1">Semen Portland 50kg (Zak)</option>
                    <option value="2">Besi Beton 10mm (Batang)</option>
                    <option value="3">Bata Ringan Hebel (m³)</option>
                    <option value="4">Pasir Cor (m³)</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Supplier</span>
                <select name="supplier_id" data-required="Pilih supplier terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Supplier --</option>
                    <option value="1">PT. Semen Nusantara</option>
                    <option value="2">CV. Baja Mandiri</option>
                    <option value="3">TB. Sinar Jaya Abadi</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tanggal Masuk</span>
                <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" data-required="Tanggal masuk wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Jumlah Masuk</span>
                <input type="number" step="0.01" name="jumlah_masuk" placeholder="120" data-required="Jumlah material harus diisi" data-min="0.01" data-min-message="Jumlah harus lebih dari 0" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">save</span>
                    <span>Simpan</span>
                </button>
            </div>
            <label class="flex flex-col gap-1 sm:col-span-2 lg:col-span-6">
                <span class="font-label text-label-sm text-light-on-surface">Keterangan / No. Surat Jalan</span>
                <input type="text" name="keterangan" placeholder="Contoh: Pengiriman tahap 4 - SJ/2026/401" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
        </form>
    </section>
    @endif

    <!-- Tabel Riwayat Material Masuk -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Tanggal</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kawasan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Material</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Supplier</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Jumlah Masuk</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Keterangan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Dicatat Oleh</th>
                        @if($isMandor)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($materialMasuks as $m)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ $m['tanggal_masuk'] }}</td>
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $m['kawasan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface">{{ $m['material'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $m['supplier'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-primary tabular-nums">+{{ number_format($m['jumlah_masuk'], 0, ',', '.') }} {{ $m['satuan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $m['keterangan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $m['dibuat_oleh'] }}</td>
                            @if($isMandor)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <button type="button" onclick="window.showToast('error', 'Hapus Transaksi', 'Simulasi penghapusan transaksi material masuk.')"
                                            class="px-3 py-1.5 rounded border border-light-secondary text-light-secondary hover:bg-light-secondary-container font-label text-label-sm">Hapus</button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
