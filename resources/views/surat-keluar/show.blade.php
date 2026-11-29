<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keluar - {{ $suratKeluar->nomor_surat }}</title>

    <style>
        @page {
            size: A4;
            margin: 2cm 2.5cm 2cm 2.5cm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            color: #000;
            margin: 0;
            line-height: 1.5;
        }

        .surat {
            width: 100%;
        }

        /* KOP SURAT */
        .kop {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        .kop h2 {
            margin: 0;
            font-size: 15pt;
            font-weight: bold;
        }

        .kop h1 {
            margin: 0;
            font-size: 18pt;
            font-weight: bold;
        }

        .kop p {
            margin: 2px 0;
            font-size: 10pt;
        }

        /* IDENTITAS SURAT */
        .identitas {
            margin-bottom: 20px;
        }

        .identitas table {
            border-collapse: collapse;
            width: 100%;
        }

        .identitas td {
            vertical-align: top;
            padding: 2px 0;
        }

        .label {
            width: 90px;
        }

        .titik {
            width: 15px;
        }

        /* TUJUAN */
        .tujuan {
            margin-bottom: 20px;
        }

        .tujuan p {
            margin: 0;
        }

        /* ISI */
        .isi {
            text-align: justify;
            white-space: pre-line;
        }

        /* TANDA TANGAN */
        .ttd {
            width: 280px;
            margin-left: auto;
            margin-top: 35px;
            text-align: center;
        }

        .ttd .nama {
            margin-top: 70px;
            font-weight: bold;
            text-decoration: underline;
        }

        /* TEMBUSAN */
        .tembusan {
            margin-top: 25px;
        }

        .tembusan-title {
            font-weight: bold;
        }

        /* BUTTON */
        .toolbar {
            position: fixed;
            top: 15px;
            right: 20px;
        }

        .toolbar button {
            border: none;
            padding: 9px 15px;
            background: #087cf0;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {
            .toolbar {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="toolbar">
    <button onclick="window.print()">🖨 Cetak Surat</button>
</div>

<div class="surat">

    {{-- KOP SURAT --}}
    <div class="kop">
        <h2>PEMERINTAH KABUPATEN ACEH TAMIANG</h2>
        <h1>{{ strtoupper($suratKeluar->jabatan_penandatangan ?? 'DINAS') }}</h1>

        <p>
            Alamat Instansi Pemerintah Kabupaten Aceh Tamiang
        </p>
    </div>


    {{-- IDENTITAS SURAT --}}
    <div class="identitas">
        <table>
            <tr>
                <td class="label">Nomor</td>
                <td class="titik">:</td>
                <td>{{ $suratKeluar->nomor_surat }}</td>
            </tr>

            <tr>
                <td class="label">Sifat</td>
                <td class="titik">:</td>
                <td>{{ ucfirst($suratKeluar->sifat_surat) }}</td>
            </tr>

            <tr>
                <td class="label">Lampiran</td>
                <td class="titik">:</td>
                <td>{{ $suratKeluar->lampiran ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Perihal</td>
                <td class="titik">:</td>
                <td>
                    <strong>{{ $suratKeluar->perihal }}</strong>
                </td>
            </tr>
        </table>
    </div>


    {{-- TUJUAN --}}
    <div class="tujuan">
        <p>Yth.</p>

        <p>
            <strong>{{ $suratKeluar->tujuan }}</strong>
        </p>

        @if($suratKeluar->alamat_tujuan)
            <p>
                {{ $suratKeluar->alamat_tujuan }}
            </p>
        @endif
    </div>


    {{-- ISI SURAT --}}
    <div class="isi">
        {!! nl2br(e($suratKeluar->isi_surat)) !!}
    </div>


    {{-- PENANDATANGAN --}}
    <div class="ttd">

        <p>
            Aceh Tamiang,
            {{ \Carbon\Carbon::parse($suratKeluar->tanggal_surat)->translatedFormat('d F Y') }}
        </p>

        <p>
            {{ $suratKeluar->jabatan_penandatangan }}
        </p>

        <div class="nama">
            {{ $suratKeluar->penandatangan }}
        </div>
    </div>


    {{-- TEMBUSAN --}}
    @if($suratKeluar->tembusan)
        <div class="tembusan">

            <div class="tembusan-title">
                Tembusan:
            </div>

            <div style="white-space: pre-line;">
                {{ $suratKeluar->tembusan }}
            </div>

        </div>
    @endif

</div>

</body>
</html>