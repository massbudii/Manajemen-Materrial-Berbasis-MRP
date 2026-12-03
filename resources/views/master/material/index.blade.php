@extends('layouts.app')

@section('title', 'Master Data Material')
@section('page_title', 'Master Data Material')
@section('page_subtitle', 'Daftar material konstruksi beserta Batas Stok Minimum (Safety Stock), Lead Time, dan harga satuan')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

<div class="medina-card overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <input type="text" placeholder="Cari kode atau nama material..." class="medina-input w-64">
            <select class="medina-select w-40">
                <option value="">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        @if($isAdmin)
            <button type="button" onclick="openMedinaModal('modalMaterial')" class="btn-medina-primary">
                <iconify-icon icon="heroicons-outline:plus" class="text-base"></iconify-icon>
                <span>Tambah Material Baru</span>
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
                    <th>Kode</th>
                    <th>Nama Material</th>
                    <th>Satuan</th>
                    <th class="text-right">Batas Stok Minimum</th>
                    <th class="text-right">Lead Time</th>
                    <th class="text-right">Harga Satuan</th>
                    <th>Status</th>
                    @if($isAdmin)
                        <th class="text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($materials as $m)
                    <tr>
                        <td class="font-mono-num font-semibold" style="color:#0B4DA2;">{{ $m['kode_material'] }}</td>
                        <td class="font-semibold text-slate-900">{{ $m['nama_material'] }}</td>
                        <td class="text-slate-600">{{ $m['satuan'] }}</td>
                        <td class="text-right font-mono-num font-semibold text-slate-900">{{ number_format($m['safety_stock'], 0, ',', '.') }} {{ $m['satuan'] }}</td>
                        <td class="text-right font-mono-num text-slate-700">{{ $m['lead_time_hari'] }} Hari</td>
                        <td class="text-right font-mono-num text-slate-700">Rp {{ number_format($m['harga_satuan'], 0, ',', '.') }}</td>
                        <td>
                            @if($m['status'] === 'aktif')
                                <span class="badge-stok-aman">Aktif</span>
                            @else
                                <span class="badge-danger-soft">Nonaktif</span>
                            @endif
                        </td>
                        @if($isAdmin)
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openMedinaModal('modalMaterial')" class="btn-medina-outline text-xs py-1 px-2.5">Edit</button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Status material diperbarui.')" class="btn-medina-outline text-xs py-1 px-2.5">
                                        {{ $m['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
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
<div id="modalMaterial" class="medina-modal-backdrop">
    <div class="w-full max-w-lg rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-display font-bold text-slate-900">Tambah Material Baru</h3>
            <button type="button" onclick="closeMedinaModal('modalMaterial')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); closeMedinaModal('modalMaterial'); alert('Mode UI Dummy: Data material disimulasikan tersimpan.');" class="p-5 space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Material</label>
                    <input type="text" class="medina-input font-mono-num" placeholder="MAT-007" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                    <input type="text" class="medina-input" placeholder="Zak / Batang / m³" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Material</label>
                <input type="text" class="medina-input" placeholder="Semen Portland 50kg" required>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Minimum</label>
                    <input type="number" step="0.01" class="medina-input font-mono-num" placeholder="100" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lead Time (Hari)</label>
                    <input type="number" min="1" class="medina-input font-mono-num" placeholder="3" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                    <input type="number" min="0" class="medina-input font-mono-num" placeholder="68000" required>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeMedinaModal('modalMaterial')" class="btn-medina-outline">Batal</button>
                <button type="submit" class="btn-medina-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
