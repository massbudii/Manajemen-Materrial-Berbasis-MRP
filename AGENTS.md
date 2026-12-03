<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>



# Panduan Teknis & Aturan AI Agent (`AGENTS.md`)
## Proyek: Sistem Monitoring Material & Rekomendasi Order (MRP) — PT. Medina Aqsa Arthatama

Dokumen ini menjadi pedoman teknis wajib bagi AI Agent dalam menulis, mengubah, dan merapikan kode pada proyek **Laravel 13**.

---

## 1. Lingkungan & Stack Teknologi
- **Framework:** Laravel 13 (PHP 8.3+, Blade Templating, Session Authentication)
- **Database:** MySQL / MariaDB
- **Frontend & CSS:** Tailwind CSS (berbasis template Envato yang disesuaikan ke tema terang)
- **Export Laporan:** `barryvdh/laravel-dompdf` (untuk cetak laporan periodik ber-kop surat PT. Medina Aqsa Arthatama)

---

## 2. Identitas Visual & Desain UI
- **Tema Utama:** Wajib menggunakan **Light Mode** bersih (`bg-slate-50` untuk latar belakang halaman, `bg-white` untuk kartu/tabel/sidebar). Nonaktifkan *dark mode* bawaan template Envato.
- **Palet Warna Brand:**
  - **Biru Royal (`#0B4DA2`):** Tombol aksi utama, indikator navigasi aktif, tautan utama, dan *border* fokus input.
  - **Merah Marun (`#9B1B20`):** Khusus badge status **`Wajib Order`**, stok di bawah batas minimum, dan tombol hapus/tolak.
  - **Hijau (`emerald-600` / `emerald-100`):** Badge status **`Stok Aman`** dan laporan **`Disetujui`**.
- **Istilah UI Operasional & Netral:**
  - Gunakan bahasa stok yang lugas pada antarmuka pengguna (`Stok Kawasan`, `Proyeksi Stok Akhir`, `Batas Stok Minimum`, `Wajib Order`, `Stok Aman`).
  - **Dilarang keras** menampilkan istilah *"prediksi"*, *"forecasting"*, *"Peringatan Boros"*, atau *"Mendekati Batas"*.

---

## 3. Strict Scope & Schema Lock (Pagar Anti Over-Engineering)
1. **Patuhi Skema Database di `PRD.md`:** Dilarang menambah tabel baru, kolom baru, atau relasi tambahan di luar 12 tabel yang sudah ditetapkan di Bagian 3 `PRD.md`.
2. **Dilarang Menambah Fitur Ekstra:** Jangan berinisiatif membuat fitur *Purchase Order* (PO), perhitungan keuangan/laba rugi, kurva-S jadwal proyek, komentar, atau log aktivitas rumit.
3. **Eksekusi Bertahap:**
   - **Fase Awal (Fungsionalitas & UI):** Bangun tampilan dari desain Stitch ke template Envato, susun migration, seeder data simulasi lengkap, transaksi massal mandor, dan layanan perhitungan rekomendasi stok (`MrpCalculatorService`).
   - **Fase Akhir (Security & RBAC):** Kunci seluruh rute menggunakan middleware `auth` dan `check_role` sesuai pemetaan 4 grup di `BLUEPRINT_ROLES.md`.

---

## 4. Standar Kode Laravel 13
- **Standar Query & Pagination Tabel:** Untuk seluruh halaman daftar data/tabel (Master Data, Riwayat Transaksi, Monitoring RAB), wajib gunakan pola Eloquent `Model::query()` yang digabungkan dengan filter kondisional (`->when(...)`), urutan terbaru (`->latest()`), serta `->paginate(10)->withQueryString()` agar parameter filter dan pencarian tidak hilang saat berpindah halaman. Hindari `Model::all()` pada tabel transaksi.
- **Cegah N+1 Query:** Wajib gunakan *eager loading* (`->with([...])`) saat memuat relasi bertingkat (`kawasan`, `blok`, `unit`, `tipeUnit`, `material`, `supplier`, `user`).
- **Transaksi Atomik:** Setiap penyimpanan data yang melibatkan banyak baris sekaligus (seperti input massal `Material Terpakai` per unit rumah) wajib dibungkus dalam `DB::transaction(function () { ... })` disertai validasi ketersediaan stok kawasan sebelum disimpan.
- **Pemisahan Logika Bisnis:** Simpan logika perhitungan `Proyeksi Stok Akhir`, status `Wajib Order`, jumlah rekomendasi order, dan batas tanggal pesan di dalam kelas terpisah `app/Services/MrpCalculatorService.php` agar Controller tetap ramping dan mudah diuji.
- **Validasi Input:** Gunakan `$request->validate([...])` atau Form Request dengan pesan validasi berbahasa Indonesia yang jelas.

---

## 5. Aturan Keamanan & RBAC (`BLUEPRINT_ROLES.md`)
- **Zero Write Access untuk `owner`:** Role `owner` hanya boleh mengakses metode `GET` untuk memantau data dan mencetak laporan `disetujui` (kecuali `profile.update` dan `notification.read`). Semua endpoint mutasi wajib dilindungi `check_role` di `routes/web.php` dan `abort_if(...)` di Controller.
- **Proteksi Admin Utama (`users.id == 1`):** Akun dengan `id == 1` tidak boleh diedit, dinonaktifkan, atau dihapus oleh admin lain; hanya `id == 1` yang boleh menghapus user; pastikan minimal 1 akun `admin` tetap berstatus `aktif`.
- **Standar Keamanan Data:** Pertahankan enkripsi pada kolom sensitif (`User.email`, `Supplier.no_hp`, `Supplier.alamat_supplier`), rate limiter login (maks. 3 kali percobaan gagal per 30 detik), login guard kelengkapan foto profil, serta validasi password (`/^[A-Z](?=.*[0-9]).+$/`).
