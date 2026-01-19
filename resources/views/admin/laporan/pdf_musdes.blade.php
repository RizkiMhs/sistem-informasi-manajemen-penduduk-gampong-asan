<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hasil Musdes - Gampong Asan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .title { font-size: 14px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; }
        .subtitle { font-size: 12px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px 4px; vertical-align: middle; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .center { text-align: center; }
        .right { text-align: right; }
        .badge { 
            background-color: #e6fffa; 
            color: #047857; 
            border: 1px solid #047857; 
            padding: 2px 4px; 
            border-radius: 3px; 
            font-size: 9px;
            font-weight: bold;
        }
        .signature-section { margin-top: 40px; width: 100%; }
        .signature-box { float: right; width: 200px; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <div style="font-size: 16px; font-weight: bold;">PEMERINTAH GAMPONG ASAN</div>
        <div>Kecamatan Kota Sigli, Kabupaten Pidie, Aceh</div>
        <div style="font-style: italic; font-size: 10px; margin-top: 5px;">Alamat: Jl. Gampong Asan No. 1 Kode Pos 24114</div>
    </div>

    <div class="center">
        <div class="title">BERITA ACARA & REKAPITULASI HASIL VERIFIKASI</div>
        <div class="subtitle">DATA TERPADU SOSIAL EKONOMI (DTSEN) TAHUN {{ date('Y') }}</div>
        <div style="margin-top: 5px;">Kategori: <span style="text-decoration: underline;">LAYAK DIBANTU</span> (Telah Disetujui Geuchik)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">No. KK</th>
                <th width="25%">Kepala Keluarga</th>
                <th width="20%">Alamat / Dusun</th>
                <th width="10%">Skor</th>
                <th width="20%">Status Validasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $row)
            <tr>
                <td class="center">{{ $index + 1 }}</td>
                <td class="center">{{ $row->kartuKeluarga->no_kk }}</td>
                <td>{{ $row->kartuKeluarga->nama_kepala_keluarga }}</td>
                <td>{{ $row->kartuKeluarga->alamat_dusun }}</td>
                <td class="center" style="font-weight: bold;">{{ $row->skor_kemiskinan }}</td>
                <td class="center">
                    <span class="badge">DISETUJUI GEUCHIK</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="center" style="padding: 20px; font-style: italic; color: #777;">
                    Data belum tersedia. Belum ada usulan yang <b>Disetujui</b> oleh Geuchik.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 10px; font-size: 10px; color: #555;">
        <i>* Dokumen ini digenerate otomatis oleh Sistem Informasi Gampong Asan pada {{ date('d-m-Y H:i:s') }}.</i>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <p>Gampong Asan, {{ date('d F Y') }}</p>
            <p>Mengetahui,</p>
            <p><b>Geuchik Gampong Asan</b></p>
            <br><br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">( .................................... )</p>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>