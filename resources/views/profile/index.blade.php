@extends('layouts.app')

@section('title', 'Profil Akun & Keamanan')
@section('page_title', 'Profil Akun & Keamanan')
@section('page_subtitle', 'Kelola informasi pribadi, foto profil wajib, dan pengaturan kata sandi akun Anda')

@php
    $role = $activeRole ?? session('ui_role', 'admin');
    $profiles = [
        'admin'  => ['name' => 'Budi Santoso', 'email' => 'admin@medina.co.id', 'role_label' => 'Admin Proyek', 'avatar' => 'assets/images/users/user-1.jpg', 'bg' => '#D8E2FF', 'color' => '#0B4DA2'],
        'mandor' => ['name' => 'Hendra Wijaya', 'email' => 'mandor.hendra@medina.co.id', 'role_label' => 'Mandor Lapangan', 'avatar' => 'assets/images/users/user-2.jpg', 'bg' => '#FEF3C7', 'color' => '#B45309'],
        'owner'  => ['name' => 'H. Ahmad Fauzi', 'email' => 'owner@medina.co.id', 'role_label' => 'Owner', 'avatar' => 'assets/images/users/user-3.jpg', 'bg' => '#DCFCE7', 'color' => '#15803D'],
    ];
    $user = $profiles[$role] ?? $profiles['admin'];
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left Card: Ringkasan Akun (Adapted from referensi_stich/profil_akun_pengaturan_keamanan) -->
    <div class="lg:col-span-4 space-y-5">
        <div class="medina-card p-6 text-center">
            <div class="mx-auto relative h-24 w-24">
                <img id="avatarPreview" src="{{ asset($user['avatar']) }}" alt="Foto Profil"
                     class="h-24 w-24 rounded-full object-cover border-4 border-slate-100 shadow-sm">
                <span class="absolute bottom-0 right-0 flex h-7 w-7 items-center justify-center rounded-full text-white border-2 border-white" style="background-color:#15803D;" title="Akun Aktif">
                    <iconify-icon icon="heroicons-outline:check" class="text-sm"></iconify-icon>
                </span>
            </div>

            <h2 class="mt-4 text-lg font-display font-bold text-slate-900">{{ $user['name'] }}</h2>
            <p class="text-xs text-slate-500 font-mono-num">{{ $user['email'] }}</p>

            <div class="mt-3 flex items-center justify-center gap-2">
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold" style="background-color: {{ $user['bg'] }}; color: {{ $user['color'] }};">
                    {{ $user['role_label'] }}
                </span>
                <span class="badge-stok-aman">Aktif</span>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-4 text-left space-y-2.5 text-xs text-slate-600">
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Kelengkapan Foto Profil</span>
                    <span class="font-semibold text-emerald-700">Lengkap</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Enkripsi Email</span>
                    <span class="font-semibold text-slate-800">Aktif</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Akses Sistem</span>
                    <span class="font-semibold text-slate-800">
                        {{ $role === 'owner' ? 'Strict Read-Only' : ($role === 'mandor' ? 'Transaksi Lapangan' : 'Administrator Penuh') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Informasi Pribadi + Keamanan & Ubah Kata Sandi -->
    <div class="lg:col-span-8 space-y-6">
        <!-- Card 1: Informasi Pribadi & Foto Profil -->
        <div class="medina-card p-6">
            <div class="border-b border-slate-100 pb-4 mb-5">
                <h3 class="text-base font-display font-bold text-slate-900">Informasi Pribadi &amp; Foto Profil</h3>
                <p class="text-xs text-slate-500 mt-0.5">Semua peran (termasuk Owner) diperbolehkan memperbarui nama dan foto profil pribadi.</p>
            </div>

            <form onsubmit="event.preventDefault(); alert('Mode UI Dummy: Informasi pribadi berhasil disimulasikan tersimpan.');" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" value="{{ $user['name'] }}" class="medina-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                        <input type="email" value="{{ $user['email'] }}" class="medina-input bg-slate-50" readonly>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Unggah Foto Profil (Wajib Terisi)</label>
                    <input type="file" accept="image/*" class="medina-input text-xs"
                           onchange="if(this.files && this.files[0]) { document.getElementById('avatarPreview').src = URL.createObjectURL(this.files[0]); }">
                    <p class="mt-1 text-[11px] text-slate-400">Format JPG/PNG, maks. 2MB. Diperlukan untuk verifikasi kelengkapan profil saat login.</p>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-medina-primary">
                        <iconify-icon icon="heroicons-outline:check" class="text-base"></iconify-icon>
                        <span>Simpan Profil</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Card 2: Keamanan & Ubah Kata Sandi -->
        <div class="medina-card p-6">
            <div class="border-b border-slate-100 pb-4 mb-5">
                <h3 class="text-base font-display font-bold text-slate-900">Keamanan &amp; Ubah Kata Sandi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kata sandi wajib diawali huruf kapital dan mengandung minimal 1 angka.</p>
            </div>

            <form onsubmit="event.preventDefault(); alert('Mode UI Dummy: Pembaruan kata sandi berhasil disimulasikan.');" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" placeholder="Contoh: Medina2026" class="medina-input" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" placeholder="Ulangi kata sandi baru" class="medina-input" required>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-medina-outline">
                        <iconify-icon icon="heroicons-outline:lock-closed" class="text-base"></iconify-icon>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
