<?php

namespace App\Services;

use App\Models\Surat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuratPdfService
{
    /**
     * Generate PDF untuk surat yang sudah disetujui.
     * Simpan ke storage 'private'.
     */
    public function generate(Surat $surat, bool $withSignatures = false): string
    {
        $view = 'templates.surat.' . $surat->jenis_surat;

        // Fallback ke template umum jika template khusus per jenis belum ada
        if (!view()->exists($view)) {
            $view = 'templates.surat.keterangan_umum';
        }

        $pdf = Pdf::loadView($view, [
            'surat' => $surat->load(['warga', 'rt', 'rw']),
            'withSignatures' => $withSignatures
        ]);

        $filename = "surat_{$surat->id}_" . Str::slug($surat->jenis_surat) . ".pdf";
        $path     = "surat/arsip/{$filename}";

        Storage::disk('private')->put($path, $pdf->output());

        $surat->update(['pdf_path' => $path]);

        return $path;
    }
}
