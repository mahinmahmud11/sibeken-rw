<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WargaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $wargaId = $this->route('warga')?->id;

        return [
            'rt_id'              => ['required', 'exists:rts,id'],
            'nik'                => ['required', 'string', 'size:16', 'digits:16',
                                     Rule::unique('warga', 'nik')->ignore($wargaId)->whereNull('deleted_at')],
            'no_kk'              => ['required', 'string', 'size:16', 'digits:16'],
            'nama_lengkap'       => ['required', 'string', 'max:100'],
            'jenis_kelamin'      => ['required', 'in:L,P'],
            'tempat_lahir'       => ['required', 'string', 'max:50'],
            'tanggal_lahir'      => ['required', 'date', 'before:today'],
            'agama'              => ['required', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu,Lainnya'],
            'status_perkawinan'  => ['required', 'in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati'],
            'is_kepala_keluarga' => ['boolean'],

            'golongan_darah'              => ['nullable', 'in:A,B,AB,O,A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'pekerjaan'                   => ['nullable', 'string', 'max:80'],
            'pendidikan'                  => ['nullable', 'string'],
            'status_dalam_keluarga'       => ['nullable', 'string', 'max:50'],
            'alamat'                      => ['nullable', 'string', 'max:255'],
            'status_domisili'             => ['nullable', 'in:tetap,kontrak,kos,numpang'],
            'bpjs_kesehatan'              => ['boolean'],
            'no_bpjs_kesehatan'           => ['nullable', 'string', 'max:20'],
            'bpjs_ketenagakerjaan'        => ['boolean'],
            'is_dtks'                     => ['boolean'],

            'ktp'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'kk'    => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'foto'  => ['nullable', 'file', 'mimes:jpg,jpeg,png',     'max:1024'],
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required'   => 'NIK wajib diisi.',
            'nik.size'       => 'NIK harus tepat 16 digit.',
            'nik.digits'     => 'NIK hanya boleh berisi angka.',
            'nik.unique'     => 'NIK ini sudah terdaftar.',
            'no_kk.size'     => 'Nomor KK harus tepat 16 digit.',
            'no_kk.digits'   => 'Nomor KK hanya boleh berisi angka.',
            'tanggal_lahir.before' => 'Tanggal lahir tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nik'   => preg_replace('/\D/', '', $this->nik ?? ''),
            'no_kk' => preg_replace('/\D/', '', $this->no_kk ?? ''),
            'is_kepala_keluarga'   => $this->boolean('is_kepala_keluarga'),
            'bpjs_kesehatan'       => $this->boolean('bpjs_kesehatan'),
            'bpjs_ketenagakerjaan' => $this->boolean('bpjs_ketenagakerjaan'),
            'is_dtks'              => $this->boolean('is_dtks'),
        ]);
    }
}
