@extends('layouts.app')

@section('title', 'Master Kawasan')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Kawasan')
@section('search_placeholder', 'Cari nama atau kode kawasan...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <!-- Header (referensi_stich/master_kawasan_blok) -->
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Master Kawasan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Kelola daftar lokasi proyek perumahan PT. Medina Aqsa Arthatama beserta status operasional kawasan.</p>
        </div>
        @if(!$isAdmin)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                <span>Mode Pantau (Read-Only)</span>
            </span>
        @endif
    </section>

    <!-- Banner Petunjuk -->
    <div class="rounded-md bg-[#EDF3FF] border-l-4 border-[#0B4DA2] px-4 py-3 text-xs text-slate-700 leading-relaxed">
        <strong class="text-slate-900">Cara membaca halaman ini:</strong>
        Daftar seluruh kawasan perumahan PT. Medina Aqsa Arthatama. Kawasan berstatus <strong>Selesai</strong> terkunci dari pencatatan transaksi lapangan baru oleh Mandor.
    </div>

    <!-- 3 Kartu KPI -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Total Kawasan</span>
                <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ count($kawasans) }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-primary-container text-light-primary flex items-center justify-center"><span class="material-symbols-outlined text-headline-sm">map</span></div>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Kawasan Aktif</span>
                <span class="font-headline text-headline-lg text-success tabular-nums">{{ collect($kawasans)->where('status', 'aktif')->count() }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-success-container text-on-success-container flex items-center justify-center"><span class="material-symbols-outlined text-headline-sm">check_circle</span></div>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Kawasan Selesai</span>
                <span class="font-headline text-headline-lg text-light-on-surface-variant tabular-nums">{{ collect($kawasans)->where('status', 'selesai')->count() }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-surface-container-low text-light-on-surface-variant flex items-center justify-center"><span class="material-symbols-outlined text-headline-sm">flag</span></div>
        </div>
    </section>

    @if($isAdmin)
    <!-- Form Tambah Kawasan Baru (Khusus Admin) -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">add_location_alt</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Tambah Kawasan Baru</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Data kawasan baru berhasil disimpan." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Kode Kawasan</span>
                <input type="text" name="kode_kawasan" placeholder="KWS-04" data-required="Kode kawasan wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Nama Kawasan</span>
                <input type="text" name="nama_kawasan" placeholder="Medina Residence 3" data-required="Nama kawasan wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Alamat Lokasi</span>
                <input type="text" name="lokasi" placeholder="Cileunyi, Kab. Bandung" data-required="Alamat lokasi wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Status</span>
                <select name="status" data-required="Pilih status kawasan" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                </select>
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Simpan Kawasan</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <!-- Tabel Master Kawasan -->
    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Kawasan Proyek</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($kawasans) }} data ditemukan</p>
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
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Kawasan &amp; Kode</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Alamat Lokasi</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Total Blok &amp; Unit</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($kawasans as $k)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5">
                                <p class="font-title text-title-md text-light-on-surface">{{ $k['nama_kawasan'] }}</p>
                                <p class="font-mono text-mono-md text-light-primary">{{ $k['kode_kawasan'] }}</p>
                            </td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $k['lokasi'] }}</td>
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $k['total_blok'] }} Blok &bull; {{ $k['total_unit'] }} Unit</td>
                            <td class="px-3 py-3.5">
                                @if($k['status'] === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">Selesai</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="window.showToast('success', 'Status Diperbarui', 'Status kawasan {{ $k['nama_kawasan'] }} berhasil diubah.')"
                                                class="px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm">
                                            {{ $k['status'] === 'aktif' ? 'Tandai Selesai' : 'Aktifkan' }}
                                        </button>
                                        <button type="button" onclick="window.showToast('error', 'Hapus Kawasan', 'Simulasi penghapusan kawasan {{ $k['nama_kawasan'] }}.')"
                                                class="px-3 py-1.5 rounded border border-light-secondary text-light-secondary hover:bg-light-secondary-container font-label text-label-sm">
                                            Hapus
                                        </button>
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
