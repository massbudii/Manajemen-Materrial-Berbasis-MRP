@extends('layouts.app')

@section('title', 'Material Masuk')
@section('breadcrumb_parent', 'Transaksi Lapangan')
@section('breadcrumb_current', 'Material Masuk')
@section('search_placeholder', 'Cari material atau supplier...')

@section('content')
@php $isMandor = ($activeRole ?? session('ui_role', 'admin')) === 'mandor'; @endphp

    <!-- Header -->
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

    <!-- Banner Petunjuk -->
    <div class="rounded-md bg-[#EDF3FF] border-l-4 border-[#0B4DA2] px-4 py-3 text-xs text-slate-700 leading-relaxed">
        <strong class="text-slate-900">Cara membaca halaman ini:</strong>
        Gunakan filter <strong>Kawasan</strong>, <strong>Tipe Unit</strong>, dan <strong>Tanggal</strong> lalu klik <strong>Filter</strong> untuk menyaring riwayat penerimaan material.
        @if($isMandor)
            Mandor dapat mencatat hingga <strong>10 item material masuk sekaligus</strong> dalam satu surat jalan melalui form Input Massal di bawah ini (khusus kawasan berstatus aktif).
        @else
            Setiap transaksi yang tercatat otomatis menambah <strong>Stok Kawasan</strong> secara realtime.
        @endif
    </div>

    @if($isMandor)
    <!-- Form Input Massal Material Masuk (Khusus Mandor — Maks. 10 Item) -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-light-primary text-title-lg">move_to_inbox</span>
                <h2 class="font-title text-title-lg text-light-on-surface">Input Massal Material Masuk Kawasan (Maks. 10 Item)</h2>
                <span id="masuk-bulk-counter" class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">1 / 10 Item</span>
            </div>
            <button type="button" onclick="tambahBarisMasuk()"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-light-primary text-light-primary hover:bg-light-primary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-title-md">add</span>
                <span>Tambah Baris Material</span>
            </button>
        </header>

        <form novalidate data-medina-validate data-toast-success="Input massal material masuk kawasan berhasil dicatat." class="p-gutter-md flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-start">
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Kawasan (Aktif)</span>
                    <select name="kawasan_id" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                        <option value="">-- Pilih Kawasan --</option>
                        <option value="1" selected>Medina Residence 1 — Cileunyi</option>
                        <option value="2">Medina Residence 2 — Jatinangor</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Supplier</span>
                    <select name="supplier_id" data-required="Pilih supplier terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                        <option value="">-- Pilih Supplier --</option>
                        <option value="1" selected>PT. Semen Nusantara</option>
                        <option value="2">CV. Baja Mandiri</option>
                        <option value="3">TB. Sinar Jaya Abadi</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Tanggal Masuk</span>
                    <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" data-required="Tanggal masuk wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                </label>
            </div>

            <div class="w-full overflow-x-auto rounded border border-light-outline-variant">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant w-10">#</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Material</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Jumlah Masuk</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Keterangan / No. Surat Jalan</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant text-center w-20">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="masuk-bulk-rows" class="divide-y divide-light-outline-variant">
                        <tr>
                            <td class="px-3 py-2.5 font-mono text-mono-md text-light-outline row-num">1</td>
                            <td class="px-3 py-2.5">
                                <select name="items[0][material_id]" data-required="Pilih material" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 pl-3 pr-8">
                                    <option value="">-- Pilih Material --</option>
                                    <option value="1" selected>Semen Portland 50kg (Zak)</option>
                                    <option value="2">Besi Beton 10mm (Batang)</option>
                                    <option value="3">Bata Ringan Hebel (m³)</option>
                                    <option value="4">Pasir Cor (m³)</option>
                                </select>
                            </td>
                            <td class="px-3 py-2.5">
                                <input type="number" step="0.01" name="items[0][jumlah]" value="120" placeholder="0" data-required="Jumlah material harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="w-32 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5">
                            </td>
                            <td class="px-3 py-2.5">
                                <input type="text" name="items[0][keterangan]" placeholder="Contoh: SJ/2026/401" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 px-2.5">
                            </td>
                            <td class="px-3 py-2.5 text-center">
                                <button type="button" onclick="hapusBarisMasuk(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1"><span class="material-symbols-outlined text-title-md">delete</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">save</span>
                    <span>Simpan Penerimaan Massal</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <!-- Kartu Filter: Kawasan, Tipe Unit, Tanggal + Tombol Filter & Reset -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm">
        <form novalidate class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-end">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Kawasan</span>
                <select class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">Semua Kawasan</option>
                    <option>Medina Residence 1 — Cileunyi</option>
                    <option>Medina Residence 2 — Jatinangor</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tipe Unit</span>
                <select class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">Semua Tipe Unit</option>
                    <option>Tipe 36/72</option>
                    <option>Tipe 45/90</option>
                    <option>Tipe 54/105</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tanggal Mulai</span>
                <input type="date" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tanggal Selesai</span>
                <input type="date" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <div class="flex items-center gap-2">
                <button type="button" onclick="window.showToast('success', 'Filter Diterapkan', 'Riwayat material masuk berhasil disaring.')" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">filter_list</span>
                    <span>Filter</span>
                </button>
                <button type="reset" onclick="window.showToast('success', 'Filter Direset', 'Menampilkan seluruh riwayat material masuk.')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest hover:bg-light-surface-container-low font-label text-label-md text-light-on-surface">
                    Reset
                </button>
            </div>
        </form>
    </section>

    <!-- Kartu Data Table per 10 -->
    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Riwayat Material Masuk</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($materialMasuks) }} data ditemukan</p>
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
                <tbody id="masuk-table-tbody" class="divide-y divide-light-outline-variant">
                    @foreach($materialMasuks as $m)
                        <tr class="masuk-row hover:bg-light-surface-container-low/60"
                            data-tanggal="{{ $m['tanggal_masuk'] }}"
                            data-kawasan="{{ $m['kawasan'] }}"
                            data-material="{{ $m['material'] }}"
                            data-satuan="{{ $m['satuan'] }}"
                            data-supplier="{{ $m['supplier'] }}"
                            data-jumlah="{{ $m['jumlah_masuk'] }}"
                            data-keterangan="{{ $m['keterangan'] }}">
                            <td class="masuk-tanggal px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ $m['tanggal_masuk'] }}</td>
                            <td class="masuk-kawasan px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $m['kawasan'] }}</td>
                            <td class="masuk-material px-3 py-3.5 font-body text-body-md text-light-on-surface">{{ $m['material'] }}</td>
                            <td class="masuk-supplier px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $m['supplier'] }}</td>
                            <td class="masuk-jumlah px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-primary tabular-nums">+{{ number_format($m['jumlah_masuk'], 0, ',', '.') }} {{ $m['satuan'] }}</td>
                            <td class="masuk-keterangan px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $m['keterangan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $m['dibuat_oleh'] }}</td>
                            @if($isMandor)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" title="Edit" aria-label="Edit" class="btn-edit-masuk w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </button>
                                        <button type="button" title="Hapus" aria-label="Hapus" onclick="window.showToast('error', 'Hapus Transaksi', 'Simulasi penghapusan transaksi material masuk.')"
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

    @if($isMandor)
    <!-- Modal Edit Material Masuk (Khusus Mandor) -->
    <div id="modal-edit-masuk" data-medina-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-xs p-4">
        <div class="w-full max-w-xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xl overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">move_to_inbox</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Edit Transaksi Material Masuk</h3>
                </div>
                <button type="button" onclick="window.closeMedinaModal('modal-edit-masuk')" class="text-light-outline hover:text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg">close</span>
                </button>
            </header>
            <form id="form-edit-masuk" novalidate class="p-gutter-md flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Kawasan (Aktif)</span>
                        <select id="edit-masuk-kawasan" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Medina Residence 1">Medina Residence 1</option>
                            <option value="Medina Residence 2">Medina Residence 2</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Tanggal Masuk</span>
                        <input id="edit-masuk-tanggal" type="date" data-required="Tanggal masuk wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Material</span>
                        <select id="edit-masuk-material" data-required="Pilih material terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Semen Portland 50kg|Zak">Semen Portland 50kg (Zak)</option>
                            <option value="Besi Beton 10mm|Batang">Besi Beton 10mm (Batang)</option>
                            <option value="Bata Ringan Hebel|m³">Bata Ringan Hebel (m³)</option>
                            <option value="Pasir Cor|m³">Pasir Cor (m³)</option>
                            <option value="Keramik Lantai 40x40|Dus">Keramik Lantai 40x40 (Dus)</option>
                            <option value="Cat Tembok Eksterior 25kg|Pail">Cat Tembok Eksterior 25kg (Pail)</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Supplier</span>
                        <select id="edit-masuk-supplier" data-required="Pilih supplier terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="PT. Semen Nusantara">PT. Semen Nusantara</option>
                            <option value="CV. Baja Mandiri">CV. Baja Mandiri</option>
                            <option value="TB. Sinar Jaya Abadi">TB. Sinar Jaya Abadi</option>
                        </select>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-end">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Jumlah Masuk</span>
                        <input id="edit-masuk-jumlah" type="number" step="0.01" data-required="Jumlah masuk harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Satuan Otomatis</span>
                        <span id="edit-masuk-satuan-badge" class="inline-flex items-center px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant font-mono text-mono-md text-light-on-surface">Zak</span>
                    </div>
                </div>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Keterangan / No. Surat Jalan</span>
                    <input id="edit-masuk-keterangan" type="text" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="window.closeMedinaModal('modal-edit-masuk')" class="px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">Batal</button>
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

@push('scripts')
<script>
    function syncMasukBulkNumbers() {
        var rows = document.querySelectorAll('#masuk-bulk-rows tr');
        rows.forEach(function (tr, i) {
            var num = tr.querySelector('.row-num');
            if (num) num.textContent = i + 1;
        });
        var counter = document.getElementById('masuk-bulk-counter');
        if (counter) counter.textContent = rows.length + ' / 10 Item';
    }
    function tambahBarisMasuk() {
        var tbody = document.getElementById('masuk-bulk-rows');
        if (!tbody) return;
        if (tbody.children.length >= 10) {
            window.showToast('error', 'Batas Maksimal', 'Input massal material masuk maksimal 10 item per simpan.');
            return;
        }
        var idx = tbody.children.length;
        var tr = document.createElement('tr');
        tr.innerHTML =
            '<td class="px-3 py-2.5 font-mono text-mono-md text-light-outline row-num">' + (idx + 1) + '</td>' +
            '<td class="px-3 py-2.5"><select name="items[' + idx + '][material_id]" data-required="Pilih material" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 pl-3 pr-8"><option value="">-- Pilih Material --</option><option value="1">Semen Portland 50kg (Zak)</option><option value="2">Besi Beton 10mm (Batang)</option><option value="3">Bata Ringan Hebel (m³)</option><option value="4">Pasir Cor (m³)</option></select></td>' +
            '<td class="px-3 py-2.5"><input type="number" step="0.01" name="items[' + idx + '][jumlah]" placeholder="0" data-required="Jumlah material harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="w-32 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>' +
            '<td class="px-3 py-2.5"><input type="text" name="items[' + idx + '][keterangan]" placeholder="Contoh: SJ/2026/402" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 px-2.5"></td>' +
            '<td class="px-3 py-2.5 text-center"><button type="button" onclick="hapusBarisMasuk(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1"><span class="material-symbols-outlined text-title-md">delete</span></button></td>';
        tbody.appendChild(tr);
        syncMasukBulkNumbers();
    }
    function hapusBarisMasuk(btn) {
        var tbody = document.getElementById('masuk-bulk-rows');
        if (tbody && tbody.children.length > 1) {
            btn.closest('tr').remove();
            syncMasukBulkNumbers();
        }
    }

    @if($isMandor)
    (function () {
        var tbody = document.getElementById('masuk-table-tbody');
        var form = document.getElementById('form-edit-masuk');
        var matSel = document.getElementById('edit-masuk-material');
        var satuanBadge = document.getElementById('edit-masuk-satuan-badge');
        var activeRow = null;

        function syncMasukSatuan() {
            var parts = (matSel.value || '').split('|');
            satuanBadge.textContent = parts[1] || '-';
        }
        matSel.addEventListener('change', syncMasukSatuan);

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-edit-masuk');
            if (!btn) return;
            activeRow = btn.closest('.masuk-row');
            document.getElementById('edit-masuk-kawasan').value = activeRow.getAttribute('data-kawasan') || 'Medina Residence 1';
            document.getElementById('edit-masuk-tanggal').value = window.medinaParseIndoDate(activeRow.getAttribute('data-tanggal'));
            matSel.value = (activeRow.getAttribute('data-material') || '') + '|' + (activeRow.getAttribute('data-satuan') || '');
            syncMasukSatuan();
            document.getElementById('edit-masuk-supplier').value = activeRow.getAttribute('data-supplier') || '';
            document.getElementById('edit-masuk-jumlah').value = activeRow.getAttribute('data-jumlah') || 0;
            document.getElementById('edit-masuk-keterangan').value = activeRow.getAttribute('data-keterangan') || '';
            window.openMedinaModal('modal-edit-masuk');
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(form) || !activeRow) return;
            var kawasan = document.getElementById('edit-masuk-kawasan').value;
            var tanggalIndo = window.medinaFormatIndoDate(document.getElementById('edit-masuk-tanggal').value);
            var parts = matSel.value.split('|');
            var material = parts[0] || '';
            var satuan = parts[1] || '';
            var supplier = document.getElementById('edit-masuk-supplier').value;
            var jumlah = parseFloat(document.getElementById('edit-masuk-jumlah').value) || 0;
            var keterangan = document.getElementById('edit-masuk-keterangan').value.trim();

            activeRow.setAttribute('data-kawasan', kawasan);
            activeRow.setAttribute('data-tanggal', tanggalIndo);
            activeRow.setAttribute('data-material', material);
            activeRow.setAttribute('data-satuan', satuan);
            activeRow.setAttribute('data-supplier', supplier);
            activeRow.setAttribute('data-jumlah', jumlah);
            activeRow.setAttribute('data-keterangan', keterangan);

            activeRow.querySelector('.masuk-tanggal').textContent = tanggalIndo;
            activeRow.querySelector('.masuk-kawasan').textContent = kawasan;
            activeRow.querySelector('.masuk-material').textContent = material;
            activeRow.querySelector('.masuk-supplier').textContent = supplier;
            activeRow.querySelector('.masuk-jumlah').textContent = '+' + window.medinaFormatNumber(jumlah) + ' ' + satuan;
            activeRow.querySelector('.masuk-keterangan').textContent = keterangan;

            window.closeMedinaModal('modal-edit-masuk');
            window.showToast('success', 'Perubahan Disimpan', 'Transaksi material masuk ' + material + ' berhasil diperbarui.');
        });
    })();
    @endif
</script>
@endpush
