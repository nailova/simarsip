<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\Disposisi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // PIMPINAN
        // =========================
        if (auth()->user()->role_id == 5) {
            $suratMasukPimpinan = SuratMasuk::whereIn(
                'status_pimpinan',
                ['menunggu', 'selesai']
            )
            ->latest()
            ->get();

            return view(
                'dashboard.pimpinan',
                compact('suratMasukPimpinan')
            );
        }

        // =========================
        // BIDANG
        // =========================
        if (auth()->user()->role_id == 4) {
            $bidang = auth()->user()->bidang;

            $notifikasi = auth()->user()
                ->notifications()
                ->latest()
                ->get();

        $suratBidang = Disposisi::with('suratMasuk')
    ->whereIn('bidang_tujuan', [
        $bidang,
        'Bidang ' . $bidang
    ])
    ->where('status_pengiriman', 'dikirim')
    ->latest()
    ->get()
    ->pluck('suratMasuk')
    ->filter();

        $disposisiMenunggu = Disposisi::whereIn('bidang_tujuan', [
    $bidang,
    'Bidang ' . $bidang
])
                ->where('status', 'menunggu')
                ->count();

            $disposisiDiproses = Disposisi::whereIn('bidang_tujuan', [
    $bidang,
    'Bidang ' . $bidang
])
                ->where('status', 'diproses')
                ->count();

            $disposisiSelesai = Disposisi::whereIn('bidang_tujuan', [
    $bidang,
    'Bidang ' . $bidang
])
                ->where('status', 'selesai')
                ->count();
        $disposisis = Disposisi::with('suratMasuk')
    ->whereIn('bidang_tujuan', [
        $bidang,
        'Bidang ' . $bidang
    ])
    ->latest()
    ->get();
            return view(
                'dashboard.bidang',
                compact(
                    'notifikasi',
                    'suratBidang',
                    'bidang',
                    'disposisiMenunggu',
                    'disposisiDiproses',
                    'disposisiSelesai',
                    'disposisis'
                )
            );
        }

        // =========================
        // ADMIN / UMUM
        // =========================
        $tahun = now()->year;

        /*
        |--------------------------------------------------------------------------
        | SATU QUERY UNTUK SEMUA STATISTIK DASHBOARD
        |--------------------------------------------------------------------------
        */
        $stats = DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM public.surat_masuk)
                    AS total_surat_masuk,

                (SELECT COUNT(*) FROM public.surat_keluar)
                    AS total_surat_keluar,

                (SELECT COUNT(*) FROM public.spt)
                    AS total_spt,

                (SELECT COUNT(*) FROM public.arsips)
                    AS total_arsip,

                (
                    SELECT COUNT(*)
                    FROM public.surat_masuk
                    WHERE status = 'diterima'
                ) AS surat_diterima,

                (
                    SELECT COUNT(*)
                    FROM public.surat_masuk
                    WHERE status = 'diproses'
                ) AS surat_diproses,

                (
                    SELECT COUNT(*)
                    FROM public.surat_masuk
                    WHERE status = 'didisposisi'
                ) AS surat_disposisi,

                (
                    SELECT COUNT(*)
                    FROM public.surat_masuk
                    WHERE status = 'diarsipkan'
                ) AS surat_diarsipkan,

                (
                    SELECT COUNT(*)
                    FROM public.surat_masuk
                    WHERE EXTRACT(
                        MONTH FROM created_at
                    ) = EXTRACT(MONTH FROM CURRENT_DATE)
                    AND EXTRACT(
                        YEAR FROM created_at
                    ) = ?
                ) AS surat_bulan_ini
        ", [$tahun]);

        /*
        |--------------------------------------------------------------------------
        | DATA BULANAN SURAT MASUK
        |--------------------------------------------------------------------------
        */
        $monthlyMasuk = DB::select("
            SELECT
                EXTRACT(MONTH FROM created_at)::integer AS bulan,
                COUNT(*) AS jumlah
            FROM public.surat_masuk
            WHERE EXTRACT(YEAR FROM created_at) = ?
            GROUP BY EXTRACT(MONTH FROM created_at)
            ORDER BY bulan
        ", [$tahun]);

        $suratMasukBulanan = array_fill(0, 12, 0);

        foreach ($monthlyMasuk as $item) {
            $suratMasukBulanan[$item->bulan - 1] = (int) $item->jumlah;
        }

        /*
        |--------------------------------------------------------------------------
        | DATA BULANAN SURAT KELUAR
        |--------------------------------------------------------------------------
        */
        $monthlyKeluar = DB::select("
            SELECT
                EXTRACT(MONTH FROM created_at)::integer AS bulan,
                COUNT(*) AS jumlah
            FROM public.surat_keluar
            WHERE EXTRACT(YEAR FROM created_at) = ?
            GROUP BY EXTRACT(MONTH FROM created_at)
            ORDER BY bulan
        ", [$tahun]);

        $suratKeluarBulanan = array_fill(0, 12, 0);

        foreach ($monthlyKeluar as $item) {
            $suratKeluarBulanan[$item->bulan - 1] = (int) $item->jumlah;
        }

        /*
        |--------------------------------------------------------------------------
        | 5 SURAT TERBARU
        |--------------------------------------------------------------------------
        */
        $suratMasukTerbaru = SuratMasuk::latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'totalSuratMasuk' =>
                (int) $stats->total_surat_masuk,

            'totalSuratKeluar' =>
                (int) $stats->total_surat_keluar,

            'totalSpt' =>
                (int) $stats->total_spt,

            'totalArsip' =>
                (int) $stats->total_arsip,

            'suratDiterima' =>
                (int) $stats->surat_diterima,

            'suratDiproses' =>
                (int) $stats->surat_diproses,

            'suratDisposisi' =>
                (int) $stats->surat_disposisi,

            'suratDiarsipkan' =>
                (int) $stats->surat_diarsipkan,

            'suratBulanIni' =>
                (int) $stats->surat_bulan_ini,

            'suratMasukBulanan' =>
                $suratMasukBulanan,

            'suratKeluarBulanan' =>
                $suratKeluarBulanan,

            'suratMasukTerbaru' =>
                $suratMasukTerbaru,
        ]);
    }
}