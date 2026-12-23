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
                <tbody id="supplier-table-tbody" class="divide-y divide-light-outline-variant">
                    @foreach($suppliers as $s)
                        <tr class="supplier-row hover:bg-light-surface-container-low/60"
                            data-nama="{{ $s['nama_supplier'] }}"
                            data-hp="{{ $s['no_hp'] }}"
                            data-alamat="{{ $s['alamat_supplier'] }}"
                            data-status="{{ $s['status'] }}">
                            <td class="supplier-nama px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $s['nama_supplier'] }}</td>
                            <td class="supplier-hp px-3 py-3.5 font-mono text-mono-md text-light-on-surface whitespace-nowrap">{{ $s['no_hp'] }}</td>
                            <td class="supplier-alamat px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $s['alamat_supplier'] }}</td>
                            <td class="supplier-status-cell px-3 py-3.5">
                                @if($s['status'] === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" title="Edit" aria-label="Edit" class="btn-edit-supplier w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </button>
                                        <button type="button" title="{{ $s['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}" aria-label="{{ $s['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}" class="btn-toggle-supplier w-8 h-8 inline-flex items-center justify-center rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $s['status'] === 'aktif' ? 'block' : 'check_circle' }}</span>
                                        </button>
                                        <button type="button" title="Hapus" aria-label="Hapus" onclick="window.showToast('error', 'Hapus Supplier', 'Simulasi penghapusan supplier.')"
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
    <!-- Modal Edit Supplier -->
    <div id="modal-edit-supplier" data-medina-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-xs p-4">
        <div class="w-full max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xl overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">local_shipping</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Edit Data Supplier</h3>
                </div>
                <button type="button" onclick="window.closeMedinaModal('modal-edit-supplier')" class="text-light-outline hover:text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg">close</span>
                </button>
            </header>
            <form id="form-edit-supplier" novalidate class="p-gutter-md flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Nama Supplier</span>
                    <input id="edit-supplier-nama" type="text" data-required="Nama supplier wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">No. HP (Terenkripsi)</span>
                        <input id="edit-supplier-hp" type="text" data-required="Nomor HP supplier wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Status</span>
                        <select id="edit-supplier-status" data-required="Pilih status supplier" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </label>
                </div>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Alamat Supplier (Terenkripsi)</span>
                    <textarea id="edit-supplier-alamat" rows="2" data-required="Alamat supplier wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3"></textarea>
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="window.closeMedinaModal('modal-edit-supplier')" class="px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">Batal</button>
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
        var tbody = document.getElementById('supplier-table-tbody');
        var form = document.getElementById('form-edit-supplier');
        var activeRow = null;

        function applySupplierStatus(row, status) {
            row.setAttribute('data-status', status);
            var cell = row.querySelector('.supplier-status-cell');
            var toggleBtn = row.querySelector('.btn-toggle-supplier');
            var badge = document.createElement('span');
            if (status === 'aktif') {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm';
                badge.textContent = 'Aktif';
                if (toggleBtn) {
                    toggleBtn.title = 'Nonaktifkan';
                    toggleBtn.setAttribute('aria-label', 'Nonaktifkan');
                    toggleBtn.querySelector('.material-symbols-outlined').textContent = 'block';
                }
            } else {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm';
                badge.textContent = 'Nonaktif';
                if (toggleBtn) {
                    toggleBtn.title = 'Aktifkan';
                    toggleBtn.setAttribute('aria-label', 'Aktifkan');
                    toggleBtn.querySelector('.material-symbols-outlined').textContent = 'check_circle';
                }
            }
            cell.innerHTML = '';
            cell.appendChild(badge);
        }

        tbody.addEventListener('click', function (e) {
            var editBtn = e.target.closest('.btn-edit-supplier');
            if (editBtn) {
                activeRow = editBtn.closest('.supplier-row');
                document.getElementById('edit-supplier-nama').value = activeRow.getAttribute('data-nama') || '';
                document.getElementById('edit-supplier-hp').value = activeRow.getAttribute('data-hp') || '';
                document.getElementById('edit-supplier-alamat').value = activeRow.getAttribute('data-alamat') || '';
                document.getElementById('edit-supplier-status').value = activeRow.getAttribute('data-status') || 'aktif';
                window.openMedinaModal('modal-edit-supplier');
                return;
            }
            var toggleBtn = e.target.closest('.btn-toggle-supplier');
            if (toggleBtn) {
                var row = toggleBtn.closest('.supplier-row');
                var nextStatus = row.getAttribute('data-status') === 'aktif' ? 'nonaktif' : 'aktif';
                applySupplierStatus(row, nextStatus);
                window.showToast('success', 'Status Diperbarui', 'Status supplier ' + row.getAttribute('data-nama') + ' diubah menjadi ' + (nextStatus === 'aktif' ? 'Aktif' : 'Nonaktif') + '.');
            }
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(form) || !activeRow) return;
            var nama = document.getElementById('edit-supplier-nama').value.trim();
            var hp = document.getElementById('edit-supplier-hp').value.trim();
            var alamat = document.getElementById('edit-supplier-alamat').value.trim();
            var status = document.getElementById('edit-supplier-status').value;

            activeRow.setAttribute('data-nama', nama);
            activeRow.setAttribute('data-hp', hp);
            activeRow.setAttribute('data-alamat', alamat);
            activeRow.querySelector('.supplier-nama').textContent = nama;
            activeRow.querySelector('.supplier-hp').textContent = hp;
            activeRow.querySelector('.supplier-alamat').textContent = alamat;
            applySupplierStatus(activeRow, status);

            window.closeMedinaModal('modal-edit-supplier');
            window.showToast('success', 'Perubahan Disimpan', 'Data supplier ' + nama + ' berhasil diperbarui.');
        });
    })();
</script>
@endpush
@endif
