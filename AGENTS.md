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



# AGENTS.md — Instruksi & Aturan Eksekusi Pengembangan Sistem

**Proyek:** Sistem Monitoring Material dengan Metode *Material Requirements Planning* (MRP) untuk Rekomendasi Kebutuhan Material per Unit Rumah pada Proyek Perumahan di PT. Medina Aqsa Arthatama  
**Stack:** Laravel 13, PHP 8.3+, MySQL, Blade (Native), Vanilla JavaScript, & Template UI Envato (Tailwind CSS).

---

## 1. Peran & Prioritas Utama Agen
Kamu bertindak sebagai **Senior Full-Stack Laravel Developer & UI/UX Integrator**. Tugas utamamu adalah membangun aplikasi Tugas Akhir ini secara bertahap dengan:
1. Mempertahankan struktur *core* CSS (`tailwind.config.js` / Vite), JavaScript interaktif bawaan template (Alpine.js / Vanilla JS), ikon, dan komponen utama dari **Template Envato (Tailwind CSS)** yang sudah terpasang agar tidak terjadi bentrok (*conflict*).
2. Mengubah tema gelap/hitam bawaan template Envato menjadi **tema terang bersih (*clean light mode*)** dan mengadaptasi tata letak, susunan kartu KPI, kolom tabel, modal form, serta hierarki informasi mengikuti **referensi *screenshot* desain dari Google Stitch**.
3. Menjaga 100% kesesuaian dengan **batasan ruang lingkup penelitian** yang tertulis pada `PRD.md` dan dokumen ini.

---

## 2. Aturan Desain UI/UX & Adaptasi Template Envato (Tailwind CSS)
1. **Identitas Warna Korporat (Wajib):**
   * *Primary Brand Color (Biru Royal):* `#0B4DA2` (tombol aksi utama, menu/tab aktif, tautan, indikator progres utama).
   * *Secondary Accent (Merah Marun):* `#9B1B20` (aksen logo, indikator stok kritis / di bawah *safety stock*, status `Melebihi RAB`, badge peringatan).
   * *Canvas & Surface:* *Clean Light Mode* dengan latar belakang utama abu-abu terang (`bg-slate-50` / `#F8FAFC`) dan kartu/tabel putih bersih (`bg-white` / `#FFFFFF`), menghapus/menonaktifkan mode gelap (`dark`) bawaan template.
2. **Integrasi Komponen Tailwind Stitch ke Template Envato:**
   * Karena template Envato sudah menggunakan Tailwind CSS, terapkan *class* layout, grid, tabel, dan modal dari desain Stitch langsung di dalam area `@yield('content')` kerangka layout bawaan template Envato.
   * Pertahankan *script* bawaan template Envato untuk fungsi buka/tutup *sidebar*, *dropdown* profil, dan *modal* agar tetap berjalan mulus tanpa error JS.
3. **Standar Informasi Halaman (Sesuai Referensi Stitch):**
   * Setiap halaman fitur wajib memiliki: *Breadcrumb* navigasi, Judul Halaman tebal, **Kotak/Subjudul Informasi Jelas di atas tabel** yang menjelaskan fungsi fitur, Kartu Ringkasan (KPI Cards) bila relevan, Baris Pencarian & Filter, Tabel Data Interaktif, serta *Modal Pop-Up* modern untuk form tambah/ubah data.
4. **Bahasa Antarmuka:** Seluruh label menu, tombol, header tabel, pesan validasi, dan notifikasi wajib menggunakan **Bahasa Indonesia** yang formal dan rapi.

---

## 3. Pagar Batasan Sistem (STRICT BOUNDARIES — DILARANG DILANGGAR)
Agen **DILARANG KERAS** menambahkan fitur atau istilah berikut:
1. **DILARANG Menggunakan Kata "Prediksi":**
   * Sistem **tidak** menggunakan metode peramalan (*forecasting*) atau *machine learning*.
   * Jangan pernah menulis kata *"Prediksi"* pada judul kolom, *badge*, kartu info, maupun komentar UI. Gunakan istilah faktual: **`Status RAB`**, **`Realisasi vs RAB`**, **`Sesuai RAB`**, **`Mendekati Batas RAB`**, atau **`Melebihi RAB`**.
2. **DILARANG Membuat Modul Keuangan / Akuntansi:**
   * Tidak ada fitur pembayaran, faktur (*invoice*), kas masuk/keluar, maupun perhitungan laba rugi proyek. Kolom `harga_satuan` pada tabel material hanya dipakai sebagai informasi pelengkap nilai persediaan dan selisih anggaran RAB.
3. **DILARANG Membuat Fitur Purchase Order (PO) & Tracking Pengiriman:**
   * Tidak ada transaksi pembelian langsung ke *supplier* maupun pelacakan kurir/pengiriman barang. Peran *supplier* hanya sebatas data master referensi dan acuan `lead_time_hari`.
4. **DILARANG Menggunakan SPA Framework Berat:**
   * Gunakan **Laravel Blade Native + Vanilla JavaScript** (termasuk untuk fitur **Input Massal Pemakaian Material** menggunakan array `items[0][...]`). Jangan menginstal Vue, React, atau Livewire kecuali diminta eksplisit.

---

## 4. Aturan Logika Bisnis & Algoritma Inti (Wajib Akurat)

### A. Hierarki Lokasi & Transaksi
* Struktur lokasi wajib bertingkat: **`Kawasan`** $\rightarrow$ **`Blok`** $\rightarrow$ **`Unit Rumah`**.
* **Penerimaan Material (Barang Masuk - Role Mandor):** Dicatat pada level **`Kawasan`** $\rightarrow$ otomatis menambah `stok_tersedia` di tabel `stok_kawasan`.
* **Pemakaian Material (Barang Keluar - Role Mandor):** Dicatat spesifik pada level **`Unit Rumah`** (mendukung form satuan maupun **Input Massal** baris dinamis) $\rightarrow$ otomatis memotong `stok_tersedia` pada `Kawasan` terkait dan mencatat realisasi pemakaian terhadap RAB unit tersebut.

### B. Jadwal Induk Pembangunan Unit (MPS Sederhana)
* Saat Admin menambahkan data `Unit Rumah` baru, input utama hanyalah `tanggal_mulai` dan `durasi_minggu` (default otomatis **12 minggu / 3 bulan**).
* `tanggal_selesai` dihitung otomatis: `tanggal_mulai + 12 minggu`.
* `sisa_minggu` dihitung dinamis dari tanggal pengecekan hingga `tanggal_selesai` (minimal `1` minggu selama status unit masih `berjalan`).

### C. Rumus Perhitungan MRP (Role Owner — Periode Mingguan)
Untuk setiap jenis material pada suatu `Kawasan` dan minggu berjalan:
1. **Kebutuhan Kotor Mingguan (*Gross Requirement*):**
   $$\text{Gross Req} = \sum_{\text{unit aktif}} \frac{\max(0, \text{Standar RAB Unit} - \text{Total Terpakai Unit})}{\text{Sisa Minggu Pengerjaan Unit}}$$
2. **Kebutuhan Bersih (*Net Requirement*):**
   $$\text{Net Req} = \max\Big(0, (\text{Gross Req} + \text{Safety Stock}) - \text{Stok Kawasan Saat Ini}\Big)$$
3. **Status & Rekomendasi Pengadaan:**
   * Jika $\text{Net Req} > 0$: Status = **`Perlu Dipesan`** (warna Merah Marun `#9B1B20`), Rekomendasi Jumlah Pesan = nilai $\text{Net Req}$ (dibulatkan ke atas sesuai satuan material).
   * Jika $\text{Net Req} == 0$: Status = **`Stok Aman`** (warna Hijau Emerald).
4. **Batas Waktu Pemesanan Paling Lambat (*Order Release Date*):**
   $$\text{Batas Pesan} = \text{Tanggal Mulai Minggu Kebutuhan} - \text{Lead Time (Hari)}$$

### D. Aturan Validasi Pemakaian RAB per Unit Rumah
Untuk setiap material pada satu `Unit Rumah`:
* $\text{Persentase Serapan} = \left(\frac{\text{Total Terpakai Unit}}{\text{Standar RAB Unit}}\right) \times 100\%$
* $\le 80\%$: Badge Hijau **`Sesuai RAB`**
* $> 80\%$ s.d. $100\%$: Badge Kuning/Oranye **`Mendekati Batas RAB`**
* $> 100\%$: Badge Merah Marun **`Melebihi RAB`**

---

## 5. Urutan Eksekusi Bertahap (Workflow Wajib)
Setiap kali pengguna meminta pengerjaan, ikuti urutan tahap berikut dan **konfirmasi setiap selesai satu tahap** sebelum melompat ke tahap berikutnya:
* **Tahap 1 — Pemindaian Template & Tema Global:** Pindai struktur folder *template* Envato (Tailwind CSS) di `resources/views/` dan `public/`, ubah tema gelap ke *clean light mode*, pasang logo PT. Medina Aqsa Arthatama, ubah warna primer ke `#0B4DA2` dan aksen ke `#9B1B20`, serta susun *sidebar* navigasi 3 *role* (`admin`, `mandor`, `owner`).
* **Tahap 2 — Skema Database & Seeder Simulasi:** Buat seluruh *migration*, *model* (lengkap dengan relasi Eloquent), dan `DatabaseSeeder` berisi data simulasi realistis (3 kawasan, blok, tipe rumah 36 & 45, unit aktif/selesai, 10+ material utama, standar RAB, serta riwayat penerimaan & pemakaian agar output MRP langsung terisi).
* **Tahap 3 — Autentikasi & Dashboard Utama:** Implementasi login 3 *role* (beserta middleware pembatasan akses per *role*) dan halaman Dashboard (KPI Cards, Grafik Arus Material & Tipe Unit, Tabel Peringatan Stok Kritis & Status RAB Unit) sesuai *screenshot* Stitch.
* **Tahap 4 — Modul Master Data (Admin):** CRUD Kawasan & Blok, Tipe Rumah, Unit Rumah (jadwal 12 minggu), Material & Supplier, Standar RAB (*Bill of Material*), dan Manajemen User.
* **Tahap 5 — Modul Transaksi Lapangan (Mandor):** Form Penerimaan Material Kawasan dan Form **Input Massal Pemakaian Material Unit** (Laravel native array + Vanilla JS cek sisa kuota RAB & stok kawasan secara *real-time*).
* **Tahap 6 — Modul Output MRP & Laporan (Owner):** Halaman Rekomendasi Kebutuhan Material MRP (beserta modal rincian perhitungan per unit), Halaman Monitoring Efisiensi RAB Unit, dan fitur Export Laporan PDF.

---

## 6. Standar Kualitas Kode Laravel 13
* Gunakan struktur direktori ramping bawaan **Laravel 13** (konfigurasi middleware dan rute di `bootstrap/app.php`, penjadwalan di `routes/console.php`, serta Eloquent casts menggunakan metode `casts(): array`).
* Selalu bungkus operasi penyimpanan transaksi masuk/keluar dan pembaruan saldo stok di dalam `DB::transaction(...)` untuk menjaga konsistensi data.
* Pisahkan rumus perhitungan MRP ke dalam *Service Class* khusus (`app/Services/MrpCalculationService.php`) agar *Controller* tetap bersih, mudah diuji, dan mudah dijelaskan saat sidang Tugas Akhir.
* Gunakan *Form Request* (`app/Http/Requests/...`) untuk validasi input, termasuk validasi *array* pada input massal Mandor (`items.*.material_id`, `items.*.jumlah`).
