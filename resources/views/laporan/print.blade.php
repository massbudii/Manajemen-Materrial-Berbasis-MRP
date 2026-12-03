<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Periodik Material — PT. Medina Aqsa Arthatama</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #F1F5F9; color: #0F172A; margin: 0; padding: 24px; font-size: 13px; }
        .toolbar { max-width: 820px; margin: 0 auto 16px auto; display: flex; justify-content: space-between; align-items: center; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: none; border: 1px solid #CBD5E1; background: #FFFFFF; color: #334155; }
        .btn-primary { background: #0B4DA2; border-color: #0B4DA2; color: #FFFFFF; }
        .paper { max-width: 820px; margin: 0 auto; background: #FFFFFF; padding: 36px 42px; border: 1px solid #E2E8F0; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06); }
        .kop-surat { display: flex; align-items: center; gap: 18px; border-bottom: 3px double #0B4DA2; padding-bottom: 14px; margin-bottom: 20px; }
        .kop-logo { height: 56px; width: auto; object-fit: contain; flex-shrink: 0; }
        .kop-text h1 { margin: 0; font-size: 19px; color: #0B4DA2; letter-spacing: 0.3px; }
        .kop-text p { margin: 3px 0 0 0; font-size: 11.5px; color: #475569; line-height: 1.4; }
        .doc-title { text-align: center; margin-bottom: 18px; }
        .doc-title h2 { margin: 0; font-size: 15px; text-transform: uppercase; letter-spacing: 0.6px; color: #0F172A; }
        .doc-title p { margin: 4px 0 0 0; font-size: 12px; color: #475569; }
        .meta-table { width: 100%; margin-bottom: 18px; font-size: 12.5px; }
        .meta-table td { padding: 3px 4px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 12px; }
        .data-table th { background: #F8FAFC; border: 1px solid #CBD5E1; padding: 8px 10px; text-align: left; color: #1E293B; font-weight: 700; }
        .data-table td { border: 1px solid #CBD5E1; padding: 7px 10px; }
        .text-right { text-align: right; }
        .status-wajib { color: #9B1B20; font-weight: 700; }
        .status-aman { color: #15803D; font-weight: 700; }
        .signatures { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 36px; text-align: center; font-size: 12px; }
        .sig-space { height: 64px; }
        .sig-name { font-weight: 700; text-decoration: underline; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none; }
            .paper { border: none; box-shadow: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('laporan.index') }}" class="btn">&larr; Kembali ke Pengajuan Laporan</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="paper">
        <div class="kop-surat">
            <img src="{{ asset('assets/images/logo/medina-logo.png') }}" alt="Logo PT. Medina Aqsa Arthatama" class="kop-logo">
            <div class="kop-text">
                <h1>PT. MEDINA AQSA ARTHATAMA</h1>
                <p>Pengembang Perumahan &amp; Properti — Divisi Pengendalian Material Proyek</p>
                <p>Jl. Raya Cileunyi No. 88, Kab. Bandung, Jawa Barat &bull; Telp: (022) 780-4521 &bull; Email: operasional@medinaaqsa.co.id</p>
            </div>
        </div>

        <div class="doc-title">
            <h2>Laporan Periodik Monitoring Material &amp; Status Stok Kawasan</h2>
            <p>Nomor Dokumen: LAP-MRP/2026/XI/00{{ $laporan['id'] }}</p>
        </div>

        <table class="meta-table">
            <tr>
                <td style="width:18%;"><strong>Kawasan Proyek</strong></td>
                <td style="width:35%;">: {{ $laporan['kawasan'] }}</td>
                <td style="width:18%;"><strong>Status Dokumen</strong></td>
                <td style="width:29%;">: <span class="status-aman">DISETUJUI</span></td>
            </tr>
            <tr>
                <td><strong>Periode Laporan</strong></td>
                <td>: {{ $laporan['periode'] }}</td>
                <td><strong>Diajukan Oleh</strong></td>
                <td>: {{ $laporan['dibuat_oleh'] }}</td>
            </tr>
            <tr>
                <td><strong>Catatan Mandor</strong></td>
                <td colspan="3">: {{ $laporan['catatan_mandor'] }}</td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:6%;">No</th>
                    <th>Kode</th>
                    <th>Nama Material</th>
                    <th>Satuan</th>
                    <th class="text-right">Total Masuk</th>
                    <th class="text-right">Total Terpakai</th>
                    <th class="text-right">Stok Kawasan</th>
                    <th class="text-right">Batas Min.</th>
                    <th>Status Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapLaporan as $idx => $r)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $r['kode'] }}</td>
                        <td>{{ $r['material'] }}</td>
                        <td>{{ $r['satuan'] }}</td>
                        <td class="text-right">{{ number_format($r['masuk'], 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($r['terpakai'], 0, ',', '.') }}</td>
                        <td class="text-right"><strong>{{ number_format($r['stok'], 0, ',', '.') }}</strong></td>
                        <td class="text-right">{{ number_format($r['safety_stock'], 0, ',', '.') }}</td>
                        <td>
                            @if($r['stok'] < $r['safety_stock'])
                                <span class="status-wajib">Wajib Order</span>
                            @else
                                <span class="status-aman">Stok Aman</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="signatures">
            <div>
                <p>Diajukan Oleh,<br>Mandor Lapangan</p>
                <div class="sig-space"></div>
                <p class="sig-name">{{ $laporan['dibuat_oleh'] }}</p>
            </div>
            <div>
                <p>Disetujui Oleh,<br>Administrator Proyek</p>
                <div class="sig-space"></div>
                <p class="sig-name">Budi Santoso</p>
            </div>
            <div>
                <p>Bandung, {{ date('d M Y') }}<br>Mengetahui, Owner</p>
                <div class="sig-space"></div>
                <p class="sig-name">Ahmad Rasyid</p>
            </div>
        </div>
    </div>
</body>
</html>
