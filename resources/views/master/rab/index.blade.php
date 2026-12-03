@extends('layouts.app')

@section('title', 'Standar RAB per Tipe Unit')
@section('page_title', 'Standar RAB per Tipe Unit')
@section('page_subtitle', 'Daftar standar kebutuhan material per 1 unit rumah sebagai acuan kontrol pemakaian')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

<div class="medina-card overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <select class="medina-select w-56">
                <option value="">Semua Tipe Unit</option>
                <option>Tipe 36/72</option>
                <option>Tipe 45/90</option>
                <option>Tipe 54/105</option>
            </select>
            <input type="text" placeholder="Cari material..." class="medina-input w-52">
        </div>

        @if($isAdmin)
            <button type="button" onclick="openMedinaModal('modalRab')" class="btn-medina-primary">
                <iconify-icon icon="heroicons-outline:plus" class="text-base"></iconify-icon>
                <span>Tambah Item Standar RAB</span>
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
                    <th>Tipe Unit</th>
                    <th>Kode Material</th>
                    <th>Nama Material</th>
                    <th class="text-right">Jumlah Standar RAB</th>
                    <th>Satuan</th>
                    @if($isAdmin)
                        <th class="text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($rabItems as $r)
                    <tr>
                        <td class="font-bold text-slate-900">{{ $r['tipe_unit'] }}</td>
                        <td class="font-mono-num font-semibold" style="color:#0B4DA2;">{{ $r['kode_material'] }}</td>
                        <td class="text-slate-800">{{ $r['nama_material'] }}</td>
                        <td class="text-right font-mono-num font-bold text-slate-900">{{ number_format($r['jumlah_standar'], 0, ',', '.') }}</td>
                        <td class="text-slate-600">{{ $r['satuan'] }}</td>
                        @if($isAdmin)
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openMedinaModal('modalRab')" class="btn-medina-outline text-xs py-1 px-2.5">Edit</button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Item RAB dihapus.')" class="btn-medina-danger text-xs py-1 px-2.5">Hapus</button>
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
<div id="modalRab" class="medina-modal-backdrop">
    <div class="w-full max-w-md rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-display font-bold text-slate-900">Tambah Item Standar RAB</h3>
            <button type="button" onclick="closeMedinaModal('modalRab')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); closeMedinaModal('modalRab'); alert('Mode UI Dummy: Item Standar RAB disimulasikan tersimpan.');" class="p-5 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Unit</label>
                <select class="medina-select" required>
                    <option>Tipe 36/72</option>
                    <option>Tipe 45/90</option>
                    <option>Tipe 54/105</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Material</label>
                <select class="medina-select" required>
                    <option>Semen Portland 50kg (Zak)</option>
                    <option>Besi Beton 10mm (Batang)</option>
                    <option>Bata Ringan Hebel (m³)</option>
                    <option>Pasir Cor (m³)</option>
                    <option>Keramik Lantai 40x40 (Dus)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Standar per 1 Unit</label>
                <input type="number" step="0.01" min="0.01" class="medina-input font-mono-num" placeholder="120" required>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeMedinaModal('modalRab')" class="btn-medina-outline">Batal</button>
                <button type="submit" class="btn-medina-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
