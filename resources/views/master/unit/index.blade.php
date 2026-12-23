@extends('layouts.app')

@section('title', 'Data Unit Rumah & Jadwal Pembangunan')
@section('breadcrumb_parent', 'Master Data')
@section('breadcrumb_current', 'Unit Rumah')
@section('search_placeholder', 'Cari nomor unit rumah...')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Data Unit Rumah &amp; Jadwal Pembangunan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Daftar unit rumah per blok beserta standar durasi pengerjaan 12 minggu (3 bulan).</p>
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
        Unit rumah berstatus <strong>Berjalan</strong> dihitung secara otomatis ke dalam Kebutuhan Minggu Ini pada halaman Rekomendasi Order (MRP) berdasarkan sisa minggu pengerjaan.
    </div>

    <!-- 3 Kartu KPI (referensi_stich/data_unit_rumah_jadwal_pembangunan) -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Unit Berjalan</span>
                <span id="kpi-unit-berjalan" class="font-headline text-headline-lg text-light-primary tabular-nums">{{ collect($units)->where('status_pembangunan', 'berjalan')->count() }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-primary-container text-light-primary flex items-center justify-center"><span class="material-symbols-outlined text-headline-sm">construction</span></div>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Belum Mulai</span>
                <span id="kpi-unit-belum" class="font-headline text-headline-lg text-light-on-surface-variant tabular-nums">{{ collect($units)->where('status_pembangunan', 'belum_mulai')->count() }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-surface-container-low text-light-on-surface-variant flex items-center justify-center"><span class="material-symbols-outlined text-headline-sm">schedule</span></div>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Unit Selesai</span>
                <span id="kpi-unit-selesai" class="font-headline text-headline-lg text-success tabular-nums">{{ collect($units)->where('status_pembangunan', 'selesai')->count() }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-success-container text-on-success-container flex items-center justify-center"><span class="material-symbols-outlined text-headline-sm">home_work</span></div>
        </div>
    </section>

    @if($isAdmin)
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg">add_home</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Tambah Unit Rumah</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Data unit rumah baru berhasil disimpan." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Blok (Relasi)</span>
                <select name="blok_id" data-required="Pilih blok terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Blok --</option>
                    <option value="1">Medina Res. 1 — Blok A</option>
                    <option value="2">Medina Res. 1 — Blok B</option>
                    <option value="3">Medina Res. 2 — Blok C</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tipe Unit</span>
                <select name="tipe_unit_id" data-required="Pilih tipe unit terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="1">Tipe 36/72</option>
                    <option value="2">Tipe 45/90</option>
                    <option value="3">Tipe 54/105</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Nomor Unit</span>
                <input type="text" name="nomor_unit" placeholder="A-05" data-required="Nomor unit wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Tanggal Mulai</span>
                <input type="date" name="tanggal_mulai" data-required="Tanggal mulai wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Durasi (Minggu)</span>
                <input type="number" name="durasi_minggu" value="12" data-required="Durasi minggu wajib diisi" data-min="1" data-min-message="Minimal 1 minggu" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Simpan Unit</span>
                </button>
            </div>
        </form>
    </section>
    @endif

    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Unit Rumah</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($units) }} data ditemukan</p>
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
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nomor Unit</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kawasan &amp; Blok</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Tipe Rumah</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Tanggal Mulai</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Durasi</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Tanggal Selesai</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status Pembangunan</th>
                        @if($isAdmin)
                            <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody id="unit-table-tbody" class="divide-y divide-light-outline-variant">
                    @foreach($units as $u)
                        <tr class="unit-row hover:bg-light-surface-container-low/60"
                            data-kawasan="{{ $u['kawasan'] }}"
                            data-blok="{{ $u['blok'] }}"
                            data-nomor="{{ $u['nomor_unit'] }}"
                            data-tipe="{{ $u['tipe_unit'] }}"
                            data-mulai="{{ $u['tanggal_mulai'] }}"
                            data-durasi="{{ $u['durasi_minggu'] }}"
                            data-selesai="{{ $u['tanggal_selesai'] }}"
                            data-status="{{ $u['status_pembangunan'] }}">
                            <td class="unit-nomor px-3 py-3.5 font-mono text-mono-md font-semibold text-light-primary">{{ $u['nomor_unit'] }}</td>
                            <td class="px-3 py-3.5">
                                <p class="unit-kawasan font-title text-title-md text-light-on-surface">{{ $u['kawasan'] }}</p>
                                <p class="unit-blok font-body text-body-sm text-light-on-surface-variant">{{ $u['blok'] }}</p>
                            </td>
                            <td class="unit-tipe px-3 py-3.5 font-body text-body-md text-light-on-surface">{{ $u['tipe_unit'] }}</td>
                            <td class="unit-mulai px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ $u['tanggal_mulai'] }}</td>
                            <td class="unit-durasi px-3 py-3.5 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $u['durasi_minggu'] }} Minggu</td>
                            <td class="unit-selesai px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ $u['tanggal_selesai'] }}</td>
                            <td class="unit-status-cell px-3 py-3.5">
                                @if($u['status_pembangunan'] === 'berjalan')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Berjalan</span>
                                @elseif($u['status_pembangunan'] === 'selesai')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">Belum Mulai</span>
                                @endif
                            </td>
                            @if($isAdmin)
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" title="Edit" aria-label="Edit" class="btn-edit-unit w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </button>
                                        <button type="button" title="Hapus" aria-label="Hapus" onclick="window.showToast('error', 'Hapus Unit', 'Simulasi penghapusan unit rumah.')"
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
    <!-- Modal Edit Unit Rumah -->
    <div id="modal-edit-unit" data-medina-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-xs p-4">
        <div class="w-full max-w-xl bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xl overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">home_work</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Edit Data Unit Rumah</h3>
                </div>
                <button type="button" onclick="window.closeMedinaModal('modal-edit-unit')" class="text-light-outline hover:text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg">close</span>
                </button>
            </header>
            <form id="form-edit-unit" novalidate class="p-gutter-md flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Kawasan &amp; Blok</span>
                        <select id="edit-unit-kawasan-blok" data-required="Pilih kawasan & blok terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Medina Residence 1|Blok A">Medina Residence 1 — Blok A</option>
                            <option value="Medina Residence 1|Blok B">Medina Residence 1 — Blok B</option>
                            <option value="Medina Residence 2|Blok C">Medina Residence 2 — Blok C</option>
                            <option value="Medina Residence 2|Blok D">Medina Residence 2 — Blok D</option>
                            <option value="Medina Green Valley|Blok A">Medina Green Valley — Blok A</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Tipe Unit</span>
                        <select id="edit-unit-tipe" data-required="Pilih tipe unit terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Tipe 36/72">Tipe 36/72</option>
                            <option value="Tipe 45/90">Tipe 45/90</option>
                            <option value="Tipe 54/105">Tipe 54/105</option>
                        </select>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Nomor Unit</span>
                        <input id="edit-unit-nomor" type="text" data-required="Nomor unit wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Status Pembangunan</span>
                        <select id="edit-unit-status" data-required="Pilih status pembangunan" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="belum_mulai">Belum Mulai</option>
                            <option value="berjalan">Berjalan</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Tanggal Mulai</span>
                        <input id="edit-unit-mulai" type="date" data-required="Tanggal mulai wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Durasi (Minggu)</span>
                        <input id="edit-unit-durasi" type="number" data-required="Durasi wajib diisi" data-min="1" data-min-message="Minimal 1 minggu" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Tanggal Selesai</span>
                        <input id="edit-unit-selesai" type="date" data-required="Tanggal selesai wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="window.closeMedinaModal('modal-edit-unit')" class="px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">Batal</button>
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
        var tbody = document.getElementById('unit-table-tbody');
        var form = document.getElementById('form-edit-unit');
        var mulaiInput = document.getElementById('edit-unit-mulai');
        var durasiInput = document.getElementById('edit-unit-durasi');
        var selesaiInput = document.getElementById('edit-unit-selesai');
        var activeRow = null;

        function recalcSelesai() {
            if (mulaiInput.value && parseInt(durasiInput.value, 10) >= 1) {
                selesaiInput.value = window.medinaAddWeeks(mulaiInput.value, durasiInput.value);
            }
        }
        mulaiInput.addEventListener('change', recalcSelesai);
        durasiInput.addEventListener('input', recalcSelesai);

        function syncUnitKpi() {
            var rows = document.querySelectorAll('.unit-row');
            var berjalan = 0, belum = 0, selesai = 0;
            rows.forEach(function (r) {
                var st = r.getAttribute('data-status');
                if (st === 'berjalan') berjalan++;
                else if (st === 'selesai') selesai++;
                else belum++;
            });
            document.getElementById('kpi-unit-berjalan').textContent = berjalan;
            document.getElementById('kpi-unit-belum').textContent = belum;
            document.getElementById('kpi-unit-selesai').textContent = selesai;
        }

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-edit-unit');
            if (!btn) return;
            activeRow = btn.closest('.unit-row');
            var kb = (activeRow.getAttribute('data-kawasan') || '') + '|' + (activeRow.getAttribute('data-blok') || '');
            document.getElementById('edit-unit-kawasan-blok').value = kb;
            document.getElementById('edit-unit-tipe').value = activeRow.getAttribute('data-tipe') || 'Tipe 36/72';
            document.getElementById('edit-unit-nomor').value = activeRow.getAttribute('data-nomor') || '';
            document.getElementById('edit-unit-status').value = activeRow.getAttribute('data-status') || 'berjalan';
            mulaiInput.value = window.medinaParseIndoDate(activeRow.getAttribute('data-mulai'));
            durasiInput.value = activeRow.getAttribute('data-durasi') || 12;
            selesaiInput.value = window.medinaParseIndoDate(activeRow.getAttribute('data-selesai'));
            window.openMedinaModal('modal-edit-unit');
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(form) || !activeRow) return;
            var kbParts = document.getElementById('edit-unit-kawasan-blok').value.split('|');
            var kawasan = kbParts[0] || '';
            var blok = kbParts[1] || '';
            var tipe = document.getElementById('edit-unit-tipe').value;
            var nomor = document.getElementById('edit-unit-nomor').value.trim();
            var status = document.getElementById('edit-unit-status').value;
            var mulaiIndo = window.medinaFormatIndoDate(mulaiInput.value);
            var durasi = parseInt(durasiInput.value, 10);
            var selesaiIndo = window.medinaFormatIndoDate(selesaiInput.value);

            activeRow.setAttribute('data-kawasan', kawasan);
            activeRow.setAttribute('data-blok', blok);
            activeRow.setAttribute('data-tipe', tipe);
            activeRow.setAttribute('data-nomor', nomor);
            activeRow.setAttribute('data-status', status);
            activeRow.setAttribute('data-mulai', mulaiIndo);
            activeRow.setAttribute('data-durasi', durasi);
            activeRow.setAttribute('data-selesai', selesaiIndo);

            activeRow.querySelector('.unit-nomor').textContent = nomor;
            activeRow.querySelector('.unit-kawasan').textContent = kawasan;
            activeRow.querySelector('.unit-blok').textContent = blok;
            activeRow.querySelector('.unit-tipe').textContent = tipe;
            activeRow.querySelector('.unit-mulai').textContent = mulaiIndo;
            activeRow.querySelector('.unit-durasi').textContent = durasi + ' Minggu';
            activeRow.querySelector('.unit-selesai').textContent = selesaiIndo;

            var statusCell = activeRow.querySelector('.unit-status-cell');
            var badge = document.createElement('span');
            if (status === 'berjalan') {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm';
                badge.textContent = 'Berjalan';
            } else if (status === 'selesai') {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm';
                badge.textContent = 'Selesai';
            } else {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm';
                badge.textContent = 'Belum Mulai';
            }
            statusCell.innerHTML = '';
            statusCell.appendChild(badge);
            syncUnitKpi();

            window.closeMedinaModal('modal-edit-unit');
            window.showToast('success', 'Perubahan Disimpan', 'Data unit ' + nomor + ' berhasil diperbarui.');
        });
    })();
</script>
@endpush
@endif
