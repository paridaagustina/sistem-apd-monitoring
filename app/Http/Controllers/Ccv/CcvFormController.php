<?php

namespace App\Http\Controllers\Ccv;

use App\Http\Controllers\Controller;
use App\Models\CcvObservation;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CcvFormController extends Controller
{
    /**
     * PERTANYAAN RC1
     * Bekerja Pada Jaringan Tidak Bertegangan.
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
     * PERTANYAAN RC2
     * Bekerja Pada Ketinggian.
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
     * PERTANYAAN RC3
     * Bekerja Pada Jaringan Bertegangan.
     */
    private function questionsRC3(): array
    {
        return [
            [
                'key' => 'work_method',
                'text' => 'Memastikan memiliki metode pekerjaan dalam keadaan bertegangan pada (SR / JTR / JTM).',
                'evidence' => null,
            ],
            [
                'key' => 'apd',
                'text' => 'Menggunakan APD (Sarung Tangan Berisolasi, Sepatu Safety, Helm) pada saat pekerjaan.',
                'evidence' => 'rc3_apd',
                'answer' => 'foto_diunggah',
            ],
            [
                'key' => 'insulated_tools',
                'text' => 'Menggunakan alat kerja berisolasi.',
                'evidence' => null,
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

        return view('pekerja.ccv.create', compact(
            'questions',
            'questionsRC2',
            'questionsRC3'
        ));
    }

    /**
     * Menyimpan formulir CCV.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $userId = $user->getAuthIdentifier();

        /*
         * Validasi pilihan RC.
         */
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

        /*
         * Validasi identitas observer dan pekerjaan.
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
        ];

        /*
         * Ambil daftar pertanyaan.
         */
        $questionsRC1 = $this->questionsRC1();
        $questionsRC2 = $this->questionsRC2();
        $questionsRC3 = $this->questionsRC3();

        /*
         * Tentukan pertanyaan dan prefix jawaban berdasarkan RC.
         */
        $answerPrefix = match ($selectedRC) {
            'RC1' => 'answers',
            'RC2' => 'rc2_answers',
            'RC3' => 'rc3_answers',
        };

        $selectedQuestions = match ($selectedRC) {
            'RC1' => $questionsRC1,
            'RC2' => $questionsRC2,
            'RC3' => $questionsRC3,
        };

        /*
         * Validasi jawaban pertanyaan RC terpilih.
         */
        foreach ($selectedQuestions as $question) {
            if (isset($question['answer'])) {
                continue;
            }

            $rules[$answerPrefix . '.' . $question['key']] = [
                'required',
                Rule::in(['ya', 'tidak']),
            ];
        }

        /*
         * VALIDASI PERTANYAAN TERAKHIR RC1.
         *
         * Pertanyaan ini berada di Blade dengan name="rc1_other_risk".
         * Jawabannya akan disimpan ke kolom other_risk.
         */
        if ($selectedRC === 'RC1') {
            $rules['rc1_other_risk'] = [
                'required',
                Rule::in([
                    'Ada, Bekerja Pada Ketinggian',
                    'Ada, Bekerja Pada Jaringan Bertegangan',
                    'Tidak ada',
                ]),
            ];
        }

        /*
         * Validasi foto untuk setiap pertanyaan.
         */
        foreach ($selectedQuestions as $question) {
            if (!empty($question['evidence'])) {
                $rules['evidence.' . $question['evidence']] = [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:10240',
                ];
            }
        }

        /*
         * Validasi foto dokumentasi pelaksanaan.
         */
        $finalEvidenceKey = strtolower($selectedRC) . '_pelaksanaan';

        $rules['evidence.' . $finalEvidenceKey] = [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:10240',
        ];

        /*
         * Jalankan seluruh validasi.
         */
        $validated = $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'image' => 'Bukti harus berupa file gambar.',
            'mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'max' => 'Ukuran gambar maksimal 10 MB.',
            'in' => 'Pilihan jawaban tidak valid.',
        ], [
            'observer_name' => 'Nama Observer',
            'company' => 'Perusahaan',
            'position' => 'Jabatan Observer',
            'work_location' => 'Lokasi Pekerjaan',
            'executing_unit' => 'Unit Pelaksana',
            'supervisor_present' => 'Fungsi Pengawas',
            'selected_rc' => 'Risk Containment',
            'rc1_other_risk' => 'Pertanyaan risiko lainnya RC1',
        ]);

        /*
         * Ambil jawaban pertanyaan terakhir RC1.
         */
        $otherRisk = $selectedRC === 'RC1'
            ? $validated['rc1_other_risk']
            : null;

        /*
         * Menampung file yang berhasil diunggah.
         */
        $storedFiles = [];

        DB::beginTransaction();

        try {
            /*
             * SIMPAN DATA OBSERVASI.
             */
            $observation = CcvObservation::create([
                'user_id' => $userId,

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

                // Simpan jawaban pertanyaan terakhir RC1.
                'other_risk' => $otherRisk,

                'submitted_at' => now(),
            ]);

            /*
             * SIMPAN JAWABAN DAN FOTO RC TERPILIH.
             */
            $this->saveRiskAnswers(
                $request,
                $observation,
                $selectedRC,
                $selectedQuestions,
                $answerPrefix,
                $finalEvidenceKey,
                $storedFiles
            );

            DB::commit();

            return redirect()
                ->route('pekerja.ccv.create')
                ->with(
                    'success',
                    "Laporan CCV {$selectedRC} berhasil dikirim."
                );

        } catch (\Throwable $e) {
            DB::rollBack();

            /*
             * Hapus foto jika penyimpanan database gagal.
             */
            if (!empty($storedFiles)) {
                Storage::disk('public')->delete($storedFiles);
            }

            /*
             * Catat error lengkap di log Laravel.
             */
            Log::error('Gagal menyimpan formulir CCV', [
                'user_id' => $userId,
                'risk_code' => $selectedRC,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $message = config('app.debug')
                ? 'Gagal menyimpan CCV: ' . $e->getMessage()
                : 'Laporan CCV gagal disimpan. Silakan hubungi administrator.';

            return back()
                ->withInput()
                ->with('error', $message);
        }
    }

    /**
     * Menyimpan jawaban pertanyaan dan bukti foto.
     */
    private function saveRiskAnswers(
        Request $request,
        CcvObservation $observation,
        string $riskCode,
        array $questions,
        string $answerPrefix,
        string $finalEvidenceKey,
        array &$storedFiles
    ): void {
        foreach ($questions as $index => $question) {

            /*
             * Ambil jawaban dari input sesuai RC.
             */
            if (isset($question['answer'])) {
                $answerValue = $question['answer'];
            } else {
                $answerValue = $request->input(
                    $answerPrefix . '.' . $question['key']
                );
            }

            /*
             * Simpan jawaban ke tabel detail.
             */
            $answer = $observation->answers()->create([
                'risk_code' => $riskCode,
                'question_key' => $question['key'],
                'question_text' => $question['text'],
                'answer' => $answerValue,
            ]);

            /*
             * Simpan foto yang terkait dengan pertanyaan.
             */
            if (!empty($question['evidence'])) {
                $file = $request->file(
                    'evidence.' . $question['evidence']
                );

                if ($file instanceof UploadedFile) {
                    $this->saveEvidence(
                        $answer,
                        $file,
                        $storedFiles
                    );
                }
            }

            /*
             * Foto dokumentasi pelaksanaan disimpan
             * pada jawaban pertanyaan terakhir dalam daftar RC.
             */
            if ($index === count($questions) - 1) {
                $finalFile = $request->file(
                    'evidence.' . $finalEvidenceKey
                );

                if ($finalFile instanceof UploadedFile) {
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
     * Menyimpan file bukti ke storage public.
     */
    private function saveEvidence(
        object $answer,
        UploadedFile $file,
        array &$storedFiles
    ): void {
        $path = $file->store('ccv-evidence', 'public');

        if (!$path) {
            throw new \RuntimeException(
                'Gagal menyimpan file bukti CCV.'
            );
        }

        $storedFiles[] = $path;

        $answer->evidences()->create([
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }
}