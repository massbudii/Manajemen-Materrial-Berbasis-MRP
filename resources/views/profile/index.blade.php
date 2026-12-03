@extends('layouts.app')

@section('title', 'Profil Akun & Keamanan')
@section('breadcrumb_parent', 'Laporan & Akun')
@section('breadcrumb_current', 'Profil Saya')
@section('search_placeholder', 'Cari pengaturan akun...')

@php
    $role = $activeRole ?? session('ui_role', 'admin');
    $profiles = [
        'admin'  => ['name' => 'Budi Santoso', 'initials' => 'BS', 'email' => 'budi.santoso@medinaaqsa.co.id', 'role_label' => 'Admin Proyek', 'badge' => 'bg-light-primary-container text-light-on-primary-container'],
        'mandor' => ['name' => 'Hendra Wijaya', 'initials' => 'HW', 'email' => 'hendra.wijaya@medinaaqsa.co.id', 'role_label' => 'Mandor Lapangan', 'badge' => 'bg-warning-container text-on-warning-container'],
        'owner'  => ['name' => 'Ahmad Rasyid', 'initials' => 'AR', 'email' => 'ahmad.rasyid@medinaaqsa.co.id', 'role_label' => 'Owner', 'badge' => 'bg-success-container text-on-success-container'],
    ];
    $user = $profiles[$role] ?? $profiles['admin'];
@endphp

@section('content')
    <section class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Profil Akun &amp; Keamanan</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Kelola informasi pribadi, kelengkapan foto profil, serta kata sandi akun Anda.</p>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        <!-- Kartu Profil Kiri (referensi_stich/profil_akun_pengaturan_keamanan) -->
        <div class="lg:col-span-4">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col items-center text-center shadow-sm">
                <div class="relative">
                    <div id="avatar-initials" class="w-24 h-24 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-headline-lg">
                        {{ $user['initials'] }}
                    </div>
                    <img id="avatar-preview-img" src="" alt="Foto Profil" class="hidden w-24 h-24 rounded-full object-cover border-2 border-light-outline-variant">
                    <span class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-success text-on-success border-2 border-white flex items-center justify-center" title="Akun Aktif">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                    </span>
                </div>

                <h2 class="mt-4 font-headline text-headline-sm text-light-on-surface">{{ $user['name'] }}</h2>
                <p class="font-mono text-mono-md text-light-on-surface-variant">{{ $user['email'] }}</p>

                <div class="mt-3 flex items-center gap-gutter-sm">
                    <span class="px-3 py-1 rounded-full {{ $user['badge'] }} font-label text-label-sm">{{ $user['role_label'] }}</span>
                    <span class="px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
                </div>

                <div class="w-full mt-6 pt-4 border-t border-light-outline-variant flex flex-col gap-2.5 text-left font-body text-body-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-light-on-surface-variant">Status Foto Profil</span>
                        <span class="font-label text-success">Lengkap</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-light-on-surface-variant">Enkripsi Email</span>
                        <span class="font-label text-light-on-surface">Aktif</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-light-on-surface-variant">Hak Akses</span>
                        <span class="font-label text-light-on-surface">
                            {{ $role === 'owner' ? 'Strict Read-Only' : ($role === 'mandor' ? 'Transaksi Lapangan' : 'Administrator Penuh') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Kanan -->
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
            <!-- Informasi Pribadi -->
            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
                <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">badge</span>
                    <h2 class="font-title text-title-lg text-light-on-surface">Informasi Pribadi &amp; Foto Profil</h2>
                </header>
                <form novalidate data-medina-validate data-toast-success="Perubahan informasi pribadi berhasil disimpan." class="p-gutter-md flex flex-col gap-gutter-md">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-1">
                            <span class="font-label text-label-sm text-light-on-surface">Nama Lengkap</span>
                            <input type="text" name="name" value="{{ old('name', $user['name']) }}" data-required="Nama lengkap wajib diisi"
                                   class="rounded border @error('name') border-[#9B1B20] ring-1 ring-[#9B1B20]/30 bg-red-50/30 @else border-light-outline-variant bg-light-surface @enderror text-light-on-surface font-body text-body-sm py-2 px-3">
                            @error('name')
                                <p class="text-xs text-[#9B1B20] mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </label>
                        <label class="flex flex-col gap-1">
                            <span class="font-label text-label-sm text-light-on-surface">Alamat Email</span>
                            <input type="email" name="email" value="{{ $user['email'] }}" readonly
                                   class="rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-body text-body-sm py-2 px-3">
                        </label>
                    </div>

                    <label class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-on-surface">Foto Profil (Wajib Terisi)</span>
                        <input type="file" name="foto_profil" accept="image/*"
                               onchange="if(this.files && this.files[0]) { var img = document.getElementById('avatar-preview-img'); img.src = URL.createObjectURL(this.files[0]); img.classList.remove('hidden'); document.getElementById('avatar-initials').classList.add('hidden'); }"
                               class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 px-3">
                        <span class="font-body text-body-sm text-light-outline">Format JPG/PNG, maks. 2MB. Diperlukan untuk login guard kelengkapan profil.</span>
                    </label>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- Keamanan & Ubah Kata Sandi -->
            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
                <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary text-title-lg" aria-hidden="true">lock</span>
                    <h2 class="font-title text-title-lg text-light-on-surface">Keamanan &amp; Ubah Kata Sandi</h2>
                </header>
                <form novalidate data-medina-validate data-toast-success="Kata sandi akun berhasil diperbarui." data-reset-on-submit class="p-gutter-md flex flex-col gap-gutter-md">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-1">
                            <span class="font-label text-label-sm text-light-on-surface">Kata Sandi Baru</span>
                            <input type="password" name="password" placeholder="Contoh: Medina2026"
                                   data-required="Kata sandi baru wajib diisi"
                                   data-pattern="^[A-Z](?=.*[0-9]).+$"
                                   data-pattern-message="Kata sandi harus diawali huruf kapital dan mengandung minimal 1 angka"
                                   class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 px-3">
                        </label>
                        <label class="flex flex-col gap-1">
                            <span class="font-label text-label-sm text-light-on-surface">Konfirmasi Kata Sandi Baru</span>
                            <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru"
                                   data-required="Konfirmasi kata sandi wajib diisi"
                                   class="rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-sm py-2 px-3">
                        </label>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2 rounded border border-light-primary text-light-primary hover:bg-light-primary-container font-label text-label-md">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">key</span>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
