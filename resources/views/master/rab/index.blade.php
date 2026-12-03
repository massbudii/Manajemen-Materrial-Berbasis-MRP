@extends('layouts.app')

@section('title', 'Standar RAB per Tipe Unit')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Standar RAB')
@section('search_placeholder', 'Cari material RAB...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Standar RAB per Tipe Unit</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Ketentuan jumlah standar kebutuhan material untuk pembangunan 1 unit rumah per tipe.</p>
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
            <span class="material-symbols-outlined text-light-primary text-title-lg">receipt_long</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Tambah Item Standar RAB</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Item standar RAB berhasil ditambahkan." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tipe Unit</span>
                <select name="tipe_unit_id" data-required="Pilih tipe unit terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Tipe Unit --</option>
                    <option value="1">Tipe 36/72</option>
                    <option value="2">Tipe 45/90</option>
                    <option value="3">Tipe 54/105</option>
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
                <span class="font-label text-label-sm text-light-on-surface">Jumlah Standar RAB</span>
                <input type="number" step="0.01" name="jumlah_standar" placeholder="120" data-required="Jumlah standar RAB harus diisi" data-min="0.01" data-min-message="Jumlah harus lebih dari 0" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Simpan RAB</span>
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
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Tipe Unit</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kode Material</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Material</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Jumlah Standar RAB</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Satuan</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($rabItems as $r)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $r['tipe_unit'] }}</td>
                            <td class="px-3 py-3.5 font-mono text-mono-md font-semibold text-light-primary">{{ $r['kode_material'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface">{{ $r['nama_material'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">{{ number_format($r['jumlah_standar'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $r['satuan'] }}</td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <button type="button" onclick="window.showToast('error', 'Hapus Item RAB', 'Simulasi penghapusan item RAB {{ $r['nama_material'] }}.')"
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
