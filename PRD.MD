# Product Requirements Document (PRD)
## Sistem Monitoring Material dengan Metode Material Requirements Planning (MRP) untuk Rekomendasi Kebutuhan Material per Unit Rumah pada Proyek Perumahan di PT. Medina Aqsa Arthatama

- **Versi Dokumen:** 3.0 (Final — Terintegrasi RBAC 3 Role, Bahasa Stok Operasional, & Strict Scope Lock)
- **Framework Target:** Laravel 13 (Web Blade, Session Auth, MySQL)
- **Identitas Visual & Tema:** Light Mode (`bg-slate-50` / `bg-white`), Biru Royal (`#0B4DA2`), Merah Marun (`#9B1B20`)
- **Dokumen Pendamping:** `AGENTS.md` dan `BLUEPRINT_ROLES.md`

---

## 1. Ringkasan Produk & Tujuan Sistem

Sistem ini merupakan pengembangan dari sistem monitoring material Kerja Praktik (KP) pada **PT. Medina Aqsa Arthatama** yang memperdalam pelacakan arus stok material secara hierarkis mulai dari level **Kawasan → Blok → Unit Rumah**, serta mengintegrasikannya dengan perhitungan kebutuhan berbasis metode **Material Requirements Planning (MRP)**[cite: 7].

### Tujuan Utama
1. Memudahkan **Admin** mengelola struktur proyek bertingkat (Kawasan, Blok, Tipe Unit, Unit Rumah beserta standar durasi pengerjaan 3 bulan / 12 minggu) dan standar Rencana Anggaran Biaya (RAB) per tipe unit[cite: 7].
2. Memudahkan **Mandor** mencatat penerimaan material di level kawasan serta melaporkan pemakaian material harian (termasuk input massal) secara spesifik per unit rumah[cite: 7].
3. Menyajikan visibilitas stok dan rekomendasi pengadaan yang lugas bagi **Owner** (dan Admin) mengenai:
   - Realisasi pemakaian material tiap unit rumah terhadap batas RAB (data faktual).
   - Proyeksi stok akhir kawasan, status pengadaan (**`Wajib Order`** atau **`Stok Aman`**), jumlah pasti yang harus dipesan, serta batas tanggal pemesanan paling lambat berdasarkan *Lead Time* pemasok[cite: 7].

### Batasan Ruang Lingkup & Larangan Keras (Strict Scope Lock)
- **Fokus Tunggal pada Pengendalian & Rekomendasi Stok Material:** Sistem hanya mengelola arus fisik material (masuk kawasan, terpakai per unit rumah terhadap RAB, serta rekomendasi jumlah dan batas waktu order).
- **Dilarang Membuat Fitur Tambahan di Luar Dokumen:** AI dilarang menambahkan modul, tabel database, kolom, atau relasi tambahan di luar skema final pada Bagian 3 dokumen ini.
- **Dilarang Membuat Fitur PO, Keuangan, & Manajemen Jadwal:** Tidak ada transaksi *Purchase Order* (PO) langsung ke pemasok, pelacakan pengiriman, akuntansi keuangan/laba rugi, kurva-S, maupun laporan keterlambatan jadwal proyek[cite: 7].
- **Gunakan Bahasa Stok Operasional & Netral di UI:**
  - Hindari istilah akademis berat (*forecasting*, *prediksi*) maupun label penilaian kinerja tukang (seperti *"Peringatan Boros"* atau *"Mendekati Batas"*).
  - Pada tabel monitoring unit cukup tampilkan angka faktual (**Standar RAB**, **Total Terpakai**, **Sisa Kuota RAB**).
  - Pada tabel rekomendasi pengadaan gunakan status biner yang tegas: **`Stok Aman`** (Hijau) atau **`Wajib Order`** (Merah Marun `#9B1B20`).
- Seluruh pengujian menggunakan data simulasi berbasis skenario melalui Laravel Seeder karena operasional proyek perumahan telah berhenti[cite: 7].

---

## 2. Peran Pengguna & Hak Akses (RBAC — Acuan `BLUEPRINT_ROLES.md`)

Kolom `users.role` menggunakan tipe `ENUM('admin', 'mandor', 'owner')` dan hanya akun dengan `users.status == 'aktif'` yang diizinkan masuk.

### 2.1 `admin` (Administrator Proyek)
- **Full CRUD + Status:** `Data User`, `Data Tipe Unit`, `Data Kawasan` (status `aktif`/`selesai`), `Data Supplier`, `Data Material`, `Data Unit Rumah`, dan `Standar RAB`.
- **Read-Only:** `Material Masuk`, `Material Terpakai`, dan `Rekomendasi Order Material`.
- **Approval Laporan:** Melihat seluruh pengajuan laporan mandor, melakukan **Setujui (`approve`)** atau **Tolak (`reject`)**, serta mencetak laporan berstatus `disetujui`.
- **Proteksi Admin Utama (`users.id == 1`):** Hanya Admin Utama yang dapat menghapus akun user lain; akun `id == 1` tidak dapat diedit, dinonaktifkan, maupun dihapus; minimal 1 akun `admin` harus selalu berstatus `aktif`.

### 2.2 `mandor` (Mandor Lapangan)
- **Diblokir (`403 Forbidden`):** Seluruh menu Master Data (`User`, `Tipe Unit`, `Kawasan`, `Supplier`, `Material`, `RAB`).
- **Full CRUD:** `Material Masuk` (level kawasan) dan `Material Terpakai` (level unit rumah, mendukung form input massal).
  - *Validasi Ketat:* Tidak boleh menambah/mengubah transaksi pada kawasan berstatus `selesai`; jumlah `Material Terpakai` tidak boleh melebihi stok *realtime* kawasan (`total masuk - total terpakai`).
- **Laporan:** Mengajukan laporan baru (`laporan.store`), memantau pengajuan miliknya sendiri (`dibuat_oleh == Auth::id()`), mencetak PDF laporan berstatus `disetujui`, dan melihat `Data Laporan`.

### 2.3 `owner` (Pemilik / Eksekutif — `STRICT READ-ONLY`)
- **Prinsip Mutlak (`STRICT READ-ONLY`):** Hanya boleh akses baca (`GET`). Dilarang keras memiliki akses mutasi data bisnis (`POST`, `PUT`, `PATCH`, `DELETE`, maupun `approve`/`reject`). Seluruh tombol aksi wajib disembunyikan di Blade dan diblokir HTTP `403 Forbidden` di Middleware & Controller.
- **Pengecualian Non-Bisnis:** Hanya boleh memperbarui profil pribadi (`profile.update`) dan menandai notifikasi pribadinya terbaca (`notification.read`).
- **Hak Akses Pantau:** `Dashboard`, `Rekomendasi Order Material`, `Tipe Unit` (Read-Only), `Kawasan` (Read-Only), `Supplier` (Read-Only), `Material` (Read-Only), `Material Masuk` (Read-Only), `Material Terpakai` (Read-Only), seluruh `Pengajuan Laporan` (Read-Only + Print PDF jika `disetujui`), dan `Data Laporan`. Menu `Data User` disembunyikan.

---

## 3. Skema Database Final (Terkunci)

1. **`users`**: `id`, `name`, `email` *(encrypted)*, `password`, `role` (`ENUM('admin','mandor','owner')`), `status` (`aktif` / `Nonaktif`), `foto_profil`, `timestamps`.
2. **`kawasans`**: `id`, `kode_kawasan`, `nama_kawasan`, `lokasi`, `status` (`aktif` / `selesai`), `timestamps`.
3. **`bloks`**: `id`, `kawasan_id` (FK), `nama_blok`, `timestamps`.
4. **`tipe_units`**: `id`, `nama_tipe`, `luas_bangunan`, `deskripsi`, `timestamps`.
5. **`units`**: `id`, `blok_id` (FK), `tipe_unit_id` (FK), `nomor_unit`, `tanggal_mulai` (DATE), `durasi_minggu` (INT, default `12`), `tanggal_selesai` (DATE), `status_pembangunan` (`belum_mulai`, `berjalan`, `selesai`), `timestamps`.
6. **`suppliers`**: `id`, `nama_supplier`, `no_hp` *(encrypted)*, `alamat_supplier` *(encrypted)*, `status` (`aktif` / `nonaktif`), `timestamps`.
7. **`materials`**: `id`, `kode_material`, `nama_material`, `satuan`, `safety_stock` (DECIMAL), `lead_time_hari` (INT), `harga_satuan` (DECIMAL, info pendukung laporan), `status` (`aktif` / `nonaktif`), `timestamps`.
8. **`rab_items`**: `id`, `tipe_unit_id` (FK), `material_id` (FK), `jumlah_standar` (DECIMAL), `timestamps`.
9. **`material_masuks`**: `id`, `kawasan_id` (FK), `material_id` (FK), `supplier_id` (FK), `tanggal_masuk` (DATE), `jumlah_masuk` (DECIMAL), `keterangan`, `dibuat_oleh` (FK `users.id`), `timestamps`.
10. **`material_terpakais`**: `id`, `kawasan_id` (FK), `blok_id` (FK), `unit_id` (FK), `material_id` (FK), `tanggal_pakai` (DATE), `jumlah_pakai` (DECIMAL), `keterangan`, `dibuat_oleh` (FK `users.id`), `timestamps`.
11. **`laporans`**: `id`, `kawasan_id` (FK), `periode_mulai` (DATE), `periode_selesai` (DATE), `catatan_mandor`, `catatan_admin`, `status` (`diajukan`, `disetujui`, `ditolak`), `dibuat_oleh` (FK `users.id`), `disetujui_oleh` (FK `users.id`, nullable), `timestamps`.
12. **`notifications`**: `id`, `user_id` (FK), `judul`, `pesan`, `url`, `is_read` (BOOLEAN), `timestamps`.

---

## 4. Logika Stok & Rumus Rekomendasi Order (MRP)

### 4.1 Stok Aktual Kawasan
$$\text{Stok Kawasan} = \sum \text{Material Masuk}_{\text{(kawasan, material)}} - \sum \text{Material Terpakai}_{\text{(kawasan, material)}}$$

### 4.2 Kontrol Pemakaian vs RAB per Unit Rumah
$$\text{Sisa Kuota RAB Unit} = \text{Jumlah Standar RAB} - \sum \text{Material Terpakai}_{\text{(unit, material)}}$$
Tampilkan secara faktual pada tabel unit (Standar RAB, Total Terpakai, Sisa Kuota RAB).

### 4.3 Perhitungan Rekomendasi Order Mingguan (Per Kawasan & Per Material)
1. **Kebutuhan Minggu Ini (*Gross Requirement*):**
   $$\text{Kebutuhan Mingguan Unit} = \frac{\text{Sisa Kuota RAB Unit}}{\text{Sisa Minggu Pengerjaan Unit}}$$
   $$\text{Kebutuhan Minggu Ini} = \sum \text{Kebutuhan Mingguan Unit Aktif}$$
   *(Catatan: Jika unit berstatus `berjalan` dan sisa minggu $\le 0$, sisa kuota RAB unit dihitung penuh sebagai kebutuhan minggu berjalan).*
2. **Proyeksi Stok Akhir:**
   $$\text{Proyeksi Stok Akhir} = \text{Stok Kawasan} - \text{Kebutuhan Minggu Ini}$$
3. **Status Pengadaan & Jumlah Rekomendasi Order (*Net Requirement*):**
   $$\text{Rekomendasi Order} = (\text{Kebutuhan Minggu Ini} + \text{Batas Stok Minimum}) - \text{Stok Kawasan}$$
   - Jika $\text{Proyeksi Stok Akhir} \ge \text{Batas Stok Minimum}$ (atau $\text{Rekomendasi Order} \le 0$) $\rightarrow$ Status: **`Stok Aman`** (Hijau), Rekomendasi Order: `0`.
   - Jika $\text{Proyeksi Stok Akhir} < \text{Batas Stok Minimum}$ (atau $\text{Rekomendasi Order} > 0$) $\rightarrow$ Status: **`Wajib Order`** (Merah Marun `#9B1B20`), Rekomendasi Order: `Pesan [ceil(Rekomendasi Order)] [Satuan]`.
4. **Batas Waktu Pesan (*Order Release Date*):**
   $$\text{Batas Tanggal Pesan} = \text{Tanggal Mulai Kebutuhan Minggu Depan} - \text{Lead Time (hari)}$$

### 4.4 Struktur Kolom Tabel Rekomendasi Order (Halaman Owner & Admin)
`Material & Satuan` | `Kebutuhan Minggu Ini` | `Stok Kawasan` | `Proyeksi Stok Akhir` | `Batas Minimum (Safety Stock)` | `Status Stok` (`Wajib Order` / `Stok Aman`) | `Rekomendasi Order` | `Batas Waktu Pesan`
