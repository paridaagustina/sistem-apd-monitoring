<?php

namespace App\Http\Controllers;

use App\Models\ApdInspection;
use App\Models\ApdItem;
use App\Models\HealthCheck;
use App\Models\Worker;
use Illuminate\Support\Facades\Auth;

class ApdDashboardController extends Controller
{
    /**
     * Dashboard khusus Admin.
     */
    public function admin()
    {
        $stats = [
            'apd_items' => ApdItem::count(),
            'workers' => Worker::count(),
            'total' => ApdInspection::count(),
            'lengkap' => ApdInspection::where('status', 'lengkap')->count(),
            'tidak_lengkap' => ApdInspection::where('status', 'tidak_lengkap')->count(),
        ];

        $inspections = ApdInspection::with(['worker', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'inspections'
        ));
    }

    /**
     * Dashboard khusus Pekerja Lapangan.
     */
    public function pekerja()
    {
        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | 1. STATISTIK PEMERIKSAAN APD
        |--------------------------------------------------------------------------
        */

        $query = ApdInspection::where('user_id', $userId);

        $stats = [
            'total' => (clone $query)->count(),

            'lengkap' => (clone $query)
                ->where('status', 'lengkap')
                ->count(),

            'tidak_lengkap' => (clone $query)
                ->where('status', 'tidak_lengkap')
                ->count(),
        ];

        $inspections = ApdInspection::with('worker')
            ->where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. DAFTAR UNIT
        |--------------------------------------------------------------------------
        */

        $units = [
            'ULP Gambut',
            'ULP Ahmad Yani',
            'ULP Lambung Mangkurat',
            'ULP Banjarbaru',
            'ULP Marabahan',
            'ULP Pelaihari',
            'ULP Martapura',
        ];

                /*
        |--------------------------------------------------------------------------
        | 3. SELURUH PETUGAS AKTIF
        |--------------------------------------------------------------------------
        */

        $workers = Worker::where('is_active', true)
            ->orderBy('name')
            ->get();

        $workersFromDatabase = $workers->keyBy('name');

        $workerNames = $workers
            ->pluck('name')
            ->filter()
            ->values()
            ->all();

        $totalPetugas = $workers->count();

        /*
        |--------------------------------------------------------------------------
        | 4. DATA PEMERIKSAAN KESEHATAN HARI INI
        |--------------------------------------------------------------------------
        */

        $today = now()->toDateString();

        $healthChecksToday = HealthCheck::query()
            ->whereDate('tanggal_periksa', $today)
            ->whereIn('nama_petugas', $workerNames)
            ->get();

        // Nama petugas yang sudah diperiksa hari ini.
        $sudahDiperiksaNames = $healthChecksToday
            ->pluck('nama_petugas')
            ->filter()
            ->unique()
            ->values();

        // Petugas yang sudah diperiksa.
        $todayExaminedWorkers = $workers
            ->whereIn('name', $sudahDiperiksaNames)
            ->values();

        // Petugas yang belum diperiksa.
        $notExaminedWorkersToday = $workers
            ->whereNotIn('name', $sudahDiperiksaNames)
            ->values();

        $totalSudahDiperiksaHariIni = $todayExaminedWorkers->count();

        $totalBelumDiperiksaHariIni = $notExaminedWorkersToday->count();

        $totalPemeriksaanHariIni = $healthChecksToday->count();

        /*
        |--------------------------------------------------------------------------
        | 5. PERSENTASE PEMERIKSAAN KESEHATAN
        |--------------------------------------------------------------------------
        */

        $persenSudahDiperiksa = $totalPetugas > 0
            ? round(($totalSudahDiperiksaHariIni / $totalPetugas) * 100, 1)
            : 0;

        $persenBelumDiperiksa = $totalPetugas > 0
            ? round(($totalBelumDiperiksaHariIni / $totalPetugas) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 6. TOTAL SELURUH RIWAYAT PEMERIKSAAN KESEHATAN
        |--------------------------------------------------------------------------
        */

        $totalPemeriksaanKesehatan = HealthCheck::query()
            ->whereIn('nama_petugas', $workerNames)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 7. MONITORING KESIAPAN BEKERJA
        |--------------------------------------------------------------------------
        |
        | Mengambil pemeriksaan terbaru setiap petugas pada hari ini.
        | Jika seorang petugas diperiksa beberapa kali, hanya hasil
        | pemeriksaan terakhirnya yang dihitung.
        |
        */

        $latestHealthChecksToday = HealthCheck::query()
            ->whereDate('tanggal_periksa', $today)
            ->whereIn('nama_petugas', $workerNames)
            ->whereNotNull('nama_petugas')
            ->where('nama_petugas', '!=', '')
            ->whereIn('id', function ($subquery) use ($today, $workerNames) {
                $subquery->selectRaw('MAX(id)')
                    ->from('health_checks')
                    ->whereDate('tanggal_periksa', $today)
                    ->whereIn('nama_petugas', $workerNames)
                    ->whereNotNull('nama_petugas')
                    ->where('nama_petugas', '!=', '')
                    ->groupBy('nama_petugas');
            })
            ->get();

        // Petugas dengan kesimpulan SIAP BEKERJA.
        $totalSiapBekerja = $latestHealthChecksToday
            ->filter(function ($item) {
                return strtoupper(trim($item->kesimpulan ?? '')) === 'SIAP BEKERJA';
            })
            ->count();

        // Petugas dengan kesimpulan TIDAK DISARANKAN BEKERJA.
        $totalTidakDisarankan = $latestHealthChecksToday
            ->filter(function ($item) {
                return strtoupper(trim($item->kesimpulan ?? '')) === 'TIDAK DISARANKAN BEKERJA';
            })
            ->count();

        // Total petugas yang mempunyai kesimpulan pemeriksaan hari ini.
        $totalPetugasDenganKesimpulan = 
            $totalSiapBekerja + $totalTidakDisarankan;

        // Persentase kesiapan bekerja.
        $persenSiapBekerja = $totalPetugasDenganKesimpulan > 0
            ? round(($totalSiapBekerja / $totalPetugasDenganKesimpulan) * 100)
            : 0;

        $persenTidakDisarankan = $totalPetugasDenganKesimpulan > 0
            ? round(($totalTidakDisarankan / $totalPetugasDenganKesimpulan) * 100)
            : 0;

        // Alias agar variabel lama tetap bisa digunakan jika diperlukan.
        $totalSiapBekerjaHariIni = $totalSiapBekerja;
        $totalTidakDisarankanHariIni = $totalTidakDisarankan;
        $totalPetugasDenganKesimpulanHariIni = $totalPetugasDenganKesimpulan;
        $persenSiapBekerjaHariIni = $persenSiapBekerja;
        $persenTidakDisarankanHariIni = $persenTidakDisarankan;

        /*
        |--------------------------------------------------------------------------
        | 11. UNIT SUDAH DAN BELUM MEMERIKSA HARI INI
        |--------------------------------------------------------------------------
        */

        $unitsSudahMemeriksa = $healthChecksToday
            ->pluck('unit')
            ->filter()
            ->unique()
            ->values();

        $examinedUnits = collect($units)
            ->intersect($unitsSudahMemeriksa)
            ->values();

        $notExaminedUnits = collect($units)
            ->diff($examinedUnits)
            ->values();

        $totalUnit = count($units);

        $totalUnitSudahMemeriksa = $examinedUnits->count();

        $totalUnitBelumMemeriksa = $notExaminedUnits->count();

        /*
        |--------------------------------------------------------------------------
        | 12. TOP 5 PETUGAS PALING RUTIN DIPERIKSA
        |--------------------------------------------------------------------------
        */

        $topPetugas = HealthCheck::query()
    ->whereIn('nama_petugas', $workerNames)
    ->selectRaw('nama_petugas, COUNT(*) as total_pemeriksaan')
    ->whereNotNull('nama_petugas')
    ->groupBy('nama_petugas')
    ->orderByDesc('total_pemeriksaan')
    ->take(5)
    ->get()
    ->map(function ($item) use ($workersFromDatabase) {

        $worker = $workersFromDatabase->get($item->nama_petugas);

        $item->name = $item->nama_petugas;
        $item->photo = $worker?->photo;

        return $item;
    });

        /*
        |--------------------------------------------------------------------------
        | 13. TOP 5 UNIT PALING RUTIN MELAKUKAN PEMERIKSAAN
        |--------------------------------------------------------------------------
        */

        $topUnit = HealthCheck::query()
    ->whereIn('nama_petugas', $workerNames)
    ->selectRaw('unit, COUNT(*) as total_pemeriksaan')
    ->whereNotNull('unit')
    ->groupBy('unit')
    ->orderByDesc('total_pemeriksaan')
    ->take(5)
    ->get();

        /*
        |--------------------------------------------------------------------------
        | 14. RIWAYAT PEMERIKSAAN KESEHATAN HARI INI
        |--------------------------------------------------------------------------
        */

        $riwayatKesehatanHariIni = HealthCheck::with('user')
            ->whereDate('tanggal_periksa', $today)
            ->orderByDesc('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 15. KIRIM SELURUH DATA KE DASHBOARD PEKERJA
        |--------------------------------------------------------------------------
        */

        return view('pekerja.dashboard', compact(

            'stats',
            'inspections',

            'units',
            'totalUnit',
            'totalUnitSudahMemeriksa',
            'totalUnitBelumMemeriksa',
            'examinedUnits',
            'notExaminedUnits',

            'workers',
            'totalPetugas',

            'todayExaminedWorkers',
            'notExaminedWorkersToday',
            'totalSudahDiperiksaHariIni',
            'totalBelumDiperiksaHariIni',
            'totalPemeriksaanHariIni',

            'persenSudahDiperiksa',
            'persenBelumDiperiksa',

            'totalPemeriksaanKesehatan',

            'totalSiapBekerja',
            'totalTidakDisarankan',

            'totalSiapBekerjaHariIni',
            'totalTidakDisarankanHariIni',
            'totalPetugasDenganKesimpulanHariIni',
            'persenSiapBekerjaHariIni',
            'persenTidakDisarankanHariIni',

            'topPetugas',
            'topUnit',

            'riwayatKesehatanHariIni',
            'totalPetugas',
'workers',
'todayExaminedWorkers',
'notExaminedWorkersToday',

'totalSudahDiperiksaHariIni',
'totalBelumDiperiksaHariIni',
'totalPemeriksaanHariIni',

'persenSudahDiperiksa',
'persenBelumDiperiksa',

'totalPemeriksaanKesehatan',

'totalSiapBekerja',
'totalTidakDisarankan',
'totalPetugasDenganKesimpulan',

'persenSiapBekerja',
'persenTidakDisarankan',

'topPetugas',
'topUnit',
        ));
    }
}