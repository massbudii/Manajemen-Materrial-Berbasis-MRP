@extends('layouts.app')

@section('title', 'Material Terpakai')
@section('breadcrumb_parent', 'Transaksi Lapangan')
@section('breadcrumb_current', 'Material Terpakai')
@section('search_placeholder', 'Cari unit atau material...')

@section('content')
@php $isMandor = ($activeRole ?? session('ui_role', 'admin')) === 'mandor'; @endphp

    <!-- Header -->
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Pencatatan Pemakaian Material Lapangan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Input massal pemakaian material per unit rumah dengan pengecekan ketersediaan Stok Kawasan.</p>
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
        Gunakan filter <strong>Kawasan</strong>, <strong>Tipe Unit</strong>, dan <strong>Tanggal</strong> lalu klik <strong>Filter</strong> untuk melihat riwayat pemakaian material per unit rumah.
        @if($isMandor)
            Jumlah pemakaian tidak boleh melebihi <strong>Stok Kawasan</strong> yang tersedia dan hanya dapat dicatat pada kawasan berstatus aktif.
        @else
            Data pemakaian di tabel ini otomatis mengurangi Stok Kawasan dan dihitung ke dalam Sisa Kuota RAB masing-masing unit.
        @endif
    </div>

    @if($isMandor)
    <!-- Form Input Massal Material Terpakai per Unit -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-light-primary text-title-lg">construction</span>
                <h2 class="font-title text-title-lg text-light-on-surface">Input Massal Material Terpakai per Unit Rumah</h2>
            </div>
            <button type="button" onclick="tambahBarisPakai()"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-light-primary text-light-primary hover:bg-light-primary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-title-md">add</span>
                <span>Tambah Baris Material</span>
            </button>
        </header>

        <form id="bulk-usage-form" novalidate data-medina-validate data-toast-success="Pemakaian material massal untuk unit rumah berhasil disimpan." class="p-gutter-md flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-start">
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Kawasan (Aktif)</span>
                    <select name="kawasan_id" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                        <option value="">-- Pilih Kawasan --</option>
                        <option value="1" selected>Medina Residence 1 — Cileunyi</option>
                        <option value="2">Medina Residence 2 — Jatinangor</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Blok</span>
                    <select name="blok_id" data-required="Pilih blok terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                        <option value="">-- Pilih Blok --</option>
                        <option value="1" selected>Blok A</option>
                        <option value="2">Blok B</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Unit Rumah</span>
                    <select name="unit_id" data-required="Pilih unit rumah terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                        <option value="">-- Pilih Unit --</option>
                        <option value="1" selected>Unit A-01 (Tipe 36/72)</option>
                        <option value="2">Unit A-02 (Tipe 36/72)</option>
                        <option value="3">Unit B-01 (Tipe 45/90)</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Tanggal Pakai</span>
                    <input type="date" name="tanggal_pakai" value="{{ date('Y-m-d') }}" data-required="Tanggal pakai wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                </label>
            </div>

            <div class="w-full overflow-x-auto rounded border border-light-outline-variant">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Material</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Stok Kawasan</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Jumlah Pakai</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant">Keterangan</th>
                            <th class="px-3 py-3 font-label text-label-md text-light-on-surface-variant text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="bulk-usage-rows" class="divide-y divide-light-outline-variant">
                        <tr>
                            <td class="px-3 py-3">
                                <select name="items[0][material_id]" data-required="Pilih material" onchange="updateStokBaris(this)" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                                    <option value="85 Zak">Semen Portland 50kg (Zak)</option>
                                    <option value="42 Batang">Besi Beton 10mm (Batang)</option>
                                    <option value="28 m³">Bata Ringan Hebel (m³)</option>
                                    <option value="34 m³">Pasir Cor (m³)</option>
                                </select>
                            </td>
                            <td class="px-3 py-3">
                                <span class="stok-badge inline-flex items-center px-2.5 py-1 rounded bg-light-surface-container-low font-mono text-mono-md text-light-on-surface">85 Zak</span>
                            </td>
                            <td class="px-3 py-3">
                                <input type="number" step="0.01" name="items[0][jumlah]" value="15" placeholder="0" data-required="Jumlah material harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="w-32 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                            </td>
                            <td class="px-3 py-3">
                                <input type="text" name="items[0][keterangan]" value="Plesteran dinding" placeholder="Keterangan pekerjaan..." class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                            </td>
                            <td class="px-3 py-3 text-center">
                                <button type="button" onclick="hapusBarisPakai(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1">
                                    <span class="material-symbols-outlined text-title-lg">delete</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">check_circle</span>
                    <span>Simpan Pemakaian Massal</span>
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
                <button type="button" onclick="window.showToast('success', 'Filter Diterapkan', 'Riwayat material terpakai berhasil disaring.')" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">filter_list</span>
                    <span>Filter</span>
                </button>
                <button type="reset" onclick="window.showToast('success', 'Filter Direset', 'Menampilkan seluruh riwayat material terpakai.')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest hover:bg-light-surface-container-low font-label text-label-md text-light-on-surface">
                    Reset
                </button>
            </div>
        </form>
    </section>

    <!-- Kartu Data Table per 10 -->
    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Riwayat Material Terpakai</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($materialTerpakais) }} data ditemukan</p>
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
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kawasan &amp; Blok</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Unit Rumah</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Material</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Jumlah Pakai</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Keterangan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Dicatat Oleh</th>
                        @if($isMandor)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody id="pakai-table-tbody" class="divide-y divide-light-outline-variant">
                    @foreach($materialTerpakais as $t)
                        <tr class="pakai-row hover:bg-light-surface-container-low/60"
                            data-tanggal="{{ $t['tanggal_pakai'] }}"
                            data-kawasan="{{ $t['kawasan'] }}"
                            data-blok="{{ $t['blok'] }}"
                            data-unit="{{ $t['unit'] }}"
                            data-material="{{ $t['material'] }}"
                            data-satuan="{{ $t['satuan'] }}"
                            data-jumlah="{{ $t['jumlah_pakai'] }}"
                            data-keterangan="{{ $t['keterangan'] }}">
                            <td class="pakai-tanggal px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ $t['tanggal_pakai'] }}</td>
                            <td class="px-3 py-3.5">
                                <p class="pakai-kawasan font-title text-title-md text-light-on-surface">{{ $t['kawasan'] }}</p>
                                <p class="pakai-blok font-body text-body-sm text-light-on-surface-variant">{{ $t['blok'] }}</p>
                            </td>
                            <td class="pakai-unit px-3 py-3.5 font-mono text-mono-md font-semibold text-light-primary">{{ $t['unit'] }}</td>
                            <td class="pakai-material px-3 py-3.5 font-body text-body-md text-light-on-surface">{{ $t['material'] }}</td>
                            <td class="pakai-jumlah px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">-{{ number_format($t['jumlah_pakai'], 0, ',', '.') }} {{ $t['satuan'] }}</td>
                            <td class="pakai-keterangan px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $t['keterangan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $t['dibuat_oleh'] }}</td>
                            @if($isMandor)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" title="Edit" aria-label="Edit" class="btn-edit-pakai w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </button>
                                        <button type="button" title="Hapus" aria-label="Hapus" onclick="window.showToast('error', 'Hapus Pemakaian', 'Simulasi penghapusan data pemakaian material.')"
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
    <!-- Modal Edit Material Terpakai (Khusus Mandor) -->
    <div id="modal-edit-pakai" data-medina-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-xs p-4">
        <div class="w-full max-w-xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xl overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">construction</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Edit Pemakaian Material Unit</h3>
                </div>
                <button type="button" onclick="window.closeMedinaModal('modal-edit-pakai')" class="text-light-outline hover:text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg">close</span>
                </button>
            </header>
            <form id="form-edit-pakai" novalidate class="p-gutter-md flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Kawasan (Aktif)</span>
                        <select id="edit-pakai-kawasan" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Medina Residence 1">Medina Residence 1</option>
                            <option value="Medina Residence 2">Medina Residence 2</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Tanggal Pakai</span>
                        <input id="edit-pakai-tanggal" type="date" data-required="Tanggal pakai wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Blok</span>
                        <select id="edit-pakai-blok" data-required="Pilih blok terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Blok A">Blok A</option>
                            <option value="Blok B">Blok B</option>
                            <option value="Blok C">Blok C</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Unit Rumah</span>
                        <select id="edit-pakai-unit" data-required="Pilih unit rumah terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Unit A-01">Unit A-01</option>
                            <option value="Unit A-02">Unit A-02</option>
                            <option value="Unit B-01">Unit B-01</option>
                            <option value="Unit C-01">Unit C-01</option>
                        </select>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-end">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Material</span>
                        <select id="edit-pakai-material" data-required="Pilih material terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Semen Portland 50kg|Zak|85">Semen Portland 50kg (Zak)</option>
                            <option value="Besi Beton 10mm|Batang|42">Besi Beton 10mm (Batang)</option>
                            <option value="Bata Ringan Hebel|m³|28">Bata Ringan Hebel (m³)</option>
                            <option value="Pasir Cor|m³|34">Pasir Cor (m³)</option>
                            <option value="Keramik Lantai 40x40|Dus|95">Keramik Lantai 40x40 (Dus)</option>
                        </select>
                    </label>
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Stok Kawasan Tersedia</span>
                        <span id="edit-pakai-stok-badge" class="inline-flex items-center px-3 py-2 rounded bg-light-primary-container text-light-on-primary-container font-mono text-mono-md font-semibold">85 Zak</span>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Jumlah Pakai</span>
                        <input id="edit-pakai-jumlah" type="number" step="0.01" data-required="Jumlah pakai harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Keterangan</span>
                        <input id="edit-pakai-keterangan" type="text" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="window.closeMedinaModal('modal-edit-pakai')" class="px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">Batal</button>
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
    function updateStokBaris(sel) {
        var badge = sel.closest('tr').querySelector('.stok-badge');
        if (badge) badge.textContent = sel.value;
    }
    function tambahBarisPakai() {
        var tbody = document.getElementById('bulk-usage-rows');
        var idx = tbody.children.length;
        var tr = document.createElement('tr');
        tr.innerHTML =
            '<td class="px-3 py-3"><select name="items[' + idx + '][material_id]" data-required="Pilih material" onchange="updateStokBaris(this)" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8"><option value="85 Zak">Semen Portland 50kg (Zak)</option><option value="42 Batang">Besi Beton 10mm (Batang)</option><option value="28 m³">Bata Ringan Hebel (m³)</option><option value="34 m³">Pasir Cor (m³)</option></select></td>' +
            '<td class="px-3 py-3"><span class="stok-badge inline-flex items-center px-2.5 py-1 rounded bg-light-surface-container-low font-mono text-mono-md text-light-on-surface">85 Zak</span></td>' +
            '<td class="px-3 py-3"><input type="number" step="0.01" name="items[' + idx + '][jumlah]" placeholder="0" data-required="Jumlah material harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="w-32 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3"></td>' +
            '<td class="px-3 py-3"><input type="text" name="items[' + idx + '][keterangan]" placeholder="Keterangan pekerjaan..." class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3"></td>' +
            '<td class="px-3 py-3 text-center"><button type="button" onclick="hapusBarisPakai(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1"><span class="material-symbols-outlined text-title-lg">delete</span></button></td>';
        tbody.appendChild(tr);
    }
    function hapusBarisPakai(btn) {
        var tbody = document.getElementById('bulk-usage-rows');
        if (tbody.children.length > 1) btn.closest('tr').remove();
    }

    @if($isMandor)
    (function () {
        var tbody = document.getElementById('pakai-table-tbody');
        var form = document.getElementById('form-edit-pakai');
        var matSel = document.getElementById('edit-pakai-material');
        var stokBadge = document.getElementById('edit-pakai-stok-badge');
        var activeRow = null;
        var oldMaterial = '';
        var oldJumlah = 0;

        function getEffectiveStock() {
            var parts = (matSel.value || '').split('|');
            var matName = parts[0] || '';
            var satuan = parts[1] || '';
            var baseStok = parseFloat(parts[2]) || 0;
            var eff = baseStok + (matName === oldMaterial ? oldJumlah : 0);
            return { matName: matName, satuan: satuan, baseStok: baseStok, effective: eff };
        }

        function syncPakaiStok() {
            var info = getEffectiveStock();
            stokBadge.textContent = window.medinaFormatNumber(info.effective) + ' ' + info.satuan;
        }
        matSel.addEventListener('change', syncPakaiStok);

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-edit-pakai');
            if (!btn) return;
            activeRow = btn.closest('.pakai-row');
            oldMaterial = activeRow.getAttribute('data-material') || '';
            oldJumlah = parseFloat(activeRow.getAttribute('data-jumlah')) || 0;

            document.getElementById('edit-pakai-kawasan').value = activeRow.getAttribute('data-kawasan') || 'Medina Residence 1';
            document.getElementById('edit-pakai-tanggal').value = window.medinaParseIndoDate(activeRow.getAttribute('data-tanggal'));
            document.getElementById('edit-pakai-blok').value = activeRow.getAttribute('data-blok') || 'Blok A';
            document.getElementById('edit-pakai-unit').value = activeRow.getAttribute('data-unit') || 'Unit A-01';

            // Pilih option material yang cocok
            Array.prototype.slice.call(matSel.options).forEach(function (opt) {
                if (opt.value.indexOf(oldMaterial + '|') === 0) matSel.value = opt.value;
            });
            syncPakaiStok();

            document.getElementById('edit-pakai-jumlah').value = oldJumlah;
            document.getElementById('edit-pakai-keterangan').value = activeRow.getAttribute('data-keterangan') || '';
            window.openMedinaModal('modal-edit-pakai');
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(form) || !activeRow) return;
            var info = getEffectiveStock();
            var jumlah = parseFloat(document.getElementById('edit-pakai-jumlah').value) || 0;

            if (jumlah > info.effective) {
                window.showToast('error', 'Stok Kawasan Tidak Cukup', 'Jumlah pakai (' + window.medinaFormatNumber(jumlah) + ' ' + info.satuan + ') melebihi stok kawasan tersedia (' + window.medinaFormatNumber(info.effective) + ' ' + info.satuan + ').');
                return;
            }

            var kawasan = document.getElementById('edit-pakai-kawasan').value;
            var tanggalIndo = window.medinaFormatIndoDate(document.getElementById('edit-pakai-tanggal').value);
            var blok = document.getElementById('edit-pakai-blok').value;
            var unit = document.getElementById('edit-pakai-unit').value;
            var keterangan = document.getElementById('edit-pakai-keterangan').value.trim();

            activeRow.setAttribute('data-kawasan', kawasan);
            activeRow.setAttribute('data-tanggal', tanggalIndo);
            activeRow.setAttribute('data-blok', blok);
            activeRow.setAttribute('data-unit', unit);
            activeRow.setAttribute('data-material', info.matName);
            activeRow.setAttribute('data-satuan', info.satuan);
            activeRow.setAttribute('data-jumlah', jumlah);
            activeRow.setAttribute('data-keterangan', keterangan);

            activeRow.querySelector('.pakai-tanggal').textContent = tanggalIndo;
            activeRow.querySelector('.pakai-kawasan').textContent = kawasan;
            activeRow.querySelector('.pakai-blok').textContent = blok;
            activeRow.querySelector('.pakai-unit').textContent = unit;
            activeRow.querySelector('.pakai-material').textContent = info.matName;
            activeRow.querySelector('.pakai-jumlah').textContent = '-' + window.medinaFormatNumber(jumlah) + ' ' + info.satuan;
            activeRow.querySelector('.pakai-keterangan').textContent = keterangan;

            window.closeMedinaModal('modal-edit-pakai');
            window.showToast('success', 'Perubahan Disimpan', 'Pemakaian ' + info.matName + ' pada ' + unit + ' berhasil diperbarui.');
        });
    })();
    @endif
</script>
@endpush
