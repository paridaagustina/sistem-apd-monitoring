<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use App\Models\CcvAnswer;
use Illuminate\Support\Facades\DB;

class CcvDashboardController extends Controller
{
    /**
     * Dashboard monitoring CCV untuk admin.
     */
    public function index()
    {
        // Mengambil laporan CCV beserta pengguna dan bukti foto.
        $observations = CcvObservation::with([
            'user',
            'answers.evidences',
        ])
            ->orderByDesc('submitted_at')
            ->paginate(10);

        // Statistik utama.
        $totalObservations = CcvObservation::count();

        $totalToday = CcvObservation::whereDate(
            'submitted_at',
            today()
        )->count();

        $totalRC1 = CcvObservation::where('risk_code', 'RC1')->count();
        $totalRC2 = CcvObservation::where('risk_code', 'RC2')->count();
        $totalRC3 = CcvObservation::where('risk_code', 'RC3')->count();

        /*
         * DATA JUMLAH LAPORAN BERDASARKAN UNIT.
         */
        $unitCounts = CcvObservation::query()
            ->select(
                'executing_unit',
                DB::raw('COUNT(*) as total')
            )
            ->whereNotNull('executing_unit')
            ->where('executing_unit', '!=', '')
            ->groupBy('executing_unit')
            ->orderByDesc('total')
            ->get();

        $totalUnitReports = $unitCounts->sum('total');

        // Warna untuk setiap unit pada diagram.
        $unitColors = [
            '#2563eb',
            '#0d9488',
            '#f59e0b',
            '#8b5cf6',
            '#ec4899',
            '#0891b2',
            '#65a30d',
            '#ea580c',
            '#6366f1',
            '#64748b',
        ];

        $unitStats = $unitCounts->values()->map(
            function ($item, $index) use (
                $totalUnitReports,
                $unitColors
            ) {
                $percentage = $totalUnitReports > 0
                    ? round(($item->total / $totalUnitReports) * 100, 1)
                    : 0;

                return [
                    'unit' => $item->executing_unit,
                    'total' => (int) $item->total,
                    'percentage' => $percentage,
                    'color' => $unitColors[$index % count($unitColors)],
                ];
            }
        );

        /*
         * DATA JAWABAN YA DAN TIDAK PER RC.
         *
         * Jawaban lain seperti foto_diunggah tidak dihitung.
         */
        $answers = CcvAnswer::query()
            ->whereIn('answer', ['ya', 'tidak'])
            ->get([
                'risk_code',
                'answer',
            ]);

        $rcAnswerStats = [];

        foreach (['RC1', 'RC2', 'RC3'] as $rc) {

            $rcAnswers = $answers->where('risk_code', $rc);

            $totalYa = $rcAnswers
                ->where('answer', 'ya')
                ->count();

            $totalTidak = $rcAnswers
                ->where('answer', 'tidak')
                ->count();

            $total = $totalYa + $totalTidak;

            $persenYa = $total > 0
                ? round(($totalYa / $total) * 100, 1)
                : 0;

            $persenTidak = $total > 0
                ? round(($totalTidak / $total) * 100, 1)
                : 0;

            $rcAnswerStats[$rc] = [
                'ya' => $totalYa,
                'tidak' => $totalTidak,
                'total' => $total,
                'persen_ya' => $persenYa,
                'persen_tidak' => $persenTidak,
            ];
        }

        // Total jawaban Ya dan Tidak dari seluruh RC.
        $totalYa = $answers->where('answer', 'ya')->count();
        $totalTidak = $answers->where('answer', 'tidak')->count();

        return view('admin.ccv.index', compact(
            'observations',
            'totalObservations',
            'totalToday',
            'totalRC1',
            'totalRC2',
            'totalRC3',
            'totalYa',
            'totalTidak',
            'unitStats',
            'totalUnitReports',
            'rcAnswerStats'
        ));
    }

    /**
     * Menampilkan detail laporan CCV.
     */
    public function show(CcvObservation $observation)
    {
        $observation->load([
            'user',
            'answers.evidences',
        ]);

        return view('admin.ccv.show', compact('observation'));
    }
}