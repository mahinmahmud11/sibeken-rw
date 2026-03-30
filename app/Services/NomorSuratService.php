<?php

namespace App\Services;

use App\Models\Surat;

class NomorSuratService
{
    /**
     * Generate nomor surat sesuai format RW.
     * Contoh: 001/SRT-DOM/RW05/III/2026
     */
    public function generate(Surat $surat): string
    {
        $count = Surat::where('rw_id', $surat->rw_id)
            ->whereYear('created_at', now()->year)
            ->whereNotNull('nomor_surat')
            ->count() + 1;

        $no      = str_pad($count, 3, '0', STR_PAD_LEFT);
        $kode    = strtoupper(str_replace('_', '-', $surat->jenis_surat));
        $rw      = str_pad($surat->rw?->nomor ?? '0', 2, '0', STR_PAD_LEFT);
        $bulan   = $this->romanMonth(now()->month);
        $tahun   = now()->year;

        return "{$no}/{$kode}/RW{$rw}/{$bulan}/{$tahun}";
    }

    private function romanMonth(int $month): string
    {
        $map = [1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V', 6=>'VI', 7=>'VII', 8=>'VIII', 9=>'IX', 10=>'X', 11=>'XI', 12=>'XII'];
        return $map[$month] ?? 'I';
    }
}
