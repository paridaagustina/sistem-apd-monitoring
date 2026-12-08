<?php

namespace App\Http\Controllers\Ccv;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class CcvFormController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PERTANYAAN RC1
    |--------------------------------------------------------------------------
    */

    private function questionsRC1(): array
    {
        return [
            [
                'key' => 'rc1_apd',
                'text' => 'Menggunakan APD (Sarung Tangan, Sepatu Safety, Helm) pada saat pekerjaan.',
                'evidence' => 'rc1_apd',
            ],
            [
                'key' => 'rc1_pembebasan_tegangan',
                'text' => 'Melakukan pembebasan tegangan dari semua sumber tegangan.',
                'evidence' => null,
            ],
            [
                'key' => 'rc1_cek_tegangan',
                'text' => 'Memastikan jaringan (lokasi pekerjaan) tidak bertegangan dengan alat ukur / detector tegangan.',
                'evidence' => null,
            ],
            [
                'key' => 'rc1_foto_cek_tegangan',
                'text' => 'Foto Cek Tegangan',
                'type' => 'evidence',
                'evidence' => 'rc1_cek_tegangan',
                'answer_key' => 'rc1_cek_tegangan',
            ],
            [
                'key' => 'rc1_grounding',
                'text' => 'Mengukur dan memasang Grounding pada jaringan (lokasi pekerjaan).',
                'evidence' => 'rc1_grounding',
            ],
            [
                'key' => 'rc1_personil_peralatan',
                'text' => 'Personil & Peralatan sudah tidak berada di lokasi pekerjaan sebelum Penormalan Jaringan.',
                'evidence' => null,
            ],
            [
                'key' => 'rc1_penormalan_jaringan',
                'text' => 'Penormalan Pengoperasian Jaringan.',
                'evidence' => null,
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PERTANYAAN RC2
    |--------------------------------------------------------------------------
    */

    private function questionsRC2(): array
    {
        return [
            [
                'key' => 'rc2_full_body_harness',
                'text' => 'Menggunakan Full Body Harness (Body Support & Double Lanyard) dan APD (Sarung Tangan, Sepatu Safety, Helm) pada saat pekerjaan.',
                'evidence' => 'rc2_full_body_harness',
            ],
            [
                'key' => 'rc2_titik_angkur',
                'text' => 'Menentukan dan memastikan titik kait / Angkur pada titik yang kuat dan aman.',
                'evidence' => null,
            ],
            [
                'key' => 'rc2_tangga',
                'text' => 'Menggunakan Tangga yang sesuai standar atau Mobil Skylift untuk melakukan pekerjaan.',
                'evidence' => 'rc2_tangga',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PERTANYAAN RC3
    |--------------------------------------------------------------------------
    */

    private function questionsRC3(): array
    {
        return [
            [
                'key' => 'work_method',
                'text' => 'Memastikan memiliki metode pekerjaan yang sesuai dengan jenis pekerjaan SR/JTR/JTM.',
                'evidence' => null,
            ],
            [
                'key' => 'apd',
                'text' => 'Menggunakan APD sesuai standar keselamatan kerja.',
                'evidence' => 'rc3_apd',
            ],
            [
                'key' => 'insulated_tools',
                'text' => 'Menggunakan peralatan kerja berisolasi sesuai standar.',
                'evidence' => null,
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PERTANYAAN SELESAI PEKERJAAN
    |--------------------------------------------------------------------------
    */

    private function closingQuestions(): array
    {
        return [
            'RC1' => [
                [
                    'key' => 'rc1_personnel_clear',
                    'text' => 'Personil & Peralatan sudah tidak berada di lokasi pekerjaan sebelum Penormalan Jaringan.',
                    'options' => ['YA', 'TIDAK'],
                ],
                [
                    'key' => 'rc1_normalization',
                    'text' => 'Penormalan Pengoperasian Jaringan.',
                    'options' => ['YA', 'TIDAK'],
                ],
                [
                    'key' => 'rc1_other_risk',
                    'text' => 'Apakah Masih Ada Aktivitas Observasi Resiko Lainnya Pada Pekerjaan Ini Selain Bekerja Pada Jaringan Tidak Bertegangan?',
                    'options' => [
                        'Ada, Bekerja Pada Ketinggian',
                        'Ada, Bekerja Pada Jaringan Bertegangan',
                        'Tidak ada',
                    ],
                ],
            ],

            'RC2' => [
                [
                    'key' => 'rc2_personnel_clear',
                    'text' => 'Personil & Peralatan sudah turun dari ketinggian dan tidak berada di lokasi pekerjaan sebelum Penormalan Jaringan.',
                    'options' => ['YA', 'TIDAK'],
                ],
                [
                    'key' => 'rc2_other_risk',
                    'text' => 'Apakah Masih Ada Aktivitas Observasi Resiko Lainnya Pada Pekerjaan Ini Selain Bekerja Pada Ketinggian?',
                    'options' => [
                        'Ada, Bekerja Pada Jaringan Tidak Bertegangan',
                        'Ada, Bekerja Pada Jaringan Bertegangan',
                        'Tidak ada',
                    ],
                ],
            ],

            'RC3' => [
                [
                    'key' => 'rc3_other_risk',
                    'text' => 'Apakah Masih Ada Aktivitas Observasi Resiko Lainnya Pada Pekerjaan Ini Selain Bekerja Pada Jaringan Bertegangan?',
                    'options' => [
                        'Ada, Bekerja Pada Jaringan Tidak Bertegangan',
                        'Ada, Bekerja Pada Ketinggian',
                        'Tidak Ada',
                    ],
                ],
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI RC DAN FOLLOW-UP
    |--------------------------------------------------------------------------
    */

    private function questionsByRC(): array
    {
        return [
            'RC1' => $this->questionsRC1(),
            'RC2' => $this->questionsRC2(),
            'RC3' => $this->questionsRC3(),
        ];
    }

    private function answerPrefixes(): array
    {
        return [
            'RC1' => 'answers',
            'RC2' => 'rc2_answers',
            'RC3' => 'rc3_answers',
        ];
    }

    private function otherRiskKeys(): array
    {
        return [
            'RC1' => 'rc1_other_risk',
            'RC2' => 'rc2_other_risk',
            'RC3' => 'rc3_other_risk',
        ];
    }

    private function executionEvidenceKeys(): array
    {
        return [
            'RC1' => 'rc1_pelaksanaan',
            'RC2' => 'rc2_pelaksanaan',
            'RC3' => 'rc3_pelaksanaan',
        ];
    }

    private function followupMap(): array
    {
        return [
            'RC1' => [
                'Ada, Bekerja Pada Ketinggian' => 'RC2',
                'Ada, Bekerja Pada Jaringan Bertegangan' => 'RC3',
            ],

            'RC2' => [
                'Ada, Bekerja Pada Jaringan Tidak Bertegangan' => 'RC1',
                'Ada, Bekerja Pada Jaringan Bertegangan' => 'RC3',
            ],

            'RC3' => [
                'Ada, Bekerja Pada Jaringan Tidak Bertegangan' => 'RC1',
                'Ada, Bekerja Pada Ketinggian' => 'RC2',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | MENENTUKAN RC FOLLOW-UP
    |--------------------------------------------------------------------------
    */

    private function determineFollowupRC(
        string $selectedRC,
        ?string $otherRiskValue
    ): ?string {
        if (!$otherRiskValue) {
            return null;
        }

        // Pilihan tidak ada tidak memerlukan pertanyaan lanjutan.
        if (mb_strtolower(trim($otherRiskValue)) === 'tidak ada') {
            return null;
        }

        $map = $this->followupMap();

        return $map[$selectedRC][$otherRiskValue] ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN FORM CCV
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('pekerja.ccv.create', [
            'questions' => $this->questionsRC1(),
            'questionsRC2' => $this->questionsRC2(),
            'questionsRC3' => $this->questionsRC3(),
            'closingQuestions' => $this->closingQuestions(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN FORM CCV
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI PILIHAN RC
        |--------------------------------------------------------------------------
        */

        $selectedRC = $request->input('selected_rc');

        if (!in_array($selectedRC, ['RC1', 'RC2', 'RC3'], true)) {
            return back()
                ->withErrors([
                    'selected_rc' => 'Risk Containment tidak valid.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL KONFIGURASI PERTANYAAN
        |--------------------------------------------------------------------------
        */

        $questionsByRC = $this->questionsByRC();
        $answerPrefixes = $this->answerPrefixes();
        $otherRiskKeys = $this->otherRiskKeys();
        $executionEvidenceKeys = $this->executionEvidenceKeys();

        $selectedQuestions = $questionsByRC[$selectedRC];
        $prefix = $answerPrefixes[$selectedRC];

        $closingQuestions = $this->closingQuestions();
        $selectedClosingQuestions = $closingQuestions[$selectedRC];

        $otherRiskKey = $otherRiskKeys[$selectedRC];

        /*
        |--------------------------------------------------------------------------
        | TENTUKAN RISIKO TAMBAHAN
        |--------------------------------------------------------------------------
        */

        $otherRiskValue = $request->input(
            'closing_answers.' . $otherRiskKey
        );

        $followupRC = $this->determineFollowupRC(
            $selectedRC,
            is_string($otherRiskValue) ? $otherRiskValue : null
        );

        /*
        |--------------------------------------------------------------------------
        | ATURAN VALIDASI DASAR
        |--------------------------------------------------------------------------
        */

        $rules = [
            'observer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'company' => [
                'required',
                'string',
                'max:255',
            ],

            'position' => [
                'required',
                'string',
                'max:255',
            ],

            'department' => [
                'nullable',
                'string',
                'max:255',
            ],

            'unit_induk' => [
                'required',
                'string',
                'max:255',
            ],

            'work_location' => [
                'required',
                'string',
                'max:255',
            ],

            'work_order_number' => [
                'nullable',
                'string',
                'max:255',
            ],

            'executing_unit' => [
                'required',
                'string',
                'max:255',
            ],

            'customer_service_unit' => [
                'nullable',
                'string',
                'max:255',
            ],

            'supervisor_present' => [
                'required',
                Rule::in(['ya', 'tidak']),
            ],

            'selected_rc' => [
                'required',
                Rule::in(['RC1', 'RC2', 'RC3']),
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PERTANYAAN UTAMA
        |--------------------------------------------------------------------------
        */

        $this->addQuestionValidationRules(
            $rules,
            $selectedQuestions,
            $prefix
        );

        /*
        |--------------------------------------------------------------------------
        | VALIDASI FOTO DOKUMENTASI PELAKSANAAN
        |--------------------------------------------------------------------------
        */

        $executionEvidenceKey = $executionEvidenceKeys[$selectedRC];

        $rules['evidence.' . $executionEvidenceKey] = [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:10240',
        ];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PERTANYAAN SELESAI PEKERJAAN
        |--------------------------------------------------------------------------
        */

        foreach ($selectedClosingQuestions as $question) {
            $rules['closing_answers.' . $question['key']] = [
                'required',
                Rule::in($question['options']),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PERTANYAAN FOLLOW-UP
        |--------------------------------------------------------------------------
        */

        if ($followupRC !== null) {
            $followupQuestions = $questionsByRC[$followupRC];
            $followupPrefix = 'followup_answers.' . $followupRC;

            $this->addQuestionValidationRules(
                $rules,
                $followupQuestions,
                $followupPrefix
            );
        }

        /*
        |--------------------------------------------------------------------------
        | JALANKAN VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            $rules,
            [
                'required' => ':attribute wajib diisi.',
                'string' => ':attribute harus berupa teks.',
                'max.string' => ':attribute maksimal 255 karakter.',
                'max.file' => ':attribute maksimal berukuran 10 MB.',
                'image' => ':attribute harus berupa gambar.',
                'mimes' => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
                'supervisor_present.in' => 'Pilihan kehadiran pengawas tidak valid.',
                'selected_rc.in' => 'Pilihan Risk Containment tidak valid.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | PERSIAPAN PENYIMPANAN
        |--------------------------------------------------------------------------
        */

        $storedFiles = [];
        $transactionStarted = false;

        try {
            /*
            |--------------------------------------------------------------------------
            | MULAI TRANSAKSI DATABASE
            |--------------------------------------------------------------------------
            */

            DB::beginTransaction();
            $transactionStarted = true;

            /*
            |--------------------------------------------------------------------------
            | SIMPAN DATA OBSERVASI
            |--------------------------------------------------------------------------
            */

            $observation = CcvObservation::create([
                'user_id' => Auth::id(),

                'observer_name' => $validated['observer_name'],

                'company' => $validated['company'],

                'position' => $validated['position'],

                'department' => $validated['department'] ?? null,

                'unit_induk' => $validated['unit_induk'],

                'work_location' => $validated['work_location'],

                'work_order_number' =>
                    $validated['work_order_number'] ?? null,

                'executing_unit' => $validated['executing_unit'],

                'customer_service_unit' =>
                    $validated['customer_service_unit'] ?? null,

                'supervisor_present' =>
                    $validated['supervisor_present'] === 'ya' ? 1 : 0,

                'risk_code' => $selectedRC,

                'other_risk' =>
                    $validated['closing_answers'][$otherRiskKey],

                'submitted_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN JAWABAN RC UTAMA
            |--------------------------------------------------------------------------
            */

            $this->saveRiskAnswers(
                $request,
                $validated,
                $observation,
                $selectedRC,
                $selectedQuestions,
                $prefix,
                $storedFiles
            );

            /*
            |--------------------------------------------------------------------------
            | SIMPAN JAWABAN RC FOLLOW-UP
            |--------------------------------------------------------------------------
            */

            if ($followupRC !== null) {
                $followupQuestions = $questionsByRC[$followupRC];

                $followupPrefix = 'followup_answers.' . $followupRC;

                $this->saveRiskAnswers(
                    $request,
                    $validated,
                    $observation,
                    $followupRC,
                    $followupQuestions,
                    $followupPrefix,
                    $storedFiles
                );
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN JAWABAN SELESAI PEKERJAAN
            |--------------------------------------------------------------------------
            */

            $closingAnswers = [];

            foreach ($selectedClosingQuestions as $question) {
                $closingAnswers[$question['key']] =
                    $observation->answers()->create([
                        'risk_code' => $selectedRC,

                        'question_key' => $question['key'],

                        'question_text' => $question['text'],

                        'answer' =>
                            $validated['closing_answers'][$question['key']],
                    ]);
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN FOTO DOKUMENTASI PELAKSANAAN
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('evidence.' . $executionEvidenceKey)) {
                $file = $request->file(
                    'evidence.' . $executionEvidenceKey
                );

                $closingAnswerKey = match ($selectedRC) {
                    'RC1' => 'rc1_normalization',
                    'RC2' => 'rc2_personnel_clear',
                    'RC3' => 'rc3_other_risk',
                };

                $closingAnswer = $closingAnswers[$closingAnswerKey] ?? null;

                if (!$closingAnswer) {
                    throw new \RuntimeException(
                        'Jawaban untuk dokumentasi pelaksanaan tidak ditemukan.'
                    );
                }

                $this->storeEvidence(
                    $file,
                    $closingAnswer,
                    $storedFiles
                );
            }

            /*
            |--------------------------------------------------------------------------
            | COMMIT TRANSAKSI
            |--------------------------------------------------------------------------
            */

            DB::commit();
            $transactionStarted = false;

            return redirect()
                ->route('pekerja.ccv.create')
                ->with('success', 'Laporan CCV berhasil disimpan.');

        } catch (Throwable $e) {
            /*
            |--------------------------------------------------------------------------
            | ROLLBACK DATABASE
            |--------------------------------------------------------------------------
            */

            if ($transactionStarted) {
                try {
                    DB::rollBack();
                } catch (Throwable $rollbackError) {
                    Log::error('GAGAL ROLLBACK TRANSAKSI CCV', [
                        'message' => $rollbackError->getMessage(),
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | HAPUS FILE YANG TELAH TERSIMPAN
            |--------------------------------------------------------------------------
            */

            foreach ($storedFiles as $file) {
                try {
                    Storage::disk('public')->delete($file);
                } catch (Throwable $deleteError) {
                    Log::error('GAGAL MENGHAPUS FILE EVIDENCE CCV', [
                        'file' => $file,
                        'message' => $deleteError->getMessage(),
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | CATAT ERROR
            |--------------------------------------------------------------------------
            */

            Log::error('GAGAL MENYIMPAN LAPORAN CCV', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => Auth::id(),
                'selected_rc' => $selectedRC,
                'followup_rc' => $followupRC,
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan laporan CCV. Silakan periksa kembali data dan dokumentasi yang diunggah.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT ATURAN VALIDASI PERTANYAAN DAN EVIDENCE
    |--------------------------------------------------------------------------
    */

    private function addQuestionValidationRules(
        array &$rules,
        array $questions,
        string $answerPrefix
    ): void {
        foreach ($questions as $question) {

            /*
            |--------------------------------------------------------------------------
            | ITEM KHUSUS UPLOAD FOTO
            |--------------------------------------------------------------------------
            */

            if (($question['type'] ?? null) === 'evidence') {
                $rules['evidence.' . $question['evidence']] = [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:10240',
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI JAWABAN YA/TIDAK
            |--------------------------------------------------------------------------
            */

            $rules[
                $answerPrefix . '.' . $question['key']
            ] = [
                'required',
                Rule::in(['ya', 'tidak']),
            ];

            /*
            |--------------------------------------------------------------------------
            | VALIDASI FOTO BUKTI PERTANYAAN
            |--------------------------------------------------------------------------
            */

            if (!empty($question['evidence'])) {
                $rules['evidence.' . $question['evidence']] = [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:10240',
                ];
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN JAWABAN DAN FOTO BUKTI
    |--------------------------------------------------------------------------
    */

    private function saveRiskAnswers(
        Request $request,
        array $validated,
        CcvObservation $observation,
        string $selectedRC,
        array $questions,
        string $answerPrefix,
        array &$storedFiles
    ): void {
        $savedAnswers = [];

        foreach ($questions as $question) {

            /*
            |--------------------------------------------------------------------------
            | ITEM KHUSUS UPLOAD FOTO
            |--------------------------------------------------------------------------
            */

            if (($question['type'] ?? null) === 'evidence') {
                $evidenceKey = $question['evidence'];
                $answerKey = $question['answer_key'];

                $ccvAnswer = $savedAnswers[$answerKey] ?? null;

                if (!$ccvAnswer) {
                    throw new \RuntimeException(
                        'Jawaban untuk foto ' .
                        $question['text'] .
                        ' tidak ditemukan.'
                    );
                }

                if ($request->hasFile('evidence.' . $evidenceKey)) {
                    $file = $request->file(
                        'evidence.' . $evidenceKey
                    );

                    $this->storeEvidence(
                        $file,
                        $ccvAnswer,
                        $storedFiles
                    );
                }

                // Foto tidak dibuat sebagai jawaban baru.
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | AMBIL JAWABAN YANG SUDAH DIVALIDASI
            |--------------------------------------------------------------------------
            */

            $answer = data_get(
                $validated,
                $answerPrefix . '.' . $question['key']
            );

            if ($answer === null) {
                throw new \RuntimeException(
                    'Jawaban pertanyaan ' .
                    $question['key'] .
                    ' tidak ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN JAWABAN KE DATABASE
            |--------------------------------------------------------------------------
            */

            $ccvAnswer = $observation->answers()->create([
                'risk_code' => $selectedRC,

                'question_key' => $question['key'],

                'question_text' => $question['text'],

                'answer' => $answer,
            ]);

            $savedAnswers[$question['key']] = $ccvAnswer;

            /*
            |--------------------------------------------------------------------------
            | SIMPAN FOTO BUKTI PERTANYAAN
            |--------------------------------------------------------------------------
            */

            if (!empty($question['evidence'])) {
                $evidenceKey = $question['evidence'];

                if ($request->hasFile('evidence.' . $evidenceKey)) {
                    $file = $request->file(
                        'evidence.' . $evidenceKey
                    );

                    $this->storeEvidence(
                        $file,
                        $ccvAnswer,
                        $storedFiles
                    );
                }
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FUNGSI PENYIMPANAN EVIDENCE
    |--------------------------------------------------------------------------
    */

    private function storeEvidence(
        UploadedFile $file,
        $ccvAnswer,
        array &$storedFiles
    ): void {
        /*
        |--------------------------------------------------------------------------
        | SIMPAN FILE KE STORAGE PUBLIC
        |--------------------------------------------------------------------------
        */

        $path = $file->store(
            'ccv-evidence',
            'public'
        );

        if (!$path) {
            throw new \RuntimeException(
                'Gagal menyimpan foto dokumentasi.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CATAT FILE UNTUK KEPERLUAN ROLLBACK
        |--------------------------------------------------------------------------
        */

        $storedFiles[] = $path;

        /*
        |--------------------------------------------------------------------------
        | SIMPAN INFORMASI FILE KE DATABASE
        |--------------------------------------------------------------------------
        */

        $ccvAnswer->evidences()->create([
            'file_path' => $path,

            'original_name' => $file->getClientOriginalName(),

            'mime_type' => $file->getMimeType(),

            'file_size' => $file->getSize(),
        ]);
    }
}