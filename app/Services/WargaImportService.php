<?php

namespace App\Services;

use App\Models\Rt;
use App\Models\Warga;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;

class WargaImportService
{
    /**
     * Kolom yang diharapkan di Excel:
     * NIK | No KK | Nama Lengkap | JK | Tempat Lahir | Tanggal Lahir
     * Agama | Status Kawin | Pekerjaan | Pendidikan | Alamat | No RT
     */
    public function import(UploadedFile $file, int $rwId): array
    {
        $rows     = Excel::toArray([], $file)[0];
        $headers  = array_map('strtolower', array_map('trim', $rows[0]));
        $data     = array_slice($rows, 1);

        $imported = 0;
        $skipped  = 0;
        $errors   = [];

        foreach ($data as $index => $row) {
            $mapped = array_combine($headers, $row);
            $rowNum = $index + 2;

            if (empty(array_filter($row))) continue;

            try {
                $nik = preg_replace('/\D/', '', $mapped['nik'] ?? '');

                if (strlen($nik) !== 16) {
                    $errors[] = "Baris {$rowNum}: NIK tidak valid ({$nik})";
                    $skipped++;
                    continue;
                }

                $rtNomor = str_pad($mapped['no rt'] ?? $mapped['rt'] ?? '', 3, '0', STR_PAD_LEFT);
                $rt = Rt::where('rw_id', $rwId)->where('nomor', $rtNomor)->first();

                if (!$rt) {
                    $errors[] = "Baris {$rowNum}: RT {$rtNomor} tidak ditemukan";
                    $skipped++;
                    continue;
                }

                Warga::updateOrCreate(
                    ['nik' => $nik],
                    [
                        'rw_id'             => $rwId,
                        'rt_id'             => $rt->id,
                        'no_kk'             => preg_replace('/\D/', '', $mapped['no kk'] ?? ''),
                        'nama_lengkap'      => trim($mapped['nama lengkap'] ?? $mapped['nama'] ?? ''),
                        'jenis_kelamin'     => strtoupper($mapped['jk'] ?? $mapped['jenis kelamin'] ?? 'L'),
                        'tempat_lahir'      => trim($mapped['tempat lahir'] ?? ''),
                        'tanggal_lahir'     => $this->parseDate($mapped['tanggal lahir'] ?? ''),
                        'agama'             => ucfirst(strtolower($mapped['agama'] ?? 'Islam')),
                        'status_perkawinan' => $mapped['status kawin'] ?? 'Belum Kawin',
                        'pekerjaan'         => $mapped['pekerjaan'] ?? null,
                        'pendidikan'        => $mapped['pendidikan'] ?? null,
                        'alamat'            => $mapped['alamat'] ?? null,
                    ]
                );

                $imported++;

            } catch (\Exception $e) {
                $errors[] = "Baris {$rowNum}: {$e->getMessage()}";
                $skipped++;
            }
        }

        return [
            'imported' => $imported,
            'skipped'  => $skipped,
            'errors'   => $errors,
        ];
    }

    private function parseDate($value): ?string
    {
        if (empty($value)) return null;

        if (is_numeric($value)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                ->format('Y-m-d');
        }

        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception) {
            return null;
        }
    }
}
