<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WorkerController extends Controller
{
    /**
     * Daftar unit/ULP yang tersedia.
     */
    private const UNITS = [
        'ULP Gambut',
        'ULP Ahmad Yani',
        'ULP Lambung Mangkurat',
        'ULP Banjarbaru',
        'ULP Marabahan',
        'ULP Pelaihari',
        'ULP Martapura',
        'ULP Batulicin'
    ];

    /**
     * Menampilkan daftar pekerja,
     * pencarian, dan filter berdasarkan ULP.
     */
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $department = $request->query('department', '');

        $units = self::UNITS;

        $workers = Worker::with('user')
            // Filter pencarian nama dan jabatan.
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('position', 'like', '%' . $search . '%');
                });
            })

            // Filter berdasarkan Unit/ULP.
            ->when($department !== '', function ($query) use ($department, $units) {
                if (in_array($department, $units, true)) {
                    $query->where('department', $department);
                } else {
                    // Pilihan ULP tidak valid menghasilkan data kosong.
                    $query->whereRaw('1 = 0');
                }
            })

            ->orderBy('name')
            ->get();

        return view('admin.workers.index', compact(
            'workers',
            'search',
            'department',
            'units'
        ));
    }

    /**
     * Menampilkan form tambah pekerja.
     */
    public function create()
    {
        $units = self::UNITS;

        return view('admin.workers.create', compact('units'));
    }

    /**
     * Menyimpan data pekerja baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'position' => ['required', 'string', 'max:100'],

            'department' => [
                'required',
                'string',
                Rule::in(self::UNITS),
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',

            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',

            'position.required' => 'Jabatan wajib diisi.',

            'department.required' => 'Unit/ULP wajib dipilih.',
            'department.in' => 'Pilihan Unit/ULP tidak valid.',
        ]);

        // Membuat kode pekerja otomatis.
        do {
            $workerCode = 'WK-' . Str::upper(Str::random(8));
        } while (Worker::where('worker_code', $workerCode)->exists());

        // Menyimpan foto jika admin mengunggah foto.
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('workers', 'public');
        }

        // Mengisi data tambahan pekerja.
        $validated['worker_code'] = $workerCode;
        $validated['user_id'] = null;
        $validated['notes'] = null;
        $validated['is_active'] = true;

        Worker::create($validated);

        return redirect()
            ->route('admin.workers.index')
            ->with('success', 'Data pekerja berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pekerja.
     */
    public function edit(Worker $worker)
    {
        $units = self::UNITS;

        return view('admin.workers.edit', compact(
            'worker',
            'units'
        ));
    }

    /**
     * Memperbarui data pekerja.
     */
    public function update(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'position' => ['required', 'string', 'max:100'],

            'department' => [
                'required',
                'string',
                Rule::in(self::UNITS),
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',

            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',

            'position.required' => 'Jabatan wajib diisi.',

            'department.required' => 'Unit/ULP wajib dipilih.',
            'department.in' => 'Pilihan Unit/ULP tidak valid.',
        ]);

        // Mengganti foto jika admin mengunggah foto baru.
        if ($request->hasFile('photo')) {
            $fotoLama = $worker->photo;

            $fotoBaru = $request->file('photo')
                ->store('workers', 'public');

            $validated['photo'] = $fotoBaru;

            // Menghapus foto lama setelah foto baru disimpan.
            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
        }

        // Memperbarui data pekerja.
        $worker->update($validated);

        return redirect()
            ->route('admin.workers.index')
            ->with('success', 'Data pekerja berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan pekerja.
     */
    public function toggleStatus(Worker $worker)
    {
        $worker->update([
            'is_active' => ! $worker->is_active,
        ]);

        return redirect()
            ->route('admin.workers.index')
            ->with(
                'success',
                $worker->is_active
                    ? 'Pekerja berhasil diaktifkan.'
                    : 'Pekerja berhasil dinonaktifkan.'
            );
    }

    /**
     * Menghapus data pekerja.
     */
    public function destroy(Worker $worker)
    {
        // Memeriksa apakah pekerja masih memiliki riwayat inspeksi APD.
        if ($worker->inspections()->exists()) {
            return redirect()
                ->route('admin.workers.index')
                ->with(
                    'error',
                    'Data pekerja tidak dapat dihapus karena masih memiliki riwayat inspeksi APD.'
                );
        }

        // Menghapus foto pekerja dari penyimpanan.
        if ($worker->photo) {
            Storage::disk('public')->delete($worker->photo);
        }

        // Menghapus data pekerja dari database.
        $worker->delete();

        return redirect()
            ->route('admin.workers.index')
            ->with('success', 'Data pekerja berhasil dihapus.');
    }
}