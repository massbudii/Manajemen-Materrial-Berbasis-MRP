@extends('layouts.app')

@section('title', 'Master Data Material')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Material')
@section('search_placeholder', 'Cari kode atau nama material...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <!-- Header -->
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Master Data Material</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Daftar material konstruksi beserta Batas Stok Minimum (Safety Stock), Lead Time pemasok, dan harga satuan.</p>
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
        Gunakan filter di bawah untuk menyaring material berdasarkan nama atau status aktif.
        @if($isAdmin)
            Anda dapat menambahkan hingga <strong>10 item material sekaligus</strong> melalui form Input Massal di bawah ini, lalu mengatur <strong>Batas Stok Minimum (Safety Stock)</strong> dan <strong>Lead Time</strong> sebagai acuan perhitungan Rekomendasi Order (MRP).
        @else
            Pantau daftar material aktif beserta batas stok minimum dan Lead Time pemasok dalam mode baca saja.
        @endif
    </div>

    @if($isAdmin)
    <!-- Form Input Massal Material (Maks. 10 Item) -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-light-primary text-title-lg">inventory_2</span>
                <h2 class="font-title text-title-lg text-light-on-surface">Input Massal Material Baru (Maks. 10 Item)</h2>
                <span id="mat-bulk-counter" class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">1 / 10 Item</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="tambahBarisMaterial(1)" class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-light-primary text-light-primary hover:bg-light-primary-container font-label text-label-sm">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Tambah Baris</span>
                </button>
                <button type="button" onclick="isiSepuluhMaterial()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm">
                    <span>Siapkan 10 Baris</span>
                </button>
            </div>
        </header>
        <form novalidate data-medina-validate data-toast-success="Input massal data material berhasil disimpan." class="p-gutter-md flex flex-col gap-gutter-md">
            <div class="w-full overflow-x-auto rounded border border-light-outline-variant">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant w-10">#</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Kode</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Nama Material</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Satuan</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Batas Minimum</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Lead Time (Hari)</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant">Harga Satuan (Rp)</th>
                            <th class="px-3 py-2.5 font-label text-label-sm text-light-on-surface-variant text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="mat-bulk-rows" class="divide-y divide-light-outline-variant">
                        <tr>
                            <td class="px-3 py-2.5 font-mono text-mono-md text-light-outline row-num">1</td>
                            <td class="px-3 py-2.5"><input type="text" name="items[0][kode]" placeholder="MAT-007" data-required="Kode wajib diisi" class="w-28 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>
                            <td class="px-3 py-2.5"><input type="text" name="items[0][nama]" placeholder="Semen Portland 50kg" data-required="Nama material wajib diisi" class="w-full min-w-[180px] rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 px-2.5"></td>
                            <td class="px-3 py-2.5"><input type="text" name="items[0][satuan]" placeholder="Zak" data-required="Satuan wajib diisi" class="w-24 rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 px-2.5"></td>
                            <td class="px-3 py-2.5"><input type="number" step="0.01" name="items[0][safety]" placeholder="100" data-required="Wajib diisi" data-min="0" class="w-28 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>
                            <td class="px-3 py-2.5"><input type="number" name="items[0][lead]" placeholder="3" data-required="Wajib diisi" data-min="1" class="w-24 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>
                            <td class="px-3 py-2.5"><input type="number" name="items[0][harga]" placeholder="68000" data-required="Wajib diisi" data-min="0" class="w-32 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>
                            <td class="px-3 py-2.5 text-center"><button type="button" onclick="hapusBarisMaterial(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1"><span class="material-symbols-outlined text-title-md">delete</span></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">save</span>
                    <span>Simpan Semua Material</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <!-- Kartu Filter -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm">
        <form novalidate class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-end">
            <label class="flex flex-col gap-1 lg:col-span-2">
                <span class="font-label text-label-sm text-light-on-surface">Cari Material</span>
                <input type="text" placeholder="Contoh: Semen, Besi Beton, atau MAT-001" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Status Material</span>
                <select class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </label>
            <div class="flex items-center gap-2">
                <button type="button" onclick="window.showToast('success', 'Filter Diterapkan', 'Daftar material berhasil disaring.')" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">filter_list</span>
                    <span>Filter</span>
                </button>
                <button type="reset" onclick="window.showToast('success', 'Filter Direset', 'Menampilkan seluruh data material.')" class="inline-flex items-center justify-center px-3 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest hover:bg-light-surface-container-low font-label text-label-md text-light-on-surface">
                    Reset
                </button>
            </div>
        </form>
    </section>

    <!-- Kartu Data Table per 10 -->
    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Material</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($materials) }} data ditemukan</p>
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
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kode</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Material</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Satuan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Batas Stok Minimum</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Lead Time</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Harga Satuan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($materials as $m)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-mono text-mono-md font-semibold text-light-primary">{{ $m['kode_material'] }}</td>
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $m['nama_material'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $m['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">{{ number_format($m['safety_stock'], 0, ',', '.') }} {{ $m['satuan'] }}</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $m['lead_time_hari'] }} Hari</td>
                            <td class="px-3 py-3.5 text-right font-mono text-mono-md text-light-on-surface tabular-nums">Rp {{ number_format($m['harga_satuan'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3.5">
                                @if($m['status'] === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Nonaktif</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <button type="button" onclick="window.showToast('success', 'Status Diperbarui', 'Status material {{ $m['nama_material'] }} berhasil diubah.')"
                                            class="px-3 py-1.5 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm">
                                        {{ $m['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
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
    function syncMatBulkNumbers() {
        var rows = document.querySelectorAll('#mat-bulk-rows tr');
        rows.forEach(function (tr, i) {
            var num = tr.querySelector('.row-num');
            if (num) num.textContent = i + 1;
        });
        var counter = document.getElementById('mat-bulk-counter');
        if (counter) counter.textContent = rows.length + ' / 10 Item';
    }
    function tambahBarisMaterial(count) {
        var tbody = document.getElementById('mat-bulk-rows');
        if (!tbody) return;
        for (var n = 0; n < (count || 1); n++) {
            if (tbody.children.length >= 10) {
                window.showToast('error', 'Batas Maksimal', 'Input massal material maksimal 10 item per simpan.');
                break;
            }
            var idx = tbody.children.length;
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="px-3 py-2.5 font-mono text-mono-md text-light-outline row-num">' + (idx + 1) + '</td>' +
                '<td class="px-3 py-2.5"><input type="text" name="items[' + idx + '][kode]" placeholder="MAT-0' + (idx + 7) + '" data-required="Kode wajib diisi" class="w-28 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>' +
                '<td class="px-3 py-2.5"><input type="text" name="items[' + idx + '][nama]" placeholder="Nama material..." data-required="Nama material wajib diisi" class="w-full min-w-[180px] rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 px-2.5"></td>' +
                '<td class="px-3 py-2.5"><input type="text" name="items[' + idx + '][satuan]" placeholder="Zak" data-required="Satuan wajib diisi" class="w-24 rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-1.5 px-2.5"></td>' +
                '<td class="px-3 py-2.5"><input type="number" step="0.01" name="items[' + idx + '][safety]" placeholder="100" data-required="Wajib diisi" data-min="0" class="w-28 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>' +
                '<td class="px-3 py-2.5"><input type="number" name="items[' + idx + '][lead]" placeholder="3" data-required="Wajib diisi" data-min="1" class="w-24 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>' +
                '<td class="px-3 py-2.5"><input type="number" name="items[' + idx + '][harga]" placeholder="68000" data-required="Wajib diisi" data-min="0" class="w-32 rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-1.5 px-2.5"></td>' +
                '<td class="px-3 py-2.5 text-center"><button type="button" onclick="hapusBarisMaterial(this)" class="text-light-secondary hover:bg-light-secondary-container rounded p-1"><span class="material-symbols-outlined text-title-md">delete</span></button></td>';
            tbody.appendChild(tr);
        }
        syncMatBulkNumbers();
    }
    function isiSepuluhMaterial() {
        var tbody = document.getElementById('mat-bulk-rows');
        if (!tbody) return;
        var sisa = 10 - tbody.children.length;
        if (sisa > 0) tambahBarisMaterial(sisa);
    }
    function hapusBarisMaterial(btn) {
        var tbody = document.getElementById('mat-bulk-rows');
        if (tbody && tbody.children.length > 1) {
            btn.closest('tr').remove();
            syncMatBulkNumbers();
        }
    }
</script>
@endpush
