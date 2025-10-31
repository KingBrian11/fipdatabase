<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudiLanjut extends Model
{
    use HasFactory;

    protected $table = 'studi_lanjut';

    protected $fillable = [
        'nama',
        'nip',
        'golongan',
        'unit_kerja',
        'jenis_studi',
        'jenjang',
        'status_studi',
        'lokasi',
        'tempat_studi',
        'bidang_studi',
        'periode_awal',
        'periode_akhir',
        'tugas_belajar_sk_exist',
        'tugas_belajar_sk_nomor',
        'tugas_belajar_sk_path',
        'izin_belajar_exist',
        'izin_belajar_nomor',
        'izin_belajar_path',
        'sumber_biaya',
        'progress',
        'progress_november_2024',
    ];

    protected $casts = [
        'progress' => 'string',
        'progress_november_2024' => 'string',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            $unit = strtolower($model->unit_kerja);

            $prodiDosen = [
                'administrasi pendidikan',
                'bimbingan dan konseling',
                'pendidikan khusus',
                'pendidikan masyarakat',
                'psikologi',
                'perpustakaan dan sains informasi',
                'teknologi pendidikan dan pengembangan kurikulum',
                'pedagogik',
                'pendidikan guru pendidikan anak usia dini',
                'pendidikan guru sekolah dasar'
            ];

            // Jika termasuk salah satu prodi → Dosen
            if (in_array($unit, $prodiDosen)) {
                $model->kategori = 'Dosen';
            }
            // Jika diawali "prodi " atau termasuk unit administratif → Tendik
            elseif (
                str_starts_with($unit, 'prodi ') ||
                str_contains($unit, 'kepegawaian') ||
                str_contains($unit, 'keuangan') ||
                str_contains($unit, 'umum') ||
                str_contains($unit, 'akademik') ||
                str_contains($unit, 'kearsipan')
            ) {
                $model->kategori = 'Tendik';
            } 
            // Default: tetap Dosen
            else {
                $model->kategori = 'Dosen';
            }
        });
    }

    // 🧩 Tambahkan relasi ke model Dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip', 'nip');
    }
}
