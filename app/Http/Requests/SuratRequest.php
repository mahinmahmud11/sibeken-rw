<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'warga_id'         => ['nullable', 'exists:warga,id'],
            'jenis_surat'      => ['required', 'string', 'in:' . implode(',', array_keys(\App\Models\Surat::JENIS_LIST))],
            'perihal'          => ['required', 'string', 'max:150'],
            'keperluan'        => ['required', 'string', 'max:500'],
            'data_tambahan'    => ['nullable', 'array'],
            'catatan_pemohon'  => ['nullable', 'string', 'max:500'],
        ];
    }
}
