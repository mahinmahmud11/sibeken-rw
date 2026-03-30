<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengaduanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'warga_id'    => ['nullable', 'exists:warga,id'],
            'tipe'        => ['required', 'in:pengaduan,aspirasi,informasi'],
            'kategori'    => ['required', 'in:' . implode(',', array_keys(\App\Models\Pengaduan::KATEGORI))],
            'judul'       => ['required', 'string', 'min:10', 'max:200'],
            'deskripsi'   => ['required', 'string', 'min:20', 'max:5000'],
            'lokasi'      => ['nullable', 'string', 'max:255'],
            'is_anonim'   => ['boolean'],
            'lampiran'    => ['nullable', 'array', 'max:5'],
            'lampiran.*'  => ['file', 'mimes:jpg,jpeg,png,mp4,mov', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.min'       => 'Judul minimal 10 karakter agar deskriptif.',
            'deskripsi.min'   => 'Deskripsi minimal 20 karakter. Jelaskan masalah secara detail.',
            'lampiran.max'    => 'Maksimal 5 file lampiran.',
            'lampiran.*.max'  => 'Setiap file maksimal 10MB.',
            'lampiran.*.mimes'=> 'Format file: JPG, PNG, MP4, atau MOV.',
        ];
    }
}
