<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Imports\DosenImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DosenExport;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $jurusan = [
            'Administrasi Pendidikan',
            'Bimbingan dan Konseling',
            'Pendidikan Khusus',
            'Pendidikan Masyarakat',
            'Psikologi',
            'Perpustakaan dan Sains Informasi',
            'Teknologi Pendidikan dan Pengembangan Kurikulum',
            'Pedagogik',
            'Pendidikan Guru Pendidikan Anak Usia Dini',
            'Pendidikan Guru Sekolah Dasar'
        ];

        $query = Dosen::query();

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        if ($request->filled('golongan')) {
            $query->where('golongan', 'like', '%' . $request->golongan . '%');
        }

        if ($request->filled('jabatan')) {
            $query->where('jabatan', $request->jabatan);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $dosen = $query->orderBy('nama', 'asc')->paginate(13);

        // Hitung jumlah dosen per jabatan (untuk grafik)
        $jafungCounts = Dosen::select('jabatan', DB::raw('count(*) as total'))
            ->groupBy('jabatan')
            ->pluck('total', 'jabatan');

        if ($request->ajax()) {
            return view('dosen.partials.table', compact('dosen'))->render();
        }

        return view('dosen.index', compact('dosen', 'jurusan', 'jafungCounts'));
    }

    public function create()
    {
        $jurusan = [
            'Administrasi Pendidikan',
            'Bimbingan dan Konseling',
            'Pendidikan Khusus',
            'Pendidikan Masyarakat',
            'Psikologi',
            'Perpustakaan dan Sains Informasi',
            'Teknologi Pendidikan dan Pengembangan Kurikulum',
            'Pedagogik',
            'Pendidikan Guru Pendidikan Anak Usia Dini',
            'Pendidikan Guru Sekolah Dasar'
        ];

        return view('dosen.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:100',
            'nidn' => 'nullable|string|max:100',
            'golongan' => 'nullable|string|max:50',
            'tmt_golongan' => 'nullable|date',
            'masa_kerja' => 'nullable|string|max:50',
            'tmt_pns' => 'nullable|date',
            'tmt_pensiun' => 'nullable|date',
            'jabatan' => 'nullable|string|max:100',
            'tmt_jabatan' => 'nullable|date',
            'jurusan' => 'nullable|string|max:255',
            'homebase' => 'nullable|string|max:255',
            'status' => 'required|string',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:20',
            'agama' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'status_pegawai' => 'nullable|string|max:100',
            'unit_kerja' => 'nullable|string|max:255',
            'fakultas' => 'nullable|string|max:255',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'bidang_studi' => 'nullable|string|max:255',
            'asal_pt' => 'nullable|string|max:255',
            'tahun_lulus' => 'nullable|string|max:10',
            'no_sk_jabatan' => 'nullable|string|max:255',
            'sinta' => 'nullable|string|max:50',
        ]);

        // Tentukan status aktif/non-aktif otomatis
        $statusFinal = in_array($request->status, ['Pensiun', 'Tidak Aktif'])
            ? 'Non Aktif'
            : 'Aktif';

        Dosen::create($request->all() + ['status' => $statusFinal]);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan!');
    }

    public function getByJabatan($jabatan)
    {
        $dosen = Dosen::where('jabatan', $jabatan)
            ->select('id', 'nama', 'nip', 'jabatan')
            ->get();

        return response()->json($dosen);
    }

    public function edit($id)
    {
        $dosen = Dosen::findOrFail($id);
        $jurusan = [
            'Administrasi Pendidikan',
            'Bimbingan dan Konseling',
            'Pendidikan Khusus',
            'Pendidikan Masyarakat',
            'Psikologi',
            'Perpustakaan dan Sains Informasi',
            'Teknologi Pendidikan dan Pengembangan Kurikulum',
            'Pedagogik',
            'Pendidikan Guru Pendidikan Anak Usia Dini',
            'Pendidikan Guru Sekolah Dasar'
        ];

        return view('dosen.edit', compact('dosen', 'jurusan'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
    'nama' => 'required|string|max:100',
    'nip' => 'nullable|string|max:30',
    'nidn' => 'nullable|string|max:30',
    'tempat_lahir' => 'nullable|string|max:50',
    'tanggal_lahir' => 'nullable|date',
    'jenis_kelamin' => 'nullable|string|max:20',
    'agama' => 'nullable|string|max:20',
    'alamat' => 'nullable|string|max:255',
    'telepon' => 'nullable|string|max:20',
    'email' => 'nullable|email|max:100',

    // Kepegawaian
    'status_pegawai' => 'nullable|string|max:50',
    'tmt_pns' => 'nullable|date',
    'golongan' => 'nullable|string|max:50',
    'tmt_golongan' => 'nullable|date',
    'masa_kerja' => 'nullable|string|max:50',
    'unit_kerja' => 'nullable|string|max:100',
    'fakultas' => 'nullable|string|max:100',
    'jurusan' => 'nullable|string|max:100',
    'homebase' => 'nullable|string|max:100',
    'status' => 'nullable|string|max:20',
    'jabatan' => 'nullable|string|max:100',
    'tmt_jabatan' => 'nullable|date',

    // Akademik
    'pendidikan_terakhir' => 'nullable|string|max:100',
    'bidang_studi' => 'nullable|string|max:100',
    'asal_pt' => 'nullable|string|max:150',
    'tahun_lulus' => 'nullable|string|max:10',
    'no_sk_jabatan' => 'nullable|string|max:100',

    // 🔥 Ubah ini!
    'sinta' => 'nullable|string|max:255',
]);


    $dosen = Dosen::findOrFail($id);

    $data = $request->only([
        'nama', 'nip', 'nidn', 'golongan', 'tmt_golongan', 'masa_kerja',
        'tmt_pns', 'tmt_pensiun', 'jabatan', 'tmt_jabatan', 'jurusan',
        'homebase', 'status', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'agama', 'alamat', 'telepon', 'email', 'status_pegawai', 'unit_kerja',
        'fakultas', 'pendidikan_terakhir', 'bidang_studi', 'asal_pt',
        'tahun_lulus', 'no_sk_jabatan', 'sinta'
    ]);

    // Otomatis ubah status jadi Non Aktif kalau pensiun/tidak aktif
    $data['status'] = in_array($request->status, ['Pensiun', 'Tidak Aktif'])
        ? 'Non Aktif'
        : 'Aktif';

    $dosen->update($data);

    return redirect()->route('dosen.show', $dosen->id)
        ->with('success', 'Data dosen berhasil diperbarui!');
}


    public function destroy($id)
    {
        $dosen = Dosen::findOrFail($id);
        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus!');
    }

    public function show($id)
    {
        $dosen = Dosen::findOrFail($id);
        return view('dosen.show', compact('dosen'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new DosenImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data dosen berhasil diimport!');
    }

    public function export()
    {
        return Excel::download(new DosenExport, 'data_dosen.xlsx');
    }
}
