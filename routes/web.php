<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// =========================================================================
// TAHAP 1: ROUTE UI DUMMY (Tanpa Logic Database / MRP)
// =========================================================================

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/login', fn () => view('auth.login'))->name('login');

Route::post('/login', function (Request $request) {
    $requestedRole = $request->input('role');
    $email = strtolower((string) $request->input('email', ''));
    $role = in_array($requestedRole, ['admin', 'mandor', 'owner'], true)
        ? $requestedRole
        : match (true) {
            str_contains($email, 'mandor') => 'mandor',
            str_contains($email, 'owner') => 'owner',
            default => session('ui_role', 'admin'),
        };
    session(['ui_role' => $role]);

    $welcome = match ($role) {
        'mandor' => 'Selamat datang, Hendra Wijaya (Mandor Lapangan). Anda berhasil masuk ke sistem.',
        'owner' => 'Selamat datang, Ahmad Rasyid (Owner). Anda berhasil masuk dalam mode pantau.',
        default => 'Selamat datang, Budi Santoso (Admin Proyek). Anda berhasil masuk ke sistem.',
    };

    return redirect()->route('dashboard')->with('success', $welcome);
})->name('login.submit');

Route::get('/switch-role/{role}', function (Request $request, string $role) {
    abort_unless(in_array($role, ['admin', 'mandor', 'owner'], true), 404);
    session(['ui_role' => $role]);

    if ($request->query('redirect') === 'dashboard') {
        $label = match ($role) {
            'mandor' => 'Hendra Wijaya (Mandor Lapangan)',
            'owner' => 'Ahmad Rasyid (Owner)',
            default => 'Budi Santoso (Admin Proyek)',
        };

        return redirect()->route('dashboard')->with('success', 'Berhasil masuk sebagai ' . $label . '.');
    }

    $previous = url()->previous();
    if ($role === 'mandor' && preg_match('#/(user|kawasan|blok|type|unit|supplier|material|rab|rekomendasi-order)#', $previous)) {
        return redirect()->route('dashboard');
    }
    if ($role === 'owner' && str_contains($previous, '/user/')) {
        return redirect()->route('dashboard');
    }

    return redirect($previous ?: route('dashboard'));
})->name('ui.switch_role');

// Dashboard Eksekutif
Route::get('/dashboard', function () {
    return view('dashboard.index', [
        'activeRole' => session('ui_role', 'admin'),
        'lowStockMaterials' => [
            ['nama' => 'Semen Portland 50kg', 'kawasan' => 'Medina Residence 1', 'stok_kawasan' => 85, 'safety_stock' => 100, 'satuan' => 'Zak'],
            ['nama' => 'Besi Beton 10mm', 'kawasan' => 'Medina Residence 1', 'stok_kawasan' => 42, 'safety_stock' => 60, 'satuan' => 'Batang'],
            ['nama' => 'Bata Ringan Hebel', 'kawasan' => 'Medina Residence 2', 'stok_kawasan' => 18, 'safety_stock' => 25, 'satuan' => 'm³'],
        ],
        'unitRabSummary' => [
            ['unit' => 'Blok A / A-01', 'tipe' => 'Tipe 36/72', 'standar' => 120, 'terpakai' => 88, 'sisa' => 32],
            ['unit' => 'Blok A / A-02', 'tipe' => 'Tipe 36/72', 'standar' => 120, 'terpakai' => 65, 'sisa' => 55],
            ['unit' => 'Blok B / B-01', 'tipe' => 'Tipe 45/90', 'standar' => 155, 'terpakai' => 95, 'sisa' => 60],
        ],
    ]);
})->name('dashboard');

// Profil Pengguna
Route::get('/profile', fn () => view('profile.index', [
    'activeRole' => session('ui_role', 'admin'),
]))->name('profile.index');

// Master Data (Admin CRUD | Owner Read-Only | Mandor 403)
Route::get('/user/data-user', function () {
    abort_if(session('ui_role', 'admin') !== 'admin', 403);

    return view('master.users.index', [
        'activeRole' => session('ui_role', 'admin'),
        'users' => [
            ['id' => 1, 'name' => 'Budi Santoso', 'initials' => 'BS', 'email' => 'budi.santoso@medinaaqsa.co.id', 'role' => 'admin', 'status' => 'aktif'],
            ['id' => 2, 'name' => 'Ahmad Rasyid', 'initials' => 'AR', 'email' => 'ahmad.rasyid@medinaaqsa.co.id', 'role' => 'owner', 'status' => 'aktif'],
            ['id' => 3, 'name' => 'Hendra Wijaya', 'initials' => 'HW', 'email' => 'hendra.wijaya@medinaaqsa.co.id', 'role' => 'mandor', 'status' => 'aktif'],
            ['id' => 4, 'name' => 'Dedi Kurniawan', 'initials' => 'DK', 'email' => 'dedi.kurniawan@medinaaqsa.co.id', 'role' => 'mandor', 'status' => 'aktif'],
            ['id' => 5, 'name' => 'Slamet Prayogo', 'initials' => 'SP', 'email' => 'slamet.prayogo@medinaaqsa.co.id', 'role' => 'mandor', 'status' => 'Nonaktif'],
            ['id' => 6, 'name' => 'Rina Novita', 'initials' => 'RN', 'email' => 'rina.novita@medinaaqsa.co.id', 'role' => 'admin', 'status' => 'Nonaktif'],
        ],
    ]);
})->name('user.index');

Route::get('/kawasan/kawasan', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('master.kawasan.index', [
        'activeRole' => session('ui_role', 'admin'),
        'kawasans' => [
            ['kode_kawasan' => 'KWS-01', 'nama_kawasan' => 'Medina Residence 1', 'lokasi' => 'Cileunyi, Kab. Bandung', 'total_blok' => 2, 'total_unit' => 8, 'status' => 'aktif'],
            ['kode_kawasan' => 'KWS-02', 'nama_kawasan' => 'Medina Residence 2', 'lokasi' => 'Jatinangor, Sumedang', 'total_blok' => 2, 'total_unit' => 6, 'status' => 'aktif'],
            ['kode_kawasan' => 'KWS-03', 'nama_kawasan' => 'Medina Green Valley', 'lokasi' => 'Rancaekek, Kab. Bandung', 'total_blok' => 3, 'total_unit' => 14, 'status' => 'selesai'],
        ],
    ]);
})->name('kawasan.index');

Route::get('/blok', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('master.blok.index', [
        'activeRole' => session('ui_role', 'admin'),
        'bloks' => [
            ['kawasan' => 'Medina Residence 1 — Cileunyi', 'kode_kawasan' => 'KWS-01', 'nama_blok' => 'Blok A', 'jumlah_unit' => 4],
            ['kawasan' => 'Medina Residence 1 — Cileunyi', 'kode_kawasan' => 'KWS-01', 'nama_blok' => 'Blok B', 'jumlah_unit' => 4],
            ['kawasan' => 'Medina Residence 2 — Jatinangor', 'kode_kawasan' => 'KWS-02', 'nama_blok' => 'Blok C', 'jumlah_unit' => 3],
            ['kawasan' => 'Medina Residence 2 — Jatinangor', 'kode_kawasan' => 'KWS-02', 'nama_blok' => 'Blok D', 'jumlah_unit' => 3],
        ],
    ]);
})->name('blok.index');

Route::get('/type/data-type', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('master.tipe-unit.index', [
        'activeRole' => session('ui_role', 'admin'),
        'tipeUnits' => [
            ['nama_tipe' => 'Tipe 36/72', 'luas_bangunan' => '36 m²', 'deskripsi' => '2 Kamar Tidur, 1 Kamar Mandi, Struktur Beton Bertulang & Bata Ringan', 'jumlah_rab' => 6],
            ['nama_tipe' => 'Tipe 45/90', 'luas_bangunan' => '45 m²', 'deskripsi' => '2 Kamar Tidur, 1 Kamar Mandi, Carport Keramik & Atap Baja Ringan', 'jumlah_rab' => 6],
            ['nama_tipe' => 'Tipe 54/105', 'luas_bangunan' => '54 m²', 'deskripsi' => '3 Kamar Tidur, 2 Kamar Mandi, Dinding Hebel & Keramik 40x40', 'jumlah_rab' => 6],
        ],
    ]);
})->name('type.index');

Route::get('/unit', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('master.unit.index', [
        'activeRole' => session('ui_role', 'admin'),
        'units' => [
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'nomor_unit' => 'A-01', 'tipe_unit' => 'Tipe 36/72', 'tanggal_mulai' => '05 Okt 2026', 'durasi_minggu' => 12, 'tanggal_selesai' => '28 Des 2026', 'status_pembangunan' => 'berjalan'],
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'nomor_unit' => 'A-02', 'tipe_unit' => 'Tipe 36/72', 'tanggal_mulai' => '12 Okt 2026', 'durasi_minggu' => 12, 'tanggal_selesai' => '04 Jan 2027', 'status_pembangunan' => 'berjalan'],
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok B', 'nomor_unit' => 'B-01', 'tipe_unit' => 'Tipe 45/90', 'tanggal_mulai' => '19 Okt 2026', 'durasi_minggu' => 12, 'tanggal_selesai' => '11 Jan 2027', 'status_pembangunan' => 'berjalan'],
            ['kawasan' => 'Medina Residence 2', 'blok' => 'Blok C', 'nomor_unit' => 'C-01', 'tipe_unit' => 'Tipe 54/105', 'tanggal_mulai' => '14 Des 2026', 'durasi_minggu' => 12, 'tanggal_selesai' => '08 Mar 2027', 'status_pembangunan' => 'belum_mulai'],
            ['kawasan' => 'Medina Green Valley', 'blok' => 'Blok A', 'nomor_unit' => 'GV-01', 'tipe_unit' => 'Tipe 36/72', 'tanggal_mulai' => '01 Jul 2026', 'durasi_minggu' => 12, 'tanggal_selesai' => '23 Sep 2026', 'status_pembangunan' => 'selesai'],
        ],
    ]);
})->name('unit.index');

Route::get('/supplier/data-supplier', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('master.supplier.index', [
        'activeRole' => session('ui_role', 'admin'),
        'suppliers' => [
            ['nama_supplier' => 'PT. Semen Nusantara', 'no_hp' => '0812-2104-8890', 'alamat_supplier' => 'Jl. Soekarno Hatta No. 412, Bandung', 'status' => 'aktif'],
            ['nama_supplier' => 'CV. Baja Mandiri', 'no_hp' => '0813-9450-1122', 'alamat_supplier' => 'Kawasan Industri Gedebage Kav. 14, Bandung', 'status' => 'aktif'],
            ['nama_supplier' => 'TB. Sinar Jaya Abadi', 'no_hp' => '0856-2231-7704', 'alamat_supplier' => 'Jl. Raya Cileunyi KM 16, Kab. Bandung', 'status' => 'aktif'],
            ['nama_supplier' => 'UD. Pasir Galunggung', 'no_hp' => '0821-1780-3345', 'alamat_supplier' => 'Jl. Bypass Rancaekek No. 27, Kab. Bandung', 'status' => 'nonaktif'],
        ],
    ]);
})->name('supplier.index');

Route::get('/material/data-material', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('master.material.index', [
        'activeRole' => session('ui_role', 'admin'),
        'materials' => [
            ['kode_material' => 'MAT-001', 'nama_material' => 'Semen Portland 50kg', 'satuan' => 'Zak', 'safety_stock' => 100, 'lead_time_hari' => 2, 'harga_satuan' => 68000, 'status' => 'aktif'],
            ['kode_material' => 'MAT-002', 'nama_material' => 'Besi Beton 10mm', 'satuan' => 'Batang', 'safety_stock' => 60, 'lead_time_hari' => 3, 'harga_satuan' => 76000, 'status' => 'aktif'],
            ['kode_material' => 'MAT-003', 'nama_material' => 'Bata Ringan Hebel', 'satuan' => 'm³', 'safety_stock' => 25, 'lead_time_hari' => 3, 'harga_satuan' => 640000, 'status' => 'aktif'],
            ['kode_material' => 'MAT-004', 'nama_material' => 'Pasir Cor', 'satuan' => 'm³', 'safety_stock' => 20, 'lead_time_hari' => 1, 'harga_satuan' => 310000, 'status' => 'aktif'],
            ['kode_material' => 'MAT-005', 'nama_material' => 'Keramik Lantai 40x40', 'satuan' => 'Dus', 'safety_stock' => 40, 'lead_time_hari' => 4, 'harga_satuan' => 62000, 'status' => 'aktif'],
            ['kode_material' => 'MAT-006', 'nama_material' => 'Cat Tembok Eksterior 25kg', 'satuan' => 'Pail', 'safety_stock' => 10, 'lead_time_hari' => 2, 'harga_satuan' => 485000, 'status' => 'aktif'],
        ],
    ]);
})->name('material.index');

Route::get('/rab', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('master.rab.index', [
        'activeRole' => session('ui_role', 'admin'),
        'rabItems' => [
            ['tipe_unit' => 'Tipe 36/72', 'kode_material' => 'MAT-001', 'nama_material' => 'Semen Portland 50kg', 'jumlah_standar' => 120, 'satuan' => 'Zak'],
            ['tipe_unit' => 'Tipe 36/72', 'kode_material' => 'MAT-002', 'nama_material' => 'Besi Beton 10mm', 'jumlah_standar' => 90, 'satuan' => 'Batang'],
            ['tipe_unit' => 'Tipe 36/72', 'kode_material' => 'MAT-003', 'nama_material' => 'Bata Ringan Hebel', 'jumlah_standar' => 18, 'satuan' => 'm³'],
            ['tipe_unit' => 'Tipe 45/90', 'kode_material' => 'MAT-001', 'nama_material' => 'Semen Portland 50kg', 'jumlah_standar' => 155, 'satuan' => 'Zak'],
            ['tipe_unit' => 'Tipe 45/90', 'kode_material' => 'MAT-002', 'nama_material' => 'Besi Beton 10mm', 'jumlah_standar' => 115, 'satuan' => 'Batang'],
            ['tipe_unit' => 'Tipe 45/90', 'kode_material' => 'MAT-005', 'nama_material' => 'Keramik Lantai 40x40', 'jumlah_standar' => 52, 'satuan' => 'Dus'],
        ],
    ]);
})->name('rab.index');

// Transaksi Lapangan (Mandor CRUD | Admin & Owner Read-Only)
Route::get('/material-masuk', function () {
    return view('transaksi.material-masuk.index', [
        'activeRole' => session('ui_role', 'admin'),
        'materialMasuks' => [
            ['tanggal_masuk' => '02 Des 2026', 'kawasan' => 'Medina Residence 1', 'material' => 'Semen Portland 50kg', 'supplier' => 'PT. Semen Nusantara', 'jumlah_masuk' => 120, 'satuan' => 'Zak', 'keterangan' => 'Pengiriman Tahap 4 - SJ/2026/401', 'dibuat_oleh' => 'Hendra Wijaya'],
            ['tanggal_masuk' => '01 Des 2026', 'kawasan' => 'Medina Residence 1', 'material' => 'Besi Beton 10mm', 'supplier' => 'CV. Baja Mandiri', 'jumlah_masuk' => 80, 'satuan' => 'Batang', 'keterangan' => 'Pengiriman Tahap 3 - SJ/2026/389', 'dibuat_oleh' => 'Hendra Wijaya'],
            ['tanggal_masuk' => '30 Nov 2026', 'kawasan' => 'Medina Residence 2', 'material' => 'Pasir Cor', 'supplier' => 'TB. Sinar Jaya Abadi', 'jumlah_masuk' => 24, 'satuan' => 'm³', 'keterangan' => '3 Dump Truck (8 m³)', 'dibuat_oleh' => 'Dedi Kurniawan'],
            ['tanggal_masuk' => '28 Nov 2026', 'kawasan' => 'Medina Residence 1', 'material' => 'Keramik Lantai 40x40', 'supplier' => 'TB. Sinar Jaya Abadi', 'jumlah_masuk' => 95, 'satuan' => 'Dus', 'keterangan' => 'Stok finishing Blok A', 'dibuat_oleh' => 'Hendra Wijaya'],
        ],
    ]);
})->name('material_masuk.index');

Route::get('/material-keluar', function () {
    return view('transaksi.material-terpakai.index', [
        'activeRole' => session('ui_role', 'admin'),
        'materialTerpakais' => [
            ['tanggal_pakai' => '02 Des 2026', 'kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'unit' => 'Unit A-01', 'material' => 'Semen Portland 50kg', 'jumlah_pakai' => 25, 'satuan' => 'Zak', 'keterangan' => 'Plesteran dinding ruang utama', 'dibuat_oleh' => 'Hendra Wijaya'],
            ['tanggal_pakai' => '02 Des 2026', 'kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'unit' => 'Unit A-01', 'material' => 'Pasir Cor', 'jumlah_pakai' => 4, 'satuan' => 'm³', 'keterangan' => 'Adukan plesteran', 'dibuat_oleh' => 'Hendra Wijaya'],
            ['tanggal_pakai' => '01 Des 2026', 'kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'unit' => 'Unit A-02', 'material' => 'Besi Beton 10mm', 'jumlah_pakai' => 18, 'satuan' => 'Batang', 'keterangan' => 'Ring balok keliling', 'dibuat_oleh' => 'Hendra Wijaya'],
            ['tanggal_pakai' => '30 Nov 2026', 'kawasan' => 'Medina Residence 1', 'blok' => 'Blok B', 'unit' => 'Unit B-01', 'material' => 'Bata Ringan Hebel', 'jumlah_pakai' => 5, 'satuan' => 'm³', 'keterangan' => 'Pemasangan dinding lantai 1', 'dibuat_oleh' => 'Hendra Wijaya'],
        ],
    ]);
})->name('material_terpakai.index');

// Monitoring RAB per Unit (Faktual)
Route::get('/monitoring-rab', function () {
    return view('monitoring.rab.index', [
        'activeRole' => session('ui_role', 'admin'),
        'monitoringRab' => [
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'unit' => 'Unit A-01', 'tipe_unit' => 'Tipe 36/72', 'material' => 'Semen Portland 50kg', 'satuan' => 'Zak', 'standar_rab' => 120, 'total_terpakai' => 88, 'sisa_kuota' => 32],
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'unit' => 'Unit A-01', 'tipe_unit' => 'Tipe 36/72', 'material' => 'Besi Beton 10mm', 'satuan' => 'Batang', 'standar_rab' => 90, 'total_terpakai' => 74, 'sisa_kuota' => 16],
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok A', 'unit' => 'Unit A-02', 'tipe_unit' => 'Tipe 36/72', 'material' => 'Semen Portland 50kg', 'satuan' => 'Zak', 'standar_rab' => 120, 'total_terpakai' => 65, 'sisa_kuota' => 55],
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok B', 'unit' => 'Unit B-01', 'tipe_unit' => 'Tipe 45/90', 'material' => 'Semen Portland 50kg', 'satuan' => 'Zak', 'standar_rab' => 155, 'total_terpakai' => 95, 'sisa_kuota' => 60],
            ['kawasan' => 'Medina Residence 1', 'blok' => 'Blok B', 'unit' => 'Unit B-01', 'tipe_unit' => 'Tipe 45/90', 'material' => 'Bata Ringan Hebel', 'satuan' => 'm³', 'standar_rab' => 24, 'total_terpakai' => 16, 'sisa_kuota' => 8],
        ],
    ]);
})->name('monitoring_rab.index');

// Rekomendasi Order Material (MRP — Admin & Owner Read-Only)
Route::get('/rekomendasi-order', function () {
    abort_if(session('ui_role', 'admin') === 'mandor', 403);

    return view('mrp.rekomendasi-order.index', [
        'activeRole' => session('ui_role', 'admin'),
        'rekomendasiOrders' => [
            ['material' => 'Semen Portland 50kg', 'satuan' => 'Zak', 'lead_time' => 2, 'kebutuhan_minggu_ini' => 55, 'stok_kawasan' => 85, 'proyeksi_stok_akhir' => 30, 'safety_stock' => 100, 'status' => 'Wajib Order', 'rekomendasi_order' => 'Pesan 70 Zak', 'batas_waktu_pesan' => '05 Des 2026'],
            ['material' => 'Besi Beton 10mm', 'satuan' => 'Batang', 'lead_time' => 3, 'kebutuhan_minggu_ini' => 36, 'stok_kawasan' => 42, 'proyeksi_stok_akhir' => 6, 'safety_stock' => 60, 'status' => 'Wajib Order', 'rekomendasi_order' => 'Pesan 54 Batang', 'batas_waktu_pesan' => '04 Des 2026'],
            ['material' => 'Bata Ringan Hebel', 'satuan' => 'm³', 'lead_time' => 3, 'kebutuhan_minggu_ini' => 12, 'stok_kawasan' => 28, 'proyeksi_stok_akhir' => 16, 'safety_stock' => 25, 'status' => 'Wajib Order', 'rekomendasi_order' => 'Pesan 9 m³', 'batas_waktu_pesan' => '04 Des 2026'],
            ['material' => 'Pasir Cor', 'satuan' => 'm³', 'lead_time' => 1, 'kebutuhan_minggu_ini' => 8, 'stok_kawasan' => 34, 'proyeksi_stok_akhir' => 26, 'safety_stock' => 20, 'status' => 'Stok Aman', 'rekomendasi_order' => '0', 'batas_waktu_pesan' => '—'],
            ['material' => 'Keramik Lantai 40x40', 'satuan' => 'Dus', 'lead_time' => 4, 'kebutuhan_minggu_ini' => 20, 'stok_kawasan' => 95, 'proyeksi_stok_akhir' => 75, 'safety_stock' => 40, 'status' => 'Stok Aman', 'rekomendasi_order' => '0', 'batas_waktu_pesan' => '—'],
            ['material' => 'Cat Tembok Eksterior 25kg', 'satuan' => 'Pail', 'lead_time' => 2, 'kebutuhan_minggu_ini' => 4, 'stok_kawasan' => 22, 'proyeksi_stok_akhir' => 18, 'safety_stock' => 10, 'status' => 'Stok Aman', 'rekomendasi_order' => '0', 'batas_waktu_pesan' => '—'],
        ],
    ]);
})->name('rekomendasi_order.index');

// Laporan & Print Ber-Kop Surat
Route::get('/laporan', function () {
    $role = session('ui_role', 'admin');
    $allLaporans = [
        ['id' => 1, 'kawasan' => 'Medina Residence 1 — Cileunyi', 'periode' => '01 Nov 2026 – 15 Nov 2026', 'dibuat_oleh' => 'Hendra Wijaya', 'catatan_mandor' => 'Rekap penerimaan & pemakaian tahap struktur Blok A dan Blok B.', 'status' => 'disetujui'],
        ['id' => 2, 'kawasan' => 'Medina Residence 1 — Cileunyi', 'periode' => '16 Nov 2026 – 30 Nov 2026', 'dibuat_oleh' => 'Hendra Wijaya', 'catatan_mandor' => 'Laporan akhir bulan November termasuk stok semen menipis.', 'status' => 'diajukan'],
        ['id' => 3, 'kawasan' => 'Medina Residence 2 — Jatinangor', 'periode' => '01 Nov 2026 – 15 Nov 2026', 'dibuat_oleh' => 'Dedi Kurniawan', 'catatan_mandor' => 'Penerimaan pasir cor dan bata ringan tahap awal Blok C.', 'status' => 'diajukan'],
        ['id' => 4, 'kawasan' => 'Medina Residence 1 — Cileunyi', 'periode' => '16 Okt 2026 – 31 Okt 2026', 'dibuat_oleh' => 'Hendra Wijaya', 'catatan_mandor' => 'Revisi surat jalan material besi beton belum dilampirkan.', 'status' => 'ditolak'],
    ];

    $laporans = $role === 'mandor'
        ? array_values(array_filter($allLaporans, fn ($l) => $l['dibuat_oleh'] === 'Hendra Wijaya'))
        : $allLaporans;

    return view('laporan.index', [
        'activeRole' => $role,
        'laporans' => $laporans,
    ]);
})->name('laporan.index');

Route::get('/laporan/data', function () {
    return view('laporan.data', [
        'activeRole' => session('ui_role', 'admin'),
        'rekapLaporan' => [
            ['kode' => 'MAT-001', 'material' => 'Semen Portland 50kg', 'satuan' => 'Zak', 'masuk' => 340, 'terpakai' => 255, 'stok' => 85, 'safety_stock' => 100],
            ['kode' => 'MAT-002', 'material' => 'Besi Beton 10mm', 'satuan' => 'Batang', 'masuk' => 190, 'terpakai' => 148, 'stok' => 42, 'safety_stock' => 60],
            ['kode' => 'MAT-003', 'material' => 'Bata Ringan Hebel', 'satuan' => 'm³', 'masuk' => 62, 'terpakai' => 34, 'stok' => 28, 'safety_stock' => 25],
            ['kode' => 'MAT-004', 'material' => 'Pasir Cor', 'satuan' => 'm³', 'masuk' => 60, 'terpakai' => 26, 'stok' => 34, 'safety_stock' => 20],
            ['kode' => 'MAT-005', 'material' => 'Keramik Lantai 40x40', 'satuan' => 'Dus', 'masuk' => 120, 'terpakai' => 25, 'stok' => 95, 'safety_stock' => 40],
        ],
    ]);
})->name('laporan.data');

Route::get('/laporan/print/{id}', function (int $id) {
    return view('laporan.print', [
        'laporan' => [
            'id' => $id,
            'kawasan' => 'Medina Residence 1 — Cileunyi',
            'periode' => '01 Nov 2026 s/d 15 Nov 2026',
            'dibuat_oleh' => 'Hendra Wijaya',
            'catatan_mandor' => 'Rekap penerimaan & pemakaian tahap struktur Blok A dan Blok B.',
        ],
        'rekapLaporan' => [
            ['kode' => 'MAT-001', 'material' => 'Semen Portland 50kg', 'satuan' => 'Zak', 'masuk' => 340, 'terpakai' => 255, 'stok' => 85, 'safety_stock' => 100],
            ['kode' => 'MAT-002', 'material' => 'Besi Beton 10mm', 'satuan' => 'Batang', 'masuk' => 190, 'terpakai' => 148, 'stok' => 42, 'safety_stock' => 60],
            ['kode' => 'MAT-003', 'material' => 'Bata Ringan Hebel', 'satuan' => 'm³', 'masuk' => 62, 'terpakai' => 34, 'stok' => 28, 'safety_stock' => 25],
            ['kode' => 'MAT-004', 'material' => 'Pasir Cor', 'satuan' => 'm³', 'masuk' => 60, 'terpakai' => 26, 'stok' => 34, 'safety_stock' => 20],
            ['kode' => 'MAT-005', 'material' => 'Keramik Lantai 40x40', 'satuan' => 'Dus', 'masuk' => 120, 'terpakai' => 25, 'stok' => 95, 'safety_stock' => 40],
        ],
    ]);
})->name('laporan.print');
