<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosen';

    protected $fillable = [
        'nama',
        'nip',
        'nidn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'telepon',
        'email',
        'status_pegawai',
        'tmt_pns',
        'golongan',
        'tmt_golongan',
        'masa_kerja',
        'tmt_pensiun',
        'unit_kerja',
        'fakultas',
        'jurusan',
        'homebase',
        'status',
        'jabatan',
        'tmt_jabatan',
        'pendidikan_terakhir',
        'bidang_studi',
        'asal_pt',
        'tahun_lulus',
        'no_sk_jabatan',
        'sinta',
    ];

    // 🕓 otomatis ubah ke instance Carbon (biar mudah diformat)
    protected $casts = [
        'tanggal_lahir' => 'date',
        'tmt_pns' => 'date',
        'tmt_golongan' => 'date',
        'tmt_pensiun' => 'date',
        'tmt_jabatan' => 'date',
    ];

    // 🟢 accessor contoh (opsional) – ubah format tanggal lahir
    public function getTanggalLahirFormattedAttribute()
    {
        return $this->tanggal_lahir
            ? Carbon::parse($this->tanggal_lahir)->format('d M Y')
            : '-';
    }

    

}
