<!DOCTYPE html>
<html lang="id" dir="ltr" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Monitoring Material & MRP | PT. Medina Aqsa Arthatama</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/logo/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/rt-plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/medina-theme.css') }}">
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-5xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Brand Hero Panel (Adapted from referensi_stich/login_sistem_monitoring_material_mrp) -->
        <div class="lg:col-span-5 p-8 sm:p-10 flex flex-col justify-between text-white" style="background: linear-gradient(155deg, #0B4DA2 0%, #07336D 100%);">
            <div>
                <div class="inline-flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 border border-white/25 text-xl font-display font-extrabold">
                        M
                    </div>
                    <div>
                        <p class="text-base font-display font-bold tracking-tight">PT. Medina Aqsa Arthatama</p>
                        <p class="text-xs text-blue-100">Sistem Monitoring Material &amp; MRP</p>
                    </div>
                </div>

                <h2 class="mt-8 text-2xl font-display font-bold leading-snug">
                    Pantau Material Proyek &amp; Kendali RAB Secara Real-Time
                </h2>
                <p class="mt-3 text-sm text-blue-100 leading-relaxed">
                    Kelola arus stok material kawasan, pencatatan pemakaian harian per unit rumah, serta rekomendasi order berbasis batas stok minimum dan Lead Time pemasok.
                </p>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-white/10 border border-white/15 p-3.5">
                        <p class="text-[11px] text-blue-100 uppercase tracking-wider font-semibold">Kawasan Aktif</p>
                        <p class="mt-1 text-xl font-mono-num font-bold">2 Proyek</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 p-3.5">
                        <p class="text-[11px] text-blue-100 uppercase tracking-wider font-semibold">Unit Berjalan</p>
                        <p class="mt-1 text-xl font-mono-num font-bold">12 Unit</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 space-y-2 border-t border-white/15 pt-5 text-xs text-blue-100">
                <div class="flex items-center gap-2">
                    <iconify-icon icon="heroicons-outline:check-circle" class="text-base text-emerald-300"></iconify-icon>
                    <span>Hierarki Kawasan &rarr; Blok &rarr; Unit Rumah</span>
                </div>
                <div class="flex items-center gap-2">
                    <iconify-icon icon="heroicons-outline:check-circle" class="text-base text-emerald-300"></iconify-icon>
                    <span>Status Pengadaan Tegas: Stok Aman &amp; Wajib Order</span>
                </div>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <span class="badge-primary-soft mb-2">Portal Internal</span>
                <h1 class="text-2xl font-display font-bold text-slate-900">Sistem Monitoring Material &amp; MRP</h1>
                <p class="mt-1 text-sm text-slate-500">Masuk menggunakan akun aktif yang terdaftar di sistem.</p>
            </div>

            <form action="{{ route('dashboard') }}" method="GET" class="space-y-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="admin@medina.co.id" placeholder="nama@medina.co.id" class="medina-input" required>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" id="password" name="password" value="Medina2026" placeholder="••••••••" class="medina-input" required>
                    <p class="mt-1.5 text-[11px] text-slate-400">
                        Keamanan login: maksimal 3 kali percobaan gagal per 30 detik. Hanya akun berstatus aktif yang diizinkan masuk.
                    </p>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-medina-primary w-full py-2.5 text-sm">
                        <iconify-icon icon="heroicons-outline:login" class="text-base"></iconify-icon>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </div>
            </form>

            <!-- Quick Role Preview Switcher (Tahap 1 UI Dummy) -->
            <div class="mt-7 border-t border-slate-100 pt-5">
                <p class="text-xs font-semibold text-slate-500 mb-2.5">Uji Tampilan Berdasarkan Peran (Mode Preview UI):</p>
                <div class="grid grid-cols-3 gap-2">
                    <a href="{{ route('ui.switch_role', ['role' => 'admin', 'redirect' => 'dashboard']) }}" class="btn-medina-outline text-xs py-2 justify-center">
                        Admin Proyek
                    </a>
                    <a href="{{ route('ui.switch_role', ['role' => 'mandor', 'redirect' => 'dashboard']) }}" class="btn-medina-outline text-xs py-2 justify-center">
                        Mandor Lapangan
                    </a>
                    <a href="{{ route('ui.switch_role', ['role' => 'owner', 'redirect' => 'dashboard']) }}" class="btn-medina-outline text-xs py-2 justify-center">
                        Owner (Read-Only)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/iconify.js') }}"></script>
</body>
</html>
