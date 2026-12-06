<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApdInspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApdMonitoringReportController extends Controller
{
    /**
     * Menampilkan seluruh laporan monitoring APD pekerja.
     */
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');

        $query = ApdInspection::with([
            'worker',
            'user',
            'details.apdItem',
        ])->latest();

        // Pencarian berdasarkan nama pekerja, kode pekerja,
        // nama akun, atau catatan pemeriksaan.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('worker', function ($workerQuery) use ($search) {
                    $workerQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('worker_code', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Filter status pemeriksaan.
        if (in_array($status, ['complete', 'incomplete'], true)) {
            $query->where('status', $status);
        }

        $inspections = $query
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh pemeriksaan.
        $totalInspections = ApdInspection::count();

        $totalComplete = ApdInspection::where(
            'status',
            'complete'
        )->count();

        $totalIncomplete = ApdInspection::where(
            'status',
            'incomplete'
        )->count();

        $totalToday = ApdInspection::whereDate(
            'created_at',
            today()
        )->count();

        return view('admin.apd-monitoring.index', compact(
            'inspections',
            'search',
            'status',
            'totalInspections',
            'totalComplete',
            'totalIncomplete',
            'totalToday'
        ));
    }

    /**
     * Menampilkan detail satu pemeriksaan.
     */
    public function show(ApdInspection $inspection)
    {
        $inspection->load([
            'worker',
            'user',
            'details.apdItem',
        ]);

        return view('admin.apd-monitoring.show', compact(
            'inspection'
        ));
    }

    /**
     * Menampilkan video bukti pemeriksaan.
     */
    public function video(ApdInspection $inspection)
    {
        if (
            !$inspection->evidence_path ||
            !Storage::disk('public')->exists($inspection->evidence_path)
        ) {
            abort(404, 'Video bukti pemeriksaan tidak ditemukan.');
        }

        $path = Storage::disk('public')->path(
            $inspection->evidence_path
        );

        return response()->file($path);
    }

    /**
     * Mengunduh video bukti pemeriksaan.
     */
    public function download(ApdInspection $inspection)
    {
        if (
            !$inspection->evidence_path ||
            !Storage::disk('public')->exists($inspection->evidence_path)
        ) {
            abort(404, 'Video bukti pemeriksaan tidak ditemukan.');
        }

        $path = Storage::disk('public')->path(
            $inspection->evidence_path
        );

        $extension = pathinfo(
            $inspection->evidence_path,
            PATHINFO_EXTENSION
        );

        $filename = 'bukti-monitoring-apd-' . $inspection->id;

        if ($extension) {
            $filename .= '.' . $extension;
        }

        return response()->download($path, $filename);
    }
}