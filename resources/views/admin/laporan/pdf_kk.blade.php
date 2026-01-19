<!DOCTYPE html>
<html>
<head>
    <title>Profil Keluarga - {{ $kk->no_kk }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .title { font-size: 16px; font-weight: bold; text-transform: uppercase; }
        .subtitle { font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background-color: #f0f0f0; }
        .no-border td { border: none; padding: 2px; }
        .foto-box { width: 100%; height: 200px; border: 1px solid #ccc; object-fit: cover; }
        .badge-layak { background-color: #ffcccc; color: #cc0000; padding: 2px 5px; font-weight: bold; }
        .badge-mampu { background-color: #ccffcc; color: #006600; padding: 2px 5px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">PEMERINTAH GAMPONG ASAN</div>
        <div class="subtitle">Kecamatan Kota Sigli, Kabupaten Pidie</div>
        <div style="margin-top: 5px; font-size: 14px; font-weight: bold;">LEMBAR PROFIL KELUARGA (DTSEN)</div>
    </div>

    <table class="no-border" style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td width="20%"><b>No. KK</b></td>
            <td width="30%">: {{ $kk->no_kk }}</td>
            <td width="20%"><b>Kepala Keluarga</b></td>
            <td width="30%">: {{ $kk->nama_kepala_keluarga }}</td>
        </tr>
        <tr>
            <td><b>Alamat</b></td>
            <td>: {{ $kk->alamat_dusun }}</td>
            <td><b>RT / RW</b></td>
            <td>: {{ $kk->rt_rw }}</td>
        </tr>
    </table>

    <div style="margin-bottom: 20px;">
        <b>A. DAFTAR ANGGOTA KELUARGA</b>
        <table>
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>L/P</th>
                    <th>Tgl Lahir</th>
                    <th>Hubungan</th>
                    <th>Pekerjaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kk->anggota as $w)
                <tr>
                    <td>{{ $w->nik }}</td>
                    <td>{{ $w->nama_lengkap }}</td>
                    <td>{{ $w->jenis_kelamin }}</td>
                    <td>{{ $w->tgl_lahir }}</td>
                    <td>Anggota</td>
                    <td>{{ $w->pekerjaan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($kk->profilEkonomi)
    <div style="margin-bottom: 20px;">
        <b>B. PROFIL SOSIAL EKONOMI</b>
        <table>
            <tr>
                <td width="25%"><b>Skor Kemiskinan</b></td>
                <td>{{ $kk->profilEkonomi->skor_kemiskinan }} Poin</td>
                <td width="25%"><b>Rekomendasi</b></td>
                <td>
                    @if($kk->profilEkonomi->rekomendasi_sistem == 'layak')
                        <span class="badge-layak">LAYAK DIBANTU</span>
                    @else
                        <span class="badge-mampu">MAMPU</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td><b>Jenis Lantai</b></td>
                <td>{{ ucfirst($kk->profilEkonomi->jenis_lantai) }}</td>
                <td><b>Aset Kendaraan</b></td>
                <td>{{ ucfirst($kk->profilEkonomi->aset_kendaraan) }}</td>
            </tr>
            <tr>
                <td><b>Jenis Dinding</b></td>
                <td>{{ ucfirst($kk->profilEkonomi->jenis_dinding) }}</td>
                <td><b>Sumber Air</b></td>
                <td>{{ $kk->profilEkonomi->sumber_air }}</td>
            </tr>
        </table>
    </div>

    <div>
        <b>C. DOKUMENTASI RUMAH</b>
        <table class="no-border">
            <tr>
                <td width="50%" align="center">
                    @if($kk->profilEkonomi->foto_rumah_depan)
                        <img src="{{ public_path('storage/' . $kk->profilEkonomi->foto_rumah_depan) }}" style="width: 300px; height: 200px; border: 1px solid #000;">
                        <br><i>Tampak Depan</i>
                    @else
                        <div style="width:300px; height:200px; border:1px dashed #999; line-height:200px; text-align:center;">Tidak Ada Foto</div>
                    @endif
                </td>
                <td width="50%" align="center">
                    @if($kk->profilEkonomi->foto_rumah_dalam)
                        <img src="{{ public_path('storage/' . $kk->profilEkonomi->foto_rumah_dalam) }}" style="width: 300px; height: 200px; border: 1px solid #000;">
                        <br><i>Bagian Dalam</i>
                    @endif
                </td>
            </tr>
        </table>
    </div>
    @else
    <div style="padding: 20px; text-align: center; border: 1px dashed red; color: red;">
        DATA SURVEY PROFIL EKONOMI BELUM DIINPUT.
    </div>
    @endif

    <div style="margin-top: 50px; text-align: right;">
        <p>Gampong Asan, {{ date('d F Y') }}</p>
        <p>Mengetahui, Geuchik Gampong</p>
        <br><br><br>
        <p><b>( .................................... )</b></p>
    </div>

</body>
</html>