<?php

namespace App\Http\Controllers;

use App\Models\StudiLanjut;
use App\Models\Dosen;
use App\Models\TataUsaha;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ============================================================
        // 🔹 Statistik Dasar
        // ============================================================
        $totalDosen = Dosen::count();
        $jumlahTataUsaha = class_exists(TataUsaha::class) ? TataUsaha::count() : 0;

        $totalStudiLanjut = StudiLanjut::whereNotNull('jenjang')->count();
        $jumlahDalam = StudiLanjut::where('lokasi', 'Dalam Negeri')->count();
        $jumlahLuar  = StudiLanjut::where('lokasi', 'Luar Negeri')->count();

        // ============================================================
        // 🔹 Status Studi Dalam & Luar Negeri
        // ============================================================
        $statusDalam = StudiLanjut::select(
                DB::raw('LOWER(status_studi) as status_studi'),
                DB::raw('COUNT(*) as total')
            )
            ->where('lokasi', 'Dalam Negeri')
            ->groupBy(DB::raw('LOWER(status_studi)'))
            ->pluck('total', 'status_studi');

        $statusLuar = StudiLanjut::select(
                DB::raw('LOWER(status_studi) as status_studi'),
                DB::raw('COUNT(*) as total')
            )
            ->where('lokasi', 'Luar Negeri')
            ->groupBy(DB::raw('LOWER(status_studi)'))
            ->pluck('total', 'status_studi');

        // ============================================================
        // 🔹 Data untuk Modal & Notifikasi
        // ============================================================
        $studiDalam = StudiLanjut::where('lokasi', 'Dalam Negeri')->orderBy('nama')->get();
        $studiLuar  = StudiLanjut::where('lokasi', 'Luar Negeri')->orderBy('nama')->get();

        $hampirHabis = StudiLanjut::whereBetween('periode_akhir', [now(), now()->addDays(7)])->get();
        $notifications = [];

        foreach ($hampirHabis as $s) {
            $tanggal = Carbon::parse($s->periode_akhir)->format('d M Y');
            $notifications[] = "Masa studi <strong>{$s->nama}</strong> akan berakhir pada {$tanggal}.";
        }

        if ($totalStudiLanjut == 0) {
            $notifications[] = "Belum ada dosen atau tendik dengan data studi lanjut.";
        }

        // ============================================================
        // 📊 Grafik Tren Mulai & Sedang Studi per Tahun
        // ============================================================
        $tahunMulaiTerkecil = StudiLanjut::min(DB::raw('YEAR(periode_awal)')) ?? date('Y') - 5;
        $tahunMulaiTerbesar = StudiLanjut::max(DB::raw('YEAR(periode_awal)')) ?? date('Y');
        $tahun = range($tahunMulaiTerkecil, $tahunMulaiTerbesar);

        $jumlahMulaiStudi = [];
        $jumlahSedangStudi = [];
        $dosenMulaiPerTahun = [];
        $dosenSedangPerTahun = [];

        foreach ($tahun as $y) {
            // Dosen/Tendik yang mulai studi tahun ini
            $mulai = StudiLanjut::with('dosen:id,nama')
                ->whereYear('periode_awal', $y)
                ->get()
                ->map(fn($item) => [
                    'id' => $item->dosen->id ?? null,
                    'nama' => $item->dosen->nama ?? $item->nama
                ]);

            // Dosen/Tendik yang sedang studi pada tahun ini
            $sedang = StudiLanjut::with('dosen:id,nama')
                ->whereYear('periode_awal', '<=', $y)
                ->where(function ($q) use ($y) {
                    $q->whereYear('periode_akhir', '>=', $y)
                      ->orWhereNull('periode_akhir');
                })
                ->get()
                ->map(fn($item) => [
                    'id' => $item->dosen->id ?? null,
                    'nama' => $item->dosen->nama ?? $item->nama
                ]);

            $jumlahMulaiStudi[] = $mulai->count();
            $jumlahSedangStudi[] = $sedang->count();
            $dosenMulaiPerTahun[(string)$y] = $mulai;
            $dosenSedangPerTahun[(string)$y] = $sedang;
        }

        // Dummy data untuk antisipasi kosong
        if (array_sum($jumlahMulaiStudi) == 0) $jumlahMulaiStudi = [1, 2, 3, 4, 5];
        if (array_sum($jumlahSedangStudi) == 0) $jumlahSedangStudi = [2, 3, 4, 5, 6];

        // ============================================================
        // 🔹 Komposisi Jabatan Fungsional
        // ============================================================
        $jafungCounts = Dosen::select('jabatan', DB::raw('count(*) as total'))
            ->groupBy('jabatan')
            ->pluck('total', 'jabatan');

        $jafungPercentages = [];
        foreach ($jafungCounts as $jabatan => $count) {
            $jafungPercentages[$jabatan] = round(($count / max($totalDosen, 1)) * 100, 1);
        }

        // ============================================================
        // 🎓 Total Studi Lanjut Aktif (Realtime)
        // ============================================================
        $tahunSekarang = now()->year;
        $totalStudiAktif = StudiLanjut::whereYear('periode_awal', '<=', $tahunSekarang)
            ->where(function ($q) use ($tahunSekarang) {
                $q->whereYear('periode_akhir', '>=', $tahunSekarang)
                  ->orWhereNull('periode_akhir');
            })
            ->where('status_studi', 'Aktif')
            ->count();

        // ============================================================
        // 🔁 Kirim ke View
        // ============================================================
        return view('dashboard.index', compact(
            'totalDosen',
            'jumlahTataUsaha',
            'totalStudiLanjut',
            'jumlahDalam',
            'jumlahLuar',
            'statusDalam',
            'statusLuar',
            'studiDalam',
            'studiLuar',
            'notifications',
            'tahun',
            'jumlahMulaiStudi',
            'jumlahSedangStudi',
            'dosenMulaiPerTahun',
            'dosenSedangPerTahun',
            'jafungCounts',
            'jafungPercentages',
            'totalStudiAktif'
        ));
    }

    // ============================================================
    // 🔹 API untuk Update Realtime Studi Aktif
    // ============================================================
    public function getStudiLanjutAktif()
    {
        $tahunSekarang = now()->year;

        $totalStudiAktif = StudiLanjut::whereYear('periode_awal', '<=', $tahunSekarang)
            ->where(function ($q) use ($tahunSekarang) {
                $q->whereYear('periode_akhir', '>=', $tahunSekarang)
                  ->orWhereNull('periode_akhir');
            })
            ->count();

        return response()->json([
            'tahun' => $tahunSekarang,
            'total' => $totalStudiAktif
        ]);
    }
}
