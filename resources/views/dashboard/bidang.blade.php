@extends('layouts.app')

@section('content')

@include('layouts.sidebar')

<style>

/* =========================================================
   GLOBAL
========================================================= */

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f5f8fc;
    color: #123b5d;
    font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
}

a {
    font-family: inherit;
}


/* =========================================================
   MAIN CONTENT
========================================================= */

.main-content {
    margin-left: 225px;
    min-height: 100vh;
    background:
        linear-gradient(
            135deg,
            #f7faff 0%,
            #f2f7fb 50%,
            #eef5fa 100%
        );
}


/* =========================================================
   TOPBAR
========================================================= */

.topbar {
    position: sticky;
    top: 0;
    z-index: 100;

    height: 68px;

    background: rgba(255,255,255,.96);

    border-bottom:
        1px solid #e1e9f1;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding:
        0 28px;

    box-shadow:
        0 3px 15px rgba(20,55,85,.035);

    backdrop-filter:
        blur(10px);
}


/* LEFT */

.topbar-left {
    display: flex;
    align-items: center;

    gap: 11px;
}


/* BACK BUTTON */

.topbar-back {
    width: 38px;
    height: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    border:
        1px solid #dce8f1;

    border-radius: 10px;

    background:
        #edf6ff;

    color:
        #087ee8;

    text-decoration: none;

    cursor: pointer;

    transition:
        .2s ease;
}

.topbar-back:hover {
    background:
        #087ee8;

    color:
        white;

    border-color:
        #087ee8;

    transform:
        translateX(-2px);
}

.topbar-back svg {
    width: 18px;
    height: 18px;
}


/* TITLE */

.topbar-title-wrap {
    display: flex;
    flex-direction: column;

    justify-content: center;
}

.topbar-title {
    font-size: 13px;
    font-weight: 800;
    color: #123b5d;

    line-height: 1.3;
}

.topbar-subtitle {
    margin-top: 2px;

    font-size: 8px;
    color: #8a9daf;
}


/* RIGHT */

.topbar-right {
    display: flex;
    align-items: center;

    gap: 9px;

    font-size: 9px;
    color: #71879a;
}

.topbar-right-dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: #18b879;

    box-shadow:
        0 0 0 4px rgba(24,184,121,.10);
}


/* =========================================================
   CONTENT CONTAINER
========================================================= */

.content {

    /*
       Membuat seluruh dashboard
       tidak terlalu lebar.
    */

    width: 100%;

    max-width: 1120px;

    margin: 0 auto;

    padding:
        27px 22px 45px;
}


/* =========================================================
   WELCOME
========================================================= */

.welcome-box {
    position: relative;

    overflow: hidden;

    border-radius: 15px;

    padding:
        23px 25px;

    margin-bottom:
        18px;

    background:
        linear-gradient(
            110deg,
            #07345b 0%,
            #07558a 65%,
            #087ee8 100%
        );

    box-shadow:
        0 10px 28px rgba(7,52,91,.13);
}

.welcome-box::before {
    content: "";

    position: absolute;

    width: 190px;
    height: 190px;

    right: -65px;
    top: -100px;

    border:
        1px solid rgba(255,255,255,.12);

    border-radius: 50%;
}

.welcome-box::after {
    content: "";

    position: absolute;

    width: 130px;
    height: 130px;

    right: 60px;
    bottom: -100px;

    border:
        1px solid rgba(255,255,255,.08);

    border-radius: 50%;
}

.welcome-content {
    position: relative;
    z-index: 2;
}

.welcome-label {
    font-size: 8px;

    text-transform: uppercase;

    letter-spacing:
        1.4px;

    color:
        #9ed4ff;

    margin-bottom:
        7px;

    font-weight:
        700;
}

.welcome-title {
    margin:
        0;

    color:
        white;

    font-size:
        21px;

    font-weight:
        750;
}

.welcome-text {
    margin:
        7px 0 0;

    color:
        #c8e3f7;

    font-size:
        9px;
}

.welcome-badge {
    display:
        inline-flex;

    align-items:
        center;

    gap:
        6px;

    margin-top:
        13px;

    padding:
        6px 10px;

    border-radius:
        20px;

    background:
        rgba(255,255,255,.10);

    color:
        #e8f6ff;

    font-size:
        8px;
}

.welcome-badge span {
    width:
        6px;

    height:
        6px;

    border-radius:
        50%;

    background:
        #36d399;

    box-shadow:
        0 0 8px rgba(54,211,153,.7);
}


/* =========================================================
   STATISTICS
========================================================= */

.stats {
    display:
        grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap:
        12px;

    margin-bottom:
        18px;
}

.stat-card {
    position:
        relative;

    background:
        white;

    border:
        1px solid #e1e9f1;

    border-radius:
        12px;

    padding:
        15px;

    box-shadow:
        0 4px 15px rgba(24,57,86,.035);

    transition:
        .2s;
}

.stat-card:hover {
    transform:
        translateY(-2px);

    box-shadow:
        0 9px 22px rgba(24,57,86,.08);
}

.stat-card::after {
    content:
        "";

    position:
        absolute;

    right:
        0;

    top:
        0;

    width:
        4px;

    height:
        100%;

    background:
        #087ee8;

    border-radius:
        0 12px 12px 0;
}

.stat-card.orange::after {
    background:
        #f59e0b;
}

.stat-card.purple::after {
    background:
        #7c5ce5;
}

.stat-card.green::after {
    background:
        #0ba875;
}

.stat-head {
    display:
        flex;

    justify-content:
        space-between;

    align-items:
        center;
}

.stat-icon {
    width:
        34px;

    height:
        34px;

    border-radius:
        9px;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    background:
        #edf6ff;

    color:
        #087ee8;

    font-size:
        14px;
}

.orange .stat-icon {
    background:
        #fff5df;

    color:
        #e99800;
}

.purple .stat-icon {
    background:
        #f0ecff;

    color:
        #7355d5;
}

.green .stat-icon {
    background:
        #e6f8f1;

    color:
        #08a16f;
}

.stat-small {
    font-size:
        7px;

    color:
        #9aabba;

    text-transform:
        uppercase;

    letter-spacing:
        .5px;
}

.stat-number {
    margin-top:
        11px;

    font-size:
        23px;

    font-weight:
        750;

    color:
        #123b5d;
}

.stat-label {
    margin-top:
        2px;

    font-size:
        8px;

    color:
        #738aa0;
}


/* =========================================================
   LOWER CONTENT
========================================================= */

.dashboard-grid {

    /*
       Lebar dibuat lebih terkendali.
       Tidak memenuhi layar.
    */

    width:
        100%;

    max-width:
        1080px;

    margin:
        0 auto;

    display:
        grid;

    grid-template-columns:
        0.78fr 1.22fr;

    gap:
        15px;

    align-items:
        start;
}


/* =========================================================
   PANEL / CARD
========================================================= */

.panel {
    width:
        100%;

    background:
        #ffffff;

    border:
        1px solid #dfe8f0;

    border-radius:
        13px;

    overflow:
        hidden;

    box-shadow:
        0 5px 18px rgba(24,57,86,.045);
}


/* =========================================================
   PANEL HEADER
========================================================= */

.panel-header {
    min-height:
        62px;

    padding:
        13px 15px;

    border-bottom:
        1px solid #e7eef4;

    display:
        flex;

    justify-content:
        space-between;

    align-items:
        center;

    background:
        linear-gradient(
            180deg,
            #ffffff,
            #fbfdff
        );
}

.panel-title {
    display:
        flex;

    align-items:
        center;

    gap:
        9px;
}

.panel-icon {
    width:
        31px;

    height:
        31px;

    flex-shrink:
        0;

    border-radius:
        8px;

    background:
        #edf6ff;

    color:
        #087ee8;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    font-size:
        13px;
}

.panel-header h3 {
    margin:
        0;

    font-size:
        11px;

    font-weight:
        800;

    color:
        #123b5d;
}

.panel-header p {
    margin:
        3px 0 0;

    font-size:
        7px;

    color:
        #91a2b2;
}


/* =========================================================
   NOTIFICATION
========================================================= */

.notification-item {
    display:
        flex;

    align-items:
        center;

    gap:
        9px;

    padding:
        12px 14px;

    border-bottom:
        1px solid #edf2f7;
}

.notification-item:last-child {
    border-bottom:
        none;
}

.notification-icon {
    width:
        33px;

    height:
        33px;

    min-width:
        33px;

    border-radius:
        8px;

    background:
        #edf6ff;

    color:
        #087ee8;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    font-size:
        13px;
}

.notification-content {
    flex:
        1;

    min-width:
        0;
}

.notification-content strong {
    display:
        block;

    font-size:
        8px;

    line-height:
        1.4;

    color:
        #21415d;
}

.notification-content span {
    display:
        block;

    margin-top:
        3px;

    font-size:
        7px;

    color:
        #7890a5;
}

.notification-content small {
    display:
        block;

    margin-top:
        2px;

    font-size:
        7px;

    color:
        #a2afbc;

    white-space:
        nowrap;

    overflow:
        hidden;

    text-overflow:
        ellipsis;
}

.btn-open {
    background:
        #087ee8;

    color:
        white;

    text-decoration:
        none;

    padding:
        6px 9px;

    border-radius:
        6px;

    font-size:
        7px;

    font-weight:
        700;

    transition:
        .2s;

    flex-shrink:
        0;
}

.btn-open:hover {
    background:
        #066cc4;
}


/* =========================================================
   EMPTY
========================================================= */

.empty {
    padding:
        30px 15px;

    text-align:
        center;

    color:
        #9aaaba;

    font-size:
        8px;
}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.table-wrap {

    width:
        100%;

    overflow-x:
        auto;

    scrollbar-width:
        thin;

    scrollbar-color:
        #c6d6e3
        transparent;
}

.table-wrap::-webkit-scrollbar {
    height:
        5px;
}

.table-wrap::-webkit-scrollbar-track {
    background:
        #f5f8fb;
}

.table-wrap::-webkit-scrollbar-thumb {
    background:
        #c7d6e2;

    border-radius:
        10px;
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.btn-action {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
    text-align: center;
}

.btn-surat {
    background: #f1f5f9;
    color: #334155;
}

.btn-disposisi {
    background: #e0f2fe;
    color: #0369a1;
}
/* =========================================================
   TABLE
========================================================= */

.table-wrap table {

    width:
        100%;

    border-collapse:
        collapse;

    table-layout:
        fixed;
}


/* =========================================================
   COLUMN WIDTH
========================================================= */

.table-wrap table th:nth-child(1) { width: 16%; }
.table-wrap table th:nth-child(2) { width: 11%; }
.table-wrap table th:nth-child(3) { width: 16%; }
.table-wrap table th:nth-child(4) { width: 24%; }
.table-wrap table th:nth-child(5) { width: 18%; }
.table-wrap table th:nth-child(6) { width: 15%; }


/* =========================================================
   TABLE HEADER
========================================================= */

.table-wrap th {

    padding:
        11px 9px;

    background:
        #f4f8fb;

    color:
        #637b90;

    text-align:
        left;

    font-size:
        8px;

    font-weight:
        800;

    letter-spacing:
        .25px;

    border-bottom:
        1px solid #dce6ee;

    /*
       Pembatas antar kolom
    */

    border-right:
        1px solid #e4ebf1;

    white-space:
        nowrap;
}

.table-wrap th:last-child {
    border-right:
        none;
}


/* =========================================================
   TABLE BODY
========================================================= */

.table-wrap td {

    padding:
        12px 9px;

    color:
        #60788d;

    font-size:
        10px;

    line-height:
        1.45;

    border-bottom:
        1px solid #e5edf3;

    /*
       Pembatas antar kolom
    */

    border-right:
        1px solid #edf2f6;

    vertical-align:
        middle;

    word-break:
        break-word;
}

.table-wrap td:last-child {
    border-right:
        none;
}

.table-wrap tr:last-child td {
    border-bottom:
        none;
}


/* =========================================================
   TABLE HOVER
========================================================= */

.table-wrap tbody tr {
    transition:
        background .18s ease;
}

.table-wrap tbody tr:hover {
    background:
        #f8fbfe;
}


/* =========================================================
   NOMOR SURAT
========================================================= */

.nomor {
    color:
        #1267a5 !important;

    font-weight:
        800 !important;

    font-size:
        10px !important;

    line-height:
        1.45;

    word-break:
        break-word;
}


/* =========================================================
   STATUS
========================================================= */

.status {
    display:
        inline-flex;

    align-items:
        center;

    gap:
        5px;

    padding:
        5px 8px;

    border-radius:
        15px;

    font-size:
        7px;

    font-weight:
        700;

    white-space:
        nowrap;
}

.status::before {
    content:
        "";

    width:
        5px;

    height:
        5px;

    border-radius:
        50%;

    background:
        currentColor;
}

.status-menunggu {
    color:
        #d88900;

    background:
        #fff4d9;
}

.status-diproses {
    color:
        #7354d8;

    background:
        #f0ebff;
}

.status-selesai {
    color:
        #079867;

    background:
        #e2f8ef;
}


/* =========================================================
   MOBILE / TABLET
========================================================= */

@media(max-width: 1100px) {

    .content {
        max-width:
            100%;
    }

    .dashboard-grid {
        max-width:
            100%;
    }

}


@media(max-width: 900px) {

    .main-content {
        margin-left:
            0;
    }

    .topbar {
        padding:
            0 18px;
    }

    .content {
        padding:
            22px 18px 40px;
    }

    .stats {
        grid-template-columns:
            repeat(2, 1fr);
    }

    .dashboard-grid {
        grid-template-columns:
            1fr;
    }

}


@media(max-width: 600px) {

    .topbar {
        height:
            62px;

        padding:
            0 13px;
    }

    .topbar-back {
        width:
            35px;

        height:
            35px;
    }

    .topbar-title {
        font-size:
            11px;
    }

    .topbar-subtitle {
        font-size:
            7px;
    }

    .topbar-right {
        display:
            none;
    }

    .content {
        padding:
            17px 12px 35px;
    }

    .welcome-box {
        padding:
            19px 18px;
    }

    .welcome-title {
        font-size:
            18px;
    }

    .welcome-text {
        font-size:
            8px;

        line-height:
            1.5;
    }

    .stats {
        grid-template-columns:
            1fr 1fr;

        gap:
            9px;
    }

    .stat-card {
        padding:
            13px;
    }

    .stat-number {
        font-size:
            21px;
    }

    .dashboard-grid {
        gap:
            12px;
    }

    .panel-header {
        padding:
            12px;
    }

    /*
       Supaya tabel tetap rapi
       di layar kecil.
    */

    .table-wrap table {
        min-width:
            700px;
    }

    .table-wrap th {
        padding:
            10px 8px;

        font-size:
            8px;
    }

    .table-wrap td {
        padding:
            10px 8px;

        font-size:
            10px;
    }

}


@media(max-width: 420px) {

    .stats {
        grid-template-columns:
            1fr;
    }

    .welcome-badge {
        font-size:
            7px;
    }

}

</style>


{{-- =========================================================
     MAIN CONTENT
========================================================= --}}

<div class="main-content">


    {{-- =====================================================
         TOPBAR
    ====================================================== --}}

    <div class="topbar">

        <div class="topbar-left">

            {{-- ARROW BACK --}}
            <a
                href="javascript:void(0)"
                class="topbar-back"
                onclick="window.history.back()"
                title="Kembali"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <path
                        d="M19 12H5"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    />

                    <path
                        d="M11 18L5 12L11 6"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />

                </svg>

            </a>


            {{-- TITLE --}}
            <div class="topbar-title-wrap">

                <div class="topbar-title">
                    Dashboard {{ auth()->user()->jabatan ?? 'Bidang' }}
                </div>

                <div class="topbar-subtitle">
                    Sistem Informasi Manajemen Arsip
                </div>

            </div>

        </div>


        {{-- RIGHT --}}
        <div class="topbar-right">

            <span class="topbar-right-dot"></span>

            <span>
                {{ auth()->user()->nama ?? 'Pengguna' }}
            </span>

        </div>

    </div>



    {{-- =====================================================
         CONTENT
    ====================================================== --}}

    <div class="content">


        {{-- =================================================
             WELCOME
        ================================================== --}}

        <div class="welcome-box">

            <div class="welcome-content">

                <div class="welcome-label">
                    SIMARSIP • Sistem Manajemen Arsip
                </div>

                <h1 class="welcome-title">

                    Selamat Datang,
                    {{ auth()->user()->nama ?? 'Pengguna' }}

                </h1>

                <p class="welcome-text">

                    Pantau surat masuk dan tindak lanjut disposisi
                    pada {{ auth()->user()->jabatan ?? 'bidang Anda' }}.

                </p>

                <div class="welcome-badge">

                    <span></span>

                    Sistem aktif ·
                    {{ auth()->user()->jabatan ?? 'Bidang' }}

                </div>

            </div>

        </div>



        {{-- =================================================
             STATISTIK
        ================================================== --}}

        <div class="stats">


            {{-- TOTAL --}}

            <div class="stat-card">

                <div class="stat-head">

                    <div class="stat-icon">
                        ▤
                    </div>

                    <span class="stat-small">
                        Total
                    </span>

                </div>

                <div class="stat-number">
                    {{ $suratBidang->count() }}
                </div>

                <div class="stat-label">
                    Surat Masuk
                </div>

            </div>


            {{-- MENUNGGU --}}

            <div class="stat-card orange">

                <div class="stat-head">

                    <div class="stat-icon">
                        ◷
                    </div>

                    <span class="stat-small">
                        Pending
                    </span>

                </div>

                <div class="stat-number">
                    {{ $disposisiMenunggu }}
                </div>

                <div class="stat-label">
                    Menunggu Diproses
                </div>

            </div>


            {{-- DIPROSES --}}

            <div class="stat-card purple">

                <div class="stat-head">

                    <div class="stat-icon">
                        ↗
                    </div>

                    <span class="stat-small">
                        Aktif
                    </span>

                </div>

                <div class="stat-number">
                    {{ $disposisiDiproses }}
                </div>

                <div class="stat-label">
                    Sedang Diproses
                </div>

            </div>


            {{-- SELESAI --}}

            <div class="stat-card green">

                <div class="stat-head">

                    <div class="stat-icon">
                        ✓
                    </div>

                    <span class="stat-small">
                        Final
                    </span>

                </div>

                <div class="stat-number">
                    {{ $disposisiSelesai }}
                </div>

                <div class="stat-label">
                    Surat Selesai
                </div>

            </div>

        </div>



        {{-- =================================================
             LOWER CONTENT
        ================================================== --}}

        <div class="dashboard-grid">


            {{-- =================================================
                 NOTIFIKASI
            ================================================== --}}

            <div class="panel">

                <div class="panel-header">

                    <div class="panel-title">

                        <div class="panel-icon">
                            🔔
                        </div>

                        <div>

                            <h3>
                                Notifikasi
                            </h3>

                            <p>
                                Informasi terbaru untuk Anda
                            </p>

                        </div>

                    </div>

                </div>


                @forelse($notifikasi as $notif)

                    <div class="notification-item">


                        <div class="notification-icon">
                            📄
                        </div>


                        <div class="notification-content">

                            <strong>

                                {{ $notif->data['pesan']
                                    ?? 'Ada disposisi baru' }}

                            </strong>

                            <span>

                                {{ $notif->data['nomor_surat']
                                    ?? '-' }}

                            </span>

                            <small>

                                {{ $notif->data['perihal']
                                    ?? '-' }}

                            </small>

                        </div>


                        @if(isset($notif->data['disposisi_id']))

                            <a
                                href="{{ route(
                                    'disposisi.show',
                                    $notif->data['disposisi_id']
                                ) }}"
                                class="btn-open"
                            >
                                Buka
                            </a>

                        @endif

                    </div>

                @empty

                    <div class="empty">
                        Tidak ada notifikasi baru.
                    </div>

                @endforelse

            </div>



            {{-- =================================================
                 SURAT MASUK
            ================================================== --}}

            <div class="panel">

                <div class="panel-header">

                    <div class="panel-title">

                        <div class="panel-icon">
                            ▣
                        </div>

                        <div>

                            <h3>

                                Surat Masuk
                                {{ auth()->user()->jabatan ?? 'Bidang' }}

                            </h3>

                            <p>
                                Surat yang diarahkan kepada bidang Anda
                            </p>

                        </div>

                    </div>

                </div>


                {{-- TABLE --}}

                <div class="table-wrap">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    No. Surat
                                </th>

                                <th>
                                    Tanggal
                                </th>

                                <th>
                                    Pengirim
                                </th>

                                <th>
                                    Perihal
                                </th>

                                <th>
                                    Status
                                </th>
                                <th>
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            @forelse(
                                $suratBidang ?? []
                                as $surat
                            )

                                <tr>


                                    {{-- NOMOR SURAT --}}

                                    <td class="nomor">

                                        {{ $surat->nomor_surat }}

                                    </td>


                                    {{-- TANGGAL --}}

                                    <td>

                                        {{
                                            $surat->tanggal_surat

                                            ? \Carbon\Carbon::parse(
                                                $surat->tanggal_surat
                                            )->format('d/m/Y')

                                            : '-'
                                        }}

                                    </td>


                                    {{-- PENGIRIM --}}

                                    <td>

                                        {{ $surat->pengirim ?? '-' }}

                                    </td>


                                    {{-- PERIHAL --}}

                                    <td>

                                        {{ $surat->perihal ?? '-' }}

                                    </td>


                                    {{-- STATUS --}}

                                    <td>

                                        @php

                                            $disposisi =
                                                \App\Models\Disposisi::where(
                                                    'surat_masuk_id',
                                                    $surat->id
                                                )
                                                ->latest()
                                                ->first();

                                        @endphp


                                        @if(
                                            $disposisi &&
                                            $disposisi->status === 'menunggu'
                                        )

                                            <span
                                                class="status status-menunggu"
                                            >
                                                Menunggu
                                            </span>


                                        @elseif(
                                            $disposisi &&
                                            $disposisi->status === 'diproses'
                                        )

                                            <span
                                                class="status status-diproses"
                                            >
                                                Diproses
                                            </span>


                                        @elseif(
                                            $disposisi &&
                                            $disposisi->status === 'selesai'
                                        )

                                            <span
                                                class="status status-selesai"
                                            >
                                                Selesai
                                            </span>


                                        @else

                                            <span
                                                class="status status-menunggu"
                                            >
                                                Menunggu
                                            </span>

                                        @endif

                                    </td>
                                    <td>
    <div class="action-buttons">
        @if($surat->file_surat)
            <a href="{{ asset('storage/'.$surat->file_surat) }}"
               target="_blank"
               class="btn-action btn-surat">
                📄 Surat Asli
            </a>
        @endif

        @if($disposisi)
            <a href="{{ route('disposisi.show', $disposisi->id) }}"
        class="btn-action btn-disposisi">
                📝 Disposisi
            </a>
        @endif
    </div>
</td>

                                </tr>


                            @empty


                                <tr>

                                    <td
                                        colspan=""
                                        style="
                                            text-align:center;
                                            padding:35px 15px;
                                            color:#9aaaba;
                                        "
                                    >

                                        Belum ada surat yang diarahkan.

                                    </td>

                                </tr>


                            @endforelse


                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection