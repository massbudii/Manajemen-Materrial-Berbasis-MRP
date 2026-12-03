@extends('layouts.app-auth')

@section('title', 'Masuk — Sistem Monitoring Material & MRP')

@section('content')
<div class="min-h-screen w-full flex flex-col lg:flex-row bg-white" x-data="{ role: 'admin', showPassword: false, emails: { admin: 'budi.santoso@medinaaqsa.co.id', mandor: 'hendra.wijaya@medinaaqsa.co.id', owner: 'ahmad.rasyid@medinaaqsa.co.id' } }">
    <!-- Panel Kiri: Form Login -->
    <div class="w-full lg:w-[43%] xl:w-[40%] min-h-screen flex flex-col justify-between px-8 sm:px-12 py-8 bg-white border-r border-slate-200">
        <!-- Brand Header -->
        <div class="flex items-center gap-3">
            <img src="{{ asset('assets/images/logo/medina-logo.png') }}" alt="Logo PT. Medina Aqsa Arthatama" class="h-9 w-auto object-contain shrink-0">
            <div class="flex flex-col leading-tight">
                <span class="font-title text-sm font-bold text-[#0B4DA2]">PT. Medina Aqsa Arthatama</span>
                <span class="font-body text-xs text-slate-500">Developer &amp; Manajemen Properti</span>
            </div>
        </div>

        <!-- Form Area -->
        <div class="w-full max-w-md mx-auto my-10">
            <div class="w-7 h-0.5 bg-[#9B1B20] mb-4"></div>
            <h1 class="font-headline text-3xl font-bold text-slate-900 leading-tight">
                Sistem Monitoring<br>Material &amp; MRP
            </h1>
            <p class="mt-2 font-body text-sm text-slate-500">
                Masuk sesuai hak akses Anda (Admin, Mandor, atau Owner)
            </p>

            <form action="{{ route('login.submit') }}" method="POST" novalidate data-medina-validate class="mt-6 flex flex-col gap-5">
                @csrf
                <input type="hidden" name="role" :value="role">

                <!-- Peran Akses Pill Switcher -->
                <div>
                    <span class="block font-label text-xs font-semibold text-slate-700 mb-2">Peran Akses</span>
                    <div class="grid grid-cols-3 p-1 rounded-full bg-slate-100 border border-slate-200">
                        <button type="button" @click="role = 'admin'; $refs.emailInput.value = emails.admin"
                                :class="role === 'admin' ? 'bg-[#0B4DA2] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                                class="py-2 rounded-full font-label text-xs font-semibold transition-all duration-150">
                            Admin
                        </button>
                        <button type="button" @click="role = 'mandor'; $refs.emailInput.value = emails.mandor"
                                :class="role === 'mandor' ? 'bg-[#0B4DA2] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                                class="py-2 rounded-full font-label text-xs font-semibold transition-all duration-150">
                            Mandor
                        </button>
                        <button type="button" @click="role = 'owner'; $refs.emailInput.value = emails.owner"
                                :class="role === 'owner' ? 'bg-[#0B4DA2] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                                class="py-2 rounded-full font-label text-xs font-semibold transition-all duration-150">
                            Owner
                        </button>
                    </div>
                </div>

                <!-- Email / Username -->
                <div>
                    <label for="email" class="block font-label text-xs font-semibold text-slate-700 mb-1.5">Email / Username</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none" aria-hidden="true">person</span>
                        <input
                            x-ref="emailInput"
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', 'budi.santoso@medinaaqsa.co.id') }}"
                            placeholder="admin@medina-arthatama.co.id"
                            data-required="Email atau username wajib diisi"
                            class="w-full pl-10 pr-3 py-2.5 rounded-lg border @error('email') border-[#9B1B20] ring-1 ring-[#9B1B20]/30 bg-red-50/30 @else border-slate-300 bg-white @enderror text-slate-900 font-body text-sm placeholder:text-slate-400 focus:border-[#0B4DA2] focus:ring-[#0B4DA2]"
                        >
                    </div>
                    @error('email')
                        <p class="text-xs text-[#9B1B20] mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label for="password" class="block font-label text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none" aria-hidden="true">lock</span>
                        <input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            value="Medina2026"
                            placeholder="Masukkan kata sandi"
                            data-required="Kata sandi wajib diisi"
                            class="w-full pl-10 pr-10 py-2.5 rounded-lg border @error('password') border-[#9B1B20] ring-1 ring-[#9B1B20]/30 bg-red-50/30 @else border-slate-300 bg-white @enderror text-slate-900 font-body text-sm placeholder:text-slate-400 focus:border-[#0B4DA2] focus:ring-[#0B4DA2]"
                        >
                        <button type="button" @click="showPassword = !showPassword" aria-label="Tampilkan kata sandi"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                            <span class="material-symbols-outlined text-lg" x-text="showPassword ? 'visibility_off' : 'visibility'"></span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-[#9B1B20] mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ingat Sesi & Lupa Kata Sandi -->
                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded-full border-slate-300 text-[#0B4DA2] focus:ring-[#0B4DA2]">
                        <span>Ingat sesi saya</span>
                    </label>
                    <button type="button" onclick="window.showToast('error', 'Hubungi Administrator', 'Reset kata sandi dilakukan melalui Admin Utama PT. Medina Aqsa Arthatama.')"
                            class="font-semibold text-[#0B4DA2] hover:underline">
                        Lupa kata sandi?
                    </button>
                </div>

                <!-- Submit -->
                <button type="submit"
                        class="w-full py-3 rounded-lg bg-[#0B4DA2] hover:bg-[#083B7E] text-white font-label text-sm font-semibold shadow-sm transition-colors duration-150">
                    Masuk ke Sistem
                </button>
            </form>
        </div>

        <!-- Bottom Footer -->
        <div class="flex items-center justify-between text-xs text-slate-400 pt-4 border-t border-slate-100">
            <span>&copy; {{ date('Y') }} PT. Medina Aqsa Arthatama</span>
            <span class="font-mono">MRP v2.4</span>
        </div>
    </div>

    <!-- Panel Kanan: Foto Perumahan Full-Bleed + Overlay Konten -->
    <div class="hidden lg:flex lg:w-[57%] xl:w-[60%] relative overflow-hidden bg-slate-900">
        <img src="{{ asset('assets/images/logo/rumah-medina.jpg') }}" alt="Perumahan PT. Medina Aqsa Arthatama"
             class="absolute inset-0 w-full h-full object-cover object-center">

        <!-- Gradient Overlay agar teks putih terbaca tajam di bawah -->
        <div class="absolute inset-0 bg-gradient-to-t from-[#061835]/95 via-[#0B2A5B]/35 to-transparent"></div>

        <!-- Konten Bawah -->
        <div class="relative z-10 mt-auto w-full p-12 xl:p-16 text-white">
            <div class="w-8 h-0.5 bg-[#9B1B20] mb-4"></div>
            <h2 class="font-headline text-3xl xl:text-4xl font-bold leading-tight max-w-xl">
                Pantau Material Proyek &amp; Kendali RAB Secara Real-Time
            </h2>
            <p class="mt-3 font-body text-sm xl:text-base text-slate-200 max-w-xl leading-relaxed">
                Sinkronisasi stok kawasan, kalkulasi kebutuhan MRP otomatis, dan pelaporan pemakaian unit langsung dari lapangan.
            </p>

            <div class="mt-8 pt-6 border-t border-white/15 grid grid-cols-3 gap-6 max-w-xl">
                <div>
                    <p class="font-headline text-xl font-bold tabular-nums">3 Kawasan</p>
                    <p class="text-xs text-slate-300 mt-0.5">Terintegrasi aktif</p>
                </div>
                <div>
                    <p class="font-headline text-xl font-bold tabular-nums">48 Unit</p>
                    <p class="text-xs text-slate-300 mt-0.5">Monitoring progres RAB</p>
                </div>
                <div>
                    <p class="font-headline text-xl font-bold tabular-nums">92% Sesuai</p>
                    <p class="text-xs text-slate-300 mt-0.5">Efisiensi anggaran material</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
