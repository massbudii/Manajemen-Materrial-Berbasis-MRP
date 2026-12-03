@extends('layouts.app')

@section('title', 'Data Unit Rumah & Jadwal Pembangunan')
@section('page_title', 'Data Unit Rumah & Jadwal Pembangunan')
@section('page_subtitle', 'Daftar unit rumah per blok beserta standar durasi pengerjaan 12 minggu (3 bulan)')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

<!-- KPI Strip (Adapted from referensi_stich/data_unit_rumah_jadwal_pembangunan) -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="medina-card p-4">
        <p class="text-xs font-semibold uppercase text-slate-500">Unit Berjalan</p>
        <p class="mt-1 text-2xl font-mono-num font-bold" style="color:#0B4DA2;">{{ collect($units)->where('status_pembangunan', 'berjalan')->count() }} <span class="text-xs font-sans font-medium text-slate-500">Unit</span></p>
    </div>
    <div class="medina-card p-4">
        <p class="text-xs font-semibold uppercase text-slate-500">Belum Mulai</p>
        <p class="mt-1 text-2xl font-mono-num font-bold text-slate-700">{{ collect($units)->where('status_pembangunan', 'belum_mulai')->count() }} <span class="text-xs font-sans font-medium text-slate-500">Unit</span></p>
    </div>
    <div class="medina-card p-4">
        <p class="text-xs font-semibold uppercase text-slate-500">Unit Selesai</p>
        <p class="mt-1 text-2xl font-mono-num font-bold text-emerald-700">{{ collect($units)->where('status_pembangunan', 'selesai')->count() }} <span class="text-xs font-sans font-medium text-slate-500">Unit</span></p>
    </div>
</div>

<div class="medina-card overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <select class="medina-select w-52">
                <option value="">Semua Kawasan</option>
                <option>Medina Residence 1</option>
                <option>Medina Residence 2</option>
            </select>
            <select class="medina-select w-44">
                <option value="">Semua Status</option>
                <option value="belum_mulai">Belum Mulai</option>
                <option value="berjalan">Berjalan</option>
                <option value="selesai">Selesai</option>
            </select>
            <input type="text" placeholder="Cari nomor unit..." class="medina-input w-44">
        </div>

        @if($isAdmin)
            <button type="button" onclick="openMedinaModal('modalUnit')" class="btn-medina-primary">
                <iconify-icon icon="heroicons-outline:plus" class="text-base"></iconify-icon>
                <span>Tambah Unit Rumah</span>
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
                    <th>Nomor Unit</th>
                    <th>Kawasan &amp; Blok</th>
                    <th>Tipe Rumah</th>
                    <th>Tanggal Mulai</th>
                    <th>Durasi</th>
                    <th>Tanggal Selesai</th>
                    <th>Status Pembangunan</th>
                    @if($isAdmin)
                        <th class="text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($units as $u)
                    <tr>
                        <td class="font-mono-num font-bold" style="color:#0B4DA2;">{{ $u['nomor_unit'] }}</td>
                        <td>
                            <p class="font-semibold text-slate-900">{{ $u['kawasan'] }}</p>
                            <p class="text-[11px] text-slate-500">{{ $u['blok'] }}</p>
                        </td>
                        <td class="text-slate-700">{{ $u['tipe_unit'] }}</td>
                        <td class="font-mono-num text-slate-600 whitespace-nowrap">{{ $u['tanggal_mulai'] }}</td>
                        <td class="font-mono-num text-slate-700">{{ $u['durasi_minggu'] }} Minggu</td>
                        <td class="font-mono-num text-slate-600 whitespace-nowrap">{{ $u['tanggal_selesai'] }}</td>
                        <td>
                            @if($u['status_pembangunan'] === 'berjalan')
                                <span class="badge-primary-soft">Berjalan</span>
                            @elseif($u['status_pembangunan'] === 'selesai')
                                <span class="badge-stok-aman">Selesai</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Belum Mulai</span>
                            @endif
                        </td>
                        @if($isAdmin)
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openMedinaModal('modalUnit')" class="btn-medina-outline text-xs py-1 px-2.5">Edit</button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Unit rumah dihapus.')" class="btn-medina-danger text-xs py-1 px-2.5">Hapus</button>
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
<div id="modalUnit" class="medina-modal-backdrop">
    <div class="w-full max-w-lg rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-display font-bold text-slate-900">Tambah Unit Rumah</h3>
            <button type="button" onclick="closeMedinaModal('modalUnit')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); closeMedinaModal('modalUnit'); alert('Mode UI Dummy: Data unit rumah disimulasikan tersimpan.');" class="p-5 space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Blok (Relasi Kawasan)</label>
                    <select class="medina-select" required>
                        <option>Medina Residence 1 — Blok A</option>
                        <option>Medina Residence 1 — Blok B</option>
                        <option>Medina Residence 2 — Blok C</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Unit</label>
                    <select class="medina-select" required>
                        <option>Tipe 36/72</option>
                        <option>Tipe 45/90</option>
                        <option>Tipe 54/105</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Unit</label>
                    <input type="text" class="medina-input font-mono-num" placeholder="A-05" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Durasi Pengerjaan (Minggu)</label>
                    <input type="number" value="12" min="1" class="medina-input font-mono-num" required>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai</label>
                    <input type="date" class="medina-input" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Selesai</label>
                    <input type="date" class="medina-input" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Pembangunan</label>
                <select class="medina-select">
                    <option value="belum_mulai">Belum Mulai</option>
                    <option value="berjalan" selected>Berjalan</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeMedinaModal('modalUnit')" class="btn-medina-outline">Batal</button>
                <button type="submit" class="btn-medina-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
