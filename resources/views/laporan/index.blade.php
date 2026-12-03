@extends('layouts.app')

@section('title', 'Pengajuan Laporan Periodik')
@section('breadcrumb_parent', 'Laporan & Akun')
@section('breadcrumb_current', 'Pengajuan Laporan')
@section('search_placeholder', 'Cari laporan kawasan...')

@section('content')
@php
    $role = $activeRole ?? session('ui_role', 'admin');
    $isAdmin = $role === 'admin';
    $isMandor = $role === 'mandor';
    $isOwner = $role === 'owner';
@endphp

    <section class="flex flex-wrap items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-1 max-w-2xl">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Pengajuan Laporan Material Periodik</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                {{ $isMandor ? 'Ajukan laporan periode transaksi kawasan Anda dan cetak PDF setelah berstatus Disetujui.' : ($isAdmin ? 'Verifikasi pengajuan laporan mandor (Setujui atau Tolak) serta cetak PDF laporan yang telah disetujui.' : 'Pantau seluruh status pengajuan laporan dan cetak dokumen PDF untuk laporan berstatus Disetujui.') }}
            </p>
        </div>
        @if($isOwner)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md">visibility</span>
                <span>Mode Pantau (Read-Only)</span>
            </span>
        @endif
    </section>

    @if($isMandor)
    <!-- Form Pengajuan Laporan Baru (Khusus Mandor — referensi_stich/pengajuan_laporan_material_mandor) -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-gutter-md py-gutter-md border-b border-light-outline-variant flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-primary text-title-lg">summarize</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Ajukan Laporan Periodik Baru</h2>
        </header>
        <form novalidate data-medina-validate data-toast-success="Pengajuan laporan periodik berhasil dikirim ke Admin." data-reset-on-submit class="p-gutter-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-start">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Kawasan</span>
                <select name="kawasan_id" data-required="Pilih kawasan terlebih dahulu" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 pl-3 pr-8">
                    <option value="">-- Pilih Kawasan --</option>
                    <option value="1">Medina Residence 1 — Cileunyi</option>
                    <option value="2">Medina Residence 2 — Jatinangor</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Periode Mulai</span>
                <input type="date" name="periode_mulai" value="2026-11-16" data-required="Tanggal mulai periode wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface">Periode Selesai</span>
                <input type="date" name="periode_selesai" value="2026-11-30" data-required="Tanggal selesai periode wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-mono text-mono-md py-2 px-3">
            </label>
            <div class="pt-5">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md">send</span>
                    <span>Ajukan Laporan</span>
                </button>
            </div>
            <label class="flex flex-col gap-1 sm:col-span-2 lg:col-span-4">
                <span class="font-label text-label-sm text-light-on-surface">Catatan Mandor</span>
                <input type="text" name="catatan_mandor" placeholder="Ringkasan kondisi material dan penerimaan periode ini..." data-required="Catatan mandor wajib diisi" class="rounded border border-light-outline-variant bg-light-surface font-body text-body-sm py-2 px-3">
            </label>
        </form>
    </section>
    @endif

    <!-- Daftar Pengajuan Laporan -->
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Kawasan</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Periode</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Diajukan Oleh</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Catatan Mandor</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant">Status</th>
                        <th class="px-3 py-3.5 font-label text-label-md text-light-on-surface-variant text-right">Aksi / Cetak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach($laporans as $l)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3 py-3.5 font-title text-title-md text-light-on-surface">{{ $l['kawasan'] }}</td>
                            <td class="px-3 py-3.5 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap">{{ $l['periode'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-md text-light-on-surface">{{ $l['dibuat_oleh'] }}</td>
                            <td class="px-3 py-3.5 font-body text-body-sm text-light-on-surface-variant max-w-xs">{{ $l['catatan_mandor'] }}</td>
                            <td class="px-3 py-3.5">
                                @if($l['status'] === 'disetujui')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Disetujui</span>
                                @elseif($l['status'] === 'diajukan')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Diajukan</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($l['status'] === 'disetujui')
                                        <a href="{{ route('laporan.print', $l['id']) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-sm">
                                            <span class="material-symbols-outlined text-title-md">print</span>
                                            <span>Print PDF</span>
                                        </a>
                                    @elseif($l['status'] === 'diajukan' && $isAdmin)
                                        <button type="button" onclick="window.showToast('success', 'Laporan Disetujui', 'Laporan periode {{ $l['periode'] }} telah disetujui dan siap dicetak.')"
                                                class="px-3 py-1.5 rounded bg-emerald-600 text-white hover:bg-emerald-700 font-label text-label-sm">Setujui</button>
                                        <button type="button" onclick="window.showToast('error', 'Laporan Ditolak', 'Laporan periode {{ $l['periode'] }} ditolak untuk revisi mandor.')"
                                                class="px-3 py-1.5 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 font-label text-label-sm">Tolak</button>
                                    @else
                                        <span class="font-body text-body-sm text-light-outline">Menunggu persetujuan</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
