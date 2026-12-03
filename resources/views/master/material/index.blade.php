@extends('layouts.app')

@section('title', 'Master Data Material')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Material')
@section('search_placeholder', 'Cari kode atau nama material...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Master Data Material</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Daftar material konstruksi beserta Batas Stok Minimum (Safety Stock), Lead Time pemasok, dan harga satuan.</p>
        </div>
        @if(!$isAdmin)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md">visibility</span>
                <span>Mode Pantau (Read-Only)</span>
            </span>
        @endif
    </section>

    @if($isAdmin)
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg">inventory_2</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Tambah Material Baru</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Data material baru berhasil disimpan." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Kode</span>
                <input type="text" name="kode_material" placeholder="MAT-007" data-required="Kode material wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1 lg:col-span-2">
                <span class="font-label text-label-sm text-light-on-surface">Nama Material</span>
                <input type="text" name="nama_material" placeholder="Semen Portland 50kg" data-required="Nama material wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Satuan</span>
                <input type="text" name="satuan" placeholder="Zak" data-required="Satuan wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Batas Minimum</span>
                <input type="number" step="0.01" name="safety_stock" placeholder="100" data-required="Batas minimum wajib diisi" data-min="0" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Lead Time (Hari)</span>
                <input type="number" name="lead_time_hari" placeholder="3" data-required="Lead time wajib diisi" data-min="1" data-min-message="Minimal 1 hari" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kode</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Material</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Satuan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Batas Stok Minimum</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Lead Time</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Harga Satuan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($materials as $m)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-mono text-mono-md font-semibold text-light-primary">{{ $m['kode_material'] }}</td>
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $m['nama_material'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $m['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ number_format($m['safety_stock'], 0, ',', '.') }} {{ $m['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $m['lead_time_hari'] }} Hari</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">Rp {{ number_format($m['harga_satuan'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5">
                                @if($m['status'] === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <button type="button" onclick="window.showToast('success', 'Status Diperbarui', 'Status material {{ $m['nama_material'] }} berhasil diubah.')"
                                            class="px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm">
                                        {{ $m['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
