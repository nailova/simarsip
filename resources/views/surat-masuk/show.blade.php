@extends('layouts.app')

@section('content')

<div style="padding: 30px;">

    <!-- HEADER -->
    <div style="margin-bottom: 25px;">
        <h2 style="color:#06345b; margin:0;">Detail Surat Masuk</h2>
        <p style="color:#64748b; font-size:12px; margin-top:5px;">
            Informasi lengkap surat masuk yang tersimpan dalam sistem.
        </p>
    </div>

    <!-- CARD -->
    <div style="
        background:#fff;
        border:1px solid #dbe3ec;
        border-radius:10px;
        padding:25px;
        max-width:1000px;
        box-shadow:0 2px 8px rgba(0,0,0,.04);
    ">

        <!-- NOMOR + TANGGAL -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px;">
                    Nomor Surat
                </label>

                <div style="
                    border:1px solid #dbe3ec;
                    border-radius:6px;
                    padding:10px;
                    font-size:12px;
                    color:#334155;
                    background:#f8fafc;
                ">
                    {{ $suratMasuk->nomor_surat ?? '-' }}
                </div>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px;">
                    Tanggal Surat
                </label>

                <div style="
                    border:1px solid #dbe3ec;
                    border-radius:6px;
                    padding:10px;
                    font-size:12px;
                    color:#334155;
                    background:#f8fafc;
                ">
                    {{ $suratMasuk->tanggal_surat ?? '-' }}
                </div>
            </div>

        </div>


        <!-- TANGGAL DITERIMA + PENGIRIM -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px;">
                    Tanggal Diterima
                </label>

                <div style="
                    border:1px solid #dbe3ec;
                    border-radius:6px;
                    padding:10px;
                    font-size:12px;
                    color:#334155;
                    background:#f8fafc;
                ">
                    {{ $suratMasuk->tanggal_diterima ?? '-' }}
                </div>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px;">
                    Pengirim
                </label>

                <div style="
                    border:1px solid #dbe3ec;
                    border-radius:6px;
                    padding:10px;
                    font-size:12px;
                    color:#334155;
                    background:#f8fafc;
                ">
                    {{ $suratMasuk->pengirim ?? '-' }}
                </div>
            </div>

        </div>


        <!-- PERIHAL + SIFAT -->
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px;">
                    Perihal
                </label>

                <div style="
                    border:1px solid #dbe3ec;
                    border-radius:6px;
                    padding:10px;
                    font-size:12px;
                    color:#334155;
                    background:#f8fafc;
                ">
                    {{ $suratMasuk->perihal ?? '-' }}
                </div>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px;">
                    Sifat Surat
                </label>

                <div style="
                    border:1px solid #dbe3ec;
                    border-radius:6px;
                    padding:10px;
                    font-size:12px;
                    color:#334155;
                    background:#f8fafc;
                ">
                    {{ $suratMasuk->sifat ?? '-' }}
                </div>
            </div>

        </div>


        <!-- STATUS -->
        <div style="margin-bottom:18px;">

            <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:6px;">
                Status
            </label>

            <span style="
                display:inline-block;
                padding:6px 12px;
                border-radius:20px;
                background:#d1fae5;
                color:#047857;
                font-size:11px;
                font-weight:600;
            ">
                {{ $suratMasuk->status ?? '-' }}
            </span>

        </div>


        <!-- FILE SURAT -->
        @if(!empty($suratMasuk->file_surat))

            <div style="margin-top:25px;">

                <label style="display:block; font-size:11px; font-weight:600; color:#475569; margin-bottom:8px;">
                    File Surat
                </label>

                <a href="{{ asset('storage/' . $suratMasuk->file_surat) }}"
                   target="_blank"
                   style="
                       display:inline-block;
                       padding:9px 14px;
                       background:#06345b;
                       color:white;
                       text-decoration:none;
                       border-radius:6px;
                       font-size:11px;
                   ">
                    📄 Lihat File Surat
                </a>

            </div>

        @endif


        <!-- FOOTER -->
        <div style="
            margin-top:25px;
            padding-top:18px;
            border-top:1px solid #e5e7eb;
        ">

            <a href="{{ route('surat-masuk.index') }}"
               style="
                   display:inline-block;
                   padding:9px 15px;
                   border:1px solid #cbd5e1;
                   border-radius:6px;
                   color:#475569;
                   text-decoration:none;
                   font-size:11px;
                   background:#fff;
               ">
                ← Kembali
            </a>

        </div>

    </div>

</div>

@endsection