<?php

namespace App\Http\Controllers;

use App\Models\ApdItem;
use App\Models\ApdInspection;
use App\Models\ApdInspectionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApdMonitoringController extends Controller
{
    /**
     * Menampilkan halaman monitoring APD.
     */
    public function index(): View
    {
        // Mengambil akun yang sedang login.
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Mengambil data pekerja yang terhubung dengan akun.
        $worker = $user->worker;

        // Memastikan pekerja terdaftar dan masih aktif.
        if (!$worker || !$worker->is_active) {
            abort(
                403,
                'Akun Anda belum terhubung dengan data pekerja aktif.'
            );
        }

        // Mengambil seluruh APD yang masih aktif.
        $items = ApdItem::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('apd.monitoring', compact('items', 'worker'));
    }

    /**
     * Menyimpan hasil pemeriksaan APD.
     */
    public function store(Request $request): RedirectResponse
    {
        // Mengambil akun yang sedang login.
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Identitas pekerja otomatis berdasarkan akun login.
        $worker = $user->worker;

        if (!$worker || !$worker->is_active) {
            abort(
                403,
                'Akun Anda belum terhubung dengan data pekerja aktif.'
            );
        }

        // Mengambil APD aktif yang wajib digunakan.
        $items = ApdItem::where('is_active', true)
            ->where('is_required', true)
            ->orderBy('id')
            ->get();

        // Memastikan tersedia APD wajib untuk diperiksa.
        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'checked_apd' => 'Belum ada APD wajib yang aktif.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([
            'checked_apd' => [
                'nullable',
                'array',
            ],

            'checked_apd.*' => [
                'integer',
                'distinct',
                'exists:apd_items,id',
            ],

            'video' => [
                'nullable',
                'file',
                'mimes:webm,mp4,mov,avi',
                'max:102400',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'checked_apd.*.integer' =>
                'Data checklist APD tidak valid.',

            'checked_apd.*.distinct' =>
                'Terdapat jenis APD yang dipilih lebih dari satu kali.',

            'checked_apd.*.exists' =>
                'Terdapat jenis APD yang tidak ditemukan.',

            'video.file' =>
                'File bukti harus berupa video.',

            'video.mimes' =>
                'Video harus berformat WEBM, MP4, MOV, atau AVI.',

            'video.max' =>
                'Ukuran video maksimal 100 MB.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | MEMERIKSA CHECKLIST APD
        |--------------------------------------------------------------------------
        */

        // Mengubah ID menjadi integer dan menghapus duplikat.
        $checkedIds = collect($data['checked_apd'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        // Mengambil ID APD yang aktif.
        $validIds = ApdItem::whereIn('id', $checkedIds)
            ->where('is_active', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        // Menolak APD yang tidak aktif atau tidak valid.
        if ($checkedIds->diff($validIds)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'checked_apd' =>
                    'Terdapat APD yang tidak aktif atau tidak valid.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | MENENTUKAN STATUS PEMERIKSAAN
        |--------------------------------------------------------------------------
        */

        // Seluruh ID APD wajib.
        $requiredIds = $items->pluck('id')
            ->map(fn ($id) => (int) $id);

        // Status lengkap jika seluruh APD wajib dicentang.
        $status = $requiredIds->diff($checkedIds)->isEmpty()
            ? 'complete'
            : 'incomplete';

        /*
        |--------------------------------------------------------------------------
        | MENYIMPAN VIDEO BUKTI
        |--------------------------------------------------------------------------
        */

        $videoPath = null;

        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')
                ->store('apd-videos', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | MENYIMPAN DATA PEMERIKSAAN
        |--------------------------------------------------------------------------
        */

        try {
            DB::transaction(function () use (
                $user,
                $worker,
                $data,
                $items,
                $checkedIds,
                $status,
                $videoPath
            ) {
                // Menyimpan data utama pemeriksaan.
                $inspection = ApdInspection::create([
                    'user_id' => $user->id,
                    'worker_id' => $worker->id,
                    'started_at' => now(),
                    'ended_at' => now(),
                    'status' => $status,
                    'evidence_path' => $videoPath,
                    'notes' => $data['notes'] ?? null,
                ]);

                // Menyimpan detail setiap APD wajib.
                foreach ($items as $item) {
                    $checked = $checkedIds->contains(
                        (int) $item->id
                    );

                    ApdInspectionDetail::create([
                        'inspection_id' => $inspection->id,
                        'apd_item_id' => $item->id,
                        'is_detected' => $checked,
                        'confidence' => null,
                        'status' => $checked
                            ? 'complete'
                            : 'incomplete',
                    ]);
                }
            });
        } catch (\Throwable $e) {

            // Menghapus video jika penyimpanan database gagal.
            if ($videoPath) {
                Storage::disk('public')->delete($videoPath);
            }

            throw $e;
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT SETELAH BERHASIL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('pekerja.dashboard')
            ->with(
                'success',
                $status === 'complete'
                    ? 'Pemeriksaan berhasil disimpan. APD LENGKAP.'
                    : 'Pemeriksaan berhasil disimpan. APD TIDAK LENGKAP.'
            );
    }
}