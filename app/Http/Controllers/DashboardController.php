<?php

namespace App\Http\Controllers;

use App\Models\KodeKlasifikasi;
use App\Models\Pegawai;
use App\Models\Surat;
use App\Models\WilayahKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $currentYear = Carbon::now()->year;

        $yearExpression = DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%Y', tanggal_surat) AS INTEGER)"
            : 'YEAR(tanggal_surat)';

        $availableYears = Surat::visibleTo($user)
            ->select(DB::raw("{$yearExpression} as tahun"))
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->filter()
            ->map(fn ($y) => (int) $y)
            ->push($currentYear)
            ->unique()
            ->sortDesc()
            ->values();

        $tahunParam = $request->query('tahun');
        $selectedYear = ($tahunParam && ctype_digit((string) $tahunParam)) ? (int) $tahunParam : null;
        $chartYear = $selectedYear ?? $currentYear;

        $suratScope = function () use ($user, $selectedYear) {
            $q = Surat::visibleTo($user);
            if ($selectedYear !== null) {
                $q->whereYear('tanggal_surat', $selectedYear);
            }
            return $q;
        };

        // General Counts
        $totalSurat = $suratScope()->count();
        $totalMasuk = $suratScope()->where('jenis_surat', 'Masuk')->count();
        $totalKeluar = $suratScope()->where('jenis_surat', 'Keluar')->count();
        $totalLembar = (int) $suratScope()->sum('jumlah_hal');

        $totalWilker = WilayahKerja::count();
        $totalPegawai = Pegawai::count();
        $totalKlasifikasi = KodeKlasifikasi::count();

        // Sifat Surat Breakdown
        $sifatCounts = [
            'Biasa' => $suratScope()->where('sifat_surat', 'Biasa')->count(),
            'Terbatas' => $suratScope()->where('sifat_surat', 'Terbatas')->count(),
            'Rahasia' => $suratScope()->where('sifat_surat', 'Rahasia')->count(),
            'Sangat Rahasia' => $suratScope()->where('sifat_surat', 'Sangat Rahasia')->count(),
        ];

        // Tingkat Perkembangan Breakdown
        $tingkatCounts = [
            'Asli' => $suratScope()->where('tingkat_perkembangan', 'Asli')->count(),
            'Copy' => $suratScope()->where('tingkat_perkembangan', 'Copy')->count(),
            'Salinan' => $suratScope()->where('tingkat_perkembangan', 'Salinan')->count(),
        ];

        // Wilayah Kerja distribution
        $wilayahDistribution = WilayahKerja::withCount(['surats' => function ($q) use ($user, $selectedYear) {
            $q->visibleTo($user);
            if ($selectedYear !== null) {
                $q->whereYear('tanggal_surat', $selectedYear);
            }
        }])
            ->orderByDesc('surats_count')
            ->take(6)
            ->get();

        // Monthly trends for selected/current year
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyMasuk = array_fill(1, 12, 0);
        $monthlyKeluar = array_fill(1, 12, 0);

        $monthExpression = DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%m', tanggal_surat) AS INTEGER)"
            : 'MONTH(tanggal_surat)';

        $monthlyData = Surat::visibleTo($user)->select(
            DB::raw("{$monthExpression} as bulan"),
            'jenis_surat',
            DB::raw('count(*) as total')
        )
            ->whereYear('tanggal_surat', $chartYear)
            ->groupBy('bulan', 'jenis_surat')
            ->get();

        foreach ($monthlyData as $row) {
            $m = (int) $row->bulan;
            if ($row->jenis_surat === 'Masuk') {
                $monthlyMasuk[$m] = (int) $row->total;
            } elseif ($row->jenis_surat === 'Keluar') {
                $monthlyKeluar[$m] = (int) $row->total;
            }
        }

        // Recent Letters (latest 7)
        $recentSurats = $suratScope()->with(['wilayahKerja', 'kodeKlasifikasi', 'pegawai'])
            ->orderBy('tanggal_surat', 'desc')
            ->orderBy('id', 'desc')
            ->take(7)
            ->get();

        // Top Kode Klasifikasi distribution for Doughnut Chart
        $klasifikasiDistribution = KodeKlasifikasi::withCount(['surats' => function ($q) use ($user, $selectedYear) {
            $q->visibleTo($user);
            if ($selectedYear !== null) {
                $q->whereYear('tanggal_surat', $selectedYear);
            }
        }])
            ->orderByDesc('surats_count')
            ->take(4)
            ->get()
            ->filter(fn ($k) => $k->surats_count > 0)
            ->values();

        // Storage / Cabinet overview
        $filingCabinets = $suratScope()->select('no_filing_cabinet', DB::raw('count(*) as count'))
            ->whereNotNull('no_filing_cabinet')
            ->where('no_filing_cabinet', '!=', '')
            ->groupBy('no_filing_cabinet')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'currentYear',
            'selectedYear',
            'chartYear',
            'availableYears',
            'totalSurat',
            'totalMasuk',
            'totalKeluar',
            'totalLembar',
            'totalWilker',
            'totalPegawai',
            'totalKlasifikasi',
            'sifatCounts',
            'tingkatCounts',
            'wilayahDistribution',
            'klasifikasiDistribution',
            'months',
            'monthlyMasuk',
            'monthlyKeluar',
            'recentSurats',
            'filingCabinets'
        ));
    }

    public function panduan()
    {
        $user = auth()->user();
        $kodeKlasifikasis = KodeKlasifikasi::orderBy('kode')->get();
        $wilayahKerjas = WilayahKerja::withCount([
            'surats' => fn ($q) => $q->visibleTo($user),
            'pegawais',
        ])->orderBy('nama')->get();

        return view('panduan', compact('kodeKlasifikasis', 'wilayahKerjas'));
    }
}
