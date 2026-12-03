@extends('layouts.app')

@section('title', 'Master Data Supplier')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Supplier')
@section('search_placeholder', 'Cari nama supplier...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Master Data Supplier</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Daftar pemasok material bangunan dengan perlindungan enkripsi kontak dan alamat.</p>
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
        Daftar pemasok material resmi proyek. Data kontak (No. HP) dan alamat supplier disimpan terenkripsi; hanya supplier berstatus <strong>Aktif</strong> yang muncul pada form Material Masuk.
    </div>

    @if($isAdmin)
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg">local_shipping</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Tambah Supplier Baru</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Data supplier baru berhasil disimpan." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Nama Supplier</span>
                <input type="text" name="nama_supplier" placeholder="TB. Sinar Jaya Abadi" data-required="Nama supplier wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">No. HP (Terenkripsi)</span>
                <input type="text" name="no_hp" placeholder="0812-xxxx-xxxx" data-required="Nomor HP supplier wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Alamat Supplier (Terenkripsi)</span>
                <input type="text" name="alamat_supplier" placeholder="Jl. Raya Cileunyi KM 16" data-required="Alamat supplier wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Simpan Supplier</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Supplier Material</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($suppliers) }} data ditemukan</p>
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
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Supplier</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kontak &amp; Telepon</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Alamat Supplier</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Kontrol Status</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($suppliers as $s)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $s['nama_supplier'] }}</td>
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface whitespace-nowrap">{{ $s['no_hp'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $s['alamat_supplier'] }}</td>
                            <td class="px-3 py-3.5">
                                @if($s['status'] === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="window.showToast('success', 'Status Diperbarui', 'Status supplier {{ $s['nama_supplier'] }} berhasil diubah.')"
                                                class="px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm">
                                            {{ $s['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                        <button type="button" onclick="window.showToast('error', 'Hapus Supplier', 'Simulasi penghapusan {{ $s['nama_supplier'] }}.')"
                                                class="px-3 py-1.5 rounded border border-light-secondary text-light-secondary hover:bg-light-secondary-container font-label text-label-sm">Hapus</button>
                                    </div>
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
