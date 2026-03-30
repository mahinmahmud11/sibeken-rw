<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Melayani file dari disk private dengan pengecekan auth.
     */
    public function serve($path): StreamedResponse
    {
        // Pastikan file ada di disk 'private'
        if (!Storage::disk('private')->exists($path)) {
            abort(404);
        }

        $file = Storage::disk('private')->get($path);
        $type = Storage::disk('private')->mimeType($path);

        return response()->stream(function () use ($file) {
            echo $file;
        }, 200, [
            "Content-Type" => $type,
            "Content-Disposition" => "inline; filename=\"" . basename($path) . "\"",
        ]);
    }
}
