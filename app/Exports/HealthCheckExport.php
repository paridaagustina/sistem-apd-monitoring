<?php

namespace App\Exports;

use App\Models\HealthCheck;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class HealthCheckExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    private ?string $unit;
    private ?string $dateFrom;
    private ?string $dateTo;
    private ?string $search;

    private int $number = 0;

    public function __construct(
        ?string $unit = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?string $search = null
    ) {
        $this->unit = $unit;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->search = $search;
    }

    public function collection(): Collection
    {
        $query = HealthCheck::query()
            ->orderByDesc('tanggal_periksa')
            ->orderByDesc('id');

        // Filter berdasarkan ULP
        if (!empty($this->unit)) {
            $query->where('unit', $this->unit);
        }

        // Filter tanggal awal
        if (!empty($this->dateFrom)) {
            $query->whereDate('tanggal_periksa', '>=', $this->dateFrom);
        }

        // Filter tanggal akhir
        if (!empty($this->dateTo)) {
            $query->whereDate('tanggal_periksa', '<=', $this->dateTo);
        }

        // Filter pencarian
        if (!empty($this->search)) {
            $search = $this->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_petugas', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Petugas',
            'Unit',
            'Perusahaan',
            'Sistolik',
            'Diastolik',
            'Tekanan Darah',
            'Status Tensi',
            'Hasil Oximeter',
            'Status Oximeter',
            'Kesimpulan',
            'Tanggal Pemeriksaan',
        ];
    }

    public function map($healthCheck): array
    {
        $this->number++;

        $tanggal = $healthCheck->tanggal_periksa
            ? Carbon::parse($healthCheck->tanggal_periksa)->format('d-m-Y')
            : '-';

        return [
            $this->number,
            $healthCheck->nama_petugas ?? '-',
            $healthCheck->unit ?? '-',
            $healthCheck->perusahaan ?? '-',
            $healthCheck->sistolik ?? '-',
            $healthCheck->diastolik ?? '-',
            ($healthCheck->sistolik ?? '-') . '/' .
                ($healthCheck->diastolik ?? '-'),
            $healthCheck->status_tensi ?? '-',
            $healthCheck->hasil_oximeter ?? '-',
            $healthCheck->status_oximeter ?? '-',
            $healthCheck->kesimpulan ?? '-',
            $tanggal,
        ];
    }
}