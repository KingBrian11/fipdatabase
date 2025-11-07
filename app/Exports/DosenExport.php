<?php

namespace App\Exports;

use App\Models\Dosen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DosenExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    private $rowNumber = 0; // 🔹 variabel untuk menyimpan nomor urut

    public function collection()
    {
        return Dosen::select([
            'nama',
            'nip',
            'nidn',
            'golongan',
            'tmt_golongan',
            'masa_kerja',
            'tmt_pns',
            'tmt_pensiun',
            'jabatan',
            'tmt_jabatan',
            'jurusan',
            'homebase',
            'status',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'agama',
            'alamat',
            'telepon',
            'email',
            'status_pegawai',
            'unit_kerja',
            'fakultas',
            'pendidikan_terakhir',
            'bidang_studi',
            'asal_pt',
            'tahun_lulus',
            'no_sk_jabatan',
            'sinta'
        ])->get();
    }

    public function headings(): array
    {
        return [
            'No', // 👈 Tambah kolom No di awal
            'Nama',
            'NIP',
            'NIDN',
            'Golongan',
            'TMT Golongan',
            'Masa Kerja',
            'TMT PNS',
            'TMT Pensiun',
            'Jabatan',
            'TMT Jabatan',
            'Program Studi',
            'Homebase',
            'Status',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Agama',
            'Alamat',
            'Telepon',
            'Email',
            'Status Pegawai',
            'Unit Kerja',
            'Fakultas',
            'Pendidikan Terakhir',
            'Bidang Studi',
            'Asal PT',
            'Tahun Lulus',
            'No SK Jabatan',
            'SINTA'
        ];
    }

    public function map($dosen): array
    {
        // 🔹 Auto increment nomor urut
        $this->rowNumber++;

        return [
            $this->rowNumber, // 👈 Nomor urut otomatis
            $dosen->nama,
            $dosen->nip,
            $dosen->nidn,
            $dosen->golongan,
            $dosen->tmt_golongan,
            $dosen->masa_kerja,
            $dosen->tmt_pns,
            $dosen->tmt_pensiun,
            $dosen->jabatan,
            $dosen->tmt_jabatan,
            $dosen->jurusan,
            $dosen->homebase,
            $dosen->status,
            $dosen->tempat_lahir,
            $dosen->tanggal_lahir ? date('d-m-Y', strtotime($dosen->tanggal_lahir)) : '',
            $dosen->jenis_kelamin,
            $dosen->agama,
            $dosen->alamat,
            $dosen->telepon,
            $dosen->email,
            $dosen->status_pegawai,
            $dosen->unit_kerja,
            $dosen->fakultas,
            $dosen->pendidikan_terakhir,
            $dosen->bidang_studi,
            $dosen->asal_pt,
            $dosen->tahun_lulus,
            $dosen->no_sk_jabatan,
            $dosen->sinta
        ];
    }

    public function title(): string
    {
        return 'Data Dosen';
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:AD1')->getFont()->setBold(true);
        $sheet->getStyle('A1:AD1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:AD1')->getAlignment()->setVertical('center');

        // Border seluruh data
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // Rata tengah kolom No
        $sheet->getStyle('A')->getAlignment()->setHorizontal('center');

        return [];
    }
}
