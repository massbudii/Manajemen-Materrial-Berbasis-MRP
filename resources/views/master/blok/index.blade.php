@extends('layouts.app')

@section('title', 'Master Blok')
@section('page_title', 'Master Blok Perumahan')
@section('page_subtitle', 'Pengelompokan blok bangunan yang terhubung ke setiap kawasan proyek')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

<div class="medina-card overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <select class="medina-select w-60">
                <option value="">Semua Kawasan</option>
                <option>Medina Residence 1 — Cileunyi</option>
                <option>Medina Residence 2 — Jatinangor</option>
            </select>
            <input type="text" placeholder="Cari nama blok..." class="medina-input w-48">
        </div>

        @if($isAdmin)
            <button type="button" onclick="openMedinaModal('modalBlok')" class="btn-medina-primary">
                <iconify-icon icon="heroicons-outline:plus" class="text-base"></iconify-icon>
                <span>Tambah Blok (Relasi Kawasan)</span>
            </button>
        @else
            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                <iconify-icon icon="heroicons-outline:eye" class="text-sm"></iconify-icon>
                <span>Mode Pantau (Read-Only)</span>
            </span>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="medina-table">
            <thead>
                <tr>
                    <th>Kawasan (Relasi)</th>
                    <th>Kode Kawasan</th>
                    <th>Nama Blok</th>
                    <th>Jumlah Unit</th>
                    @if($isAdmin)
                        <th class="text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($bloks as $b)
                    <tr>
                        <td class="font-semibold text-slate-900">{{ $b['kawasan'] }}</td>
                        <td class="font-mono-num font-semibold" style="color:#0B4DA2;">{{ $b['kode_kawasan'] }}</td>
                        <td class="font-bold text-slate-900">{{ $b['nama_blok'] }}</td>
                        <td class="font-mono-num text-slate-700">{{ $b['jumlah_unit'] }} Unit</td>
                        @if($isAdmin)
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openMedinaModal('modalBlok')" class="btn-medina-outline text-xs py-1 px-2.5">Edit</button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Data blok dihapus.')" class="btn-medina-danger text-xs py-1 px-2.5">Hapus</button>
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($isAdmin)
<div id="modalBlok" class="medina-modal-backdrop">
    <div class="w-full max-w-md rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-display font-bold text-slate-900">Tambah Blok (Relasi Kawasan)</h3>
            <button type="button" onclick="closeMedinaModal('modalBlok')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); closeMedinaModal('modalBlok'); alert('Mode UI Dummy: Data blok disimulasikan tersimpan.');" class="p-5 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kawasan</label>
                <select class="medina-select" required>
                    <option>Medina Residence 1 — Cileunyi</option>
                    <option>Medina Residence 2 — Jatinangor</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Blok</label>
                <input type="text" class="medina-input" placeholder="Contoh: Blok C" required>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeMedinaModal('modalBlok')" class="btn-medina-outline">Batal</button>
                <button type="submit" class="btn-medina-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
