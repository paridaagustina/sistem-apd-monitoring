<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class CcvDashboardController extends Controller
{
    /**
     * Daftar ULP yang menjadi acuan pengisian laporan.
     */
    private function getUlpList(): array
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
     * Query laporan berdasarkan filter tanggal.
     */
    private function observationQuery(Request $request)
    {
        return CcvObservation::query()
            ->with(['user', 'answers.evidences'])
            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate(
                    'submitted_at',
                    '>=',
                    $request->tanggal_mulai
                );
            })
            ->when($request->filled('tanggal_akhir'), function ($query) use ($request) {
                $query->whereDate(
                    'submitted_at',
                    '<=',
                    $request->tanggal_akhir
                );
            });
    }

    /**
     * Dashboard monitoring CCV.
     */
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        // Data laporan sesuai filter tanggal.
        $filteredObservations = $this->observationQuery($request)
            ->orderByDesc('submitted_at')
            ->get();

        // Tabel laporan menggunakan filter yang sama.
        $observations = $this->observationQuery($request)
            ->orderByDesc('submitted_at')
            ->paginate(10)
            ->withQueryString();

        $totalObservations = $filteredObservations->count();

        $totalToday = $filteredObservations->filter(function ($item) {
            return $item->submitted_at
                && $item->submitted_at->isToday();
        })->count();

        $totalRC1 = $filteredObservations
            ->where('risk_code', 'RC1')
            ->count();

        $totalRC2 = $filteredObservations
            ->where('risk_code', 'RC2')
            ->count();

        $totalRC3 = $filteredObservations
            ->where('risk_code', 'RC3')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | SEBARAN LAPORAN BERDASARKAN ULP
        |--------------------------------------------------------------------------
        */

        $ulpList = $this->getUlpList();

        $unitCounts = $filteredObservations
            ->filter(function ($observation) {
                return !empty($observation->customer_service_unit);
            })
            ->groupBy(function ($observation) {
                return trim($observation->customer_service_unit);
            });

        $unitColors = [
            '#2563eb',
            '#0d9488',
            '#f59e0b',
            '#8b5cf6',
            '#ec4899',
            '#0891b2',
            '#65a30d',
        ];

        $totalUnitReports = 0;
        $unitStats = [];

        foreach ($ulpList as $index => $ulp) {
            $total = isset($unitCounts[$ulp])
                ? $unitCounts[$ulp]->count()
                : 0;

            $totalUnitReports += $total;

            $unitStats[] = [
                'unit' => $ulp,
                'total' => $total,
                'percentage' => 0,
                'color' => $unitColors[$index % count($unitColors)],
            ];
        }

        foreach ($unitStats as $index => $unit) {
            $unitStats[$index]['percentage'] = $totalUnitReports > 0
                ? round(($unit['total'] / $totalUnitReports) * 100, 1)
                : 0;
        }

        /*
        |--------------------------------------------------------------------------
        | UNIT SUDAH MENGISI DAN BELUM MENGISI
        |--------------------------------------------------------------------------
        */

        $unitSudahMengisi = collect($unitStats)
            ->filter(fn ($unit) => $unit['total'] > 0)
            ->count();

        $unitBelumMengisi = count($ulpList) - $unitSudahMengisi;

        /*
        |--------------------------------------------------------------------------
        | STATUS TERKENDALI DAN TIDAK TERKENDALI PER RC
        |--------------------------------------------------------------------------
        */

        $rcAnswerStats = [];

        foreach (['RC1', 'RC2', 'RC3'] as $rc) {
            $totalTerkendali = 0;
            $totalTidakTerkendali = 0;

            foreach ($filteredObservations as $observation) {
                foreach ($observation->answers as $answer) {
                    if (strtoupper(trim((string) $answer->risk_code)) !== $rc) {
                        continue;
                    }

                    $jawaban = strtolower(trim((string) $answer->answer));

                    if ($jawaban === 'ya') {
                        $totalTerkendali++;
                    } elseif ($jawaban === 'tidak') {
                        $totalTidakTerkendali++;
                    }
                }
            }

            $total = $totalTerkendali + $totalTidakTerkendali;

            $rcAnswerStats[$rc] = [
                'terkendali' => $totalTerkendali,
                'tidak_terkendali' => $totalTidakTerkendali,
                'total' => $total,
                'persen_terkendali' => $total > 0
                    ? round(($totalTerkendali / $total) * 100, 1)
                    : 0,
                'persen_tidak_terkendali' => $total > 0
                    ? round(($totalTidakTerkendali / $total) * 100, 1)
                    : 0,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | JUMLAH RC TERKENDALI DAN TIDAK TERKENDALI PER ULP
        |--------------------------------------------------------------------------
        */

        $ulpRcStats = [];

        foreach ($ulpList as $ulp) {
            $terkendali = 0;
            $tidakTerkendali = 0;

            foreach ($filteredObservations as $observation) {
                if (trim((string) $observation->customer_service_unit) !== $ulp) {
                    continue;
                }

                foreach ($observation->answers as $answer) {
                    $jawaban = strtolower(trim((string) $answer->answer));
                    $riskCode = strtoupper(trim((string) $answer->risk_code));

                    if (!in_array($riskCode, ['RC1', 'RC2', 'RC3'], true)) {
                        continue;
                    }

                    if ($jawaban === 'ya') {
                        $terkendali++;
                    } elseif ($jawaban === 'tidak') {
                        $tidakTerkendali++;
                    }
                }
            }

            $ulpRcStats[] = [
                'unit' => $ulp,
                'terkendali' => $terkendali,
                'tidak_terkendali' => $tidakTerkendali,
            ];
        }

        $totalTerkendali = collect($rcAnswerStats)
            ->sum('terkendali');

        $totalTidakTerkendali = collect($rcAnswerStats)
            ->sum('tidak_terkendali');

        $totalJawaban = $totalTerkendali + $totalTidakTerkendali;

        return view('admin.ccv.index', compact(
            'observations',
            'totalObservations',
            'totalToday',
            'totalRC1',
            'totalRC2',
            'totalRC3',
            'totalJawaban',
            'totalTerkendali',
            'totalTidakTerkendali',
            'unitStats',
            'totalUnitReports',
            'unitSudahMengisi',
            'unitBelumMengisi',
            'rcAnswerStats',
            'ulpRcStats',
            'ulpList'
        ));
    }

    /**
     * Detail laporan CCV.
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
     * Export Excel sesuai filter tanggal dashboard.
     */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        $observations = $this->observationQuery($request)
            ->orderByDesc('submitted_at')
            ->get();

        $spreadsheet = new Spreadsheet();

        /*
        |--------------------------------------------------------------------------
        | SHEET 1 - REKAP CCV
        |--------------------------------------------------------------------------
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

            $rekap->fromArray([[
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
            ]], null, 'A' . ($nomor + 1));

            $nomor++;
        }

        /*
        |--------------------------------------------------------------------------
        | SHEET 2 - DETAIL CCV
        |--------------------------------------------------------------------------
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
            'Status',
            'Jumlah Bukti Foto',
            'Tanggal Pengamatan',
        ];

        $detail->fromArray($detailHeaders, null, 'A1');

        $nomorDetail = 1;
        $baris = 2;

        foreach ($observations as $observation) {
            foreach ($observation->answers as $answer) {
                $jawaban = strtolower(trim((string) $answer->answer));

                if ($jawaban === 'ya') {
                    $status = 'Terkendali';
                } elseif ($jawaban === 'tidak') {
                    $status = 'Tidak Terkendali';
                } else {
                    $status = '-';
                }

                $tanggal = $observation->submitted_at
                    ? $observation->submitted_at->format('d-m-Y H:i')
                    : '-';

                $detail->fromArray([[
                    $nomorDetail,
                    $observation->id,
                    $observation->observer_name ?? '-',
                    $answer->risk_code ?? $observation->risk_code ?? '-',
                    $answer->question_key ?? '-',
                    $answer->question_text ?? '-',
                    $answer->answer ?? '-',
                    $status,
                    $answer->evidences->count(),
                    $tanggal,
                ]], null, 'A' . $baris);

                $nomorDetail++;
                $baris++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | FORMAT EXCEL
        |--------------------------------------------------------------------------
        */

        foreach ([$rekap, $detail] as $sheet) {
            $lastColumn = $sheet->getHighestColumn();
            $lastRow = $sheet->getHighestRow();

            $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2563EB'],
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

        $fileName = 'Laporan-CCV-' . now()->format('Ymd-His') . '.xlsx';

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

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
}<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class CcvDashboardController extends Controller
{
    /**
     * Daftar ULP yang menjadi acuan pengisian laporan.
     */
    private function getUlpList(): array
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
     * Query laporan berdasarkan filter tanggal.
     */
    private function observationQuery(Request $request)
    {
        return CcvObservation::query()
            ->with(['user', 'answers.evidences'])
            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate(
                    'submitted_at',
                    '>=',
                    $request->tanggal_mulai
                );
            })
            ->when($request->filled('tanggal_akhir'), function ($query) use ($request) {
                $query->whereDate(
                    'submitted_at',
                    '<=',
                    $request->tanggal_akhir
                );
            });
    }

    /**
     * Dashboard monitoring CCV.
     */
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        // Data laporan sesuai filter tanggal.
        $filteredObservations = $this->observationQuery($request)
            ->orderByDesc('submitted_at')
            ->get();

        // Tabel laporan menggunakan filter yang sama.
        $observations = $this->observationQuery($request)
            ->orderByDesc('submitted_at')
            ->paginate(10)
            ->withQueryString();

        $totalObservations = $filteredObservations->count();

        $totalToday = $filteredObservations->filter(function ($item) {
            return $item->submitted_at
                && $item->submitted_at->isToday();
        })->count();

        $totalRC1 = $filteredObservations
            ->where('risk_code', 'RC1')
            ->count();

        $totalRC2 = $filteredObservations
            ->where('risk_code', 'RC2')
            ->count();

        $totalRC3 = $filteredObservations
            ->where('risk_code', 'RC3')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | SEBARAN LAPORAN BERDASARKAN ULP
        |--------------------------------------------------------------------------
        */

        $ulpList = $this->getUlpList();

        $unitCounts = $filteredObservations
            ->filter(function ($observation) {
                return !empty($observation->customer_service_unit);
            })
            ->groupBy(function ($observation) {
                return trim($observation->customer_service_unit);
            });

        $unitColors = [
            '#2563eb',
            '#0d9488',
            '#f59e0b',
            '#8b5cf6',
            '#ec4899',
            '#0891b2',
            '#65a30d',
        ];

        $totalUnitReports = 0;
        $unitStats = [];

        foreach ($ulpList as $index => $ulp) {
            $total = isset($unitCounts[$ulp])
                ? $unitCounts[$ulp]->count()
                : 0;

            $totalUnitReports += $total;

            $unitStats[] = [
                'unit' => $ulp,
                'total' => $total,
                'percentage' => 0,
                'color' => $unitColors[$index % count($unitColors)],
            ];
        }

        foreach ($unitStats as $index => $unit) {
            $unitStats[$index]['percentage'] = $totalUnitReports > 0
                ? round(($unit['total'] / $totalUnitReports) * 100, 1)
                : 0;
        }

        /*
        |--------------------------------------------------------------------------
        | UNIT SUDAH MENGISI DAN BELUM MENGISI
        |--------------------------------------------------------------------------
        */

        $unitSudahMengisi = collect($unitStats)
            ->filter(fn ($unit) => $unit['total'] > 0)
            ->count();

        $unitBelumMengisi = count($ulpList) - $unitSudahMengisi;

        /*
        |--------------------------------------------------------------------------
        | STATUS TERKENDALI DAN TIDAK TERKENDALI PER RC
        |--------------------------------------------------------------------------
        */

        $rcAnswerStats = [];

        foreach (['RC1', 'RC2', 'RC3'] as $rc) {
            $totalTerkendali = 0;
            $totalTidakTerkendali = 0;

            foreach ($filteredObservations as $observation) {
                foreach ($observation->answers as $answer) {
                    if (strtoupper(trim((string) $answer->risk_code)) !== $rc) {
                        continue;
                    }

                    $jawaban = strtolower(trim((string) $answer->answer));

                    if ($jawaban === 'ya') {
                        $totalTerkendali++;
                    } elseif ($jawaban === 'tidak') {
                        $totalTidakTerkendali++;
                    }
                }
            }

            $total = $totalTerkendali + $totalTidakTerkendali;

            $rcAnswerStats[$rc] = [
                'terkendali' => $totalTerkendali,
                'tidak_terkendali' => $totalTidakTerkendali,
                'total' => $total,
                'persen_terkendali' => $total > 0
                    ? round(($totalTerkendali / $total) * 100, 1)
                    : 0,
                'persen_tidak_terkendali' => $total > 0
                    ? round(($totalTidakTerkendali / $total) * 100, 1)
                    : 0,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | JUMLAH RC TERKENDALI DAN TIDAK TERKENDALI PER ULP
        |--------------------------------------------------------------------------
        */

        $ulpRcStats = [];

        foreach ($ulpList as $ulp) {
            $terkendali = 0;
            $tidakTerkendali = 0;

            foreach ($filteredObservations as $observation) {
                if (trim((string) $observation->customer_service_unit) !== $ulp) {
                    continue;
                }

                foreach ($observation->answers as $answer) {
                    $jawaban = strtolower(trim((string) $answer->answer));
                    $riskCode = strtoupper(trim((string) $answer->risk_code));

                    if (!in_array($riskCode, ['RC1', 'RC2', 'RC3'], true)) {
                        continue;
                    }

                    if ($jawaban === 'ya') {
                        $terkendali++;
                    } elseif ($jawaban === 'tidak') {
                        $tidakTerkendali++;
                    }
                }
            }

            $ulpRcStats[] = [
                'unit' => $ulp,
                'terkendali' => $terkendali,
                'tidak_terkendali' => $tidakTerkendali,
            ];
        }

        $totalTerkendali = collect($rcAnswerStats)
            ->sum('terkendali');

        $totalTidakTerkendali = collect($rcAnswerStats)
            ->sum('tidak_terkendali');

        $totalJawaban = $totalTerkendali + $totalTidakTerkendali;

        return view('admin.ccv.index', compact(
            'observations',
            'totalObservations',
            'totalToday',
            'totalRC1',
            'totalRC2',
            'totalRC3',
            'totalJawaban',
            'totalTerkendali',
            'totalTidakTerkendali',
            'unitStats',
            'totalUnitReports',
            'unitSudahMengisi',
            'unitBelumMengisi',
            'rcAnswerStats',
            'ulpRcStats',
            'ulpList'
        ));
    }

    /**
     * Detail laporan CCV.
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
     * Export Excel sesuai filter tanggal dashboard.
     */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        $observations = $this->observationQuery($request)
            ->orderByDesc('submitted_at')
            ->get();

        $spreadsheet = new Spreadsheet();

        /*
        |--------------------------------------------------------------------------
        | SHEET 1 - REKAP CCV
        |--------------------------------------------------------------------------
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

            $rekap->fromArray([[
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
            ]], null, 'A' . ($nomor + 1));

            $nomor++;
        }

        /*
        |--------------------------------------------------------------------------
        | SHEET 2 - DETAIL CCV
        |--------------------------------------------------------------------------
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
            'Status',
            'Jumlah Bukti Foto',
            'Tanggal Pengamatan',
        ];

        $detail->fromArray($detailHeaders, null, 'A1');

        $nomorDetail = 1;
        $baris = 2;

        foreach ($observations as $observation) {
            foreach ($observation->answers as $answer) {
                $jawaban = strtolower(trim((string) $answer->answer));

                if ($jawaban === 'ya') {
                    $status = 'Terkendali';
                } elseif ($jawaban === 'tidak') {
                    $status = 'Tidak Terkendali';
                } else {
                    $status = '-';
                }

                $tanggal = $observation->submitted_at
                    ? $observation->submitted_at->format('d-m-Y H:i')
                    : '-';

                $detail->fromArray([[
                    $nomorDetail,
                    $observation->id,
                    $observation->observer_name ?? '-',
                    $answer->risk_code ?? $observation->risk_code ?? '-',
                    $answer->question_key ?? '-',
                    $answer->question_text ?? '-',
                    $answer->answer ?? '-',
                    $status,
                    $answer->evidences->count(),
                    $tanggal,
                ]], null, 'A' . $baris);

                $nomorDetail++;
                $baris++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | FORMAT EXCEL
        |--------------------------------------------------------------------------
        */

        foreach ([$rekap, $detail] as $sheet) {
            $lastColumn = $sheet->getHighestColumn();
            $lastRow = $sheet->getHighestRow();

            $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2563EB'],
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

        $fileName = 'Laporan-CCV-' . now()->format('Ymd-His') . '.xlsx';

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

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