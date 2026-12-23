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
                <tbody id="tipe-table-tbody" class="divide-y divide-light-outline-variant">
                    @foreach($tipeUnits as $t)
                        <tr class="tipe-row hover:bg-light-surface-container-low/60"
                            data-nama="{{ $t['nama_tipe'] }}"
                            data-luas="{{ $t['luas_bangunan'] }}"
                            data-deskripsi="{{ $t['deskripsi'] }}">
                            <td class="tipe-nama px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $t['nama_tipe'] }}</td>
                            <td class="tipe-luas px-3 py-3.5 font-mono text-mono-md text-light-on-surface">{{ $t['luas_bangunan'] }}</td>
                            <td class="tipe-deskripsi px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $t['deskripsi'] }}</td>
                            <td class="px-3 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $t['jumlah_rab'] }} Material</span>
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" title="Edit" aria-label="Edit" class="btn-edit-tipe w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </button>
                                        <button type="button" title="Hapus" aria-label="Hapus" onclick="window.showToast('error', 'Hapus Tipe Unit', 'Simulasi penghapusan tipe unit.')"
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
    <!-- Modal Edit Tipe Unit -->
    <div id="modal-edit-tipe" data-medina-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xl overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">apartment</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Edit Data Tipe Unit</h3>
                </div>
                <button type="button" onclick="window.closeMedinaModal('modal-edit-tipe')" class="text-light-outline hover:text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg">close</span>
                </button>
            </header>
            <form id="form-edit-tipe" novalidate class="p-gutter-md flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Nama Tipe</span>
                        <input id="edit-tipe-nama" type="text" data-required="Nama tipe unit wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Luas Bangunan</span>
                        <input id="edit-tipe-luas" type="text" data-required="Luas bangunan wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                </div>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Deskripsi</span>
                    <textarea id="edit-tipe-deskripsi" rows="3" data-required="Deskripsi tipe unit wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3"></textarea>
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="window.closeMedinaModal('modal-edit-tipe')" class="px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">Batal</button>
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
        var tbody = document.getElementById('tipe-table-tbody');
        var form = document.getElementById('form-edit-tipe');
        var activeRow = null;

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-edit-tipe');
            if (!btn) return;
            activeRow = btn.closest('.tipe-row');
            document.getElementById('edit-tipe-nama').value = activeRow.getAttribute('data-nama') || '';
            document.getElementById('edit-tipe-luas').value = activeRow.getAttribute('data-luas') || '';
            document.getElementById('edit-tipe-deskripsi').value = activeRow.getAttribute('data-deskripsi') || '';
            window.openMedinaModal('modal-edit-tipe');
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(form) || !activeRow) return;
            var nama = document.getElementById('edit-tipe-nama').value.trim();
            var luas = document.getElementById('edit-tipe-luas').value.trim();
            var deskripsi = document.getElementById('edit-tipe-deskripsi').value.trim();

            activeRow.setAttribute('data-nama', nama);
            activeRow.setAttribute('data-luas', luas);
            activeRow.setAttribute('data-deskripsi', deskripsi);
            activeRow.querySelector('.tipe-nama').textContent = nama;
            activeRow.querySelector('.tipe-luas').textContent = luas;
            activeRow.querySelector('.tipe-deskripsi').textContent = deskripsi;

            window.closeMedinaModal('modal-edit-tipe');
            window.showToast('success', 'Perubahan Disimpan', 'Data ' + nama + ' berhasil diperbarui.');
        });
    })();
</script>
@endpush
@endif
