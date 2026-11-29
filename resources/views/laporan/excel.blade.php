<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        h1 {
            color: #063b6f;
            text-align: center;
        }

        h2 {
            color: #063b6f;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background: #063b6f;
            color: white;
            border: 1px solid #999;
            padding: 7px;
            text-align: center;
        }

        td {
            border: 1px solid #999;
            padding: 6px;
        }

        .total {
            background: #dce8f2;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>

<h1>SIMARSIP</h1>

<div style="text-align:center;">
    LAPORAN REKAPITULASI ADMINISTRASI SURAT<br>
    Periode:
    {{ $periode === '7-12' ? 'Juli - Desember' : 'Januari - Juni' }}
    {{ $tahun }}
</div>

<br>

<strong>Jenis:</strong>
{{ $jenis === 'semua' ? 'Semua Jenis Dokumen' : ucfirst($jenis) }}

@php
    $startMonth = $periode === '7-12' ? 7 : 1;
    $endMonth = $periode === '7-12' ? 12 : 6;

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


{{-- SURAT MASUK --}}
<h2>I. REKAPITULASI SURAT MASUK</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Bulan</th>
            <th>Jumlah Masuk</th>
            <th>Selesai</th>
            <th>Proses</th>
            <th>Persentase Selesai</th>
        </tr>
    </thead>

    <tbody>

    @php
        $total = 0;
        $selesaiTotal = 0;
        $prosesTotal = 0;
    @endphp

    @for($m = $startMonth; $m <= $endMonth; $m++)

        @php
            $rows = $suratMasuk->filter(function ($row) use ($m, $tahun) {
                $date = $row->tanggal_diterima ?? $row->tanggal_surat ?? null;

                if (!$date) return false;

                $d = \Carbon\Carbon::parse($date);

                return $d->year == $tahun && $d->month == $m;
            });

            $jumlah = $rows->count();

            $selesai = $rows->whereIn(
                'status',
                ['didisposisi', 'diarsipkan']
            )->count();

            $proses = $jumlah - $selesai;

            $total += $jumlah;
            $selesaiTotal += $selesai;
            $prosesTotal += $proses;

            $persen = $jumlah > 0
                ? round(($selesai / $jumlah) * 100)
                : 0;
        @endphp

        <tr>
            <td class="center">{{ $m - $startMonth + 1 }}</td>
            <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
            <td class="center">{{ $jumlah }}</td>
            <td class="center">{{ $selesai }}</td>
            <td class="center">{{ $proses }}</td>
            <td class="center">{{ $persen }}%</td>
        </tr>

    @endfor

    <tr class="total">
        <td colspan="2" class="center">TOTAL</td>
        <td class="center">{{ $total }}</td>
        <td class="center">{{ $selesaiTotal }}</td>
        <td class="center">{{ $prosesTotal }}</td>
        <td class="center">
            {{ $total > 0 ? round(($selesaiTotal / $total) * 100) : 0 }}%
        </td>
    </tr>

    </tbody>
</table>


{{-- SURAT KELUAR --}}
<h2>II. REKAPITULASI SURAT KELUAR</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Bulan</th>
            <th>Jumlah Keluar</th>
            <th>Terkirim</th>
            <th>Konsep</th>
            <th>Persentase Terkirim</th>
        </tr>
    </thead>

    <tbody>

    @php
        $total = 0;
        $terkirimTotal = 0;
        $konsepTotal = 0;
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

            $total += $jumlah;
            $terkirimTotal += $terkirim;
            $konsepTotal += $konsep;

            $persen = $jumlah > 0
                ? round(($terkirim / $jumlah) * 100)
                : 0;
        @endphp

        <tr>
            <td class="center">{{ $m - $startMonth + 1 }}</td>
            <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
            <td class="center">{{ $jumlah }}</td>
            <td class="center">{{ $terkirim }}</td>
            <td class="center">{{ $konsep }}</td>
            <td class="center">{{ $persen }}%</td>
        </tr>

    @endfor

    <tr class="total">
        <td colspan="2" class="center">TOTAL</td>
        <td class="center">{{ $total }}</td>
        <td class="center">{{ $terkirimTotal }}</td>
        <td class="center">{{ $konsepTotal }}</td>
        <td class="center">
            {{ $total > 0 ? round(($terkirimTotal / $total) * 100) : 0 }}%
        </td>
    </tr>

    </tbody>
</table>


{{-- SPT --}}
<h2>III. REKAPITULASI SURAT PERINTAH TUGAS (SPT)</h2>

<table>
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
        $total = 0;
        $selesaiTotal = 0;
        $aktifTotal = 0;
        $menungguTotal = 0;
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

            $total += $jumlah;
            $selesaiTotal += $selesai;
            $aktifTotal += $aktif;
            $menungguTotal += $menunggu;
        @endphp

        <tr>
            <td class="center">{{ $m - $startMonth + 1 }}</td>
            <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
            <td class="center">{{ $jumlah }}</td>
            <td class="center">{{ $selesai }}</td>
            <td class="center">{{ $aktif }}</td>
            <td class="center">{{ $menunggu }}</td>
        </tr>

    @endfor

    <tr class="total">
        <td colspan="2" class="center">TOTAL</td>
        <td class="center">{{ $total }}</td>
        <td class="center">{{ $selesaiTotal }}</td>
        <td class="center">{{ $aktifTotal }}</td>
        <td class="center">{{ $menungguTotal }}</td>
    </tr>

    </tbody>
</table>


{{-- ARSIP --}}
<h2>IV. REKAPITULASI ARSIP</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Bulan</th>
            <th>Jumlah Arsip</th>
        </tr>
    </thead>

    <tbody>

    @php
        $total = 0;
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

            $total += $jumlah;
        @endphp

        <tr>
            <td class="center">{{ $m - $startMonth + 1 }}</td>
            <td>{{ $namaBulan[$m] }} {{ $tahun }}</td>
            <td class="center">{{ $jumlah }}</td>
        </tr>

    @endfor

    <tr class="total">
        <td colspan="2" class="center">TOTAL</td>
        <td class="center">{{ $total }}</td>
    </tr>

    </tbody>
</table>

</body>
</html>