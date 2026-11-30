<?php

namespace App\Http\Controllers\Ccv;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CcvFormController extends Controller
{
    /**
     * Pertanyaan RC1 - Bekerja Pada Jaringan Tidak Bertegangan.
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
        ];
    }

    /**
     * Pertanyaan RC2 - Bekerja Pada Ketinggian.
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
                'text' => 'Menggunakan Tangga (Diikat & anti slip) / Mobil skylift.',
                'evidence' => 'rc2_tangga',
            ],
        ];
    }

    /**
     * Pertanyaan RC3 - Bekerja Pada Jaringan Bertegangan.
     */
    private function questionsRC3(): array
    {
        return [
            [
                'key' => 'rc3_metode_kerja',
                'text' => 'Memastikan memiliki Metode pekerjaan dalam keadaan bertegangan pada (SR / JTR / JTM).',
                'evidence' => null,
            ],
            [
                'key' => 'rc3_apd',
                'text' => 'Menggunakan APD (Sarung Tangan Berisolasi, Sepatu Safety, Helm) pada saat pekerjaan.',
                'evidence' => 'rc3_apd',
            ],
            [
                'key' => 'rc3_alat_kerja_berisolasi',
                'text' => 'Menggunakan Alat kerja berisolasi.',
                'evidence' => null,
            ],
        ];
    }

    /**
     * Pertanyaan tambahan pada RC3.
     */
    private function questionRC3OtherRisk(): array
    {
        return [
            'key' => 'rc3_aktivitas_risiko_lain',
            'text' => 'Apakah masih ada aktivitas observasi risiko lainnya pada pekerjaan ini selain bekerja pada jaringan bertegangan?',
            'options' => [
                'ada_tidak_bertegangan' => 'Ada, bekerja pada jaringan tidak bertegangan.',
                'ada_ketinggian' => 'Ada, bekerja pada ketinggian.',
                'tidak_ada' => 'Tidak ada.',
            ],
        ];
    }

    /**
     * Menampilkan formulir CCV.
     */
    public function create()
    {
        $questions = $this->questionsRC1();
        $questionsRC2 = $this->questionsRC2();
        $questionsRC3 = $this->questionsRC3();
        $rc3Question = $this->questionRC3OtherRisk();

        return view('pekerja.ccv.create', compact(
            'questions',
            'questionsRC2',
            'questionsRC3',
            'rc3Question'
        ));
    }

    /**
     * Menyimpan formulir CCV.
     */
    public function store(Request $request)
    {
        $request->validate([
            'selected_rc' => [
                'required',
                Rule::in(['RC1', 'RC2', 'RC3']),
            ],
        ], [
            'selected_rc.required' => 'Pilih salah satu Risk Containment.',
            'selected_rc.in' => 'Pilihan Risk Containment tidak valid.',
        ]);

        $selectedRC = $request->input('selected_rc');

        $rules = [
            'observer_name' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],

            'work_location' => ['required', 'string', 'max:255'],
            'work_order_number' => ['nullable', 'string', 'max:255'],
            'executing_unit' => ['required', 'string', 'max:255'],
            'customer_service_unit' => ['nullable', 'string', 'max:255'],

            'supervisor_present' => [
                'required',
                Rule::in(['ya', 'tidak']),
            ],
        ];

        $questionsRC1 = $this->questionsRC1();
        $questionsRC2 = $this->questionsRC2();
        $questionsRC3 = $this->questionsRC3();
        $rc3Question = $this->questionRC3OtherRisk();

        /*
         * Validasi pertanyaan dan foto RC1.
         */
        if ($selectedRC === 'RC1') {
            foreach ($questionsRC1 as $question) {
                $rules['answers.' . $question['key']] = [
                    'required',
                    Rule::in(['ya', 'tidak']),
                ];

                if ($question['evidence']) {
                    $rules['evidence.' . $question['evidence']] = [
                        'required',
                        'image',
                        'max:10240',
                    ];
                }
            }

            $rules['evidence.rc1_pelaksanaan'] = [
                'required',
                'image',
                'max:10240',
            ];
        }

        /*
         * Validasi pertanyaan dan foto RC2.
         */
        if ($selectedRC === 'RC2') {
            foreach ($questionsRC2 as $question) {
                $rules['answers.' . $question['key']] = [
                    'required',
                    Rule::in(['ya', 'tidak']),
                ];

                if ($question['evidence']) {
                    $rules['evidence.' . $question['evidence']] = [
                        'required',
                        'image',
                        'max:10240',
                    ];
                }
            }

            $rules['evidence.rc2_pelaksanaan'] = [
                'required',
                'image',
                'max:10240',
            ];
        }

        /*
         * Validasi pertanyaan dan foto RC3.
         */
        if ($selectedRC === 'RC3') {
            foreach ($questionsRC3 as $question) {
                $rules['answers.' . $question['key']] = [
                    'required',
                    Rule::in(['ya', 'tidak']),
                ];

                if ($question['evidence']) {
                    $rules['evidence.' . $question['evidence']] = [
                        'required',
                        'image',
                        'max:10240',
                    ];
                }
            }

            $rules['evidence.rc3_pelaksanaan'] = [
                'required',
                'image',
                'max:10240',
            ];

            $rules['rc3_answer'] = [
                'required',
                Rule::in(array_keys($rc3Question['options'])),
            ];
        }

        $validated = $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'image' => 'Bukti harus berupa file gambar.',
            'max' => 'Ukuran gambar maksimal 10 MB.',
            'answers.*.in' => 'Pilih YA atau TIDAK.',
            'rc3_answer.in' => 'Pilihan jawaban aktivitas risiko lainnya tidak valid.',
        ]);

        $storedFiles = [];

        DB::beginTransaction();

        try {
            $observation = CcvObservation::create([
                'user_id' => $request->user()->id,
                'observer_name' => $validated['observer_name'],
                'company' => $validated['company'],
                'position' => $validated['position'],
                'department' => $validated['department'] ?? null,

                'unit_induk' => 'UID KALSELTENG',
                'work_location' => $validated['work_location'],
                'work_order_number' => $validated['work_order_number'] ?? null,
                'executing_unit' => $validated['executing_unit'],
                'customer_service_unit' => $validated['customer_service_unit'] ?? null,

                'supervisor_present' => $validated['supervisor_present'] === 'ya',
                'risk_code' => $selectedRC,
                'other_risk' => null,
                'submitted_at' => now(),
            ]);

            /*
             * Simpan jawaban dan bukti foto sesuai RC yang dipilih.
             */
            if ($selectedRC === 'RC1') {
                $this->saveRiskAnswers(
                    $request,
                    $observation,
                    'RC1',
                    $questionsRC1,
                    'evidence.rc1_pelaksanaan',
                    $storedFiles
                );
            }

            if ($selectedRC === 'RC2') {
                $this->saveRiskAnswers(
                    $request,
                    $observation,
                    'RC2',
                    $questionsRC2,
                    'evidence.rc2_pelaksanaan',
                    $storedFiles
                );
            }

            if ($selectedRC === 'RC3') {
                $this->saveRiskAnswers(
                    $request,
                    $observation,
                    'RC3',
                    $questionsRC3,
                    'evidence.rc3_pelaksanaan',
                    $storedFiles
                );

                // Simpan pertanyaan tambahan aktivitas risiko lainnya.
                $observation->answers()->create([
                    'risk_code' => 'RC3',
                    'question_key' => $rc3Question['key'],
                    'question_text' => $rc3Question['text'],
                    'answer' => $validated['rc3_answer'],
                ]);
            }

            DB::commit();

            return redirect()
                ->route('pekerja.ccv.create')
                ->with(
                    'success',
                    "Laporan CCV {$selectedRC} berhasil dikirim."
                );

        } catch (\Throwable $e) {
            DB::rollBack();

            if (!empty($storedFiles)) {
                Storage::disk('public')->delete($storedFiles);
            }

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Laporan CCV gagal disimpan. Silakan coba lagi.'
                );
        }
    }

    /**
     * Menyimpan jawaban pertanyaan dan bukti foto untuk masing-masing RC.
     */
    private function saveRiskAnswers(
        Request $request,
        CcvObservation $observation,
        string $riskCode,
        array $questions,
        string $finalEvidenceKey,
        array &$storedFiles
    ): void {
        foreach ($questions as $question) {
            $answer = $observation->answers()->create([
                'risk_code' => $riskCode,
                'question_key' => $question['key'],
                'question_text' => $question['text'],
                'answer' => $request->input(
                    'answers.' . $question['key']
                ),
            ]);

            // Simpan foto yang terkait langsung dengan pertanyaan.
            if ($question['evidence']) {
                $file = $request->file(
                    'evidence.' . $question['evidence']
                );

                if ($file) {
                    $this->saveEvidence(
                        $answer,
                        $file,
                        $storedFiles
                    );
                }
            }

            // Foto pelaksanaan disimpan pada jawaban pertanyaan terakhir.
            if ($question === end($questions)) {
                $finalFile = $request->file($finalEvidenceKey);

                if ($finalFile) {
                    $this->saveEvidence(
                        $answer,
                        $finalFile,
                        $storedFiles
                    );
                }
            }
        }
    }

    /**
     * Menyimpan bukti foto.
     */
    private function saveEvidence(
        $answer,
        $file,
        array &$storedFiles
    ): void {
        $path = $file->store('ccv-evidence', 'public');

        $storedFiles[] = $path;

        $answer->evidences()->create([
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }
}