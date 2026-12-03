@extends('layouts.app')

@section('title', 'Master Tipe Unit')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Tipe Unit')
@section('search_placeholder', 'Cari tipe unit...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Master Tipe Unit Rumah</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Referensi tipe bangunan sebagai dasar penyusunan Standar RAB material per 1 unit rumah.</p>
        </div>
        @if(!$isAdmin)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md">visibility</span>
                <span>Mode Pantau (Read-Only)</span>
            </span>
        @endif
    </section>

    <!-- Banner Petunjuk -->
    <div class="rounded-md bg-[#EDF3FF] border-l-4 border-[#0B4DA2] px-4 py-3 text-xs text-slate-700 leading-relaxed">
        <strong class="text-slate-900">Cara membaca halaman ini:</strong>
        Daftar tipe bangunan perumahan beserta jumlah item material yang sudah terdaftar pada Standar RAB masing-masing tipe.
    </div>

    @if($isAdmin)
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg">apartment</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Tambah Tipe Unit Baru</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Data tipe unit baru berhasil disimpan." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Nama Tipe</span>
                <input type="text" name="nama_tipe" placeholder="Tipe 45/90" data-required="Nama tipe unit wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Luas Bangunan</span>
                <input type="text" name="luas_bangunan" placeholder="45 m²" data-required="Luas bangunan wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Deskripsi</span>
                <input type="text" name="deskripsi" placeholder="2 KT, 1 KM, Struktur Beton Bertulang" data-required="Deskripsi tipe unit wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Simpan Tipe</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Tipe Unit Rumah</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($tipeUnits) }} data ditemukan</p>
            </div>
            <label class="flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant">
                <span>Tampilkan</span>
                <select data-dt-perpage class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1 pl-2.5 pr-7 text-light-on-surface">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span>data</span>
            </label>
        </div>
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Tipe</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Luas Bangunan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Deskripsi</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Item Standar RAB</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($tipeUnits as $t)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $t['nama_tipe'] }}</td>
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface">{{ $t['luas_bangunan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $t['deskripsi'] }}</td>
                            <td class="px-3 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $t['jumlah_rab'] }} Material</span>
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <button type="button" onclick="window.showToast('error', 'Hapus Tipe Unit', 'Simulasi penghapusan {{ $t['nama_tipe'] }}.')"
                                            class="px-3 py-1.5 rounded border border-light-secondary text-light-secondary hover:bg-light-secondary-container font-label text-label-sm">Hapus</button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-gutter-md py-3 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-2">
            <span data-dt-info class="font-body text-body-sm text-light-on-surface-variant"></span>
            <div data-dt-pager class="flex items-center gap-1.5"></div>
        </div>
    </section>
@endsection
