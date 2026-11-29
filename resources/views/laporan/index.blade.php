<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - SIMARSIP</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-simarsip.png') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f8fc;
            color: #102a43;
            font-family: Inter, Arial, sans-serif;
            font-size: 12px;
        }

        .main {
            margin-left: 225px;
            min-height: 100vh;
        }

        .topbar {
            height: 62px;
            background: #fff;
            border-bottom: 1px solid #e3ebf3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px 0 25px;
        }

        .top-title {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #123b62;
            font-weight: 700;
        }

        .top-title .hamburger {
            color: #087ee8;
            font-size: 18px;
        }

        .top-title span:last-child {
            font-size: 12px;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .top-search {
            width: 190px;
            height: 31px;
            border: 1px solid #d6e2ee;
            border-radius: 6px;
            padding: 0 11px;
            outline: none;
            font-size: 10px;
        }

        .top-search:focus {
            border-color: #087ee8;
        }

        .bell {
            color: #62809e;
            font-size: 14px;
        }

        .top-user {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .top-avatar {
            width: 31px;
            height: 31px;
            border-radius: 50%;
            background: #087ee8;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            font-weight: 800;
        }

        .top-user strong {
            display: block;
            font-size: 10px;
        }

        .top-user small {
            display: block;
            color: #7b91a7;
            margin-top: 2px;
            font-size: 8px;
        }

        .content {
            padding: 20px 25px 35px;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .page-head h1 {
            margin: 0;
            font-size: 20px;
            color: #102a43;
        }

        .page-head p {
            margin: 5px 0 0;
            color: #7790a8;
            font-size: 10px;
        }

        .export-actions {
            display: flex;
            gap: 7px;
        }

        .export-btn {
            height: 31px;
            padding: 0 12px;
            border: 1px solid #d6e2ee;
            border-radius: 6px;
            background: #fff;
            color: #315675;
            font-size: 10px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .export-btn:hover {
            background: #f1f7fc;
        }

        .export-btn.primary {
            background: #063b6f;
            border-color: #063b6f;
            color: #fff;
        }

        .export-btn.primary:hover {
            background: #075a9f;
        }

        .filter-card,
        .chart-card,
        .table-card {
            background: #fff;
            border: 1px solid #dfe9f2;
            border-radius: 9px;
            box-shadow: 0 2px 8px rgba(27, 72, 112, .03);
        }

        .filter-card {
            padding: 14px;
            margin-bottom: 13px;
        }

        .filters {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .filter-label {
            color: #66819b;
            font-size: 9px;
            font-weight: 600;
            margin-right: -3px;
        }

        .filter-select {
            height: 31px;
            min-width: 145px;
            border: 1px solid #d6e2ee;
            border-radius: 6px;
            background: #fff;
            color: #294c6d;
            padding: 0 10px;
            font-size: 10px;
            outline: none;
        }

        .filter-select.small {
            min-width: 82px;
        }

        .filter-btn {
            height: 31px;
            padding: 0 15px;
            border: 0;
            border-radius: 6px;
            background: #063b6f;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .filter-btn:hover {
            background: #075a9f;
        }

        /* CUSTOM MONTH */
        .custom-month-box {
            display: none;
            width: 100%;
            margin-top: 10px;
            padding: 12px;
            background: #f7faff;
            border: 1px solid #dce8f3;
            border-radius: 7px;
        }

        .custom-month-title {
            font-size: 9px;
            font-weight: 700;
            color: #54718e;
            margin-bottom: 8px;
        }

        .month-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(75px, 1fr));
            gap: 7px;
        }

        .month-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 9px;
            color: #526c84;
            cursor: pointer;
        }

        .month-item input {
            accent-color: #063b6f;
            cursor: pointer;
        }

        .charts {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 13px;
            margin-bottom: 13px;
        }

        .chart-card {
            padding: 14px;
            min-height: 255px;
        }

        .card-title {
            font-size: 11px;
            font-weight: 700;
            color: #163b60;
        }

        .card-subtitle {
            margin-top: 3px;
            color: #91a3b5;
            font-size: 8px;
        }

        .chart-wrap {
            height: 190px;
            margin-top: 8px;
        }

        .tables {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
        }

        .table-card {
            overflow: hidden;
        }

        .table-head {
            padding: 14px 14px 10px;
            border-bottom: 1px solid #e6edf4;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #eef5fb;
            color: #476681;
            font-size: 8px;
            text-align: left;
            font-weight: 700;
            padding: 10px 11px;
            white-space: nowrap;
        }

        td {
            padding: 10px 11px;
            border-top: 1px solid #edf2f7;
            color: #526c84;
            font-size: 8px;
            white-space: nowrap;
        }

        tbody tr:hover td {
            background: #f8fbfe;
        }

        .num {
            font-weight: 700;
            color: #183f63;
        }

        .done {
            color: #0aa982;
            font-weight: 700;
        }

        .process {
            color: #e49b00;
            font-weight: 700;
        }

        .empty {
            padding: 28px 14px;
            text-align: center;
            color: #91a3b5;
            font-size: 9px;
        }

        .print-only {
            display: none;
        }

        @media (max-width: 1050px) {

            .charts,
            .tables {
                grid-template-columns: 1fr;
            }

            .page-head {
                gap: 15px;
                flex-direction: column;
            }

            .month-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media print {

            .sidebar,
            .topbar,
            .export-actions,
            .filter-card {
                display: none !important;
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 10px;
            }

            .chart-card,
            .table-card {
                break-inside: avoid;
                box-shadow: none;
            }

            .print-only {
                display: block;
            }
        }
    </style>
</head>

<body>

    @include('layouts.sidebar')

    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="top-title">
                <span class="hamburger">☰</span>
                <span>Laporan</span>
            </div>

            <div class="top-right">

                <input
                    class="top-search"
                    type="text"
                    placeholder="⌕  Cari dokumen..."
                >

                <span class="bell">♧</span>

                <div class="top-user">

                    <div class="top-avatar">
                        {{ strtoupper(substr(auth()->user()->nama ?? 'AD', 0, 2)) }}
                    </div>

                    <div>
                        <strong>
                            {{ auth()->user()->nama ?? 'Admin SIMARSIP' }}
                        </strong>

                        <small>
                            {{ auth()->user()->role->nama ?? 'Administrator' }}
                        </small>
                    </div>

                </div>

            </div>

        </header>


        <section class="content">

            <!-- HEADER -->
            <div class="page-head">

                <div>
                    <h1>Laporan</h1>
                    <p>Rekapitulasi data administrasi surat</p>
                </div>

                <div class="export-actions">

                    <a
                        class="export-btn"
                        href="{{ route('laporan.export-pdf', request()->query()) }}"
                        target="_blank"
                    >
                        ▣ Export PDF
                    </a>

                    <a
                        class="export-btn"
                        href="{{ route('laporan.export-excel', request()->query()) }}"
                    >
                        ▣ Export Excel
                    </a>

                    <button
                        class="export-btn primary"
                        onclick="window.print()"
                    >
                        ▣ Print
                    </button>

                </div>

            </div>


            <!-- FILTER -->
            <div class="filter-card">

                <form
                    class="filters"
                    method="GET"
                    action="{{ route('laporan.index') }}"
                    id="filterForm"
                >

                    <!-- TIPE PERIODE -->
                    <span class="filter-label">
                        Periode:
                    </span>

                    <select
                        class="filter-select"
                        name="tipe_periode"
                        id="tipePeriode"
                    >

                        <option
                            value="bulanan"
                            {{ request('tipe_periode') == 'bulanan' ? 'selected' : '' }}
                        >
                            Bulanan
                        </option>

                        <option
                            value="triwulan"
                            {{ request('tipe_periode') == 'triwulan' ? 'selected' : '' }}
                        >
                            Triwulan
                        </option>

                        <option
                            value="semester"
                            {{ request('tipe_periode', 'semester') == 'semester' ? 'selected' : '' }}
                        >
                            Semester
                        </option>

                        <option
                            value="tahunan"
                            {{ request('tipe_periode') == 'tahunan' ? 'selected' : '' }}
                        >
                            Tahunan
                        </option>

                        <option
                            value="custom"
                            {{ request('tipe_periode') == 'custom' ? 'selected' : '' }}
                        >
                            Pilih Bulan
                        </option>

                    </select>


                    <!-- TAHUN -->
                    <span class="filter-label">
                        Tahun:
                    </span>

                    <select
                        class="filter-select small"
                        name="tahun"
                    >

                        @for($y = now()->year; $y >= now()->year - 5; $y--)

                            <option
                                value="{{ $y }}"
                                {{ request('tahun', now()->year) == $y ? 'selected' : '' }}
                            >
                                {{ $y }}
                            </option>

                        @endfor

                    </select>


                    <!-- BULAN -->
                    <div
                        id="bulananBox"
                        style="display:none;"
                    >

                        <span class="filter-label">
                            Bulan:
                        </span>

                        <select
                            class="filter-select"
                            name="bulan"
                        >

                            @php
                                $namaBulan = [
                                    1 => 'Januari',
                                    2 => 'Februari',
                                    3 => 'Maret',
                                    4 => 'April',
                                    5 => 'Mei',
                                    6 => 'Juni',
                                    7 => 'Juli',
                                    8 => 'Agustus',
                                    9 => 'September',
                                    10 => 'Oktober',
                                    11 => 'November',
                                    12 => 'Desember'
                                ];
                            @endphp

                            @foreach($namaBulan as $no => $nama)

                                <option
                                    value="{{ $no }}"
                                    {{ request('bulan', now()->month) == $no ? 'selected' : '' }}
                                >
                                    {{ $nama }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- TRIWULAN -->
                    <div
                        id="triwulanBox"
                        style="display:none;"
                    >

                        <span class="filter-label">
                            Triwulan:
                        </span>

                        <select
                            class="filter-select"
                            name="triwulan"
                        >

                            <option
                                value="1"
                                {{ request('triwulan', '1') == '1' ? 'selected' : '' }}
                            >
                                Triwulan I
                            </option>

                            <option
                                value="2"
                                {{ request('triwulan') == '2' ? 'selected' : '' }}
                            >
                                Triwulan II
                            </option>

                            <option
                                value="3"
                                {{ request('triwulan') == '3' ? 'selected' : '' }}
                            >
                                Triwulan III
                            </option>

                            <option
                                value="4"
                                {{ request('triwulan') == '4' ? 'selected' : '' }}
                            >
                                Triwulan IV
                            </option>

                        </select>

                    </div>


                    <!-- SEMESTER -->
                    <div
                        id="semesterBox"
                        style="display:none;"
                    >

                        <span class="filter-label">
                            Semester:
                        </span>

                        <select
                            class="filter-select"
                            name="semester"
                        >

                            <option
                                value="1"
                                {{ request('semester', '1') == '1' ? 'selected' : '' }}
                            >
                                Semester I
                            </option>

                            <option
                                value="2"
                                {{ request('semester') == '2' ? 'selected' : '' }}
                            >
                                Semester II
                            </option>

                        </select>

                    </div>


                    <!-- JENIS -->
                    <span class="filter-label">
                        Jenis:
                    </span>

                    <select
                        class="filter-select"
                        name="jenis"
                    >

                        <option
                            value="semua"
                            {{ request('jenis', 'semua') == 'semua' ? 'selected' : '' }}
                        >
                            Semua
                        </option>

                        <option
                            value="masuk"
                            {{ request('jenis') == 'masuk' ? 'selected' : '' }}
                        >
                            Surat Masuk
                        </option>

                        <option
                            value="keluar"
                            {{ request('jenis') == 'keluar' ? 'selected' : '' }}
                        >
                            Surat Keluar
                        </option>

                        <option
                            value="spt"
                            {{ request('jenis') == 'spt' ? 'selected' : '' }}
                        >
                            SPT
                        </option>

                        <option
                            value="arsip"
                            {{ request('jenis') == 'arsip' ? 'selected' : '' }}
                        >
                            Arsip
                        </option>

                    </select>


                    <button
                        class="filter-btn"
                        type="submit"
                    >
                        Tampilkan
                    </button>


                    <!-- CUSTOM MONTH -->
                    <div
                        class="custom-month-box"
                        id="customMonthBox"
                    >

                        <div class="custom-month-title">
                            Pilih bulan yang ingin ditampilkan:
                        </div>

                        <div class="month-grid">

                            @foreach($namaBulan as $no => $nama)

                                <label class="month-item">

                                    <input
                                        type="checkbox"
                                        name="bulan_custom[]"
                                        value="{{ $no }}"
                                        {{ in_array(
                                            $no,
                                            array_map(
                                                'intval',
                                                request('bulan_custom', [])
                                            )
                                        ) ? 'checked' : '' }}
                                    >

                                    {{ $nama }}

                                </label>

                            @endforeach

                        </div>

                    </div>

                </form>

            </div>


            @php

                $bulanSingkat = [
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

                /*
                 * $months berasal dari LaporanController.
                 * Contoh:
                 * Bulanan     = [2]
                 * Triwulan    = [1,2,3]
                 * Semester    = [1,2,3,4,5,6]
                 * Tahunan     = [1..12]
                 * Custom      = [2,6]
                 */

                $labels = [];

                $masukBulanan = [];
                $keluarBulanan = [];
                $sptBulanan = [];
                $arsipBulanan = [];

                foreach ($months as $m) {

                    $labels[] = $bulanSingkat[$m];

                    $masukBulanan[] = $suratMasuk
                        ->filter(function ($row) use ($m) {

                            return $row->tanggal_diterima
                                && \Carbon\Carbon::parse(
                                    $row->tanggal_diterima
                                )->month == $m;

                        })
                        ->count();


                    $keluarBulanan[] = $suratKeluar
                        ->filter(function ($row) use ($m) {

                            return $row->tanggal_surat
                                && \Carbon\Carbon::parse(
                                    $row->tanggal_surat
                                )->month == $m;

                        })
                        ->count();


                    $sptBulanan[] = $spt
                        ->filter(function ($row) use ($m) {

                            return $row->tanggal_spt
                                && \Carbon\Carbon::parse(
                                    $row->tanggal_spt
                                )->month == $m;

                        })
                        ->count();


                    $arsipBulanan[] = $arsip
                        ->filter(function ($row) use ($m) {

                            return $row->tanggal_dokumen
                                && \Carbon\Carbon::parse(
                                    $row->tanggal_dokumen
                                )->month == $m;

                        })
                        ->count();

                }

                $masukTotal = array_sum($masukBulanan);
                $keluarTotal = array_sum($keluarBulanan);
                $sptTotal = array_sum($sptBulanan);
                $arsipTotal = array_sum($arsipBulanan);

            @endphp


            <!-- CHART -->
            <div class="charts">

                <div class="chart-card">

                    <div class="card-title">
                        Surat Masuk & Surat Keluar per Bulan
                    </div>

                    <div class="card-subtitle">
                        Tahun {{ $tahun }}
                    </div>

                    <div class="chart-wrap">
                        <canvas id="suratChart"></canvas>
                    </div>

                </div>


                <div class="chart-card">

                    <div class="card-title">
                        Tren SPT & Arsip per Bulan
                    </div>

                    <div class="card-subtitle">
                        Tahun {{ $tahun }}
                    </div>

                    <div class="chart-wrap">
                        <canvas id="trenChart"></canvas>
                    </div>

                </div>

            </div>


            <!-- TABLE -->
            <div class="tables">

                <!-- SURAT MASUK -->
                <div class="table-card">

                    <div class="table-head">

                        <div class="card-title">
                            Rekapitulasi Surat Masuk
                        </div>

                        <div class="card-subtitle">
                            {{ $tahun }}
                        </div>

                    </div>

                    <div class="table-wrap">

                        <table>

                            <thead>

                                <tr>
                                    <th>Bulan</th>
                                    <th>Jumlah</th>
                                    <th>Selesai</th>
                                    <th>Proses</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($months as $m)

                                    @php

                                        $rows = $suratMasuk->filter(function ($row) use ($m) {

                                            return $row->tanggal_diterima
                                                && \Carbon\Carbon::parse(
                                                    $row->tanggal_diterima
                                                )->month == $m;

                                        });

                                        $selesai = $rows
                                            ->whereIn(
                                                'status',
                                                ['didisposisi', 'diarsipkan']
                                            )
                                            ->count();

                                        $proses = $rows
                                            ->whereIn(
                                                'status',
                                                ['diterima', 'diproses']
                                            )
                                            ->count();

                                    @endphp

                                    <tr>

                                        <td>
                                            {{ $bulanSingkat[$m] }} {{ $tahun }}
                                        </td>

                                        <td class="num">
                                            {{ $rows->count() }}
                                        </td>

                                        <td class="done">
                                            {{ $selesai }}
                                        </td>

                                        <td class="process">
                                            {{ $proses }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>


                <!-- SURAT KELUAR -->
                <div class="table-card">

                    <div class="table-head">

                        <div class="card-title">
                            Rekapitulasi Surat Keluar
                        </div>

                        <div class="card-subtitle">
                            {{ $tahun }}
                        </div>

                    </div>

                    <div class="table-wrap">

                        <table>

                            <thead>

                                <tr>
                                    <th>Bulan</th>
                                    <th>Jumlah</th>
                                    <th>Terkirim</th>
                                    <th>Konsep</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($months as $m)

                                    @php

                                        $rows = $suratKeluar->filter(function ($row) use ($m) {

                                            return $row->tanggal_surat
                                                && \Carbon\Carbon::parse(
                                                    $row->tanggal_surat
                                                )->month == $m;

                                        });

                                        $terkirim = $rows
                                            ->whereIn(
                                                'status',
                                                ['terkirim', 'dikirim', 'selesai']
                                            )
                                            ->count();

                                        $konsep = $rows
                                            ->whereIn(
                                                'status',
                                                ['konsep', 'draft']
                                            )
                                            ->count();

                                    @endphp

                                    <tr>

                                        <td>
                                            {{ $bulanSingkat[$m] }} {{ $tahun }}
                                        </td>

                                        <td class="num">
                                            {{ $rows->count() }}
                                        </td>

                                        <td class="done">
                                            {{ $terkirim }}
                                        </td>

                                        <td class="process">
                                            {{ $konsep }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <!-- PRINT -->
            <div class="print-only">
                <h2>SIMARSIP - Laporan {{ $tahun }}</h2>
            </div>

        </section>

    </main>


    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        /*
         * DATA GRAFIK
         */

        const labels = @json($labels);

        const masuk = @json($masukBulanan);

        const keluar = @json($keluarBulanan);

        const spt = @json($sptBulanan);

        const arsip = @json($arsipBulanan);


        /*
         * GRAFIK SURAT MASUK & KELUAR
         */

        new Chart(
            document.getElementById('suratChart'),
            {
                type: 'bar',

                data: {

                    labels: labels,

                    datasets: [

                        {
                            label: 'Surat Masuk',
                            data: masuk,
                            backgroundColor: '#063b6f',
                            borderRadius: 3,
                            barPercentage: .55
                        },

                        {
                            label: 'Surat Keluar',
                            data: keluar,
                            backgroundColor: '#10b7a3',
                            borderRadius: 3,
                            barPercentage: .55
                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            position: 'bottom',

                            labels: {
                                boxWidth: 8,
                                font: {
                                    size: 8
                                }
                            }

                        }

                    },

                    scales: {

                        x: {
                            grid: {
                                display: false
                            },

                            ticks: {
                                font: {
                                    size: 8
                                }
                            }
                        },

                        y: {

                            beginAtZero: true,

                            ticks: {
                                precision: 0,
                                font: {
                                    size: 8
                                }
                            }

                        }

                    }

                }

            }
        );


        /*
         * GRAFIK SPT & ARSIP
         */

        new Chart(
            document.getElementById('trenChart'),
            {
                type: 'line',

                data: {

                    labels: labels,

                    datasets: [

                        {
                            label: 'SPT',
                            data: spt,
                            borderColor: '#ff8a00',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            pointRadius: 3,
                            tension: .35
                        },

                        {
                            label: 'Arsip',
                            data: arsip,
                            borderColor: '#7653d6',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            pointRadius: 3,
                            tension: .35
                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            position: 'bottom',

                            labels: {
                                boxWidth: 8,
                                font: {
                                    size: 8
                                }
                            }

                        }

                    },

                    scales: {

                        x: {

                            grid: {
                                display: false
                            },

                            ticks: {
                                font: {
                                    size: 8
                                }
                            }

                        },

                        y: {

                            beginAtZero: true,

                            ticks: {
                                precision: 0,
                                font: {
                                    size: 8
                                }
                            }

                        }

                    }

                }

            }
        );


        /*
         * TAMPILKAN FILTER SESUAI PERIODE
         */

        const tipePeriode =
            document.getElementById('tipePeriode');

        const bulananBox =
            document.getElementById('bulananBox');

        const triwulanBox =
            document.getElementById('triwulanBox');

        const semesterBox =
            document.getElementById('semesterBox');

        const customMonthBox =
            document.getElementById('customMonthBox');


        function updatePeriodFilter() {

            const value = tipePeriode.value;

            bulananBox.style.display = 'none';

            triwulanBox.style.display = 'none';

            semesterBox.style.display = 'none';

            customMonthBox.style.display = 'none';


            if (value === 'bulanan') {

                bulananBox.style.display = 'flex';

            }

            if (value === 'triwulan') {

                triwulanBox.style.display = 'flex';

            }

            if (value === 'semester') {

                semesterBox.style.display = 'flex';

            }

            if (value === 'custom') {

                customMonthBox.style.display = 'block';

            }

        }


        tipePeriode.addEventListener(
            'change',
            updatePeriodFilter
        );


        updatePeriodFilter();

    </script>

</body>

</html>