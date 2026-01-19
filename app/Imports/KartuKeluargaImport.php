<?php

namespace App\Imports;

use App\Models\TbKartuKeluarga;
use App\Models\TbPenduduk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class KartuKeluargaImport implements ToModel, WithHeadingRow
{
    public $errors = [];
    public $rows = 0;

    public function model(array $row)
    {
        $this->rows++; // Hitung baris ke berapa

        // 1. DAFTAR KOLOM WAJIB (Sesuaikan dengan header Excel)
        // Kita masukkan tgl_lahir ke sini agar dicek dulu
        $wajib = ['no_kk', 'nik', 'nama_lengkap', 'tgl_lahir', 'jenis_kelamin', 'nama_kepala_keluarga', 'alamat_dusun', 'rt_rw', 'pekerjaan', 'status_hubungan', 'nama_ibu_kandung'];

        // Cek satu per satu apakah kolom wajib ada?
        foreach ($wajib as $kolom) {
            if (!isset($row[$kolom])) {
                $this->errors[] = "Baris ke-{$this->rows}: Gagal. Kolom Wajib '{$kolom}' tidak ditemukan atau kosong. Cek Header Excel Anda.";
                return null; // Stop proses baris ini, lanjut ke baris berikutnya
            }
        }

        // 2. VALIDASI DUPLIKAT NIK (Cek Database)
        $cekPenduduk = TbPenduduk::where('nik', $row['nik'])->first();
        if ($cekPenduduk) {
            $this->errors[] = "Baris ke-{$this->rows}: Gagal import '{$row['nama_lengkap']}'. NIK {$row['nik']} sudah terdaftar.";
            return null;
        }

        // 3. KONVERSI TANGGAL (Sekarang Aman karena sudah dicek di langkah 1)
        $tgl_lahir = $row['tgl_lahir'];
        
        if (is_numeric($tgl_lahir)) {
            try {
                $tgl_lahir = Date::excelToDateTimeObject($tgl_lahir)->format('Y-m-d');
            } catch (\Exception $e) {
                $this->errors[] = "Baris ke-{$this->rows}: Format tanggal salah untuk '{$row['nama_lengkap']}'.";
                return null;
            }
        }

        // 4. PROSES SIMPAN KE DATABASE
        
        // Simpan/Cek KK
        TbKartuKeluarga::firstOrCreate(
            ['no_kk' => $row['no_kk']], 
            [
                'nama_kepala_keluarga' => $row['nama_kepala_keluarga'] ?? 'Imported Data', 
                'alamat_dusun'         => $row['alamat_dusun'] ?? '-',
                'rt_rw'                => $row['rt_rw'] ?? '-',
                'tgl_input'            => now(),
            ]
        );

        // Simpan Penduduk
        return new TbPenduduk([
            'nik'              => $row['nik'],
            'no_kk'            => $row['no_kk'],
            'nama_lengkap'     => $row['nama_lengkap'],
            'jenis_kelamin'    => $row['jenis_kelamin'],
            'tgl_lahir'        => $tgl_lahir,
            'nama_ibu_kandung' => $row['nama_ibu_kandung'] ?? '-',
            'pekerjaan'        => $row['pekerjaan'] ?? 'Lainnya',
            'status_hubungan'  => $row['status_hubungan'] ?? 'Anggota',
            'status_mutasi'    => 'hidup',
        ]);
    }

    public function getErrors()
    {
        return $this->errors;
    }
}