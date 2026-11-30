<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HealthCheck;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HealthDashboardController extends Controller
{
    /**
     * Daftar unit kerja.
     */
    private function units(): array
    {
        return [
            'ULP Gambut',
            'ULP Ahmad Yani',
            'ULP Lambung Mangkurat',
            'ULP Banjarbaru',
            'ULP Marabahan',
            'ULP Pelaihari',
            'ULP Martapura',
        ];
    }

    /**
     * Dashboard monitoring kesehatan petugas.
     */
    public function index(Request $request)
    {
        // PENCARIAN RIWAYAT
        $search = trim($request->query('search', ''));

        // FILTER BULAN
        // Default: bulan berjalan.
        $selectedMonth = $request->query(
            'month',
            now()->format('Y-m')
        );

        // Pastikan format bulan valid: YYYY-MM.
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $selectedMonth)) {
            $selectedMonth = now()->format('Y-m');
        }

        $monthStart = \Carbon\Carbon::createFromFormat(
            'Y-m',
            $selectedMonth
        )->startOfMonth();

        $monthEnd = \Carbon\Carbon::createFromFormat(
            'Y-m',
            $selectedMonth
        )->endOfMonth();

        // DATA PETUGAS AKTIF
        $workers = Worker::where('is_active', true)
            ->orderBy('name')
            ->get();

        $workerNames = $workers->pluck('name')
            ->filter()
            ->values();

        $totalPetugas = $workers->count();

        // PEMERIKSAAN SELURUH RIWAYAT
        $examinedNames = HealthCheck::whereIn(
            'nama_petugas',
            $workerNames
        )
            ->whereNotNull('nama_petugas')
            ->distinct()
            ->pluck('nama_petugas');

        $notExaminedWorkers = $workers
            ->whereNotIn('name', $examinedNames)
            ->values();

        $notExaminedNames = $notExaminedWorkers
            ->pluck('name')
            ->values();

        // PEMERIKSAAN HARI INI
        $todayNames = HealthCheck::whereDate(
            'tanggal_periksa',
            today()
        )
            ->whereIn('nama_petugas', $workerNames)
            ->distinct()
            ->pluck('nama_petugas');

        $todayExaminedWorkers = $workers
            ->whereIn('name', $todayNames)
            ->values();

        $notExaminedWorkersToday = $workers
            ->whereNotIn('name', $todayNames)
            ->values();

        $totalSudahDiperiksaHariIni =
            $todayExaminedWorkers->count();

        $totalBelumDiperiksaHariIni =
            $notExaminedWorkersToday->count();

        // PERSENTASE PEMERIKSAAN HARI INI
        $persenSudahDiperiksa = $totalPetugas > 0
            ? round(
                ($totalSudahDiperiksaHariIni / $totalPetugas) * 100,
                1
            )
            : 0;

        $persenBelumDiperiksa = $totalPetugas > 0
            ? round(
                ($totalBelumDiperiksaHariIni / $totalPetugas) * 100,
                1
            )
            : 0;

        // TOTAL SELURUH PEMERIKSAAN
        $totalPemeriksaan = HealthCheck::count();

        // PEMERIKSAAN TERBARU SETIAP PETUGAS HARI INI
        $latestHealthChecks = HealthCheck::query()
            ->whereDate('tanggal_periksa', today())
            ->whereIn('nama_petugas', $workerNames)
            ->whereNotNull('nama_petugas')
            ->where('nama_petugas', '!=', '')
            ->orderByDesc('id')
            ->get()
            ->unique('nama_petugas')
            ->values();

        // JUMLAH PETUGAS SIAP BEKERJA
        $totalSiapBekerja = $latestHealthChecks
            ->filter(function ($item) {
                return strtoupper(trim($item->kesimpulan ?? ''))
                    === 'SIAP BEKERJA';
            })
            ->count();

        // JUMLAH PETUGAS TIDAK DISARANKAN BEKERJA
        $totalTidakDisarankan = $latestHealthChecks
            ->filter(function ($item) {
                return strtoupper(trim($item->kesimpulan ?? ''))
                    === 'TIDAK DISARANKAN BEKERJA';
            })
            ->count();

        $totalPetugasDenganKesimpulan =
            $totalSiapBekerja + $totalTidakDisarankan;

        // PERSENTASE KESIAPAN BEKERJA
        $persenSiapBekerja = $totalPetugasDenganKesimpulan > 0
            ? round(
                ($totalSiapBekerja / $totalPetugasDenganKesimpulan) * 100,
                1
            )
            : 0;

        $persenTidakDisarankan = $totalPetugasDenganKesimpulan > 0
            ? round(
                ($totalTidakDisarankan / $totalPetugasDenganKesimpulan) * 100,
                1
            )
            : 0;

        // TOP 5 PETUGAS PALING RUTIN DIPERIKSA
        // Dihitung berdasarkan seluruh riwayat.
        $topPetugasCounts = HealthCheck::query()
            ->select(
                'nama_petugas',
                DB::raw('COUNT(*) as total_pemeriksaan')
            )
            ->whereNotNull('nama_petugas')
            ->where('nama_petugas', '!=', '')
            ->groupBy('nama_petugas')
            ->orderByDesc('total_pemeriksaan')
            ->limit(5)
            ->get();

        $topPetugas = $topPetugasCounts->map(function ($item) use ($workers) {
            $worker = $workers->firstWhere(
                'name',
                $item->nama_petugas
            );

            return (object) [
                'name' => $item->nama_petugas,
                'photo' => $worker->photo ?? null,
                'worker_id' => $worker->id ?? null,
                'total_pemeriksaan' => (int) $item->total_pemeriksaan,
            ];
        });

        // TOP 5 UNIT PALING AKTIF
        // Berdasarkan seluruh riwayat pemeriksaan.
        $topUnit = HealthCheck::query()
            ->select(
                'unit',
                DB::raw('COUNT(*) as total_pemeriksaan')
            )
            ->whereNotNull('unit')
            ->where('unit', '!=', '')
            ->groupBy('unit')
            ->orderByDesc('total_pemeriksaan')
            ->limit(5)
            ->get();

        // STATUS PEMERIKSAAN UNIT HARI INI
        $units = $this->units();

        $examinedUnits = HealthCheck::whereDate(
            'tanggal_periksa',
            today()
        )
            ->whereIn('unit', $units)
            ->whereNotNull('unit')
            ->distinct()
            ->pluck('unit')
            ->values();

        $notExaminedUnits = collect($units)
            ->diff($examinedUnits)
            ->values();

        $totalUnit = count($units);

        $totalUnitSudahMemeriksa =
            $examinedUnits->count();

        $totalUnitBelumMemeriksa =
            $notExaminedUnits->count();

        // RIWAYAT PEMERIKSAAN
        // Data tabel difilter berdasarkan bulan dan pencarian.
        $healthChecks = HealthCheck::query()
            ->with('user')
            ->whereBetween('tanggal_periksa', [
                $monthStart->toDateString(),
                $monthEnd->toDateString(),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'nama_petugas',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'unit',
                        'like',
                        '%' . $search . '%'
                    );
                });
            })
            ->orderByDesc('tanggal_periksa')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // KIRIM DATA KE DASHBOARD
        return view('admin.health-check.index', compact(
            'workers',
            'workerNames',
            'totalPetugas',

            'totalSudahDiperiksaHariIni',
            'totalBelumDiperiksaHariIni',
            'persenSudahDiperiksa',
            'persenBelumDiperiksa',

            'totalPemeriksaan',

            'totalSiapBekerja',
            'totalTidakDisarankan',
            'totalPetugasDenganKesimpulan',
            'persenSiapBekerja',
            'persenTidakDisarankan',

            'latestHealthChecks',

            'topPetugas',
            'topUnit',

            'examinedNames',
            'notExaminedNames',
            'notExaminedWorkers',

            'todayNames',
            'todayExaminedWorkers',
            'notExaminedWorkersToday',

            'units',
            'examinedUnits',
            'notExaminedUnits',

            'totalUnit',
            'totalUnitSudahMemeriksa',
            'totalUnitBelumMemeriksa',

            'healthChecks',
            'search',
            'selectedMonth'
        ));
    }

    /**
     * Riwayat pemeriksaan satu petugas.
     */
    public function showWorker(Worker $worker)
    {
        $healthChecks = HealthCheck::where(
            'nama_petugas',
            $worker->name
        )
            ->latest('tanggal_periksa')
            ->paginate(10);

        return view('admin.health-check.worker-history', compact(
            'worker',
            'healthChecks'
        ));
    }

    /**
     * Detail satu pemeriksaan kesehatan.
     */
    public function show(HealthCheck $healthCheck)
    {
        $healthCheck->load('user');

        return view('admin.health-check.show', compact(
            'healthCheck'
        ));
    }
}