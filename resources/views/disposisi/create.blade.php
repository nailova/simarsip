@extends('layouts.app')

@section('content')

@include('layouts.sidebar')

<style>
    .main-content {
        margin-left: 225px;
        min-height: 100vh;
        background: #f3f6fa;
    }

    .topbar {
        height: 76px;
        background: #fff;
        border-bottom: 1px solid #e5eaf0;
        display: flex;
        align-items: center;
        padding: 0 28px;
    }

    .content {
        padding: 28px;
    }

    .page {
        max-width: 1000px;
        margin: 0 auto;
    }

    .toolbar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .btn {
        border: none;
        border-radius: 6px;
        padding: 9px 15px;
        font-size: 11px;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-back {
        background: #e8f0f7;
        color: #315675;
    }

    .btn-print,
    .btn-save {
        background: #087ee8;
        color: white;
    }

    /* =========================
       KERTAS
    ========================= */

    .paper {
        background: #fff;
        width: 100%;
        max-width: 900px;
        min-height: 1120px;
        margin: auto;
        padding: 35px 38px 38px;
        border: 1px solid #cfd5da;
        box-shadow: 0 8px 25px rgba(0,0,0,.06);
        color: #111;
        font-family: Arial, Helvetica, sans-serif;
    }

    /* =========================
       KOP SURAT
    ========================= */

    .kop {
        display: flex;
        align-items: center;
        min-height: 72px;
        padding-bottom: 7px;
        border-bottom: 2px solid #222;
    }

    .kop-logo {
        width: 68px;
        height: 68px;
        object-fit: contain;
        flex-shrink: 0;
        margin-right: 12px;
    }

    .kop-text {
        flex: 1;
        text-align: center;
        padding-right: 68px;
        line-height: 1.15;
    }

    .kop-text .pemkab {
        font-size: 11px;
        font-weight: 700;
    }

    .kop-text .dinas {
        font-size: 14px;
        font-weight: 700;
        margin-top: 1px;
    }

    .kop-text .alamat {
        font-size: 8px;
        line-height: 1.25;
    }

    /* =========================
       JUDUL
    ========================= */

    .judul {
        height: 31px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-bottom: 1px solid #222;
        font-size: 13px;
        font-weight: 700;
    }

    /* =========================
       DATA SURAT
    ========================= */

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 10px;
    }

    .data-table td {
        border-bottom: 1px solid #aaa;
        padding: 7px 7px;
        vertical-align: middle;
    }

    .data-table .label {
        width: 90px;
        font-weight: 600;
        white-space: nowrap;
    }

    .data-table .colon {
        width: 12px;
        text-align: center;
    }

    .data-table .right-label {
        width: 90px;
        font-weight: 600;
        white-space: nowrap;
    }

    .sifat-wrapper {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .sifat-item {
        display: flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .small-checkbox {
        width: 15px;
        height: 15px;
        border: 1px solid #444;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* =========================
       BAGIAN DISPOSISI
    ========================= */

    

   


    /* =========================
       SIGNATURE
    ========================= */

   /* =========================
   BAGIAN DISPOSISI
========================= */

.disposisi-box {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border: 1px solid #222;
    min-height: 760px;
}

.disposisi-left {
    border-right: 1px solid #222;
    padding: 10px 13px;
    position: relative;
}

.disposisi-right {
    padding: 10px 13px;
    position: relative;
}

.section-title {
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 10px;
}

.check-row {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 29px;
    font-size: 10px;
}

.check-box {
    width: 18px;
    height: 18px;
    border: 1px solid #333;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 13px;
    font-weight: 700;
}

.check-box.checked::after {
    content: "✓";
}

.dan-seterusnya {
    margin-top: 13px;
    font-size: 10px;
}

.catatan-title {
    margin-top: 48px;
    font-size: 10px;
    font-weight: 600;
}

.catatan-text {
    margin-top: 8px;
    font-size: 10px;
    line-height: 1.7;
    white-space: pre-wrap;
    min-height: 250px;
}

/* =========================
   TANDA TANGAN KADIS
========================= */

.signature {
    position: absolute;
    right: 18px;
    bottom: 24px;
    width: 235px;
    text-align: left;
    font-size: 10px;
    line-height: 1.45;
}

.signature-title {
    text-align: left;
    font-weight: 700;
    margin-bottom: 0;
}

.signature-space {
    height: 72px;
}

.signature-name {
    font-weight: 700;
    white-space: nowrap;
}

    

    

    /* =========================
       TOMBOL BAWAH
    ========================= */

    .submit-area {
        display: flex;
        justify-content: flex-end;
        margin-top: 15px;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 900px) {

        .main-content {
            margin-left: 0;
        }

        .content {
            padding: 15px;
        }

        .paper {
            padding: 25px;
        }
    }

    /* =========================
       PRINT
    ========================= */

    @media print {

        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        body {
            background: white !important;
        }

        .sidebar,
        .topbar,
        .toolbar,
        .submit-area {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
            background: white !important;
        }

        .content {
            padding: 0 !important;
        }

        .page {
            max-width: none;
            width: 100%;
        }

        .paper {
            width: 100%;
            min-height: auto;
            padding: 0;
            border: none;
            box-shadow: none;
        }
    }
</style>


<div class="main-content">

    <div class="topbar">
        <strong>☰ &nbsp; Buat Disposisi</strong>
    </div>

    <div class="content">

        <div class="page">

            {{-- TOOLBAR --}}

            <div class="toolbar">

                <a href="{{ route('surat-masuk.index') }}"
                   class="btn btn-back">
                    ← Kembali
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="btn btn-print">
                    🖨 Cetak
                </button>

            </div>


            {{-- FORM --}}

            <form action="{{ route('surat-masuk.disposisi', $suratMasuk) }}"
                  method="POST">

                @csrf
                <input type="hidden"
       name="bidang_tujuan"
       value="{{ $suratMasuk->bidang_tujuan }}">

<input type="hidden"
       name="arahan"
       value="{{ $suratMasuk->arahan_pimpinan }}">


                <div class="paper">

                    {{-- =========================
                         KOP
                    ========================= --}}

                    <div class="kop">

                        <img
                            src="{{ asset('images/tamiang.jpg') }}"
                            class="kop-logo"
                            alt="Logo Kabupaten Aceh Tamiang"
                        >

                        <div class="kop-text">

                            <div class="pemkab">
                                PEMERINTAH KABUPATEN ACEH TAMIANG
                            </div>

                            <div class="dinas">
                                DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN
                            </div>

                            <div class="alamat">
                                Jl. H. Juanda, Komplek Perkantoran Pemerintah Kab. Aceh Tamiang
                            </div>

                            <div class="alamat">
                                E-mail: diskominfopersandian@acehtamiangkab.go.id
                            </div>

                            <div class="alamat">
                                KARANG BARU &nbsp;&nbsp;&nbsp;&nbsp; Kode Pos : 24476
                            </div>

                        </div>

                    </div>


                    {{-- =========================
                         JUDUL
                    ========================= --}}

                    <div class="judul">
                        LEMBAR DISPOSISI
                    </div>


                    {{-- =========================
                         DATA SURAT
                    ========================= --}}

                    <table class="data-table">

                        <tr>

                            <td class="label">
                                Surat Dari
                            </td>

                            <td class="colon">
                                :
                            </td>

                            <td>
                                {{ $suratMasuk->pengirim ?? '-' }}
                            </td>

                            <td class="right-label">
                                Di Terima Tgl
                            </td>

                            <td class="colon">
                                :
                            </td>

                            <td>
                                {{ $suratMasuk->tanggal_diterima ?? '-' }}
                            </td>

                        </tr>


                        <tr>

                            <td class="label">
                                No Surat
                            </td>

                            <td class="colon">
                                :
                            </td>

                            <td>
                                {{ $suratMasuk->nomor_surat ?? '-' }}
                            </td>

                            <td class="right-label">
                                No. Agenda
                            </td>

                            <td class="colon">
                                :
                            </td>

                            <td>
                                {{ $suratMasuk->nomor_agenda ?? '-' }}
                            </td>

                        </tr>


                        <tr>

                            <td class="label">
                                Tgl. Surat
                            </td>

                            <td class="colon">
                                :
                            </td>

                            <td>
                                {{ $suratMasuk->tanggal_surat ?? '-' }}
                            </td>

                            <td class="right-label">
                                Sifat
                            </td>

                            <td class="colon">
                                :
                            </td>

                            <td>

                                <div class="sifat-wrapper">

                                    <div class="sifat-item">
                                        <span class="small-checkbox"></span>
                                        Sangat segera
                                    </div>

                                    <div class="sifat-item">
                                        <span class="small-checkbox"></span>
                                        Segera
                                    </div>

                                    <div class="sifat-item">
                                        <span class="small-checkbox"></span>
                                        Rahasia
                                    </div>

                                </div>

                            </td>

                        </tr>


                        <tr>

                            <td class="label">
                                Hal
                            </td>

                            <td class="colon">
                                :
                            </td>

                            <td colspan="4">
                                {{ $suratMasuk->perihal ?? '-' }}
                            </td>

                        </tr>

                    </table>


                    {{-- =========================
                         ISI DISPOSISI
                    ========================= --}}

                    <div class="disposisi-box">

                        {{-- =====================
                             KIRI
                        ====================== --}}

                        <div class="disposisi-left">

                            <div class="section-title">
                                Diteruskan Kepada :
                            </div>


                            <div class="check-row">

                                <span class="check-box"></span>

                                <span>
                                    SEKRETARIS
                                </span>

                            </div>


                            <div class="check-row">

                                <span class="check-box
                                    {{ $suratMasuk->bidang_tujuan === 'Teknologi Informasi' ? 'checked' : '' }}">
                                </span>

                                <span>
                                    BIDANG TIK
                                </span>

                            </div>


                            <div class="check-row">

                                <span class="check-box
                                    {{ $suratMasuk->bidang_tujuan === 'Bidang Data' ? 'checked' : '' }}">
                                </span>

                                <span>
                                    BIDANG DATA
                                </span>

                            </div>


                            <div class="check-row">

                                <span class="check-box
                                    {{ $suratMasuk->bidang_tujuan === 'Bidang Media' ? 'checked' : '' }}">
                                </span>

                                <span>
                                    BIDANG MEDIA
                                </span>

                            </div>


                            <div class="dan-seterusnya">
                                Dan seterusnya ........................
                            </div>


                            {{-- CATATAN --}}

                            <div class="catatan-title">
                                Catatan :
                            </div>

                            <div class="catatan-text">
                                {{ $suratMasuk->arahan_pimpinan ?? '' }}
                            </div>

                        </div>


                        {{-- =====================
                             KANAN
                        ====================== --}}

                        <div class="disposisi-right">

                            <div class="section-title">
                                Dengan hormat harap :
                            </div>


                            <div class="check-row">

                                <span class="check-box"></span>

                                <span>
                                    Tanggapan dan Saran
                                </span>

                            </div>


                            <div class="check-row">

                                <span class="check-box checked"></span>

                                <span>
                                    Proses Lebih Lanjut
                                </span>

                            </div>


                            <div class="check-row">

                                <span class="check-box"></span>

                                <span>
                                    Koordinasi / Konfirmasikan
                                </span>

                            </div>


                            <div class="check-row">

                                <span class="check-box"></span>

                                <span>
                                    ...............................
                                </span>

                            </div>


                            {{-- TANDA TANGAN --}}

                            <div class="signature">

    <div class="signature-title">
        KEPALA DINAS,
    </div>

    <div class="signature-space"></div>

    <div class="signature-name">
        MUHAMMAD FARIJ, S.STP, M.SP
    </div>

    <div>
        Pembina Utama Muda / IV.c
    </div>

    <div>
        NIP. 19850316 200312 1 003
    </div>

</div>


                        </div>

                    </div>

                </div>


                {{-- BUTTON --}}

                <div class="submit-area">

                    <button type="submit"
                            class="btn btn-save">

                        ✓ Buat Disposisi

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection