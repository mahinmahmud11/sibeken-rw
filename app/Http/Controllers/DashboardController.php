<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\Surat;
use App\Models\Pengaduan;
use App\Models\AktivitasLog;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $rwId = $user->rw_id;

        // ── Stats ringkasan ──────────────────────────────────
        $stats = [
            'total_warga' => Warga::where('rw_id', $rwId)->count(),
            'total_kk' => Warga::where('rw_id', $rwId)->where('is_kepala_keluarga', true)->count(),
            'jumlah_rt' => \App\Models\Rt::where('rw_id', $rwId)->count(),
            'warga_baru_bulan_ini' => Warga::where('rw_id', $rwId)->whereBetween('created_at', [now()->startOfMonth(), now()])->count(),
            'pengaduan_aktif' => Pengaduan::where('rw_id', $rwId)->whereIn('status', ['baru', 'ditindaklanjuti'])->count(),
            'pengaduan_baru_hari_ini' => Pengaduan::where('rw_id', $rwId)->where('status', 'baru')->whereDate('created_at', today())->count(),
            'surat_pending' => Surat::where('rw_id', $rwId)->where('status', 'menunggu')->count(),
        ];

        // ── Surat pending (max 5) ────────────────────────────
        $suratPending = Surat::with('warga')
            ->where('rw_id', $rwId)
            ->where('status', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        // ── Pengaduan terbaru (max 6) ────────────────────────
        $pengaduanTerbaru = Pengaduan::with('warga')
            ->where('rw_id', $rwId)
            ->whereIn('status', ['baru', 'ditindaklanjuti'])
            ->latest()
            ->take(6)
            ->get();

        // ── Aktivitas log (max 8) ────────────────────────────
        $aktivitas = AktivitasLog::where('rw_id', $rwId)
            ->latest()
            ->take(8)
            ->get()
            ->map(fn($log) => [
                'text' => $log->description,
                'time' => $log->created_at->diffForHumans(),
                'color' => $log->color,
            ]);

        return view('pages.dashboard', compact(
            'stats',
            'suratPending',
            'pengaduanTerbaru',
            'aktivitas'
        ));
    }
}