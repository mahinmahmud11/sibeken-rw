<?php
// ════════════════════════════════════════════════════════════
// SuratPdfService — Generate PDF menggunakan DomPDF
// app/Services/SuratPdfService.php
//
// Install: composer require barryvdh/laravel-dompdf
// ════════════════════════════════════════════════════════════

namespace App\Services;

use App\Models\Surat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class SuratPdfService
{
    /**
     * Generate PDF untuk surat dan simpan ke storage/private.
     *
     * @param  Surat  $surat
     * @param  bool   $withSignatures  Sertakan gambar TTD
     * @return string  Path file PDF
     */
    public function generate(Surat $surat, bool $withSignatures = false): string
    {
        $surat->loadMissing(['warga.rt', 'warga.rw', 'disetujuiKetuaRt', 'disetujuiKetuaRw']);

        // Ambil view template sesuai jenis surat
        $view = "pdf.surat.{$surat->jenis_surat}";

        // Fallback ke template umum jika view belum ada
        if (!view()->exists($view)) {
            $view = 'pdf.surat.keterangan_umum';
        }

        // Data TTD (decode base64 untuk embed di HTML → PDF)
        $ttdRt = null;
        $ttdRw = null;

        if ($withSignatures) {
            if ($surat->ttd_ketua_rt_path && Storage::disk('private')->exists($surat->ttd_ketua_rt_path)) {
                $ttdRt = 'data:image/png;base64,' . base64_encode(
                    Storage::disk('private')->get($surat->ttd_ketua_rt_path)
                );
            }
            if ($surat->ttd_ketua_rw_path && Storage::disk('private')->exists($surat->ttd_ketua_rw_path)) {
                $ttdRw = 'data:image/png;base64,' . base64_encode(
                    Storage::disk('private')->get($surat->ttd_ketua_rw_path)
                );
            }
        }

        // Logo RW untuk header surat
        $logoPath = $surat->warga->rw?->logo_path;
        $logoData = null;
        if ($logoPath && Storage::disk('public')->exists($logoPath)) {
            $ext      = pathinfo($logoPath, PATHINFO_EXTENSION);
            $logoData = "data:image/{$ext};base64," . base64_encode(Storage::disk('public')->get($logoPath));
        }

        $pdf = Pdf::loadView($view, [
            'surat'          => $surat,
            'warga'          => $surat->warga,
            'rw'             => $surat->warga->rw,
            'rt'             => $surat->warga->rt,
            'ketuaRt'        => $surat->disetujuiKetuaRt,
            'ketuaRw'        => $surat->disetujuiKetuaRw,
            'ttdRt'          => $ttdRt,
            'ttdRw'          => $ttdRw,
            'logoData'       => $logoData,
            'withSignatures' => $withSignatures,
            'tanggalCetak'   => now()->translatedFormat('d F Y'),
        ])
        ->setPaper('a4', 'portrait')
        ->setOptions([
            'defaultFont'   => 'DejaVu Sans',
            'isRemoteEnabled' => true,
            'dpi'           => 150,
        ]);

        $path = "surat/pdf/{$surat->id}_{$surat->jenis_surat}.pdf";
        Storage::disk('private')->put($path, $pdf->output());

        $surat->update(['pdf_path' => $path]);

        return $path;
    }
}

// ════════════════════════════════════════════════════════════
// NomorSuratService — Generate nomor surat otomatis
// app/Services/NomorSuratService.php
//
// Format: 400/XXX/RW-{rw}/{bulan-romawi}/{tahun}
// Contoh: 400/001/RW-003/III/2026
// ════════════════════════════════════════════════════════════

namespace App\Services;

use App\Models\Surat;
use Illuminate\Support\Facades\DB;

class NomorSuratService
{
    private static array $romawi = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    public function generate(Surat $surat): string
    {
        return DB::transaction(function () use ($surat) {
            // Hitung urutan bulan ini per RW (lock for update)
            $urutan = Surat::where('rw_id', $surat->rw_id)
                ->whereNotNull('nomor_surat')
                ->whereMonth('disetujui_rw_at', now()->month)
                ->whereYear('disetujui_rw_at', now()->year)
                ->lockForUpdate()
                ->count() + 1;

            $rwNomor  = str_pad($surat->warga->rw?->nomor ?? '000', 3, '0', STR_PAD_LEFT);
            $urutan3  = str_pad($urutan, 3, '0', STR_PAD_LEFT);
            $bulan    = self::$romawi[now()->month];
            $tahun    = now()->year;

            // Kode jenis surat (untuk kejelasan)
            $kodeJenis = match($surat->jenis_surat) {
                'domisili'       => '474',
                'pengantar_skck' => '400',
                'tidak_mampu'    => '475',
                'kematian'       => '474.2',
                'kelahiran'      => '474.1',
                'pindah'         => '474.3',
                'usaha'          => '511',
                default          => '400',
            };

            return "{$kodeJenis}/{$urutan3}/RW-{$rwNomor}/{$bulan}/{$tahun}";
        });
    }
}

// ════════════════════════════════════════════════════════════
// SuratRequest — Form validation
// app/Http/Requests/SuratRequest.php
// ════════════════════════════════════════════════════════════

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $jenis = $this->jenis_surat;

        // Rules dasar
        $rules = [
            'warga_id'        => ['required_if:role,pengurus', 'nullable', 'exists:warga,id'],
            'jenis_surat'     => ['required', 'in:' . implode(',', array_keys(\App\Models\Surat::JENIS_LIST))],
            'perihal'         => ['required', 'string', 'max:255'],
            'keperluan'       => ['required', 'string', 'max:1000'],
            'catatan_pemohon' => ['nullable', 'string', 'max:500'],
        ];

        // Rules tambahan per jenis surat
        $rules += match($jenis) {
            'kematian' => [
                'data_tambahan.nama_almarhum'   => ['required', 'string', 'max:100'],
                'data_tambahan.tanggal_meninggal'=> ['required', 'date', 'before_or_equal:today'],
                'data_tambahan.tempat_meninggal' => ['required', 'string', 'max:100'],
                'data_tambahan.penyebab'         => ['nullable', 'string', 'max:100'],
            ],
            'kelahiran' => [
                'data_tambahan.nama_bayi'      => ['required', 'string', 'max:100'],
                'data_tambahan.tanggal_lahir'  => ['required', 'date', 'before_or_equal:today'],
                'data_tambahan.jenis_kelamin'  => ['required', 'in:L,P'],
                'data_tambahan.nama_ibu'       => ['required', 'string', 'max:100'],
                'data_tambahan.nama_ayah'      => ['required', 'string', 'max:100'],
            ],
            'pindah' => [
                'data_tambahan.alamat_tujuan'  => ['required', 'string', 'max:255'],
                'data_tambahan.kota_tujuan'    => ['required', 'string', 'max:100'],
                'data_tambahan.alasan_pindah'  => ['nullable', 'string', 'max:255'],
            ],
            'usaha' => [
                'data_tambahan.nama_usaha'     => ['required', 'string', 'max:100'],
                'data_tambahan.jenis_usaha'    => ['required', 'string', 'max:100'],
                'data_tambahan.alamat_usaha'   => ['required', 'string', 'max:255'],
            ],
            default => [],
        };

        return $rules;
    }

    public function messages(): array
    {
        return [
            'jenis_surat.required'        => 'Jenis surat harus dipilih.',
            'perihal.required'            => 'Perihal surat wajib diisi.',
            'keperluan.required'          => 'Keperluan / tujuan penggunaan surat wajib dijelaskan.',
            'data_tambahan.*.required'    => 'Field ini wajib diisi.',
        ];
    }
}

// ════════════════════════════════════════════════════════════
// SuratStatusNotification
// app/Notifications/SuratStatusNotification.php
// ════════════════════════════════════════════════════════════

namespace App\Notifications;

use App\Models\Surat;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SuratStatusNotification extends Notification
{
    public function __construct(
        private Surat  $surat,
        private string $event,
    ) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $jenis = $this->surat->jenis_surat_label;
        $nama  = $this->surat->warga->nama_lengkap;

        return match($this->event) {
            'pengajuan_baru' => (new MailMessage)
                ->subject("Pengajuan Surat Baru — {$jenis}")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Ada pengajuan {$jenis} baru dari **{$nama}** yang membutuhkan persetujuan Anda.")
                ->action('Tinjau Surat', route('surat.show', $this->surat)),

            'disetujui' => (new MailMessage)
                ->subject("✅ Surat Anda Telah Disetujui")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Permohonan {$jenis} Anda dengan nomor **{$this->surat->nomor_surat}** telah disetujui.")
                ->action('Download Surat', route('surat.cetak', $this->surat)),

            'ditolak' => (new MailMessage)
                ->subject("❌ Pengajuan Surat Ditolak")
                ->greeting("Halo, {$notifiable->firstName()}!")
                ->line("Permohonan {$jenis} Anda tidak dapat diproses.")
                ->line("**Alasan:** {$this->surat->catatan_penolakan}")
                ->action('Lihat Detail', route('surat.show', $this->surat)),

            default => (new MailMessage)->line("Status surat Anda diperbarui."),
        };
    }

    public function toArray($notifiable): array
    {
        return [
            'surat_id'   => $this->surat->id,
            'event'      => $this->event,
            'jenis'      => $this->surat->jenis_surat_label,
            'warga'      => $this->surat->warga->nama_lengkap,
            'nomor'      => $this->surat->nomor_surat,
            'url'        => route('surat.show', $this->surat),
        ];
    }
}
