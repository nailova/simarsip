<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat {{ $suratKeluar->nomor_surat }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px 0;
            background: #e9eef2;
            font-family: "Arial", sans-serif;
            color: #111;
        }

        .toolbar {
            width: 210mm;
            margin: 0 auto 15px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .toolbar button,
        .toolbar a {
            border: none;
            padding: 9px 15px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            color: white;
            background: #1f6feb;
        }

        .toolbar a {
            background: #555;
        }

        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            padding: 18mm 18mm 15mm 18mm;
            background: white;
            box-shadow: 0 3px 15px rgba(0,0,0,.12);
        }

        /* ================= KOP ================= */

        .kop {
            position: relative;
            min-height: 55mm;
            border-bottom: 3px double #111;
            padding-left: 30mm;
            text-align: center;
        }

        .logo {
            position: absolute;
            left: 0;
            top: 2mm;
            width: 25mm;
            height: 31mm;
            object-fit: contain;
        }

        .kop-title {
            font-weight: bold;
            font-size: 17px;
            line-height: 1.15;
            padding-top: 2mm;
        }

        .kop-address {
            margin-top: 2px;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.35;
        }

        .kop-contact {
            font-size: 13px;
            font-weight: bold;
            line-height: 1.35;
        }

        .kop-email {
            margin-top: 2px;
            font-size: 13px;
            font-weight: bold;
        }

        .kop-email span {
            text-decoration: underline;
        }

        .kop-location {
            margin-top: 4px;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .kode-pos {
            position: absolute;
            right: 0;
            bottom: 2mm;
            font-size: 11px;
            font-weight: bold;
        }

        /* ================= TANGGAL ================= */

        .tanggal {
            text-align: right;
            margin-top: 8mm;
            font-size: 13px;
            line-height: 1.5;
        }

        /* ================= IDENTITAS SURAT ================= */

        .surat-info {
            margin-top: 9mm;
            display: grid;
            grid-template-columns: 22mm 5mm auto;
            font-size: 13px;
            line-height: 1.5;
        }

        .tujuan {
            margin-top: 7mm;
            font-size: 13px;
            line-height: 1.45;
        }

        .tujuan-title {
            display: inline-block;
            width: 17mm;
        }

        .tujuan-content {
            display: inline-block;
            vertical-align: top;
        }

        /* ================= ISI ================= */

        .isi {
            margin-top: 13mm;
            font-size: 13px;
            line-height: 1.7;
            text-align: justify;
        }

        .isi p {
            margin: 0 0 7px;
        }

        /* ================= PENUTUP ================= */

        .penutup {
            margin-top: 7mm;
            font-size: 13px;
            line-height: 1.6;
            text-align: justify;
        }

        /* ================= TANDA TANGAN ================= */

        .ttd {
            width: 75mm;
            margin-left: auto;
            margin-top: 9mm;
            text-align: left;
            font-size: 13px;
            line-height: 1.35;
        }

        .ttd-jabatan {
            font-weight: bold;
            text-transform: uppercase;
        }

        .ttd-space {
            height: 22mm;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd-pangkat,
        .ttd-nip {
            font-size: 13px;
        }

        /* ================= TEMBUSAN ================= */

        .tembusan {
            margin-top: 9mm;
            font-size: 12px;
            line-height: 1.5;
        }

        .tembusan-title {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .tembusan ol {
            margin-top: 0;
            padding-left: 17px;
        }

        .tembusan li {
            padding-left: 3px;
        }

        /* ================= PRINT ================= */

        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: white;
                padding: 0;
            }

            .toolbar {
                display: none;
            }

            .paper {
                width: 210mm;
                min-height: 297mm;
                padding: 18mm 18mm 15mm 18mm;
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
</head>

<body>

<div class="toolbar">
    <button onclick="window.print()">🖨 Cetak Surat</button>
    <a href="{{ route('surat-keluar.index') }}">← Kembali</a>
</div>

<div class="paper">

    {{-- ================= KOP SURAT ================= --}}
    <div class="kop">

        <img
            src="{{ asset('images/tamiang.jpg') }}"
            class="logo"
            alt="Logo Aceh Tamiang"
        >

        <div class="kop-title">
            PEMERINTAH KABUPATEN ACEH TAMIANG
        </div>

        <div class="kop-title">
            DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN
        </div>

        <div class="kop-address">
            Jl. Ir. H. Juanda No. &nbsp;&nbsp; Komplek Perkantoran Pemerintah Kab. Aceh Tamiang
        </div>

        <div class="kop-contact">
            Telp. (0641) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            Fax. (0641)
        </div>

        <div class="kop-email">
            Email :
            <span>diskominfo.san@acehtamiangkab.go.id</span>
        </div>

        <div class="kop-location">
            KARANG BARU
        </div>

        <div class="kode-pos">
            Kode Pos : 24476
        </div>

    </div>


    {{-- ================= TANGGAL ================= --}}
    <div class="tanggal">
        Karang Baru, {{ $suratKeluar->tanggal_surat?->format('d F Y') }} M
        <br>
        16&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Safar&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1448 H
    </div>


    {{-- ================= INFO SURAT ================= --}}
    <div class="surat-info">

        <div>Nomor</div>
        <div>:</div>
        <div>{{ $suratKeluar->nomor_surat }}</div>

        <div>Sifat</div>
        <div>:</div>
        <div>{{ ucfirst($suratKeluar->sifat_surat) }}</div>

        <div>Lampiran</div>
        <div>:</div>
        <div>{{ $suratKeluar->lampiran ?: '-' }}</div>

        <div>Perihal</div>
        <div>:</div>
        <div><strong>{{ $suratKeluar->perihal }}</strong></div>

    </div>


    {{-- ================= TUJUAN ================= --}}
    <div class="tujuan">

        <span class="tujuan-title">Yth.</span>

        <span class="tujuan-content">
            <strong>{{ $suratKeluar->tujuan }}</strong><br>

            @if($suratKeluar->alamat_tujuan)
                {!! nl2br(e($suratKeluar->alamat_tujuan)) !!}
            @endif
        </span>

    </div>


    {{-- ================= ISI SURAT ================= --}}
    <div class="isi">

        <p>Dengan hormat,</p>

        {!! nl2br(e($suratKeluar->isi_surat)) !!}

    </div>


    {{-- ================= PENUTUP ================= --}}
    <div class="penutup">

        Demikian kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan
        terima kasih.

    </div>


    {{-- ================= TANDA TANGAN ================= --}}
    <div class="ttd">

        <div class="ttd-jabatan">
            {{ $suratKeluar->jabatan_penandatangan ?: 'KEPALA DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN KABUPATEN ACEH TAMIANG' }}
        </div>

        <div class="ttd-space"></div>

        <div class="ttd-nama">
            {{ $suratKeluar->penandatangan ?: 'MUHAMMAD FARIJ, S.STP, M. SP' }}
        </div>

        <div class="ttd-pangkat">
            PEMBINA UTAMA MUDA IV/c
        </div>

        <div class="ttd-nip">
            NIP. 19850316 200312 1 003
        </div>

    </div>


    {{-- ================= TEMBUSAN ================= --}}
    @if($suratKeluar->tembusan)

        <div class="tembusan">

            <div class="tembusan-title">
                Tembusan :
            </div>

            <ol>
                @foreach(preg_split('/\r\n|\r|\n/', $suratKeluar->tembusan) as $item)
                    @if(trim($item))
                        <li>{{ trim($item) }}</li>
                    @endif
                @endforeach
            </ol>

        </div>

    @endif

</div>

</body>
</html>