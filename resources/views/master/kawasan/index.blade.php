@extends('layouts.app')

@section('title', 'Master Kawasan')
@section('page_title', 'Master Kawasan')
@section('page_subtitle', 'Daftar lokasi proyek perumahan PT. Medina Aqsa Arthatama beserta status operasional')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

<!-- KPI Strip (Adapted from referensi_stich/master_kawasan_blok) -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="medina-card p-4">
        <p class="text-xs font-semibold uppercase text-slate-500">Total Kawasan</p>
        <p class="mt-1 text-2xl font-mono-num font-bold text-slate-900">{{ count($kawasans) }} <span class="text-xs font-sans font-medium text-slate-500">Lokasi</span></p>
    </div>
    <div class="medina-card p-4">
        <p class="text-xs font-semibold uppercase text-slate-500">Kawasan Aktif</p>
        <p class="mt-1 text-2xl font-mono-num font-bold text-emerald-700">{{ collect($kawasans)->where('status', 'aktif')->count() }} <span class="text-xs font-sans font-medium text-slate-500">Berjalan</span></p>
    </div>
    <div class="medina-card p-4">
        <p class="text-xs font-semibold uppercase text-slate-500">Kawasan Selesai</p>
        <p class="mt-1 text-2xl font-mono-num font-bold text-slate-700">{{ collect($kawasans)->where('status', 'selesai')->count() }} <span class="text-xs font-sans font-medium text-slate-500">Selesai</span></p>
    </div>
</div>

<div class="medina-card overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <input type="text" placeholder="Cari nama atau kode kawasan..." class="medina-input w-64">
            <select class="medina-select w-40">
                <option value="">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        @if($isAdmin)
            <button type="button" onclick="openMedinaModal('modalKawasan')" class="btn-medina-primary">
                <iconify-icon icon="heroicons-outline:plus" class="text-base"></iconify-icon>
                <span>Tambah Kawasan Baru</span>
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
                    <th>Nama Kawasan &amp; Kode</th>
                    <th>Alamat Lokasi</th>
                    <th>Total Blok &amp; Unit</th>
                    <th>Status</th>
                    @if($isAdmin)
                        <th class="text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($kawasans as $k)
                    <tr>
                        <td>
                            <p class="font-bold text-slate-900">{{ $k['nama_kawasan'] }}</p>
                            <p class="text-xs font-mono-num font-semibold" style="color:#0B4DA2;">{{ $k['kode_kawasan'] }}</p>
                        </td>
                        <td class="text-slate-600">{{ $k['lokasi'] }}</td>
                        <td class="font-mono-num text-slate-800">{{ $k['total_blok'] }} Blok &bull; {{ $k['total_unit'] }} Unit</td>
                        <td>
                            @if($k['status'] === 'aktif')
                                <span class="badge-stok-aman">Aktif</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Selesai</span>
                            @endif
                        </td>
                        @if($isAdmin)
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openMedinaModal('modalKawasan')" class="btn-medina-outline text-xs py-1 px-2.5">Edit</button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Status kawasan diperbarui.')" class="btn-medina-outline text-xs py-1 px-2.5">
                                        {{ $k['status'] === 'aktif' ? 'Tandai Selesai' : 'Aktifkan' }}
                                    </button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Kawasan dihapus.')" class="btn-medina-danger text-xs py-1 px-2.5">Hapus</button>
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
<div id="modalKawasan" class="medina-modal-backdrop">
    <div class="w-full max-w-md rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-display font-bold text-slate-900">Tambah Kawasan Baru</h3>
            <button type="button" onclick="closeMedinaModal('modalKawasan')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); closeMedinaModal('modalKawasan'); alert('Mode UI Dummy: Data kawasan disimulasikan tersimpan.');" class="p-5 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Kawasan</label>
                <input type="text" class="medina-input font-mono-num" placeholder="KWS-04" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kawasan</label>
                <input type="text" class="medina-input" placeholder="Medina Residence 3" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lokasi</label>
                <input type="text" class="medina-input" placeholder="Cileunyi, Kab. Bandung" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                <select class="medina-select">
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeMedinaModal('modalKawasan')" class="btn-medina-outline">Batal</button>
                <button type="submit" class="btn-medina-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
