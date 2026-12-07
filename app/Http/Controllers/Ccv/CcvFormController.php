<?php

namespace App\Http\Controllers\Ccv;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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
                'evidence' => 'rc1_cek_tegangan',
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
        | VALIDASI RC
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
        | MENENTUKAN PERTANYAAN BERDASARKAN RC
        |--------------------------------------------------------------------------
        */

        $questionsByRC = [
            'RC1' => $this->questionsRC1(),
            'RC2' => $this->questionsRC2(),
            'RC3' => $this->questionsRC3(),
        ];

        $answerPrefix = [
            'RC1' => 'answers',
            'RC2' => 'rc2_answers',
            'RC3' => 'rc3_answers',
        ];

        $selectedQuestions = $questionsByRC[$selectedRC];

        $prefix = $answerPrefix[$selectedRC];

        $selectedClosingQuestions =
            $this->closingQuestions()[$selectedRC];

        
/*
|--------------------------------------------------------------------------
| MENENTUKAN RISIKO TAMBAHAN
|--------------------------------------------------------------------------
*/

$otherRiskKey = match ($selectedRC) {
    'RC1' => 'rc1_other_risk',
    'RC2' => 'rc2_other_risk',
    'RC3' => 'rc3_other_risk',
};

$otherRiskValue = $request->input(
    'closing_answers.' . $otherRiskKey
);

$followupMap = [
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

$followupRC = $followupMap[$selectedRC][$otherRiskValue] ?? null;

        /*
        |--------------------------------------------------------------------------
        | VALIDASI IDENTITAS DAN PEKERJAAN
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
        | VALIDASI JAWABAN PERTANYAAN UTAMA
        |--------------------------------------------------------------------------
        */

        foreach ($selectedQuestions as $question) {
            $rules[$prefix . '.' . $question['key']] = [
                'required',
                Rule::in(['ya', 'tidak']),
            ];

            // Validasi foto bukti jika pertanyaan memiliki evidence.
            if (!empty($question['evidence'])) {
                $rules[
                    'evidence.' . $question['evidence']
                ] = [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:10240',
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI FOTO PELAKSANAAN RC3
        |--------------------------------------------------------------------------
        */

        if ($selectedRC === 'RC3') {
            $rules['evidence.rc3_pelaksanaan'] = [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PERTANYAAN SELESAI PEKERJAAN
        |--------------------------------------------------------------------------
        */

        foreach ($selectedClosingQuestions as $question) {
            $rules[
                'closing_answers.' . $question['key']
            ] = [
                'required',
                Rule::in($question['options']),
            ];
        }


/*
|--------------------------------------------------------------------------
| VALIDASI OBSERVASI RISIKO TAMBAHAN
|--------------------------------------------------------------------------
*/

if ($followupRC) {

    $followupQuestions = $questionsByRC[$followupRC];

    foreach ($followupQuestions as $question) {

        $rules[
            'followup_answers.' .
            $followupRC . '.' .
            $question['key']
        ] = [
            'required',
            Rule::in(['ya', 'tidak']),
        ];

        if (!empty($question['evidence'])) {

            $rules[
                'evidence.' . $question['evidence']
            ] = [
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
        | EKSEKUSI VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            $rules,
            [
                'required' =>
                    ':attribute wajib diisi.',

                'image' =>
                    ':attribute harus berupa gambar.',

                'mimes' =>
                    ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',

                'max' =>
                    ':attribute maksimal 10 MB.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA DENGAN TRANSACTION
        |--------------------------------------------------------------------------
        */

        $storedFiles = [];

        DB::beginTransaction();

        try {
            /*
            |--------------------------------------------------------------------------
            | SIMPAN OBSERVASI CCV
            |--------------------------------------------------------------------------
            */

            $otherRiskKey = match ($selectedRC) {
                'RC1' => 'rc1_other_risk',
                'RC2' => 'rc2_other_risk',
                'RC3' => 'rc3_other_risk',
            };

            $observation = CcvObservation::create([
                'user_id' => Auth::id(),

                'observer_name' =>
                    $validated['observer_name'],

                'company' =>
                    $validated['company'],

                'position' =>
                    $validated['position'],

                'department' =>
                    $validated['department'] ?? null,

                'unit_induk' =>
                    $validated['unit_induk'],

                'work_location' =>
                    $validated['work_location'],

                'work_order_number' =>
                    $validated['work_order_number'] ?? null,

                'executing_unit' =>
                    $validated['executing_unit'],

                'customer_service_unit' =>
                    $validated['customer_service_unit'] ?? null,

                'supervisor_present' =>
                    $validated['supervisor_present'] === 'ya' ? 1 : 0,

                'risk_code' =>
                    $selectedRC,

                'other_risk' =>
                    $validated['closing_answers'][$otherRiskKey],

                'submitted_at' =>
                    now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN JAWABAN PERTANYAAN UTAMA DAN FOTO BUKTI
            |--------------------------------------------------------------------------
            */

            $this->saveRiskAnswers(
                $request,
                $observation,
                $selectedRC,
                $selectedQuestions,
                $prefix,
                $storedFiles
            );


/*
|--------------------------------------------------------------------------
| SIMPAN JAWABAN OBSERVASI RISIKO TAMBAHAN
|--------------------------------------------------------------------------
*/

if ($followupRC) {

    $followupQuestions = $questionsByRC[$followupRC];

    $this->saveRiskAnswers(
        $request,
        $observation,
        $followupRC,
        $followupQuestions,
        'followup_answers.' . $followupRC,
        $storedFiles
    );

}

            /*
            |--------------------------------------------------------------------------
            | SIMPAN JAWABAN SELESAI PEKERJAAN
            |--------------------------------------------------------------------------
            */

            foreach ($selectedClosingQuestions as $question) {
                $observation->answers()->create([
                    'risk_code' => $selectedRC,

                    'question_key' =>
                        $question['key'],

                    'question_text' =>
                        $question['text'],

                    'answer' =>
                        $validated['closing_answers'][$question['key']],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN FOTO PELAKSANAAN RC3
            |--------------------------------------------------------------------------
            */

            if (
                $selectedRC === 'RC3'
                && $request->hasFile('evidence.rc3_pelaksanaan')
            ) {
                $file = $request->file(
                    'evidence.rc3_pelaksanaan'
                );

                $path = $file->store(
                    'ccv-evidence',
                    'public'
                );

                $storedFiles[] = $path;

                // Buat jawaban khusus agar foto pelaksanaan
                // terhubung dengan relasi evidences().
                $ccvAnswer = $observation->answers()->create([
                    'risk_code' => 'RC3',

                    'question_key' => 'rc3_pelaksanaan',

                    'question_text' => 'Foto pelaksanaan pekerjaan RC3',

                    'answer' => 'Terlampir',
                ]);

                $ccvAnswer->evidences()->create([
                    'file_path' => $path,

                    'original_name' =>
                        $file->getClientOriginalName(),

                    'mime_type' =>
                        $file->getMimeType(),

                    'file_size' =>
                        $file->getSize(),
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | COMMIT TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::commit();

            return redirect()
                ->route('pekerja.ccv.create')
                ->with(
                    'success',
                    'Laporan CCV berhasil disimpan.'
                );

        } catch (Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | ROLLBACK TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::rollBack();

            // Hapus seluruh foto yang sudah terunggah.
            foreach ($storedFiles as $file) {
                Storage::disk('public')->delete($file);
            }

            // Catat detail error ke log Laravel.
            Log::error('GAGAL MENYIMPAN LAPORAN CCV', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => Auth::id(),
                'selected_rc' => $selectedRC,
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan CCV. Silakan periksa kembali data dan coba lagi.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN JAWABAN DAN FOTO BUKTI
    |--------------------------------------------------------------------------
    */

    private function saveRiskAnswers(
        Request $request,
        CcvObservation $observation,
        string $selectedRC,
        array $questions,
        string $answerPrefix,
        array &$storedFiles
    ): void {
        foreach ($questions as $question) {

            $answer = $request->input(
                $answerPrefix . '.' . $question['key']
            );

            /*
            |--------------------------------------------------------------------------
            | BUAT DATA JAWABAN
            |--------------------------------------------------------------------------
            */

            $ccvAnswer = $observation->answers()->create([
                'risk_code' => $selectedRC,

                'question_key' =>
                    $question['key'],

                'question_text' =>
                    $question['text'],

                'answer' =>
                    $answer,
            ]);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN FOTO BUKTI
            |--------------------------------------------------------------------------
            */

            if (!empty($question['evidence'])) {
                $evidenceKey = $question['evidence'];

                $inputName = 'evidence.' . $evidenceKey;

                if ($request->hasFile($inputName)) {

                    $file = $request->file($inputName);

                    $path = $file->store(
                        'ccv-evidence',
                        'public'
                    );

                    $storedFiles[] = $path;

                    $ccvAnswer->evidences()->create([
                        'file_path' =>
                            $path,

                        'original_name' =>
                            $file->getClientOriginalName(),

                        'mime_type' =>
                            $file->getMimeType(),

                        'file_size' =>
                            $file->getSize(),
                    ]);
                }
            }
        }
    }
}