<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use App\Models\CcvAnswer;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class CcvDashboardController extends Controller
{
    /**
     * Dashboard monitoring CCV untuk admin.
     */
    public function index()
    {
        $observations = CcvObservation::with([
            'user',
            'answers.evidences',
        ])
            ->orderByDesc('submitted_at')
            ->paginate(10);

        $totalObservations = CcvObservation::count();

        $totalToday = CcvObservation::whereDate(
            'submitted_at',
            today()
        )->count();

        $totalRC1 = CcvObservation::where('risk_code', 'RC1')->count();
        $totalRC2 = CcvObservation::where('risk_code', 'RC2')->count();
        $totalRC3 = CcvObservation::where('risk_code', 'RC3')->count();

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

        $answers = CcvAnswer::query()
            ->whereRaw('LOWER(TRIM(answer)) IN (?, ?)', [
                'ya',
                'tidak',
            ])
            ->get([
                'risk_code',
                'answer',
            ])
            ->map(function ($answer) {
                $answer->normalized_answer = strtolower(
                    trim((string) $answer->answer)
                );

                return $answer;
            });

        $rcAnswerStats = [];

        foreach (['RC1', 'RC2', 'RC3'] as $rc) {
            $rcAnswers = $answers->where('risk_code', $rc);

            $totalYa = $rcAnswers
                ->where('normalized_answer', 'ya')
                ->count();

            $totalTidak = $rcAnswers
                ->where('normalized_answer', 'tidak')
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

        $totalYa = $answers
            ->where('normalized_answer', 'ya')
            ->count();

        $totalTidak = $answers
            ->where('normalized_answer', 'tidak')
            ->count();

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

    /**
     * Export seluruh laporan CCV ke Excel.
     *
     * Sheet 1: Rekap CCV
     * Sheet 2: Detail CCV
     */
    public function exportExcel()
    {
        $observations = CcvObservation::with([
            'user',
            'answers.evidences',
        ])
            ->orderByDesc('submitted_at')
            ->get();

        $spreadsheet = new Spreadsheet();

        /*
         * SHEET 1 - REKAP CCV
         */

        $rekap = $spreadsheet->getActiveSheet();
        $rekap->setTitle('Rekap CCV');

        $rekapHeaders = [
            'No',
            'ID Laporan',
            'Unit Induk',
            'Nama Observer',
            'Perusahaan',
            'Jabatan',
            'Departemen',
            'Lokasi Pekerjaan',
            'Nomor WO/PO/WP',
            'Unit Pelaksana',
            'Unit Layanan Pelanggan',
            'Pengawas Hadir',
            'Jenis Risiko',
            'Risiko Lainnya',
            'Tanggal Pengamatan',
            'Total Pertanyaan',
            'Jawaban Ya',
            'Jawaban Tidak',
            'Total Bukti Foto',
        ];

        $rekap->fromArray($rekapHeaders, null, 'A1');

        $nomor = 1;

        foreach ($observations as $observation) {
            $answers = $observation->answers;

            $totalYa = $answers->filter(function ($answer) {
                return strtolower(trim((string) $answer->answer)) === 'ya';
            })->count();

            $totalTidak = $answers->filter(function ($answer) {
                return strtolower(trim((string) $answer->answer)) === 'tidak';
            })->count();

            $totalBukti = $answers->sum(function ($answer) {
                return $answer->evidences->count();
            });

            $pengawasHadir = $observation->supervisor_present === null
                ? '-'
                : ($observation->supervisor_present ? 'Ya' : 'Tidak');

            $tanggal = $observation->submitted_at
                ? $observation->submitted_at->format('d-m-Y H:i')
                : '-';

            $rekap->fromArray([
                [
                    $nomor,
                    $observation->id,
                    $observation->unit_induk ?? '-',
                    $observation->observer_name ?? '-',
                    $observation->company ?? '-',
                    $observation->position ?? '-',
                    $observation->department ?? '-',
                    $observation->work_location ?? '-',
                    $observation->work_order_number ?? '-',
                    $observation->executing_unit ?? '-',
                    $observation->customer_service_unit ?? '-',
                    $pengawasHadir,
                    $observation->risk_code ?? '-',
                    $observation->other_risk ?? '-',
                    $tanggal,
                    $answers->count(),
                    $totalYa,
                    $totalTidak,
                    $totalBukti,
                ],
            ], null, 'A' . ($nomor + 1));

            $nomor++;
        }

        /*
         * SHEET 2 - DETAIL CCV
         */

        $detail = $spreadsheet->createSheet();
        $detail->setTitle('Detail CCV');

        $detailHeaders = [
            'No',
            'ID Laporan',
            'Nama Observer',
            'Jenis Risiko',
            'Kode Pertanyaan',
            'Pertanyaan',
            'Jawaban',
            'Jumlah Bukti Foto',
            'Tanggal Pengamatan',
        ];

        $detail->fromArray($detailHeaders, null, 'A1');

        $nomorDetail = 1;
        $baris = 2;

        foreach ($observations as $observation) {
            foreach ($observation->answers as $answer) {
                $tanggal = $observation->submitted_at
                    ? $observation->submitted_at->format('d-m-Y H:i')
                    : '-';

                $jumlahBukti = $answer->evidences->count();

                $detail->fromArray([
                    [
                        $nomorDetail,
                        $observation->id,
                        $observation->observer_name ?? '-',
                        $answer->risk_code ?? $observation->risk_code ?? '-',
                        $answer->question_key ?? '-',
                        $answer->question_text ?? '-',
                        $answer->answer ?? '-',
                        $jumlahBukti,
                        $tanggal,
                    ],
                ], null, 'A' . $baris);

                $nomorDetail++;
                $baris++;
            }
        }

        /*
         * FORMAT TAMPILAN EXCEL
         */

        foreach ([$rekap, $detail] as $sheet) {
            $lastColumn = $sheet->getHighestColumn();
            $lastRow = $sheet->getHighestRow();

            $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '2563EB',
                    ],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ]);

            $sheet->getRowDimension(1)->setRowHeight(35);

            foreach (range('A', $lastColumn) as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            if ($lastRow > 1) {
                $sheet->setAutoFilter("A1:{$lastColumn}{$lastRow}");

                $sheet->getStyle("A2:{$lastColumn}{$lastRow}")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);
            }

            $sheet->freezePane('A2');
        }

        /*
         * DOWNLOAD EXCEL
         */

        $fileName = 'Laporan-CCV-' . now()->format('Ymd-His') . '.xlsx';

        // Bersihkan output buffer yang mungkin berisi karakter tambahan.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        // Pastikan tidak ada output yang dikirim sebelum file Excel.
        if (headers_sent()) {
            throw new \RuntimeException(
                'Header sudah terkirim sebelum proses download Excel.'
            );
        }

        return response()->streamDownload(
            function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);

                $writer->save('php://output');

                $spreadsheet->disconnectWorksheets();
            },
            $fileName,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}