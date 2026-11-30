<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use App\Models\CcvAnswer;

class CcvDashboardController extends Controller
{
    /**
     * Dashboard monitoring CCV untuk admin.
     */
    public function index()
    {
        // Mengambil seluruh laporan CCV beserta data pengguna.
        $observations = CcvObservation::with([
        'user',
        'answers.evidences'
    ])
    ->orderByDesc('submitted_at')
    ->paginate(10);

        // Total seluruh laporan.
        $totalObservations = CcvObservation::count();

        // Total laporan hari ini.
        $totalToday = CcvObservation::whereDate(
            'submitted_at',
            today()
        )->count();

        // Total laporan berdasarkan Risk Containment.
        $totalRC1 = CcvObservation::where('risk_code', 'RC1')->count();
        $totalRC2 = CcvObservation::where('risk_code', 'RC2')->count();
        $totalRC3 = CcvObservation::where('risk_code', 'RC3')->count();

        // Total jawaban Ya dan Tidak.
        $totalYa = CcvAnswer::where('answer', 'ya')->count();
        $totalTidak = CcvAnswer::where('answer', 'tidak')->count();

        return view('admin.ccv.index', compact(
            'observations',
            'totalObservations',
            'totalToday',
            'totalRC1',
            'totalRC2',
            'totalRC3',
            'totalYa',
            'totalTidak'
        ));
    }

    /**
     * Menampilkan detail laporan CCV.
     */
    public function show(CcvObservation $observation)
    {
        $observation->load([
            'user',
            'answers.evidences'
        ]);

        return view('admin.ccv.show', compact('observation'));
    }
}
