<?php

namespace App\Services;

use App\Models\AktivitasLog;

class AktivitasService
{
    private static array $colorMap = [
        'warga'    => 'var(--prim-blue-600)',
        'surat'    => 'var(--prim-green-600)',
        'pengaduan'=> 'var(--prim-amber-600)',
        'auth'     => 'var(--prim-teal-600)',
        'bansos'   => 'var(--prim-teal-500)',
        'agenda'   => 'var(--prim-blue-400)',
        'forum'    => 'var(--prim-gray-500)',
    ];

    public static function log(
        string  $event,
        string  $description,
        array   $properties = [],
        ?object $subject = null,
        ?string $color = null
    ): void {
        $prefix = explode('.', $event)[0];

        $data = [
            'rw_id'       => auth()->user()?->rw_id,
            'user_id'     => auth()->id(),
            'event'       => $event,
            'description' => $description,
            'properties'  => $properties,
            'ip_address'  => request()->ip(),
            'color'       => $color ?? (self::$colorMap[$prefix] ?? 'var(--prim-gray-500)'),
        ];

        if ($subject && property_exists($subject, 'id')) {
            $data['subject_type'] = get_class($subject);
            $data['subject_id']   = $subject->id;
        }

        // Create log if model exists
        if (class_exists(AktivitasLog::class)) {
            AktivitasLog::create($data);
        }
    }
}
