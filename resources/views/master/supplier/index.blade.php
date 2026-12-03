@extends('layouts.app')

@section('title', 'Master Data Supplier')
@section('page_title', 'Master Data Supplier')
@section('page_subtitle', 'Daftar pemasok material konstruksi dengan perlindungan enkripsi kontak dan alamat')

@section('content')
@php $isAdmin = ($activeRole ?? session('ui_role', 'admin')) === 'admin'; @endphp

<div class="medina-card overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <input type="text" placeholder="Cari nama supplier..." class="medina-input w-64">
            <select class="medina-select w-40">
                <option value="">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        @if($isAdmin)
            <button type="button" onclick="openMedinaModal('modalSupplier')" class="btn-medina-primary">
                <iconify-icon icon="heroicons-outline:plus" class="text-base"></iconify-icon>
                <span>Tambah Supplier Baru</span>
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
                    <th>Nama Supplier</th>
                    <th>No. HP (Terenkripsi)</th>
                    <th>Alamat Supplier (Terenkripsi)</th>
                    <th>Status</th>
                    @if($isAdmin)
                        <th class="text-right">Kontrol Status &amp; Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $s)
                    <tr>
                        <td class="font-bold text-slate-900">{{ $s['nama_supplier'] }}</td>
                        <td class="font-mono-num text-slate-700 whitespace-nowrap">{{ $s['no_hp'] }}</td>
                        <td class="text-slate-600">{{ $s['alamat_supplier'] }}</td>
                        <td>
                            @if($s['status'] === 'aktif')
                                <span class="badge-stok-aman">Aktif</span>
                            @else
                                <span class="badge-danger-soft">Nonaktif</span>
                            @endif
                        </td>
                        @if($isAdmin)
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openMedinaModal('modalSupplier')" class="btn-medina-outline text-xs py-1 px-2.5">Edit</button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Status supplier diperbarui.')" class="btn-medina-outline text-xs py-1 px-2.5">
                                        {{ $s['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                    <button type="button" onclick="alert('Mode UI Dummy: Supplier dihapus.')" class="btn-medina-danger text-xs py-1 px-2.5">Hapus</button>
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
<div id="modalSupplier" class="medina-modal-backdrop">
    <div class="w-full max-w-md rounded-xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-display font-bold text-slate-900">Tambah Supplier Baru</h3>
            <button type="button" onclick="closeMedinaModal('modalSupplier')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); closeMedinaModal('modalSupplier'); alert('Mode UI Dummy: Data supplier disimulasikan tersimpan.');" class="p-5 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Supplier</label>
                <input type="text" class="medina-input" placeholder="TB. Sinar Jaya Abadi" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / Telepon</label>
                <input type="text" class="medina-input font-mono-num" placeholder="0812-xxxx-xxxx" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Supplier</label>
                <textarea rows="3" class="medina-textarea" placeholder="Alamat lengkap gudang/toko supplier..." required></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeMedinaModal('modalSupplier')" class="btn-medina-outline">Batal</button>
                <button type="submit" class="btn-medina-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
