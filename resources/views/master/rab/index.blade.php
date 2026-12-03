@extends('layouts.app')

@section('title', 'Standar RAB per Tipe Unit')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Standar RAB')
@section('search_placeholder', 'Cari material RAB...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <!-- Header -->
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

    <!-- Banner Petunjuk -->
    <div class="rounded-md bg-[#EDF3FF] border-l-4 border-[#0B4DA2] px-4 py-3 text-xs text-slate-700 leading-relaxed">
        <strong class="text-slate-900">Cara membaca halaman ini:</strong>
        Pilih tipe unit pada filter untuk melihat standar kebutuhan material per 1 unit rumah.
        @if($isAdmin)
            Gunakan form <strong>Input Massal Standar RAB (maks. 10 item)</strong> untuk menetapkan banyak item material sekaligus pada satu tipe unit rumah.
        @else
            Angka Standar RAB di tabel ini menjadi acuan perhitungan Sisa Kuota RAB di halaman Monitoring RAB Unit.
        @endif
    </div>

    @if($isAdmin)
    <!-- Form Input Massal Standar RAB (Maks. 10 Item) -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-light-primary text-title-lg">receipt_long</span>
                <h2 class="font-title text-title-lg text-light-on-surface">Input Massal Standar RAB (Maks. 10 Item)</h2>
                <span id="rab-bulk-counter" class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">1 / 10 Item</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="tambahBarisRab(1)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-light-primary text-light-primary hover:bg-light-primary-container font-label text-label-sm">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Tambah Baris</span>
                </button>
                <button type="button" onclick="isiSepuluhRab()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm">
                    <span>Siapkan 10 Baris</span>
                </button>
            </div>
        </header>
        <form novalidate data-medina-validate data-toast-success="Input massal Standar RAB berhasil disimpan." class="p-gutter-md flex flex-col gap-gutter-md">
            <div class="max-w-sm">
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Tipe Unit Rumah</span>
                    <select name="tipe_unit_id" data-required="Pilih tipe unit terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                        <option value="">-- Pilih Tipe Unit --</option>
                        <option value="1">Tipe 36/72</option>
                        <option value="2">Tipe 45/90</option>
                        <option value="3">Tipe 54/105</option>
                    </select>
                </label>
            </div>

            <div class="w-full overflow-x-auto rounded border border-light-outline-variant">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant w-10">#</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Material</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Jumlah Standar per 1 Unit</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant text-center w-20">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="rab-bulk-rows" class="divide-y divide-light-outline-variant">
                        <tr>
                            <td class="px-3 py-2.5 font-mono text-mono-md text-light-outline row-num">1</td>
                            <td class="px-3 py-2.5">
                                <select name="items[0][material_id]" data-required="Pilih material" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 pl-3 pr-8">
                                    <option value="">-- Pilih Material --</option>
                                    <option value="1">Semen Portland 50kg (Zak)</option>
                                    <option value="2">Besi Beton 10mm (Batang)</option>
                                    <option value="3">Bata Ringan Hebel (m³)</option>
                                    <option value="4">Pasir Cor (m³)</option>
                                    <option value="5">Keramik Lantai 40x40 (Dus)</option>
                                </select>
                            </td>
                            <td class="px-3 py-2.5">
                                <input type="number" step="0.01" name="items[0][jumlah]" placeholder="120" data-required="Jumlah standar RAB harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="w-40 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5">
                            </td>
                            <td class="px-3 py-2.5 text-center">
                                <button type="button" onclick="hapusBarisRab(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1"><span class="material-symbols-outlined text-title-md">delete</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">save</span>
                    <span>Simpan Semua Item RAB</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <!-- Kartu Filter -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm">
        <form novalidate class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-end">
            <label class="flex flex-col gap-1 lg:col-span-2">
                <span class="font-label text-label-sm text-light-on-surface">Cari Material RAB</span>
                <input type="text" placeholder="Contoh: Semen Portland atau Besi Beton" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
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
            <div class="flex items-center gap-2">
                <button type="button" onclick="window.showToast('success', 'Filter Diterapkan', 'Daftar Standar RAB berhasil disaring.')" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">filter_list</span>
                    <span>Filter</span>
                </button>
                <button type="reset" onclick="window.showToast('success', 'Filter Direset', 'Menampilkan seluruh item Standar RAB.')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest hover:bg-light-surface-container-low font-label text-label-md text-light-on-surface">
                    Reset
                </button>
            </div>
        </form>
    </section>

    <!-- Kartu Data Table per 10 -->
    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Standar RAB Tersimpan</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($rabItems) }} data ditemukan</p>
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

        <div class="px-gutter-md py-3 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-2">
            <span data-dt-info class="font-body text-body-sm text-light-on-surface-variant"></span>
            <div data-dt-pager class="flex items-center gap-1.5"></div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function syncRabBulkNumbers() {
        var rows = document.querySelectorAll('#rab-bulk-rows tr');
        rows.forEach(function (tr, i) {
            var num = tr.querySelector('.row-num');
            if (num) num.textContent = i + 1;
        });
        var counter = document.getElementById('rab-bulk-counter');
        if (counter) counter.textContent = rows.length + ' / 10 Item';
    }
    function tambahBarisRab(count) {
        var tbody = document.getElementById('rab-bulk-rows');
        if (!tbody) return;
        for (var n = 0; n < (count || 1); n++) {
            if (tbody.children.length >= 10) {
                window.showToast('error', 'Batas Maksimal', 'Input massal Standar RAB maksimal 10 item per simpan.');
                break;
            }
            var idx = tbody.children.length;
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="px-3 py-2.5 font-mono text-mono-md text-light-outline row-num">' + (idx + 1) + '</td>' +
                '<td class="px-3 py-2.5"><select name="items[' + idx + '][material_id]" data-required="Pilih material" class="w-full rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 pl-3 pr-8"><option value="">-- Pilih Material --</option><option value="1">Semen Portland 50kg (Zak)</option><option value="2">Besi Beton 10mm (Batang)</option><option value="3">Bata Ringan Hebel (m³)</option><option value="4">Pasir Cor (m³)</option><option value="5">Keramik Lantai 40x40 (Dus)</option></select></td>' +
                '<td class="px-3 py-2.5"><input type="number" step="0.01" name="items[' + idx + '][jumlah]" placeholder="120" data-required="Jumlah standar RAB harus diisi" data-min="0.01" data-min-message="Harus lebih dari 0" class="w-40 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>' +
                '<td class="px-3 py-2.5 text-center"><button type="button" onclick="hapusBarisRab(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1"><span class="material-symbols-outlined text-title-md">delete</span></button></td>';
            tbody.appendChild(tr);
        }
        syncRabBulkNumbers();
    }
    function isiSepuluhRab() {
        var tbody = document.getElementById('rab-bulk-rows');
        if (!tbody) return;
        var sisa = 10 - tbody.children.length;
        if (sisa > 0) tambahBarisRab(sisa);
    }
    function hapusBarisRab(btn) {
        var tbody = document.getElementById('rab-bulk-rows');
        if (tbody && tbody.children.length > 1) {
            btn.closest('tr').remove();
            syncRabBulkNumbers();
        }
    }
</script>
@endpush
