<?php

namespace App\Imports;

use App\Models\Dosen;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DosenImport implements ToModel, WithHeadingRow
{
    //  Kalau HeadingRowFormatter tidak ada, ini otomatis pake header baris pertama
    public function headingRow(): int
    {
        return 1;
    }

    public function model(array $row)
    {
        //  Normalisasi semua header (lowercase, hapus simbol)
        $normalized = [];
        foreach ($row as $key => $value) {
            $key = strtolower(trim($key));
            $key = str_replace([' ', '.', '-', '(', ')'], '_', $key);
            $normalized[$key] = $value;
        }

        //  Mapping alternatif header yang berbeda nama
        $map = [
            'jurusan' => ['jurusan', 'program_studi', 'prodi', 'programstudy', 'programstudi'],
            'asal_pt' => ['asal_pt', 'asal_perguruan_tinggi', 'asal_universitas', 'asal_ptn'],
        ];

        foreach ($map as $target => $aliases) {
            foreach ($aliases as $alias) {
                if (isset($normalized[$alias]) && !isset($normalized[$target])) {
                    $normalized[$target] = $normalized[$alias];
                }
            }
        }

        //  Skip baris kosong
        if (empty($normalized['nama'])) {
            return null;
        }

        // Simpan ke database
        return new Dosen([
            'nama' => $normalized['nama'] ?? null,
            'nip' => $normalized['nip'] ?? null,
            'nidn' => $normalized['nidn'] ?? null,
            'golongan' => $normalized['golongan'] ?? null,
            'tmt_golongan' => $normalized['tmt_golongan'] ?? null,
            'masa_kerja' => $normalized['masa_kerja'] ?? null,
            'tmt_pns' => $normalized['tmt_pns'] ?? null,
            'tmt_pensiun' => $normalized['tmt_pensiun'] ?? null,
            'jabatan' => $normalized['jabatan'] ?? null,
            'tmt_jabatan' => $normalized['tmt_jabatan'] ?? null,
            'jurusan' => $normalized['jurusan'] ?? null,
            'homebase' => $normalized['homebase'] ?? null,
            'status' => $normalized['status'] ?? 'Aktif',
            'tempat_lahir' => $normalized['tempat_lahir'] ?? null,
            'tanggal_lahir' => $normalized['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $normalized['jenis_kelamin'] ?? null,
            'agama' => $normalized['agama'] ?? null,
            'alamat' => $normalized['alamat'] ?? null,
            'telepon' => $normalized['telepon'] ?? null,
            'email' => $normalized['email'] ?? null,
            'status_pegawai' => $normalized['status_pegawai'] ?? null,
            'unit_kerja' => $normalized['unit_kerja'] ?? null,
            'fakultas' => $normalized['fakultas'] ?? null,
            'pendidikan_terakhir' => $normalized['pendidikan_terakhir'] ?? null,
            'bidang_studi' => $normalized['bidang_studi'] ?? null,
            'asal_pt' => $normalized['asal_pt'] ?? null,
            'tahun_lulus' => $normalized['tahun_lulus'] ?? null,
            'no_sk_jabatan' => $normalized['no_sk_jabatan'] ?? null,
            'sinta' => $normalized['sinta'] ?? null,
        ]);
    }
}
