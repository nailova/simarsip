<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\Spt;
use App\Models\Arsip;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menentukan bulan yang digunakan berdasarkan filter periode.
     */
    private function getSelectedMonths(Request $request)
    {
        $tipe = $request->get('tipe_periode', 'semester');
        $bulan = $request->get('bulan');
        $triwulan = $request->get('triwulan');
        $semester = $request->get('semester');

        switch ($tipe) {

            case 'bulanan':
                return $bulan ? [(int) $bulan] : [1];

            case 'triwulan':
                return match ($triwulan) {
                    '1' => [1, 2, 3],
                    '2' => [4, 5, 6],
                    '3' => [7, 8, 9],
                    '4' => [10, 11, 12],
                    default => [1, 2, 3],
                };

            case 'semester':
                return $semester === '2'
                    ? [7, 8, 9, 10, 11, 12]
                    : [1, 2, 3, 4, 5, 6];

            case 'tahunan':
                return range(1, 12);

            case 'custom':
                $bulan = $request->get('bulan_custom', []);

                if (!is_array($bulan)) {
                    $bulan = [$bulan];
                }

                $bulan = array_map('intval', $bulan);
                $bulan = array_filter($bulan, fn ($m) => $m >= 1 && $m <= 12);

                return !empty($bulan)
                    ? array_values(array_unique($bulan))
                    : [1];

            default:
                return [1, 2, 3, 4, 5, 6];
        }
    }

    /**
     * Filter collection berdasarkan tahun dan bulan.
     */
    private function filterByDate($collection, $tahun, $months, $dateColumn)
    {
        return $collection->filter(function ($row) use ($tahun, $months, $dateColumn) {

            $date = $row->{$dateColumn} ?? null;

            if (!$date) {
                return false;
            }

            $date = \Carbon\Carbon::parse($date);

            return $date->year == $tahun
                && in_array($date->month, $months);
        })->values();
    }

    /**
     * Halaman laporan.
     */
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $jenis = $request->get('jenis', 'semua');

        $months = $this->getSelectedMonths($request);

        $suratMasuk = $this->filterByDate(
            SuratMasuk::all(),
            $tahun,
            $months,
            'tanggal_diterima'
        );

        $suratKeluar = $this->filterByDate(
            SuratKeluar::all(),
            $tahun,
            $months,
            'tanggal_surat'
        );

        $spt = $this->filterByDate(
            Spt::all(),
            $tahun,
            $months,
            'tanggal_spt'
        );

        $arsip = $this->filterByDate(
            Arsip::all(),
            $tahun,
            $months,
            'tanggal_dokumen'
        );

        // Filter berdasarkan jenis laporan
        if ($jenis === 'masuk') {
            $suratKeluar = collect();
            $spt = collect();
            $arsip = collect();
        }

        if ($jenis === 'keluar') {
            $suratMasuk = collect();
            $spt = collect();
            $arsip = collect();
        }

        if ($jenis === 'spt') {
            $suratMasuk = collect();
            $suratKeluar = collect();
            $arsip = collect();
        }

        if ($jenis === 'arsip') {
            $suratMasuk = collect();
            $suratKeluar = collect();
            $spt = collect();
        }

        return view('laporan.index', compact(
            'tahun',
            'jenis',
            'months',
            'suratMasuk',
            'suratKeluar',
            'spt',
            'arsip'
        ));
    }


    /**
     * Export PDF.
     */
    public function exportPdf(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $jenis = $request->get('jenis', 'semua');

        $months = $this->getSelectedMonths($request);

        $suratMasuk = $this->filterByDate(
            SuratMasuk::all(),
            $tahun,
            $months,
            'tanggal_diterima'
        );

        $suratKeluar = $this->filterByDate(
            SuratKeluar::all(),
            $tahun,
            $months,
            'tanggal_surat'
        );

        $spt = $this->filterByDate(
            Spt::all(),
            $tahun,
            $months,
            'tanggal_spt'
        );

        $arsip = $this->filterByDate(
            Arsip::all(),
            $tahun,
            $months,
            'tanggal_dokumen'
        );

        $this->applyJenisFilter(
            $jenis,
            $suratMasuk,
            $suratKeluar,
            $spt,
            $arsip
        );

        return view('laporan.pdf', compact(
            'tahun',
            'jenis',
            'months',
            'suratMasuk',
            'suratKeluar',
            'spt',
            'arsip'
        ));
    }


    /**
     * Export Excel.
     */
    public function exportExcel(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $jenis = $request->get('jenis', 'semua');

        $months = $this->getSelectedMonths($request);

        $suratMasuk = $this->filterByDate(
            SuratMasuk::all(),
            $tahun,
            $months,
            'tanggal_diterima'
        );

        $suratKeluar = $this->filterByDate(
            SuratKeluar::all(),
            $tahun,
            $months,
            'tanggal_surat'
        );

        $spt = $this->filterByDate(
            Spt::all(),
            $tahun,
            $months,
            'tanggal_spt'
        );

        $arsip = $this->filterByDate(
            Arsip::all(),
            $tahun,
            $months,
            'tanggal_dokumen'
        );

        $this->applyJenisFilter(
            $jenis,
            $suratMasuk,
            $suratKeluar,
            $spt,
            $arsip
        );

        $html = view('laporan.excel', compact(
            'tahun',
            'jenis',
            'months',
            'suratMasuk',
            'suratKeluar',
            'spt',
            'arsip'
        ))->render();

        return response($html)
            ->header(
                'Content-Type',
                'application/vnd.ms-excel'
            )
            ->header(
                'Content-Disposition',
                'attachment; filename="laporan-simarsip-' . $tahun . '.xls"'
            );
    }


    /**
     * Filter jenis laporan.
     */
    private function applyJenisFilter(
        $jenis,
        &$suratMasuk,
        &$suratKeluar,
        &$spt,
        &$arsip
    ) {
        if ($jenis === 'masuk') {
            $suratKeluar = collect();
            $spt = collect();
            $arsip = collect();
        }

        if ($jenis === 'keluar') {
            $suratMasuk = collect();
            $spt = collect();
            $arsip = collect();
        }

        if ($jenis === 'spt') {
            $suratMasuk = collect();
            $suratKeluar = collect();
            $arsip = collect();
        }

        if ($jenis === 'arsip') {
            $suratMasuk = collect();
            $suratKeluar = collect();
            $spt = collect();
        }
    }
}