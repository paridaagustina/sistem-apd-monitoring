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
        | 3. DAFTAR 30 PETUGAS ULP GAMBUT
        |--------------------------------------------------------------------------
        */

        $petugasGambut = [
            'MUHAMMAD PAISAL ALPARISI',
            'SAMSIR NUR ALAM',
            'ALPI YANOOR',
            'RAHMADI',
            'TRIYONO',
            'MUHAMMAD NOFIE',
            'FAUZI',
            'IMAN SAPUTRA',
            'FAHRIANNOR',
            'MASRI',
            'NANANG ISWAHYUDI',
            'MAKSUM',
            'AGUS SUGIYONO',
            'HANDOYO SAPUTRO',
            'IWAN HARTONO',
            'SUBHAN RAMADHAN PRATAMA',
            'AHMAD RIFANI',
            'HENDRA',
            'MUHAMAD RENALDI',
            'AKHMAD KAMAL FAHRIYANUR',
            'AHMAD ANSOR',
            'SLAMET SETIAWAN',
            'MUHAMMAD KHALILUR RAHMAN',
            'SUKMA KELANA PUTRA',
            'ARJUN PRASETYO W',
            'MUHAMMAD AGUS RIDANI',
            'ABDUL MAJID',
            "MUHAMMAD RAPI'I AKBAR",
            'ASTIMAWANTO',
            'DWI PUSPITA SARI',
        ];

        /*
        |--------------------------------------------------------------------------
        | 4. DATA PETUGAS UNTUK DASHBOARD
        |--------------------------------------------------------------------------
        */

        $workersFromDatabase = Worker::get()->keyBy('name');

        $workers = collect($petugasGambut)
            ->map(function ($name) use ($workersFromDatabase) {

                $workerDatabase = $workersFromDatabase->get($name);

                return (object) [
                    'name' => $name,
                    'photo' => $workerDatabase?->photo,
                ];
            });

        $totalPetugas = $workers->count();

        /*
        |--------------------------------------------------------------------------
        | 5. DATA PEMERIKSAAN KESEHATAN HARI INI
        |--------------------------------------------------------------------------
        */

        $today = now()->toDateString();

        $healthChecksToday = HealthCheck::whereDate(
            'tanggal_periksa',
            $today
        )->get();

        // Pemeriksaan khusus petugas ULP Gambut hari ini.
        $healthChecksGambutToday = $healthChecksToday
            ->where('unit', 'ULP Gambut')
            ->whereIn('nama_petugas', $petugasGambut);

        // Nama petugas yang sudah diperiksa hari ini.
        $sudahDiperiksaNames = $healthChecksGambutToday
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

        // Total seluruh transaksi pemeriksaan hari ini.
        $totalPemeriksaanHariIni = $healthChecksToday->count();

        /*
        |--------------------------------------------------------------------------
        | 6. PERSENTASE PEMERIKSAAN KESEHATAN
        |--------------------------------------------------------------------------
        */

        if ($totalPetugas > 0) {

            $persenSudahDiperiksa = round(
                ($totalSudahDiperiksaHariIni / $totalPetugas) * 100,
                1
            );

            $persenBelumDiperiksa = round(
                ($totalBelumDiperiksaHariIni / $totalPetugas) * 100,
                1
            );

        } else {

            $persenSudahDiperiksa = 0;
            $persenBelumDiperiksa = 0;

        }

        /*
        |--------------------------------------------------------------------------
        | 7. TOTAL SELURUH RIWAYAT PEMERIKSAAN KESEHATAN
        |--------------------------------------------------------------------------
        */

        $totalPemeriksaanKesehatan = HealthCheck::count();

        /*
        |--------------------------------------------------------------------------
        | 8. MONITORING KESIAPAN BEKERJA HARI INI
        |--------------------------------------------------------------------------
        |
        | Hanya mengambil pemeriksaan pada tanggal hari ini.
        | Jika satu petugas diperiksa beberapa kali dalam satu hari,
        | hanya pemeriksaan terakhirnya yang dihitung.
        |
        */

        $latestHealthChecksToday = HealthCheck::query()
            ->whereDate('tanggal_periksa', $today)
            ->where('unit', 'ULP Gambut')
            ->whereIn('nama_petugas', $petugasGambut)
            ->whereNotNull('nama_petugas')
            ->where('nama_petugas', '!=', '')
            ->whereIn('id', function ($subquery) use ($today, $petugasGambut) {

                $subquery->selectRaw('MAX(id)')
                    ->from('health_checks')
                    ->whereDate('tanggal_periksa', $today)
                    ->where('unit', 'ULP Gambut')
                    ->whereIn('nama_petugas', $petugasGambut)
                    ->whereNotNull('nama_petugas')
                    ->where('nama_petugas', '!=', '')
                    ->groupBy('nama_petugas');

            })
            ->get();

        // Jumlah petugas dengan kesimpulan SIAP BEKERJA.
        $totalSiapBekerjaHariIni = $latestHealthChecksToday
            ->filter(function ($item) {
                return strtoupper(trim($item->kesimpulan ?? '')) === 'SIAP BEKERJA';
            })
            ->count();

        // Jumlah petugas dengan kesimpulan TIDAK DISARANKAN BEKERJA.
        $totalTidakDisarankanHariIni = $latestHealthChecksToday
            ->filter(function ($item) {
                return strtoupper(trim($item->kesimpulan ?? '')) === 'TIDAK DISARANKAN BEKERJA';
            })
            ->count();

        // Total petugas yang memiliki kesimpulan pemeriksaan hari ini.
        $totalPetugasDenganKesimpulanHariIni =
            $totalSiapBekerjaHariIni + $totalTidakDisarankanHariIni;

        /*
        |--------------------------------------------------------------------------
        | 9. PERSENTASE KESIAPAN BEKERJA
        |--------------------------------------------------------------------------
        */

        if ($totalPetugasDenganKesimpulanHariIni > 0) {

            $persenSiapBekerjaHariIni = round(
                ($totalSiapBekerjaHariIni / $totalPetugasDenganKesimpulanHariIni) * 100
            );

            $persenTidakDisarankanHariIni = round(
                ($totalTidakDisarankanHariIni / $totalPetugasDenganKesimpulanHariIni) * 100
            );

        } else {

            $persenSiapBekerjaHariIni = 0;
            $persenTidakDisarankanHariIni = 0;

        }

        /*
        |--------------------------------------------------------------------------
        | 10. NAMA VARIABEL UNTUK BLADE DASHBOARD
        |--------------------------------------------------------------------------
        |
        | Blade menggunakan $totalSiapBekerja dan $totalTidakDisarankan.
        | Karena itu, kedua variabel dibuat sebagai alias dari hasil
        | perhitungan kesiapan bekerja hari ini.
        |
        */

        $totalSiapBekerja = $totalSiapBekerjaHariIni;

        $totalTidakDisarankan = $totalTidakDisarankanHariIni;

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

        $topPetugas = HealthCheck::where('user_id', $userId)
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

        $topUnit = HealthCheck::selectRaw('unit, COUNT(*) as total_pemeriksaan')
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

            'riwayatKesehatanHariIni'
        ));
    }
}