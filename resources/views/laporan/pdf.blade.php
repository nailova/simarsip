<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SIMARSIP {{ $tahun }}</title>

    <style>
        @page {
            size: A4;
            margin: 12mm 12mm 14mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7px;
            color: #102a43;
            background: #fff;
        }

        .page {
            width: 100%;
            position: relative;
        }

        /* WATERMARK */
        .watermark {
            position: fixed;
            top: 42%;
            left: 22%;
            font-size: 75px;
            font-weight: 800;
            color: #063b6f;
            opacity: .035;
            transform: rotate(-25deg);
            z-index: -1;
        }

        /* KOP */
        .kop {
            display: table;
            width: 100%;
            border-bottom: 2px solid #0a2745;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .kop-logo {
            display: table-cell;
            width: 58px;
            vertical-align: middle;
        }

        .kop-logo img {
            width: 50px;
            height: 60px;
            object-fit: contain;
        }

        .kop-text {
            display: table-cell;
            vertical-align: middle;
        }

        .kop-text .provinsi {
            font-size: 8px;
            margin-bottom: 2px;
        }

        .kop-text .dinas {
            font-size: 16px;
            font-weight: 800;
            color: #063b6f;
            margin-bottom: 4px;
        }

        .kop-text .alamat {
            font-size: 7px;
            line-height: 1.5;
            color: #415b72;
        }

        /* JUDUL */
        .title {
            text-align: center;
            margin: 12px 0 10px;
        }

        .title h1 {
            font-size: 13px;
            text-decoration: underline;
            margin: 0 0 4px;
            color: #0a2745;
        }

        .title p {
            margin: 0;
            font-size: 8px;
            color: #405d76;
        }

        /* INFO */
        .info-box {
            border: 1px solid #cbd9e6;
            padding: 7px 9px;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px;
            border: 0;
        }

        .info-label {
            width: 75px;
            color: #526c84;
        }

        .info-right {
            text-align: right;
        }

        /* TOTAL */
        .summary {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-bottom: 11px;
        }

        .summary-item {
            display: table-cell;
            border: 1px solid #cbd9e6;
            padding: 7px 8px;
            margin-right: 4px;
        }

        .summary-item + .summary-item {
            border-left: 0;
        }

        .summary-number {
            font-size: 17px;
            font-weight: 800;
            color: #063b6f;
        }

        .summary-label {
            margin-top: 2px;
            font-size: 6px;
            color: #72879b;
            text-transform: uppercase;
        }

        /* SECTION */
        .section-title {
            font-size: 9px;
            font-weight: 800;
            color: #063b6f;
            border-bottom: 1px solid #063b6f;
            padding-bottom: 4px;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        /* TABLE */
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 9px;
        }

        table.data th {
            background: #071c35;
            color: white;
            border: 1px solid #d2deea;
            padding: 4px 3px;
            font-size: 7px;
            text-align: center;
        }

        table.data td {
            border: 1px solid #d2deea;
            padding: 3px 4px;
            font-size: 6.5px;
        }

        table.data tbody tr:nth-child(even) td {
            background: #f5f9fc;
        }

        .center {
            text-align: center;
        }

        .total-row td {
            background: #dfe9f2 !important;
            font-weight: 800;
        }

        /* CATATAN */
        .notes {
            border: 1px solid #cbd9e6;
            padding: 7px 9px;
            margin-top: 10px;
            font-size: 7px;
            line-height: 1.6;
        }

        .notes strong {
            color: #063b6f;
        }

        /* TANDA TANGAN */
        .signature {
            width: 220px;
            margin-left: auto;
            margin-top: 16px;
            text-align: center;
            font-size: 8px;
        }

        .signature-space {
            height: 38px;
        }

        .signature-name {
            font-weight: 800;
            text-decoration: underline;
        }

        /* FOOTER */
        .footer {
            border-top: 1px solid #d8e2eb;
            margin-top: 12px;
            padding-top: 4px;
            display: flex;
            justify-content: space-between;
            color: #8193a4;
            font-size: 6px;
        }

        @media print {
            body {
                background: white;
            }
        }
    </style>
</head>

<body>

<div class="watermark">SIMARSIP</div>

<div class="page">

    {{-- KOP SURAT --}}
    <div class="kop">
        <div class="kop-logo">
            <img src="{{ asset('images/tamiang.jpg') }}">
        </div>

        <div class="kop-text">
            <div class="provinsi">PEMERINTAH KABUPATEN ACEH TAMIANG</div>

            <div class="dinas">
                DINAS KOMUNIKASI, INFORMATIKA DAN PERSANDIAN
            </div>

            <div class="alamat">
                Kabupaten Aceh Tamiang
                &nbsp; | &nbsp;
                Email: -
                &nbsp; | &nbsp;
                Website: -
            </div>
        </div>
    </div>

    {{-- JUDUL --}}
    <div class="title">
        <h1>LAPORAN REKAPITULASI ADMINISTRASI SURAT</h1>

        <p>
            Periode:
            {{ $periode === '7-12' ? 'Juli - Desember' : 'Januari - Juni' }}
            - Tahun Anggaran {{ $tahun }}
        </p>

        <p>
            {{ $jenis === 'semua' ? 'Semua Jenis Dokumen' : ucfirst($jenis) }}
        </p>
    </div>

    {{-- INFO --}}
    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="info-label">Nomor</td>
                <td>: Laporan SIMARSIP/{{ $tahun }}</td>

                <td class="info-right">
                    Tanggal Cetak:
                    {{ now()->format('d M Y') }}
                </td>
            </tr>

            <tr>
                <td class="info-label">Dicetak oleh</td>
                <td>
                    : {{ auth()->user()->nama ?? 'Administrator' }}
                </td>
                <td></td>
            </tr>
        </table>
    </div>

    @php
        $startMonth = $periode === '7-12' ? 7 : 1;
        $endMonth = $periode === '7-12' ? 12 : 6;

        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des'
        ];

        $masukTotal = 0;
        $keluarTotal = 0;
        $sptTotal = 0;
        $arsipTotal = 0;

        for ($m = $startMonth; $m <= $endMonth; $m++) {

            $masukTotal += $suratMasuk->filter(function ($row) use ($m, $tahun) {
                $date = $row->tanggal_diterima ?? $row->tanggal_surat ?? null;
                if (!$date) return false;

                $d = \Carbon\Carbon::parse($date);

                return $d->year == $tahun && $d->month == $m;
            })->count();

            $keluarTotal += $suratKeluar->filter(function ($row) use ($m, $tahun) {
                $date = $row->tanggal_surat ?? $row->tanggal ?? $row->created_at ?? null;
                if (!$date) return false;

                $d = \Carbon\Carbon::parse($date);

                return $d->year == $tahun && $d->month == $m;
            })->count();

            $sptTotal += $spt->filter(function ($row) use ($m, $tahun) {
                $date = $row->tanggal_surat ?? $row->tanggal ?? $row->created_at ?? null;
                if (!$date) return false;

                $d = \Carbon\Carbon::parse($date);

                return $d->year == $tahun && $d->month == $m;
            })->count();

            $arsipTotal += $arsip->filter(function ($row) use ($m, $tahun) {
                $date = $row->created_at ?? $row->tanggal_arsip ?? $row->tanggal ?? null;
                if (!$date) return false;

                $d = \Carbon\Carbon::parse($date);

                return $d->year == $tahun && $d->month == $m;
            })->count();
        }
    @endphp

    {{-- SUMMARY --}}
    <div class="summary">

        <div class="summary-item">
            <div class="summary-number">{{ $masukTotal }}</div>
            <div class="summary-label">Total Surat Masuk</div>
        </div>

        <div class="summary-item">
            <div class="summary-number">{{ $keluarTotal }}</div>
            <div class="summary-label">Total Surat Keluar</div>
        </div>

        <div class="summary-item">
            <div class="summary-number">{{ $sptTotal }}</div>
            <div class="summary-label">Total SPT</div>
        </div>

        <div class="summary-item">
            <div class="summary-number">{{ $arsipTotal }}</div>
            <div class="summary-label">Total Dokumen Arsip</div>
        </div>

    </div>


    {{-- SURAT MASUK --}}
    <div class="section-title">
        I. REKAPITULASI SURAT MASUK
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Jumlah Masuk</th>
                <th>Selesai / Diproses</th>
                <th>Masih Diproses</th>
                <th>Persentase Selesai</th>
            </tr>
        </thead>

        <tbody>

        @php
            $totalMasuk = 0;
            $totalSelesaiMasuk = 0;
            $totalProsesMasuk = 0;
        @endphp

        @for($m = $startMonth; $m <= $endMonth; $m++)

            @php
                $rows = $suratMasuk->filter(function ($row) use ($m, $tahun) {
                    $date = $row->tanggal_diterima ?? $row->tanggal_surat ?? null;
                    if (!$date) return false;

                    $d = \Carbon\Carbon::parse($date);

                    return $d->year == $tahun && $d->month == $m;
                });

                $selesai = $rows->whereIn(
                    'status',
                    ['didisposisi', 'diarsipkan']
                )->count();

                $proses = $rows->count() - $selesai;

                $jumlah = $rows->count();

                $persen = $jumlah > 0
                    ? round(($selesai / $jumlah) * 100)
                    : 0;

                $totalMasuk += $jumlah;
                $totalSelesaiMasuk += $selesai;
                $totalProsesMasuk += $proses;
            @endphp

            <tr>
                <td class="center">{{  $m - $startMonth + 1  }}</td>
                <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
                <td class="center">{{ $jumlah }}</td>
                <td class="center">{{ $selesai }}</td>
                <td class="center">{{ $proses }}</td>
                <td class="center">{{ $persen }}%</td>
            </tr>

        @endfor

        <tr class="total-row">
            <td colspan="2" class="center">TOTAL</td>
            <td class="center">{{ $totalMasuk }}</td>
            <td class="center">{{ $totalSelesaiMasuk }}</td>
            <td class="center">{{ $totalProsesMasuk }}</td>
            <td class="center">
                {{ $totalMasuk > 0 ? round(($totalSelesaiMasuk / $totalMasuk) * 100) : 0 }}%
            </td>
        </tr>

        </tbody>
    </table>


    {{-- SURAT KELUAR --}}
    <div class="section-title">
        II. REKAPITULASI SURAT KELUAR
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Jumlah Keluar</th>
                <th>Terkirim</th>
                <th>Konsep / TTD</th>
                <th>Persentase Terkirim</th>
            </tr>
        </thead>

        <tbody>

        @php
            $totalKeluar = 0;
            $totalTerkirim = 0;
            $totalKonsep = 0;
        @endphp

        @for($m = $startMonth; $m <= $endMonth; $m++)

            @php
                $rows = $suratKeluar->filter(function ($row) use ($m, $tahun) {
                    $date = $row->tanggal_surat ?? $row->tanggal ?? $row->created_at ?? null;
                    if (!$date) return false;

                    $d = \Carbon\Carbon::parse($date);

                    return $d->year == $tahun && $d->month == $m;
                });

                $jumlah = $rows->count();

                $terkirim = $rows->whereIn(
                    'status',
                    ['terkirim', 'dikirim', 'selesai']
                )->count();

                $konsep = $jumlah - $terkirim;

                $persen = $jumlah > 0
                    ? round(($terkirim / $jumlah) * 100)
                    : 0;

                $totalKeluar += $jumlah;
                $totalTerkirim += $terkirim;
                $totalKonsep += $konsep;
            @endphp

            <tr>
                <td class="center">{{  $m - $startMonth + 1  }}</td>
                <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
                <td class="center">{{ $jumlah }}</td>
                <td class="center">{{ $terkirim }}</td>
                <td class="center">{{ $konsep }}</td>
                <td class="center">{{ $persen }}%</td>
            </tr>

        @endfor

        <tr class="total-row">
            <td colspan="2" class="center">TOTAL</td>
            <td class="center">{{ $totalKeluar }}</td>
            <td class="center">{{ $totalTerkirim }}</td>
            <td class="center">{{ $totalKonsep }}</td>
            <td class="center">
                {{ $totalKeluar > 0 ? round(($totalTerkirim / $totalKeluar) * 100) : 0 }}%
            </td>
        </tr>

        </tbody>
    </table>


    {{-- SPT --}}
    <div class="section-title">
        III. REKAPITULASI SURAT PERINTAH TUGAS (SPT)
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Jumlah SPT</th>
                <th>Selesai</th>
                <th>Aktif</th>
                <th>Menunggu</th>
            </tr>
        </thead>

        <tbody>

        @php
            $totalSpt = 0;
            $totalSelesaiSpt = 0;
            $totalAktifSpt = 0;
            $totalMenungguSpt = 0;
        @endphp

        @for($m = $startMonth; $m <= $endMonth; $m++)

            @php
                $rows = $spt->filter(function ($row) use ($m, $tahun) {
                    $date = $row->tanggal_surat ?? $row->tanggal ?? $row->created_at ?? null;
                    if (!$date) return false;

                    $d = \Carbon\Carbon::parse($date);

                    return $d->year == $tahun && $d->month == $m;
                });

                $jumlah = $rows->count();

                $selesai = $rows->whereIn(
                    'status',
                    ['selesai', 'completed']
                )->count();

                $aktif = $rows->whereIn(
                    'status',
                    ['aktif', 'berjalan']
                )->count();

                $menunggu = $jumlah - $selesai - $aktif;

                $totalSpt += $jumlah;
                $totalSelesaiSpt += $selesai;
                $totalAktifSpt += $aktif;
                $totalMenungguSpt += $menunggu;
            @endphp

            <tr>
                <td class="center">{{  $m - $startMonth + 1  }}</td>
                <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
                <td class="center">{{ $jumlah }}</td>
                <td class="center">{{ $selesai }}</td>
                <td class="center">{{ $aktif }}</td>
                <td class="center">{{ $menunggu }}</td>
            </tr>

        @endfor

        <tr class="total-row">
            <td colspan="2" class="center">TOTAL</td>
            <td class="center">{{ $totalSpt }}</td>
            <td class="center">{{ $totalSelesaiSpt }}</td>
            <td class="center">{{ $totalAktifSpt }}</td>
            <td class="center">{{ $totalMenungguSpt }}</td>
        </tr>

        </tbody>
    </table>


    {{-- ARSIP --}}
    <div class="section-title">
        IV. REKAPITULASI ARSIP
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Jumlah Arsip</th>
            </tr>
        </thead>

        <tbody>

        @php
            $totalArsip = 0;
        @endphp

        @for($m = $startMonth; $m <= $endMonth; $m++)

            @php
                $rows = $arsip->filter(function ($row) use ($m, $tahun) {
                    $date = $row->created_at ?? $row->tanggal_arsip ?? $row->tanggal ?? null;
                    if (!$date) return false;

                    $d = \Carbon\Carbon::parse($date);

                    return $d->year == $tahun && $d->month == $m;
                });

                $jumlah = $rows->count();

                $totalArsip += $jumlah;
            @endphp

            <tr>
                <td class="center">{{  $m - $startMonth + 1  }}</td>
                <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
                <td class="center">{{ $jumlah }}</td>
            </tr>

        @endfor

        <tr class="total-row">
            <td colspan="2" class="center">TOTAL</td>
            <td class="center">{{ $totalArsip }}</td>
        </tr>

        </tbody>
    </table>


    {{-- CATATAN --}}
    <div class="notes">
        <strong>Catatan:</strong><br>

        1. Laporan ini dibuat berdasarkan data yang tersimpan pada sistem SIMARSIP.<br>
        2. Data laporan dapat berubah sesuai dengan pembaruan data administrasi.<br>
        3. Laporan ini digunakan sebagai rekapitulasi administrasi surat.
    </div>


    {{-- TANDA TANGAN --}}
    <div class="signature">

        Kabupaten Aceh Tamiang,
        {{ now()->format('d F Y') }}

        <br>
        Kepala Dinas Komunikasi, Informatika dan Persandian

        <div class="signature-space"></div>

        <div class="signature-name">
            ______________________________
        </div>

        NIP. __________________________

    </div>


    {{-- FOOTER --}}
    <div class="footer">
        <span>
            Dicetak dari SIMARSIP — Sistem Informasi Manajemen Arsip
        </span>

        <span>
            Halaman 1
        </span>
    </div>

</div>

<script>
    window.onload = function () {
        window.print();
    };
</script>

</body>
</html>