<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class MediaService
{
    /**
     * Upload lampiran (gambar/video) ke private storage.
     * Gambar di-resize jika terlalu besar.
     *
     * @return string  Path relatif di disk 'private'
     */
    public function uploadLampiran(UploadedFile $file, string $folder): string
    {
        $ext      = $file->getClientOriginalExtension();
        $filename = Str::uuid() . '.' . $ext;
        $path     = "{$folder}/{$filename}";

        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
            $image = Image::read($file);
            
            $image->scale(height: 1280); // Maintains aspect ratio
            
            $encoded = $image->encodeByExtension($ext, 85);

            Storage::disk('private')->put($path, (string) $encoded);
        } else {
            Storage::disk('private')->putFileAs(
                "{$folder}",
                $file,
                $filename
            );
        }

        return $path;
    }

    /**
     * Generate signed URL sementara untuk akses lampiran private.
     */
    public function signedUrl(string $path): string
    {
        return route('media.serve', [
            'path'      => base64_encode($path),
            'signature' => hash_hmac('sha256', $path, config('app.key')),
            'expires'   => now()->addHour()->timestamp,
        ]);
    }

    /**
     * Hapus lampiran dari storage.
     */
    public function delete(string|array $paths): void
    {
        foreach ((array) $paths as $path) {
            Storage::disk('private')->delete($path);
        }
    }
}
