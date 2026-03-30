<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TanggapanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'isi'           => ['required', 'string', 'min:5', 'max:2000'],
            'ubah_status'   => ['nullable', 'in:ditindaklanjuti,selesai,ditolak'],
            'lampiran'      => ['nullable', 'array', 'max:3'],
            'lampiran.*'    => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }
}
