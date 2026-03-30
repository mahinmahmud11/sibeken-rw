<?php

namespace App\Exports;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WargaExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    public function __construct(private array $filters = []) {}

    public function query()
    {
        $q = Warga::with('rt')->orderBy('nama_lengkap');

        if ($rt = $this->filters['rt_id'] ?? null) {
            $q->where('rt_id', $rt);
        }
        if ($status = $this->filters['status_verifikasi'] ?? null) {
            $q->where('status_verifikasi', $status);
        }

        return $q;
    }

    public function headings(): array
    {
        return [
            'NIK', 'No KK', 'Nama Lengkap', 'JK', 'Tempat Lahir',
            'Tanggal Lahir', 'Umur', 'Agama', 'Status Kawin',
            'Pekerjaan', 'Pendidikan', 'RT', 'Alamat',
            'BPJS Kesehatan', 'Status Verifikasi',
        ];
    }

    public function map($warga): array
    {
        return [
            $warga->nik,
            $warga->no_kk,
            $warga->nama_lengkap,
            $warga->jenis_kelamin_label,
            $warga->tempat_lahir,
            $warga->tanggal_lahir->format('d/m/Y'),
            $warga->umur,
            $warga->agama,
            $warga->status_perkawinan,
            $warga->pekerjaan ?? '-',
            $warga->pendidikan ?? '-',
            "RT {$warga->rt?->nomor}",
            $warga->alamat ?? '-',
            $warga->bpjs_kesehatan ? 'Ya' : 'Tidak',
            $warga->status_verifikasi_label['label'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1565C0']], 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true]],
        ];
    }
}
