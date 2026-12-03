<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// =========================================================================
// TAHAP 1: ROUTE UI DUMMY (Tanpa Logic Database / MRP)
// =========================================================================

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/login', fn () => view('auth.login'))->name('login');

Route::get('/switch-role/{role}', function (Request $request, string $role) {
    abort_unless(in_array($role, ['admin', 'mandor', 'owner'], true), 404);
    session(['ui_role' => $role]);

    if ($request->query('redirect') === 'dashboard') {
        return redirect()->route('dashboard');
    }

    $previous = url()->previous();
    if ($role === 'mandor' && preg_match('#/(user|kawasan|blok|type|unit|supplier|material|rab)#', $previous)) {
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
