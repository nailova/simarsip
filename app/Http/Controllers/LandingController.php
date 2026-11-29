<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman landing page.
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * Mengambil jumlah data dari Supabase.
     *
     * Browser hanya menerima angka COUNT.
     * Data surat tidak dikirim ke frontend.
     */
    public function counts(): JsonResponse
    {
        $supabaseUrl = config('services.supabase.url');
        $supabaseKey = config('services.supabase.key');

        if (empty($supabaseUrl) || empty($supabaseKey)) {
            Log::error('Konfigurasi Supabase tidak ditemukan.');

            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi Supabase belum tersedia.',
            ], 500);
        }

        try {
            $counts = [
                'surat_masuk' => $this->getTableCount(
                    $supabaseUrl,
                    $supabaseKey,
                    'surat_masuk'
                ),

                'surat_keluar' => $this->getTableCount(
                    $supabaseUrl,
                    $supabaseKey,
                    'surat_keluar'
                ),

                'spt' => $this->getTableCount(
                    $supabaseUrl,
                    $supabaseKey,
                    'spt'
                ),

                'arsip' => $this->getTableCount(
                    $supabaseUrl,
                    $supabaseKey,
                    'arsip'
                ),
            ];

            return response()->json([
                'success' => true,
                'data' => $counts,
            ]);

        } catch (\Throwable $e) {

            Log::error('Gagal mengambil COUNT dari Supabase.', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dashboard.',
            ], 500);
        }
    }

    /**
     * Mengambil jumlah baris dari tabel Supabase.
     *
     * Menggunakan HEAD + count=exact.
     * Laravel hanya mengambil informasi jumlah data.
     * Isi/baris data tidak diteruskan ke browser.
     */
   private function getTableCount(
    string $supabaseUrl,
    string $supabaseKey,
    string $table
): int {
    $url = rtrim($supabaseUrl, '/')
        . '/rest/v1/'
        . $table
        . '?select=*&limit=0';

    $response = Http::withHeaders([
        'apikey' => $supabaseKey,
        'Authorization' => 'Bearer ' . $supabaseKey,
        'Prefer' => 'count=exact',
    ])->get($url);

    if (!$response->successful()) {
        throw new \Exception(
            "Gagal mengambil COUNT tabel {$table}. " .
            "HTTP {$response->status()} - {$response->body()}"
        );
    }

    $contentRange = $response->header('Content-Range');

    if (!$contentRange || !str_contains($contentRange, '/')) {
        throw new \Exception(
            "Content-Range tidak ditemukan untuk tabel {$table}."
        );
    }

    $total = explode('/', $contentRange)[1];

    if (!is_numeric($total)) {
        throw new \Exception(
            "COUNT tabel {$table} tidak valid."
        );
    }

    return (int) $total;
}
}