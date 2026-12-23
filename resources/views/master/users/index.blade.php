@extends('layouts.app')

@section('title', 'Manajemen User & Hak Akses')
@section('breadcrumb_parent', 'Laporan & Akun')
@section('breadcrumb_current', 'Manajemen User')
@section('search_placeholder', 'Cari nama atau email user...')

@section('content')
    <!-- Header -->
    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface text-balance">
                Manajemen User &amp; Hak Akses
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Pembuatan akun pengguna baru wajib dilakukan oleh Admin. Kelola daftar akun (Admin, Mandor, Owner) serta aktifkan atau nonaktifkan akses masuk sistem secara langsung.
            </p>
        </div>
        <a href="#form-buat-akun" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-tertiary whitespace-nowrap">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person_add</span>
            <span>+ Buat Akun Baru</span>
        </a>
    </section>

    <!-- Banner Petunjuk -->
    <div class="rounded-md bg-[#EDF3FF] border-l-4 border-[#0B4DA2] px-4 py-3 text-xs text-slate-700 leading-relaxed">
        <strong class="text-slate-900">Cara membaca halaman ini:</strong>
        Gunakan filter status atau peran untuk menyaring daftar akun. Akun <strong>Admin Utama (ID #1)</strong> dilindungi sistem dan tidak dapat dinonaktifkan atau dihapus.
    </div>

    <!-- 3 Kartu Ringkasan KPI -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md" aria-label="Ringkasan Akun Pengguna">
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Total Akun Terdaftar</span>
                <span id="kpi-total-users" class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ count($users) }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">group</span>
            </div>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Akun Aktif</span>
                <span id="kpi-active-users" class="font-headline text-headline-lg text-success tabular-nums">{{ collect($users)->where('status', 'aktif')->count() }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">verified_user</span>
            </div>
        </div>
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-center justify-between">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Akun Nonaktif</span>
                <span id="kpi-inactive-users" class="font-headline text-headline-lg text-light-secondary tabular-nums">{{ collect($users)->where('status', 'Nonaktif')->count() }}</span>
            </div>
            <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">person_off</span>
            </div>
        </div>
    </section>

    <!-- Form Buat Akun Baru (Wajib oleh Admin) -->
    <section id="form-buat-akun" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">admin_panel_settings</span>
                <h2 class="font-title text-title-lg text-light-on-surface">
                    Buat Akun Pengguna Baru
                </h2>
                <span class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm whitespace-nowrap">Khusus Admin</span>
            </div>
            <span id="create-user-feedback" class="hidden items-center gap-1.5 px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                <span>Akun baru berhasil dibuat &amp; diaktifkan.</span>
            </span>
        </header>

        <form id="create-user-form" novalidate class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-gutter-md items-start">
            <label class="flex flex-col gap-1 lg:col-span-1">
                <span class="font-label text-label-sm text-light-on-surface">Nama Lengkap</span>
                <input id="new-user-name" name="name" type="text" placeholder="Contoh: Arif Rahman" data-required="Nama lengkap wajib diisi" class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1 lg:col-span-1">
                <span class="font-label text-label-sm text-light-on-surface">Email / Username</span>
                <input id="new-user-email" name="email" type="email" placeholder="arif@medinaaqsa.co.id" data-required="Alamat email wajib diisi" class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1 lg:col-span-1">
                <span class="font-label text-label-sm text-light-on-surface">Kata Sandi Awal</span>
                <input id="new-user-password" name="password" type="password" value="Medina2026!" data-required="Kata sandi awal wajib diisi" data-pattern="^[A-Z](?=.*[0-9]).+$" data-pattern-message="Diawali huruf kapital & mengandung angka" class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 px-3">
            </label>
            <label class="flex flex-col gap-1 lg:col-span-1">
                <span class="font-label text-label-sm text-light-on-surface">Peran Akun</span>
                <select id="new-user-role" name="role" data-required="Pilih peran akun terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="Mandor" selected>Mandor</option>
                    <option value="Admin">Admin</option>
                    <option value="Owner">Owner</option>
                </select>
            </label>
            <label class="flex flex-col gap-1 lg:col-span-1">
                <span class="font-label text-label-sm text-light-on-surface">Status Akun</span>
                <select id="new-user-status" name="status" data-required="Pilih status akun terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="Aktif" selected>Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </label>
            <div class="lg:col-span-1 pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md whitespace-nowrap">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
                    <span>Buat Akun</span>
                </button>
            </div>
        </form>
    </section>

    <!-- Baris Filter -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter Status Akun">
            <button type="button" data-status-filter="all" class="user-status-pill px-gutter-md py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md whitespace-nowrap">Semua Akun</button>
            <button type="button" data-status-filter="Aktif" class="user-status-pill px-gutter-md py-1.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant font-label text-label-md whitespace-nowrap">Aktif</button>
            <button type="button" data-status-filter="Nonaktif" class="user-status-pill px-gutter-md py-1.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant font-label text-label-md whitespace-nowrap">Nonaktif</button>
        </div>

        <select id="user-role-filter" aria-label="Filter Peran" class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-1.5 pl-3 pr-8">
            <option value="all">Semua Peran</option>
            <option value="Admin">Admin</option>
            <option value="Mandor">Mandor</option>
            <option value="Owner">Owner</option>
        </select>
    </section>

    <!-- Tabel Manajemen User -->
    <section data-medina-datatable class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface">Daftar Akun Pengguna</h2>
                <p data-dt-count class="font-body text-body-sm text-light-on-surface-variant">{{ count($users) }} data ditemukan</p>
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
                        <th scope="col" class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Nama Pengguna &amp; Email</th>
                        <th scope="col" class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Peran</th>
                        <th scope="col" class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status Akun</th>
                        <th scope="col" class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Kontrol Akses</th>
                    </tr>
                </thead>
                <tbody id="user-table-tbody" class="divide-y divide-light-outline-variant">
                    @foreach($users as $u)
                        @php
                            $roleLabel = ucfirst($u['role']);
                            $statusLabel = $u['status'] === 'aktif' ? 'Aktif' : 'Nonaktif';
                            $roleBadge = match ($u['role']) {
                                'owner' => 'bg-light-primary-container text-light-on-primary-container',
                                'mandor' => 'bg-warning-container text-on-warning-container',
                                default => 'bg-light-surface-container-low border border-light-outline-variant text-light-on-surface',
                            };
                        @endphp
                        <tr class="user-row hover:bg-light-surface-container-low/60"
                            data-id="{{ $u['id'] }}"
                            data-name="{{ $u['name'] }}"
                            data-email="{{ $u['email'] }}"
                            data-role="{{ $roleLabel }}"
                            data-status="{{ $statusLabel }}">
                            <td class="px-3 py-3.5">
                                <div class="flex items-center gap-gutter-sm">
                                    <div class="user-avatar w-9 h-9 rounded-full {{ $statusLabel === 'Aktif' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }} flex items-center justify-center font-label text-label-sm shrink-0">{{ $u['initials'] }}</div>
                                    <div class="flex flex-col">
                                        <span class="user-name font-title text-title-md text-light-on-surface">{{ $u['name'] }}</span>
                                        <span class="user-email font-body text-body-sm text-light-on-surface-variant">{{ $u['email'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="user-role-cell px-3 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $roleBadge }} font-label text-label-sm whitespace-nowrap">{{ $roleLabel }}</span>
                            </td>
                            <td class="px-3 py-3.5 user-status-cell">
                                @if($statusLabel === 'Aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm whitespace-nowrap">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm whitespace-nowrap">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                @if($u['id'] === 1)
                                    {{-- Proteksi Admin Utama: tidak dapat diedit, dinonaktifkan, maupun dihapus --}}
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm whitespace-nowrap">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
                                        Admin Utama
                                    </span>
                                @else
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" title="Edit" aria-label="Edit" class="btn-edit-user w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </button>
                                        @if($statusLabel === 'Aktif')
                                            <button type="button" title="Nonaktifkan Akun" aria-label="Nonaktifkan Akun" class="btn-toggle-user w-8 h-8 inline-flex items-center justify-center rounded border border-light-secondary text-light-secondary hover:bg-light-secondary-container">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_off</span>
                                            </button>
                                        @else
                                            <button type="button" title="Aktifkan Akun" aria-label="Aktifkan Akun" class="btn-toggle-user w-8 h-8 inline-flex items-center justify-center rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">how_to_reg</span>
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </td>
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

    <!-- Modal Edit User (Khusus Admin, tidak berlaku untuk id === 1) -->
    <div id="modal-edit-user" data-medina-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-xs p-4">
        <div class="w-full max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xl overflow-hidden">
            <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">manage_accounts</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Edit Akun Pengguna</h3>
                </div>
                <button type="button" onclick="window.closeMedinaModal('modal-edit-user')" class="text-light-outline hover:text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg">close</span>
                </button>
            </header>
            <form id="form-edit-user" novalidate class="p-gutter-md flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Nama Lengkap</span>
                    <input id="edit-user-name" type="text" data-required="Nama lengkap wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Alamat Email</span>
                    <input id="edit-user-email" type="email" data-required="Alamat email wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Peran Akun</span>
                        <select id="edit-user-role" data-required="Pilih peran akun" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Admin">Admin</option>
                            <option value="Mandor">Mandor</option>
                            <option value="Owner">Owner</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Status Akun</span>
                        <select id="edit-user-status" data-required="Pilih status akun" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </label>
                </div>
                <label class="flex flex-col gap-1">
                    <span class="font-label text-label-sm text-light-on-surface">Kata Sandi Baru (Opsional)</span>
                    <input id="edit-user-password" type="password" placeholder="Kosongkan jika tidak ingin mengubah kata sandi"
                           data-pattern="^[A-Z](?=.*[0-9]).+$"
                           data-pattern-message="Kata sandi harus diawali huruf kapital dan mengandung minimal 1 angka"
                           class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
                </label>
                <div class="flex justify-end gap-2 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="window.closeMedinaModal('modal-edit-user')" class="px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                        <span class="material-symbols-outlined text-title-md">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var tbody = document.getElementById('user-table-tbody');
        var roleFilter = document.getElementById('user-role-filter');
        var statusPills = document.querySelectorAll('.user-status-pill');
        var searchInput = document.getElementById('header-search-input');
        var currentStatusFilter = 'all';

        var badgeAktif = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm whitespace-nowrap">Aktif</span>';
        var badgeNonaktif = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm whitespace-nowrap">Nonaktif</span>';
        var btnNonaktifkan = 'btn-toggle-user w-8 h-8 inline-flex items-center justify-center rounded border border-light-secondary text-light-secondary hover:bg-light-secondary-container';
        var btnAktifkan = 'btn-toggle-user w-8 h-8 inline-flex items-center justify-center rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary';
        var iconNonaktifkan = '<span class="material-symbols-outlined text-title-md" aria-hidden="true">person_off</span>';
        var iconAktifkan = '<span class="material-symbols-outlined text-title-md" aria-hidden="true">how_to_reg</span>';

        function updateKpi() {
            var rows = document.querySelectorAll('.user-row');
            var active = 0;
            rows.forEach(function (r) { if (r.getAttribute('data-status') === 'Aktif') active++; });
            document.getElementById('kpi-total-users').textContent = rows.length;
            document.getElementById('kpi-active-users').textContent = active;
            document.getElementById('kpi-inactive-users').textContent = rows.length - active;
        }

        function applyFilters() {
            var role = roleFilter.value;
            var q = searchInput ? (searchInput.value || '').toLowerCase() : '';
            document.querySelectorAll('.user-row').forEach(function (r) {
                var matchStatus = currentStatusFilter === 'all' || r.getAttribute('data-status') === currentStatusFilter;
                var matchRole = role === 'all' || r.getAttribute('data-role') === role;
                var matchSearch = !q || r.textContent.toLowerCase().indexOf(q) !== -1;
                r.classList.toggle('hidden', !(matchStatus && matchRole && matchSearch));
            });
        }

        statusPills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                currentStatusFilter = pill.getAttribute('data-status-filter');
                statusPills.forEach(function (p) {
                    p.classList.remove('bg-light-primary', 'text-light-on-primary');
                    p.classList.add('bg-light-surface-container-lowest', 'border', 'border-light-outline-variant', 'text-light-on-surface-variant');
                });
                pill.classList.add('bg-light-primary', 'text-light-on-primary');
                pill.classList.remove('bg-light-surface-container-lowest', 'border', 'border-light-outline-variant', 'text-light-on-surface-variant');
                applyFilters();
            });
        });

        roleFilter.addEventListener('change', applyFilters);
        if (searchInput) searchInput.addEventListener('input', applyFilters);

        var editUserForm = document.getElementById('form-edit-user');
        var activeUserRow = null;
        var nextUserId = 100;

        tbody.addEventListener('click', function (e) {
            var editBtn = e.target.closest('.btn-edit-user');
            if (editBtn) {
                var rowToEdit = editBtn.closest('.user-row');
                if (!rowToEdit || rowToEdit.getAttribute('data-id') === '1') {
                    window.showToast('error', 'Akses Ditolak', 'Akun Admin Utama (ID #1) tidak dapat diedit.');
                    return;
                }
                activeUserRow = rowToEdit;
                document.getElementById('edit-user-name').value = activeUserRow.getAttribute('data-name') || '';
                document.getElementById('edit-user-email').value = activeUserRow.getAttribute('data-email') || '';
                document.getElementById('edit-user-role').value = activeUserRow.getAttribute('data-role') || 'Mandor';
                document.getElementById('edit-user-status').value = activeUserRow.getAttribute('data-status') || 'Aktif';
                document.getElementById('edit-user-password').value = '';
                window.openMedinaModal('modal-edit-user');
                return;
            }

            var btn = e.target.closest('.btn-toggle-user');
            if (!btn) return;
            var row = btn.closest('.user-row');
            if (row.getAttribute('data-id') === '1') return;
            var statusCell = row.querySelector('.user-status-cell');

            if (row.getAttribute('data-status') === 'Aktif') {
                // Jaga minimal 1 akun admin tetap aktif
                if (row.getAttribute('data-role') === 'Admin') {
                    var activeAdmins = document.querySelectorAll('.user-row[data-role="Admin"][data-status="Aktif"]').length;
                    if (activeAdmins <= 1) {
                        window.showToast('error', 'Tidak Dapat Dinonaktifkan', 'Minimal 1 akun Admin harus tetap berstatus aktif.');
                        return;
                    }
                }
                row.setAttribute('data-status', 'Nonaktif');
                statusCell.innerHTML = badgeNonaktif;
                btn.title = 'Aktifkan Akun';
                btn.setAttribute('aria-label', 'Aktifkan Akun');
                btn.innerHTML = iconAktifkan;
                btn.className = btnAktifkan;
            } else {
                row.setAttribute('data-status', 'Aktif');
                statusCell.innerHTML = badgeAktif;
                btn.title = 'Nonaktifkan Akun';
                btn.setAttribute('aria-label', 'Nonaktifkan Akun');
                btn.innerHTML = iconNonaktifkan;
                btn.className = btnNonaktifkan;
            }
            updateKpi();
            applyFilters();
        });

        editUserForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(editUserForm) || !activeUserRow) return;
            if (activeUserRow.getAttribute('data-id') === '1') return;

            var name = document.getElementById('edit-user-name').value.trim();
            var email = document.getElementById('edit-user-email').value.trim();
            var newRole = document.getElementById('edit-user-role').value;
            var newStatus = document.getElementById('edit-user-status').value;
            var oldRole = activeUserRow.getAttribute('data-role');
            var oldStatus = activeUserRow.getAttribute('data-status');

            // Proteksi minimal 1 akun Admin aktif
            if (oldRole === 'Admin' && oldStatus === 'Aktif' && (newRole !== 'Admin' || newStatus !== 'Aktif')) {
                var activeAdmins = document.querySelectorAll('.user-row[data-role="Admin"][data-status="Aktif"]').length;
                if (activeAdmins <= 1) {
                    window.showToast('error', 'Perubahan Ditolak', 'Minimal 1 akun Admin harus tetap berstatus aktif.');
                    return;
                }
            }

            var initials = name.split(/\s+/).slice(0, 2).map(function (w) { return w[0].toUpperCase(); }).join('') || 'U';
            var roleBadgeClass = newRole === 'Owner'
                ? 'bg-light-primary-container text-light-on-primary-container'
                : newRole === 'Mandor'
                    ? 'bg-warning-container text-on-warning-container'
                    : 'bg-light-surface-container-low border border-light-outline-variant text-light-on-surface';

            activeUserRow.setAttribute('data-name', name);
            activeUserRow.setAttribute('data-email', email);
            activeUserRow.setAttribute('data-role', newRole);
            activeUserRow.setAttribute('data-status', newStatus);

            var avatarEl = activeUserRow.querySelector('.user-avatar');
            if (avatarEl) {
                avatarEl.textContent = initials;
                avatarEl.className = 'user-avatar w-9 h-9 rounded-full ' + (newStatus === 'Aktif' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant') + ' flex items-center justify-center font-label text-label-sm shrink-0';
            }
            activeUserRow.querySelector('.user-name').textContent = name;
            activeUserRow.querySelector('.user-email').textContent = email;

            var roleCell = activeUserRow.querySelector('.user-role-cell');
            var rBadge = document.createElement('span');
            rBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full ' + roleBadgeClass + ' font-label text-label-sm whitespace-nowrap';
            rBadge.textContent = newRole;
            roleCell.innerHTML = '';
            roleCell.appendChild(rBadge);

            var statusCell = activeUserRow.querySelector('.user-status-cell');
            statusCell.innerHTML = newStatus === 'Aktif' ? badgeAktif : badgeNonaktif;
            var toggleBtn = activeUserRow.querySelector('.btn-toggle-user');
            if (toggleBtn) {
                toggleBtn.title = newStatus === 'Aktif' ? 'Nonaktifkan Akun' : 'Aktifkan Akun';
                toggleBtn.setAttribute('aria-label', toggleBtn.title);
                toggleBtn.innerHTML = newStatus === 'Aktif' ? iconNonaktifkan : iconAktifkan;
                toggleBtn.className = newStatus === 'Aktif' ? btnNonaktifkan : btnAktifkan;
            }

            updateKpi();
            applyFilters();
            window.closeMedinaModal('modal-edit-user');
            window.showToast('success', 'Perubahan Disimpan', 'Data akun ' + name + ' berhasil diperbarui.');
        });

        var createForm = document.getElementById('create-user-form');
        var createFeedback = document.getElementById('create-user-feedback');
        createForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!window.validateMedinaForm(createForm)) return;
            var name = document.getElementById('new-user-name').value.trim();
            var email = document.getElementById('new-user-email').value.trim();
            var role = document.getElementById('new-user-role').value;
            var status = document.getElementById('new-user-status').value;

            var initials = name.split(/\s+/).slice(0, 2).map(function (w) { return w[0].toUpperCase(); }).join('') || 'U';
            var roleBadgeClass = role === 'Owner'
                ? 'bg-light-primary-container text-light-on-primary-container'
                : role === 'Mandor'
                    ? 'bg-warning-container text-on-warning-container'
                    : 'bg-light-surface-container-low border border-light-outline-variant text-light-on-surface';
            var isAktif = status === 'Aktif';

            var tr = document.createElement('tr');
            tr.className = 'user-row hover:bg-light-surface-container-low/60';
            tr.setAttribute('data-id', String(nextUserId++));
            tr.setAttribute('data-name', name);
            tr.setAttribute('data-email', email);
            tr.setAttribute('data-role', role);
            tr.setAttribute('data-status', status);
            tr.innerHTML =
                '<td class="px-3 py-3.5"><div class="flex items-center gap-gutter-sm"><div class="user-avatar w-9 h-9 rounded-full ' + (isAktif ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant') + ' flex items-center justify-center font-label text-label-sm shrink-0"></div><div class="flex flex-col"><span class="user-name font-title text-title-md text-light-on-surface"></span><span class="user-email font-body text-body-sm text-light-on-surface-variant"></span></div></div></td>' +
                '<td class="user-role-cell px-3 py-3.5"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full ' + roleBadgeClass + ' font-label text-label-sm whitespace-nowrap"></span></td>' +
                '<td class="px-3 py-3.5 user-status-cell">' + (isAktif ? badgeAktif : badgeNonaktif) + '</td>' +
                '<td class="px-3 py-3.5 text-right whitespace-nowrap"><div class="inline-flex items-center gap-1.5"><button type="button" title="Edit" aria-label="Edit" class="btn-edit-user w-8 h-8 inline-flex items-center justify-center rounded border border-light-primary text-light-primary hover:bg-light-primary-container"><span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span></button><button type="button" title="' + (isAktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun') + '" aria-label="' + (isAktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun') + '" class="' + (isAktif ? btnNonaktifkan : btnAktifkan) + '">' + (isAktif ? iconNonaktifkan : iconAktifkan) + '</button></div></td>';

            tr.querySelector('.user-avatar').textContent = initials;
            tr.querySelector('.user-name').textContent = name;
            tr.querySelector('.user-email').textContent = email;
            tr.querySelector('.user-role-cell span').textContent = role;

            tbody.insertBefore(tr, tbody.firstChild);
            createForm.reset();
            document.getElementById('new-user-password').value = 'Medina2026!';
            createFeedback.classList.remove('hidden');
            createFeedback.classList.add('inline-flex');
            updateKpi();
            applyFilters();
            window.showToast('success', 'Akun Dibuat', 'Akun ' + name + ' berhasil dibuat.');
        });
    })();
</script>
@endpush
