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
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($materialTerpakais as $t)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ $t['tanggal_pakai'] }}</td>
                            <td class="px-3 py-3.5">
                                <p class="font-title text-title-md text-light-on-surface">{{ $t['kawasan'] }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $t['blok'] }}</p>
                            </td>
                            <td class="px-3 py-3.5 font-mono text-mono-md font-semibold text-light-primary">{{ $t['unit'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface">{{ $t['material'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md font-semibold text-light-on-surface tabular-nums">-{{ number_format($t['jumlah_pakai'], 0, ',', '.') }} {{ $t['satuan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $t['keterangan'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant">{{ $t['dibuat_oleh'] }}</td>
                            @if($isMandor)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <button type="button" onclick="window.showToast('error', 'Hapus Pemakaian', 'Simulasi penghapusan data pemakaian material.')"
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
</script>
@endpush
