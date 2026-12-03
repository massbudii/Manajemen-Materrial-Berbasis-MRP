@extends('layouts.app')

@section('title', 'Master Tipe Unit')
@section('page_title', 'Master Tipe Unit Rumah')
@section('page_subtitle', 'Referensi tipe rumah sebagai dasar perhitungan Standar RAB per unit')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

<div class="medina-card overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <input type="text" placeholder="Cari nama tipe unit..." class="medina-input w-64">

        @if($isAdmin)
            <button type="button" onclick="openMedinaModal('modalTipeUnit')" class="btn-medina-primary">
                <iconify-icon icon="heroicons-outline:plus" class="text-base"></iconify-icon>
                <span>Tambah Tipe Unit</span>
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
                    <th>Nama Tipe</th>
                    <th>Luas Bangunan</th>
                    <th>Deskripsi</th>
                    <th>Item Standar RAB</th>
                    @if($isAdmin)
                        <th class="text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($tipeUnits as $t)
                    <tr>
                        <td class="font-bold text-slate-900">{{ $t['nama_tipe'] }}</td>
                        <td class="font-mono-num font-semibold text-slate-800">{{ $t['luas_bangunan'] }}</td>
                        <td class="text-slate-600 max-w-md">{{ $t['deskripsi'] }}</td>
                        <td><span class="badge-primary-soft">{{ $t['jumlah_rab'] }} Material</span></td>
                        @if($isAdmin)
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openMedinaModal('modalTipeUnit')" class="btn-medina-outline text-xs py-1 px-2.5">Edit</button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Tipe unit dihapus.')" class="btn-medina-danger text-xs py-1 px-2.5">Hapus</button>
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
<div id="modalTipeUnit" class="medina-modal-backdrop">
    <div class="w-full max-w-md rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-display font-bold text-slate-900">Tambah Tipe Unit</h3>
            <button type="button" onclick="closeMedinaModal('modalTipeUnit')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); closeMedinaModal('modalTipeUnit'); alert('Mode UI Dummy: Data tipe unit disimulasikan tersimpan.');" class="p-5 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Tipe</label>
                <input type="text" class="medina-input" placeholder="Tipe 45/90" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Luas Bangunan</label>
                <input type="text" class="medina-input" placeholder="45 m²" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea rows="3" class="medina-textarea" placeholder="Spesifikasi ringkas tipe rumah..."></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeMedinaModal('modalTipeUnit')" class="btn-medina-outline">Batal</button>
                <button type="submit" class="btn-medina-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
