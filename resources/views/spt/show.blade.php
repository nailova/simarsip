<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPT {{ $spt->nomor_spt }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #eef2f7;
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
        }

        /* ================= TOOLBAR ================= */

        .toolbar {
            width: 210mm;
            margin: 18px auto 10px;
            display: flex;
            justify-content: space-between;
        }

        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 5px;
            background: #06345b;
            color: white;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .btn:hover {
            background: #0b82e6;
        }

        .btn-print {
            background: #0b82e6;
        }

        /* ================= KERTAS ================= */

        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 30px;
            background: white;

            padding: 13mm 17mm 15mm;

            box-shadow: 0 3px 15px rgba(0, 0, 0, .12);
        }

        /* ================= KOP SURAT ================= */

        .kop {
    display: flex;
    align-items: center;
    padding-bottom: 6px;
    border-bottom: 3px double #111;
}

        .kop-logo {
    width: 27mm;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}

.kop-logo img {
    width: 25mm;
    height: 25mm;
    object-fit: contain;
}

        

    .kop-text {
    flex: 1;
    text-align: center;
    line-height: 1.2;
}

.kop-text .pemkab {
    font-size: 15px;
    font-weight: bold;
}

.kop-text .dinas {
    font-size: 18px;
    font-weight: bold;
    white-space: nowrap;
}

.kop-text .alamat {
    font-size: 9.5px;
    margin-top: 3px;
    line-height: 1.3;
}

.kop-text .email {
    font-size: 9.5px;
    font-weight: bold;
    line-height: 1.3;
}

.kop-text .email span {
    color: #0066cc;
    font-weight: bold;
    text-decoration: underline;
    letter-spacing: 1.5px;
}

.kop-text .karang-baru {
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 4px;
    margin-top: 2px;
}

        



        .kop-pos {
    width: 27mm;
    flex-shrink: 0;
    align-self: flex-end;
    text-align: right;
    font-size: 8.5px;
    padding-bottom: 1px;
}

        /* ================= JUDUL ================= */

        .judul {
            text-align: center;
            margin-top: 14px;
        }

        .judul h2 {
            margin: 0;

            font-size: 15px;
            font-weight: bold;
            text-decoration: underline;
        }

        .judul p {
            margin: 4px 0 0;
            font-size: 11px;
        }

        /* ================= ISI ================= */

        .isi {
            margin-top: 22px;
            font-size: 12px;
            line-height: 1.5;
        }

        .pembuka {
            margin: 11px;
            text-align: left;
        }

        /* ================= TABEL PEGAWAI ================= */

        .pegawai-table {
            width: 100%;
            border-collapse: collapse;

            margin: 8px 0 14px;

            font-size: 10px;
        }

        .pegawai-table th,
        .pegawai-table td {
            border: 1px solid #111;
            padding: 5px 6px;
            vertical-align: top;
        }

        .pegawai-table th {
            text-align: center;
            font-weight: bold;
            height: 23px;
        }

        .pegawai-table .no {
            width: 8%;
            text-align: center;
        }

        .pegawai-table .nama {
            width: 45%;
        }

        .pegawai-table .jabatan {
            width: 47%;
        }

        .pegawai-nama {
            font-weight: bold;
            text-decoration: underline;
        }

        .pegawai-nip {
            margin-top: 1px;
        }

        .pegawai-pangkat {
            margin-top: 1px;
        }

        /* ================= DETAIL TUGAS ================= */

        .info {
            width: 100%;
            border-collapse: collapse;

            font-size: 11px;
            margin-top: 5px;
        }

        .info td {
            padding: 2px 0;
            vertical-align: top;
        }

        .info .label {
            width: 125px;
        }

        .info .colon {
            width: 12px;
        }

        .info .value {
            padding-left: 3px;
        }

        /* ================= PENUTUP ================= */

        .penutup {
            margin-top: 14px;
            font-size: 11px;
        }

        /* ================= TANDA TANGAN ================= */

        .signature {
            margin-top: 18px;

            width: 100%;
            display: flex;
            justify-content: flex-end;
        }

        .signature-box {
            width: 58%;
            text-align: left;

            font-size: 11px;
            line-height: 1.35;
        }

        .signature-box .tanggal {
            text-align: center;
            margin-bottom: 2px;
        }

        .signature-box .jabatan {
            text-align: center;
            font-weight: bold;
        }

        .signature-space {
            height: 48px;
        }

        .signature-box .nama {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
        }

        .signature-box .pangkat,
        .signature-box .nip {
            text-align: center;
        }

        /* ================= PRINT ================= */

        @media print {

            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: white;
            }

            .toolbar {
                display: none;
            }

            .paper {
                width: 210mm;
                min-height: 297mm;

                margin: 0;
                padding: 13mm 17mm 15mm;

                box-shadow: none;
            }
        }
    </style>
</head>

<body>

    <!-- TOOLBAR -->
    <div class="toolbar">

        <a href="{{ route('spt.index') }}" class="btn">
            ← Kembali
        </a>

        <button
            onclick="window.print()"
            class="btn btn-print"
        >
            🖨 Cetak SPT
        </button>

    </div>


    <!-- ================= SURAT ================= -->

    <div class="paper">

        <!-- ================= KOP ================= -->

        <div class="kop">

            <div class="kop-logo">
                <img
                    src="{{ asset('images/tamiang.jpg') }}"
                    alt="Logo Kabupaten Aceh Tamiang"
                >
            </div>


            <div class="kop-text">

                <div class="pemkab">
                    PEMERINTAH KABUPATEN ACEH TAMIANG
                </div>

                <div class="dinas">
                    DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN
                </div>

                <div class="alamat">
                    Jl. Ir. H. Juanda No. &nbsp; Komplek Perkantoran Pemerintah Kab. Aceh Tamiang
                </div>

                <div class="email">
                    E m a i l :
                    <span>diskominfo@acehtamiangkab.go.id</span>
                </div>

                <div class="karang-baru">
                    KARANG BARU
                </div>

            </div>


            <div class="kop-pos">
                Kode Pos : 24476
            </div>

        </div>


        <!-- ================= JUDUL ================= -->

        <div class="judul">

            <h2>
                SURAT PERINTAH TUGAS
            </h2>

            <p>
                Nomor: {{ $spt->nomor_spt }}
            </p>

        </div>


        <!-- ================= ISI ================= -->

        <div class="isi">

            <p class="pembuka">
                Kepala Dinas Komunikasi Informatika dan Persandian Kabupaten Aceh Tamiang
                dengan ini memberikan Perintah kepada :
            </p>


            <!-- ================= PEGAWAI ================= -->

            <table class="pegawai-table">

                <thead>

                    <tr>
                        <th class="no">NO</th>

                        <th class="nama">
                            NAMA / NIP / PANGKAT
                        </th>

                        <th class="jabatan">
                            JABATAN
                        </th>
                    </tr>

                </thead>


                <tbody>

                    @foreach($spt->pegawais as $pegawai)

                        <tr>

                            <td class="no">
                                {{ $loop->iteration }}.
                            </td>


                            <td class="nama">

                                <div class="pegawai-nama">
                                    {{ strtoupper($pegawai->nama) }}
                                </div>

                                <div class="pegawai-nip">
                                    NIP. {{ $pegawai->nip }}
                                </div>

                                @if($pegawai->pangkat)
                                    <div class="pegawai-pangkat">
                                        {{ $pegawai->pangkat }}
                                    </div>
                                @endif

                            </td>


                            <td class="jabatan">
                                {{ $pegawai->jabatan }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


            <!-- ================= DETAIL TUGAS ================= -->

            <table class="info">

                <tr>

                    <td class="label">
                        Tugas
                    </td>

                    <td class="colon">
                        :
                    </td>

                    <td class="value">
                        {{ $spt->maksud_tugas }}
                    </td>

                </tr>


                <tr>

                    <td class="label">
                        Tujuan
                    </td>

                    <td class="colon">
                        :
                    </td>

                    <td class="value">
                        {{ $spt->tujuan_tugas ?? '-' }}
                    </td>

                </tr>


                <tr>

                    <td class="label">
                        Lamanya Tugas
                    </td>

                    <td class="colon">
                        :
                    </td>

                    <td class="value">

                        @php
                            $mulai = \Carbon\Carbon::parse($spt->tanggal_mulai);
                            $selesai = \Carbon\Carbon::parse($spt->tanggal_selesai);

                            $lamaTugas = $mulai->diffInDays($selesai) + 1;
                        @endphp

            {{ $lamaTugas }} hari

                    </td>

                </tr>


                <tr>

                    <td class="label">
                        Tanggal Berangkat
                    </td>

                    <td class="colon">
                        :
                    </td>

                    <td class="value">
                        {{ $mulai->translatedFormat('d F Y') }}
                    </td>

                </tr>


                <tr>

                    <td class="label">
                        Selesai Tugas
                    </td>

                    <td class="colon">
                        :
                    </td>

                    <td class="value">
                        {{ $selesai->translatedFormat('d F Y') }}
                    </td>

                </tr>


                <tr>

                    <td class="label">
                        Melapor Kepada
                    </td>

                    <td class="colon">
                        :
                    </td>

                    <td class="value">
                        Kepala Dinas Komunikasi, Informatika dan Persandian
                        Kabupaten Aceh Tamiang.
                    </td>

                </tr>

            </table>


            <!-- ================= PENUTUP ================= -->

            <p class="penutup">
                Demikian Surat Perintah Tugas ini dibuat untuk dilaksanakan
                dengan penuh tanggung jawab.
            </p>


            <!-- ================= TANDA TANGAN ================= -->

            <div class="signature">

                <div class="signature-box">

                    <div class="tanggal">
                        Karang Baru,
                        {{ \Carbon\Carbon::parse($spt->tanggal_spt)->translatedFormat('d F Y') }}
                    </div>

                    <div class="jabatan">
                        KEPALA DINAS,
                    </div>


                    <div class="signature-space"></div>


                    <div class="nama">
                        MUHAMMAD FARIJ, S.STP., M.SP
                    </div>

                    <div class="pangkat">
                        Pembina Utama Muda
                    </div>

                    <div class="nip">
                        NIP. 19850316 200312 1 003
                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>