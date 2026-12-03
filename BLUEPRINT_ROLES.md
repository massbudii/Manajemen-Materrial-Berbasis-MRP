# Blueprint Peran (Role) & Hak Akses (RBAC) — Medina Residence

> **Tujuan Dokumen:** Blueprint teknis yang terstruktur dan *AI-readable* sebagai acuan tunggal (*Single Source of Truth*) bagi AI maupun developer dalam memahami, menjaga, dan mengimplementasikan peran pengguna (*Role-Based Access Control*) pada **Sistem Monitoring Material Medina Residence** (Laravel).

---

## 1. Metadata Sistem

- **Nama Aplikasi:** Sistem Monitoring Material — Medina Residence
- **Framework:** Laravel (Web Blade, Session Auth)
- **Middleware Role:** `check_role` (`App\Http\Middleware\CheckRole`) terdaftar di `bootstrap/app.php`
- **Tabel & Kolom Role:** `users.role` (tipe `ENUM`)
  - **Saat ini di database:** `['admin', 'mandor']`
  - **Target Blueprint (dengan Owner):** `['admin', 'mandor', 'owner']`
- **Status Akun:** `users.status` (`aktif` / `Nonaktif`) — hanya akun berstatus `aktif` yang diizinkan login (`AuthController::login`).
- **Dokumen Terkait:** Lihat `AGENT.MD` untuk standar keamanan (enkripsi kolom, login rate limiter 3x/30 detik, login guard profil & foto, validasi password).

---

## 2. Definisi Peran (Roles)

Sistem memiliki **3 peran utama** (dengan 1 sub-aturan khusus untuk *Admin Utama*):

### 2.1 `admin` (Administrator)
- **Peran Bisnis:** Pengelola master data, manajemen pengguna, pengawas transaksi material, serta pemberi persetujuan (*approver*) atas pengajuan laporan dari mandor.
- **Ruang Lingkup Akses:**
  - **Full CRUD** pada seluruh Master Data (`Data User`, `Data Tipe Unit`, `Data Kawasan`, `Data Supplier`, `Data Material`).
  - **Read-Only** pada transaksi operasional (`Material Masuk` & `Material Terpakai`) — admin hanya memantau, tidak menambah/mengubah/menghapus transaksi lapangan.
  - **Approval Laporan:** Melihat semua pengajuan laporan dari seluruh mandor, melakukan **Setujui (`approve`)** atau **Tolak (`reject`)**, serta melihat **Data Laporan**.
  - **Notifikasi:** Menerima notifikasi otomatis saat mandor mengajukan laporan baru.
- **Aturan Khusus — Admin Utama (`users.id == 1`):**
  - Hanya Admin Utama (`Auth::id() == 1`) yang boleh **menghapus user** (`UserController::destroy`).
  - Akun Admin Utama (`id == 1`) **tidak dapat diedit** oleh admin lain, **tidak dapat dinonaktifkan**, dan **tidak dapat dihapus**.
  - Sistem menjaga agar **minimal 1 akun `admin` tetap berstatus `aktif`**.

### 2.2 `mandor` (Mandor Lapangan)
- **Peran Bisnis:** Operator lapangan yang mencatat pergerakan material harian dan mengajukan laporan periode ke admin.
- **Ruang Lingkup Akses:**
  - **Tidak memiliki akses** ke menu Master Data (`User`, `Tipe Unit`, `Kawasan`, `Supplier`, `Material`).
  - **Full CRUD** pada Transaksi Operasional (`Material Masuk` dan `Material Terpakai`), dengan validasi:
    - Tidak dapat menambah/mengubah transaksi pada kawasan berstatus `selesai`.
    - Pada `Material Terpakai`, jumlah terpakai tidak boleh melebihi stok realtime (`masuk - terpakai`).
  - **Laporan:**
    - Dapat **mengajukan laporan** (`laporan.store`).
    - Hanya melihat pengajuan laporan **miliknya sendiri** (`dibuat_oleh == Auth::id()`).
    - Dapat **mencetak (Print)** laporan yang statusnya sudah `disetujui`.
    - Dapat melihat halaman **Data Laporan** (filter & rekap stok berjalan).
  - **Notifikasi:** Menerima notifikasi otomatis saat laporan miliknya disetujui atau ditolak oleh admin.

### 2.3 `owner` (Pemilik / Eksekutif — **ROLE BARU, READ-ONLY & PANTAU SAJA**)
- **Peran Bisnis:** Pemilik proyek / pimpinan yang hanya memantau kondisi stok, progres kawasan, transaksi material, dan laporan tanpa terlibat dalam input atau perubahan data operasional.
- **Prinsip Mutlak (`STRICT READ-ONLY`):**
  - **HANYA BOLEH MEMBACA (`GET`) & MEMANTAU.**
  - **DILARANG KERAS** melakukan mutasi data bisnis apa pun (`POST`, `PUT`, `PATCH`, `DELETE`, maupun `GET` yang mengubah status seperti `approve` / `reject`).
  - Seluruh tombol aksi (`Tambah`, `Edit`, `Hapus`, `Aktifkan/Nonaktifkan`, `Ajukan`, `Setujui`, `Tolak`) **wajib disembunyikan di UI (Blade)** dan **wajib diblokir dengan HTTP `403 Forbidden` di level Route Middleware & Controller**.
- **Ruang Lingkup Akses `owner`:**
  - **Dashboard:** Lihat penuh (ringkasan KPI, filter kawasan, grafik material masuk vs keluar, stok menipis, tabel ringkasan kawasan/supplier/material/transaksi terbaru).
  - **Master Data (Pantau / Read-Only):** Dapat melihat daftar `Tipe Unit`, `Kawasan`, `Supplier`, `Material` *(opsional: `Data User` tidak perlu atau hanya read-only tanpa tombol aksi — rekomendasi default: sembunyikan `Data User` atau tampilkan read-only tanpa aksi)*.
  - **Transaksi (Pantau / Read-Only):** Dapat melihat & memfilter `Material Masuk` dan `Material Terpakai` (tanpa form tambah/edit/hapus).
  - **Laporan (Pantau / Read-Only):**
    - Halaman `Pengajuan Laporan`: Melihat **semua** daftar pengajuan laporan beserta statusnya (`diajukan`, `disetujui`, `ditolak`), tanpa form pengajuan dan tanpa tombol `Setujui`/`Tolak`.
    - Dapat **Print / Preview** laporan yang berstatus `disetujui`.
    - Halaman `Data Laporan`: Melihat & memfilter rekap mutasi serta stok berjalan seluruh kawasan.
  - **Akun Sendiri (Pengecualian Non-Bisnis):**
    - Login, Logout, melihat & memperbarui **Profil sendiri** (`profile.index`, `profile.update` — termasuk melengkapi foto saat login guard), dan membaca notifikasi miliknya sendiri (`notification.read`).

---

## 3. Matriks Hak Akses per Modul (Permission Matrix)

Legenda:
- `CRUD` = Create, Read, Update, Delete
- `R` = Read-Only (Lihat & Filter saja)
- `R + Print` = Lihat & Cetak (jika status `disetujui`)
- `Own` = Khusus data milik akun sendiri
- `—` = Tidak ada akses (HTTP `403 Forbidden` & disembunyikan dari sidebar)

| Modul / Fitur | `admin` | `mandor` | `owner` (Baru) | Catatan Aturan Bisnis |
| :--- | :---: | :---: | :---: | :--- |
| **Auth (Login / Logout)** | Ya | Ya | Ya | Rate limiter 3x gagal / 30 detik; cek `status == 'aktif'` |
| **Dashboard** | `R` | `R` | `R` | Semua role dapat memantau KPI, grafik, dan filter kawasan |
| **Profil Pengguna** | `R / U (Own)` | `R / U (Own)` | `R / U (Own)` | Wajib lengkapi foto profil setelah login (Login Guard) |
| **Notifikasi** | `R (Own)` | `R (Own)` | `R (Own)` | Menandai notifikasi milik sendiri sebagai terbaca |
| **Data User** | `CRUD + Status` | `—` | `—` *(atau `R`)* | Delete & proteksi akun khusus Admin Utama (`id = 1`). Owner default tidak perlu kelola user |
| **Data Tipe Unit** | `CRUD` | `—` | `R` | Owner hanya melihat daftar tipe unit |
| **Data Kawasan** | `CRUD + Status` | `—` | `R` | Owner hanya memantau daftar & status kawasan |
| **Data Supplier** | `CRUD + Status` | `—` | `R` | Owner hanya melihat daftar supplier |
| **Data Material** | `CRUD + Status` | `—` | `R` | Owner hanya melihat daftar & status material |
| **Material Masuk** | `R` | `CRUD` | `R` | Mutasi dibatasi `role === 'mandor'` & kawasan bukan `selesai` |
| **Material Terpakai** | `R` | `CRUD` | `R` | Mutasi dibatasi `role === 'mandor'`, cek stok cukup & kawasan bukan `selesai` |
| **Pengajuan Laporan — Lihat** | `R (Semua)` | `R (Own)` | `R (Semua)` | Owner & Admin melihat seluruh pengajuan; Mandor hanya miliknya |
| **Pengajuan Laporan — Ajukan** | `—` | `Create` | `—` | Hanya Mandor yang mengajukan laporan (`laporan.store`) |
| **Pengajuan Laporan — Approve/Reject** | `Approve / Reject` | `—` | `—` | Hanya Admin yang menyetujui/menolak laporan |
| **Laporan — Print PDF** | `R + Print` | `R + Print` | `R + Print` | Hanya bisa dicetak jika `status == 'disetujui'` |
| **Data Laporan (Rekap Mutasi)** | `R` | `R` | `R` | Filter kawasan & rentang tanggal + hitung stok berjalan |

---

## 4. Pemetaan Route & Middleware Target (`routes/web.php`)

> **Temuan Audit Kode Saat Ini:** Saat ini di `routes/web.php`, seluruh route berada di dalam satu grup `check_role:admin,mandor` tanpa pemisahan route khusus `admin` vs `mandor`. Untuk mencegah akses ilegal (terutama saat menambah role `owner`), route **wajib dipisah berdasarkan grup middleware** berikut:

### 4.1 Grup 1 — Akses Semua Role Terautentikasi (`auth`, `check_role:admin,mandor,owner`)
Hanya endpoint umum & read-only:
- `GET /dashboard` (`dashboard`)
- `GET /profile` (`profile.index`)
- `POST /profile/update` (`profile.update`)
- `GET /notification/{id}/read` (`notification.read`)
- `GET /material-masuk` (`material_masuk.index`)
- `GET /material-keluar` (`material_terpakai.index`)
- `GET /laporan` (`laporan.index`)
- `GET /laporan/data` (`laporan.data`)
- `GET /laporan/print/{id}` (`laporan.print`)

### 4.2 Grup 2 — Read-Only Master Data (`auth`, `check_role:admin,owner`)
Endpoint pantau master data untuk Admin dan Owner:
- `GET /type/data-type` (`type.index`)
- `GET /kawasan/kawasan` (`kawasan.index`)
- `GET /supplier/data-supplier` (`supplier.index`)
- `GET /material/data-material` (`material.index`)

### 4.3 Grup 3 — Khusus Admin (`auth`, `check_role:admin`)
Seluruh operasi tulis Master Data, Manajemen User, dan Persetujuan Laporan:
- **User:** `GET /user/data-user`, `POST /user/data-user`, `PUT /user/user/{id}/update`, `DELETE /user/user/{id}/delete`, `POST /user/user/{id}/aktif`, `POST /user/user/{id}/nonaktif`
- **Tipe Unit:** `GET /type/data-type/create`, `POST /type/data-type/store`, `PUT /type/data-type/{id}/update`, `DELETE /type/data-type/{id}/delete`
- **Kawasan:** `POST /kawasan/kawasan`, `PUT /kawasan/kawasan/{id}/update`, `DELETE /kawasan/kawasan/{id}/delete`, `POST /kawasan/{id}/aktif`, `POST /kawasan/{id}/selesai`
- **Supplier:** `POST /supplier/supplier/store`, `PUT /supplier/suplier/{id}/update`, `POST /supplier/supplier/{id}nonaktif`, `POST /supplier/supplier/{id}/aktif`, `DELETE /supplier/supplier/{id}/delete`
- **Material:** `POST /material/material/store`, `PUT /material/material/update/{id}`, `POST /material/material/nonaktif/{id}`, `POST /material/material/aktif/{id}`
- **Approval Laporan:** `GET /laporan/approve/{id}` (`laporan.approve`), `GET /laporan/laporan/reject/{id}` (`laporan.reject`)

### 4.4 Grup 4 — Khusus Mandor (`auth`, `check_role:mandor`)
Seluruh operasi tulis Transaksi Lapangan & Pengajuan Laporan:
- **Material Masuk:** `POST /material-masuk/store`, `PUT /material-masuk/update/{id}`, `DELETE /material-masuk/delete/{id}`
- **Material Terpakai:** `POST /material-keluar/store`, `PUT /material-keluar/update/{id}`, `DELETE /material-keluar/delete/{id}`
- **Ajukan Laporan:** `POST /laporan/store` (`laporan.store`)

---

## 5. Spesifikasi Implementasi Role `owner` (Checklist untuk AI / Developer)

Jika AI diminta mengimplementasikan role `owner` ke dalam kode aplikasi, ikuti urutan perubahan berikut secara ketat:

1. **Database Migration (Baru):**
   - Buat migration baru untuk mengubah kolom `users.role` dari `ENUM('admin', 'mandor')` menjadi `ENUM('admin', 'mandor', 'owner')`.
2. **Seeder (`database/seeders/UserSeeder.php`):**
   - Tambahkan akun contoh `owner` menggunakan `User::updateOrCreate` (contoh email: `owner@gmail.com`, `role: 'owner'`, `status: 'aktif'`).
3. **Routes (`routes/web.php`):**
   - Pecah route menjadi 4 grup middleware sesuai **Bagian 4** di atas agar `owner` tidak bisa menembak endpoint mutasi secara langsung.
4. **Controllers:**
   - `AuthController.php`: Tambahkan case `'owner'` pada `match ($user->role)` untuk pesan selamat datang.
   - `UserController.php`: Validasi `'role' => 'required|in:admin,mandor,owner'` pada `store()` dan `update()`.
   - `LaporanController.php`:
     - Pada `index()`: Ubah kondisi `if ($user->role == 'admin')` menjadi `if (in_array($user->role, ['admin', 'owner']))` agar `owner` dapat memantau seluruh pengajuan laporan.
     - Pada `store()`: Tambahkan guard `abort_if(Auth::user()->role !== 'mandor', 403);`.
     - Pada `approve()` & `reject()`: Tambahkan guard `abort_if(Auth::user()->role !== 'admin', 403);`.
   - `MaterialMasukController.php` & `MaterialTerpakaiController.php`: Sudah memiliki `abort_if(Auth::user()->role !== 'mandor', 403);` pada `store`, `update`, `destroy` (pertahankan).
5. **Blade Views (UI Visibility):**
   - `resources/views/layouts/sidebar.blade.php`:
     - Tampilkan menu `Dashboard`, `Profil`, `Transaksi` (`Material Masuk`, `Material Terpakai`), dan `Laporan` (`Pengajuan Laporan`, `Data Laporan`) untuk `owner`.
     - Untuk seksi `Kelola Data`: tampilkan `Data Tipe Unit`, `Data Kawasan`, `Data Supplier`, `Data Material` bagi `admin` dan `owner` (dengan label/akses pantau untuk `owner`), sedangkan `Data User` khusus `admin`.
   - `resources/views/admin/{type,kawasan,supplier,material}/index.blade.php`:
     - Bungkus tombol **Tambah**, kolom/tombol **Aksi (Edit, Hapus, Aktif/Nonaktif)**, dan modal form dengan `@if (auth()->user()->role == 'admin') ... @endif` sehingga tampilan bagi `owner` murni tabel read-only.
   - `resources/views/admin/laporan/index.blade.php`:
     - Untuk `owner`: jangan tampilkan form `Ajukan Laporan` (tetap khusus `mandor`), jangan tampilkan tombol `Setujui`/`Tolak` (tetap khusus `admin`), dan tampilkan tombol **Print** jika `$l->status == 'disetujui'` (atau badge status saja jika belum disetujui).
   - `resources/views/admin/user/index.blade.php`:
     - Tambahkan `<option value="owner">Owner</option>` pada form tambah & edit user.
   - `resources/views/admin/profile/index.blade.php`:
     - Tambahkan badge role untuk `owner` (misal: `<span class="badge bg-success fs-13 px-3 py-1">Owner</span>`).

---

## 6. Aturan Ketat untuk AI Agent (Guardrails)

1. **Zero Write Access untuk `owner`:** Jangan pernah memberikan akses `POST`/`PUT`/`PATCH`/`DELETE` atau tombol aksi mutasi data bisnis kepada role `owner`. Satu-satunya aksi tulis yang sah bagi `owner` hanyalah pembaruan profil pribadinya (`profile.update`) dan menandai notifikasi pribadinya terbaca (`notification.read`).
2. **Defense in Depth:** Jangan hanya menyembunyikan tombol di Blade (`@if`). Setiap endpoint mutasi **wajib** dilindungi oleh middleware `check_role` di `routes/web.php` dan/atau `abort_if(...)` di Controller.
3. **Konsistensi Keamanan:** Pertahankan seluruh aturan di `AGENT.MD` (enkripsi `User.email`, `Supplier.no_hp`, `Supplier.alamat_supplier`, rate limiter login, login guard foto profil, dan regex password `/^[A-Z](?=.*[0-9]).+$/`).
4. **Proteksi Admin Utama:** Jangan mengubah logika proteksi `users.id == 1` di `UserController.php`.
