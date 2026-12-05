<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\HealthCheckExport;
use App\Models\HealthCheck;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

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
        $units = $this->units();

        // PENCARIAN RIWAYAT
        $search = trim($request->query('search', ''));

        // FILTER UNIT KERJA
        $selectedUnit = $request->query('unit', '');

        if (!in_array($selectedUnit, $units, true)) {
            $selectedUnit = '';
        }

        // FILTER RENTANG TANGGAL
        $dateFrom = $request->query('date_from', '');
        $dateTo = $request->query('date_to', '');

        // Validasi tanggal awal.
        if ($dateFrom !== '') {
            try {
                $dateFrom = Carbon::createFromFormat(
                    'Y-m-d',
                    $dateFrom
                )->format('Y-m-d');
            } catch (\Throwable $e) {
                $dateFrom = '';
            }
        }

        // Validasi tanggal akhir.
        if ($dateTo !== '') {
            try {
                $dateTo = Carbon::createFromFormat(
                    'Y-m-d',
                    $dateTo
                )->format('Y-m-d');
            } catch (\Throwable $e) {
                $dateTo = '';
            }
        }

        // Jika tanggal awal lebih besar dari tanggal akhir,
        // tanggal akhir dikosongkan.
        if ($dateFrom && $dateTo && $dateTo < $dateFrom) {
            $dateTo = '';
        }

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

        // TOTAL PETUGAS DENGAN KESIMPULAN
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
        // Filter berdasarkan unit, rentang tanggal, dan pencarian.
        $healthChecks = HealthCheck::query()
            ->with('user')

            ->when($selectedUnit !== '', function ($query) use ($selectedUnit) {
                $query->where('unit', $selectedUnit);
            })

            ->when($dateFrom !== '', function ($query) use ($dateFrom) {
                $query->whereDate('tanggal_periksa', '>=', $dateFrom);
            })

            ->when($dateTo !== '', function ($query) use ($dateTo) {
                $query->whereDate('tanggal_periksa', '<=', $dateTo);
            })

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

        // KIRIM DATA KE VIEW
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
            'selectedUnit',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Export riwayat pemeriksaan kesehatan ke Excel.
     * Filter mengikuti filter pada halaman dashboard.
     */
    public function exportExcel(Request $request)
    {
        $units = $this->units();

        // FILTER PENCARIAN
        $search = trim($request->query('search', ''));

        // FILTER UNIT
        $unit = $request->query('unit', '');

        if (!in_array($unit, $units, true)) {
            $unit = '';
        }

        // FILTER TANGGAL AWAL
        $dateFrom = $request->query('date_from', '');

        if ($dateFrom !== '') {
            try {
                $dateFrom = Carbon::createFromFormat(
                    'Y-m-d',
                    $dateFrom
                )->format('Y-m-d');
            } catch (\Throwable $e) {
                $dateFrom = '';
            }
        }

        // FILTER TANGGAL AKHIR
        $dateTo = $request->query('date_to', '');

        if ($dateTo !== '') {
            try {
                $dateTo = Carbon::createFromFormat(
                    'Y-m-d',
                    $dateTo
                )->format('Y-m-d');
            } catch (\Throwable $e) {
                $dateTo = '';
            }
        }

        // Pastikan tanggal awal tidak lebih besar dari tanggal akhir.
        if ($dateFrom && $dateTo && $dateTo < $dateFrom) {
            $dateTo = '';
        }

        // DOWNLOAD FILE EXCEL
        return Excel::download(
            new HealthCheckExport(
                $unit,
                $dateFrom,
                $dateTo,
                $search
            ),
            'Riwayat_Pemeriksaan_Kesehatan_' .
                now()->format('Ymd_His') .
                '.xlsx'
        );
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