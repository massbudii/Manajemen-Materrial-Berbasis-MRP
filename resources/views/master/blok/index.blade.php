@extends('layouts.app')

@section('title', 'Master Blok')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Blok')
@section('search_placeholder', 'Cari nama blok...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Master Blok Perumahan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Pengelompokan blok rumah yang terhubung langsung ke masing-masing kawasan proyek.</p>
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
        Setiap blok terhubung langsung ke satu kawasan proyek sebagai pengelompokan unit rumah untuk pelacakan material lapangan.
    </div>

    @if($isAdmin)
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg">grid_view</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Tambah Blok (Relasi Kawasan)</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Data blok baru berhasil disimpan." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Kawasan</span>
                <select name="kawasan_id" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Kawasan --</option>
                    <option value="1">Medina Residence 1 — Cileunyi</option>
                    <option value="2">Medina Residence 2 — Jatinangor</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Nama Blok</span>
                <input type="text" name="nama_blok" placeholder="Contoh: Blok C" data-required="Nama blok wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Simpan Blok</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Blok Perumahan</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($bloks) }} data ditemukan</p>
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
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kawasan (Relasi)</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kode Kawasan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Blok</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Jumlah Unit</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody id="blok-table-tbody" class="divide-y divide-light-outline-variant">
                    @foreach($bloks as $b)
                        <tr class="blok-row hover:bg-light-surface-container-low/60"
                            data-kawasan="{{ $b['kawasan'] }}"
                            data-kode="{{ $b['kode_kawasan'] }}"
                            data-nama="{{ $b['nama_blok'] }}">
                            <td class="blok-kawasan px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $b['kawasan'] }}</td>
                            <td class="blok-kode px-3 py-3.5 font-mono text-mono-md text-light-primary">{{ $b['kode_kawasan'] }}</td>
                            <td class="blok-nama px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $b['nama_blok'] }}</td>
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $b['jumlah_unit'] }} Unit</td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" title="Edit" aria-label="Edit" class="btn-edit-blok w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </button>
                                        <button type="button" title="Hapus" aria-label="Hapus" onclick="window.showToast('error', 'Hapus Blok', 'Simulasi penghapusan blok.')"
                                                class="w-8 h-8 inline-flex items-center justify-center rounded border border-light-secondary text-light-secondary hover:bg-light-secondary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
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

    @if($isAdmin)
    <!-- Modal Edit Blok -->
    <div id="modal-edit-blok" data-medina-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xl overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">grid_view</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Edit Data Blok</h3>
                </div>
                <button type="button" onclick="window.closeMedinaModal('modal-edit-blok')" class="text-light-outline hover:text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg">close</span>
                </button>
            </header>
            <form id="form-edit-blok" novalidate class="p-gutter-md flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Kawasan (Relasi)</span>
                    <select id="edit-blok-kawasan" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                        <option value="">-- Pilih Kawasan --</option>
                        <option value="Medina Residence 1 — Cileunyi" data-kode="KWS-01">Medina Residence 1 — Cileunyi (KWS-01)</option>
                        <option value="Medina Residence 2 — Jatinangor" data-kode="KWS-02">Medina Residence 2 — Jatinangor (KWS-02)</option>
                        <option value="Medina Green Valley — Rancaekek" data-kode="KWS-03">Medina Green Valley — Rancaekek (KWS-03)</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Nama Blok</span>
                    <input id="edit-blok-nama" type="text" data-required="Nama blok wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="window.closeMedinaModal('modal-edit-blok')" class="px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                        <span class="material-symbols-outlined text-title-md">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endsection

@if($isAdmin)
@push('scripts')
<script>
    (function () {
        var tbody = document.getElementById('blok-table-tbody');
        var form = document.getElementById('form-edit-blok');
        var activeRow = null;

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-edit-blok');
            if (!btn) return;
            activeRow = btn.closest('.blok-row');
            document.getElementById('edit-blok-kawasan').value = activeRow.getAttribute('data-kawasan') || '';
            document.getElementById('edit-blok-nama').value = activeRow.getAttribute('data-nama') || '';
            window.openMedinaModal('modal-edit-blok');
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(form) || !activeRow) return;
            var sel = document.getElementById('edit-blok-kawasan');
            var kawasan = sel.value;
            var kode = sel.options[sel.selectedIndex] ? (sel.options[sel.selectedIndex].getAttribute('data-kode') || '') : '';
            var nama = document.getElementById('edit-blok-nama').value.trim();

            activeRow.setAttribute('data-kawasan', kawasan);
            activeRow.setAttribute('data-kode', kode);
            activeRow.setAttribute('data-nama', nama);
            activeRow.querySelector('.blok-kawasan').textContent = kawasan;
            activeRow.querySelector('.blok-kode').textContent = kode;
            activeRow.querySelector('.blok-nama').textContent = nama;

            window.closeMedinaModal('modal-edit-blok');
            window.showToast('success', 'Perubahan Disimpan', 'Data ' + nama + ' berhasil diperbarui.');
        });
    })();
</script>
@endpush
@endif
