@extends('layouts.app')

@section('content')

<style>

/* =========================================================
   ROOT
========================================================= */

:root {
    --navy-950: #06152f;
    --navy-900: #081d3d;
    --navy-800: #0b2d5c;
    --navy-700: #103f7a;

    --blue: #1264d8;
    --blue-dark: #0b4d91;
    --cyan: #14b8d4;

    --white: #ffffff;

    --bg: #f4f8fc;
    --surface: #ffffff;
    --surface-soft: #f3f7fb;

    --text: #183653;
    --text-soft: #607a91;
    --muted: #8ba0b2;

    --border: #d9e5ef;
    --border-soft: #e5edf4;

    --success: #159b65;
    --success-bg: #e8f8f1;

    --danger: #e44752;
    --danger-dark: #c92835;
}


/* =========================================================
   GLOBAL
========================================================= */

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--text);

    font-family:
        'Inter',
        'Segoe UI',
        Arial,
        sans-serif;
}

a {
    font-family: inherit;
}

button {
    font-family: inherit;
}


/* =========================================================
   NAVBAR
========================================================= */

.simarsip-navbar {
    position: sticky;
    top: 0;
    z-index: 1000;

    width: 100%;

    background:
        linear-gradient(
            110deg,
            #06152f 0%,
            #082957 40%,
            #0a4b91 72%,
            #086ca9 100%
        );

    border-bottom:
        1px solid rgba(255,255,255,.12);

    box-shadow:
        0 8px 28px rgba(4,28,60,.20);
}

.simarsip-navbar::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 150px;
    height: 3px;

    background:
        linear-gradient(
            90deg,
            #13bfd8,
            #51dbea
        );
}

.simarsip-navbar-inner {
    width: 100%;
    max-width: 1280px;

    min-height: 70px;

    margin: 0 auto;

    padding:
        10px 24px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 18px;
}


/* =========================================================
   BRAND
========================================================= */

.simarsip-brand {
    display: flex;
    align-items: center;

    gap: 11px;

    flex-shrink: 0;

    text-decoration: none;
}

.simarsip-brand-icon {
    width: 44px;
    height: 44px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    background:
        linear-gradient(
            145deg,
            #1ccde5 0%,
            #1475d3 55%,
            #092b60 100%
        );

    color: white;

    border:
        1px solid rgba(255,255,255,.20);

    box-shadow:
        0 8px 20px rgba(0,0,0,.20);
}

.simarsip-brand-icon svg {
    width: 22px;
    height: 22px;
}

.simarsip-brand-text strong {
    display: block;

    color: white;

    font-size: 15px;
    font-weight: 850;

    letter-spacing: .8px;
}

.simarsip-brand-text span {
    display: block;

    margin-top: 2px;

    color:
        rgba(255,255,255,.60);

    font-size: 7px;
    font-weight: 600;
}


/* =========================================================
   MENU
========================================================= */

.simarsip-menu {
    flex: 1;

    display: flex;
    align-items: center;
    justify-content: center;
}

.simarsip-menu a {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    padding:
        10px 20px;

    border-radius: 10px;

    color:
        rgba(255,255,255,.72);

    border:
        1px solid rgba(255,255,255,.10);

    background:
        rgba(255,255,255,.04);

    text-decoration: none;

    font-size: 10px;
    font-weight: 800;

    transition: .2s ease;
}

.simarsip-menu a:hover {
    color: white;

    background:
        rgba(255,255,255,.09);

    border-color:
        rgba(255,255,255,.18);
}

.simarsip-menu a.active {
    color:
        var(--navy-900);

    background:
        #ffffff;

    border-color:
        rgba(255,255,255,.70);

    box-shadow:
        0 6px 18px rgba(0,0,0,.12);
}

.simarsip-menu-icon {
    width: 15px;
    height: 15px;
}


/* =========================================================
   USER
========================================================= */

.simarsip-user {
    display: flex;
    align-items: center;

    gap: 9px;

    flex-shrink: 0;
}

.simarsip-user-profile {
    display: flex;
    align-items: center;

    gap: 8px;

    padding:
        4px 10px 4px 4px;

    border:
        1px solid rgba(255,255,255,.12);

    border-radius: 12px;

    background:
        rgba(255,255,255,.05);
}

.simarsip-avatar {
    width: 36px;
    height: 36px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background:
        linear-gradient(
            145deg,
            #35d4ea,
            #1174d2 55%,
            #082e63
        );

    color: white;

    font-size: 8px;
    font-weight: 850;

    border:
        2px solid rgba(255,255,255,.25);
}

.simarsip-user-info strong {
    display: block;

    max-width: 120px;

    overflow: hidden;

    color: white;

    white-space: nowrap;
    text-overflow: ellipsis;

    font-size: 8px;
    font-weight: 800;
}

.simarsip-user-info span {
    display: block;

    margin-top: 2px;

    color:
        rgba(255,255,255,.55);

    font-size: 7px;
}


/* =========================================================
   LOGOUT
========================================================= */

.simarsip-logout {
    height: 38px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 6px;

    padding:
        0 12px;

    border:
        1px solid rgba(255,255,255,.15);

    border-radius: 9px;

    background:
        rgba(255,255,255,.05);

    color: white;

    cursor: pointer;

    font-size: 8px;
    font-weight: 800;

    transition: .2s ease;
}

.simarsip-logout:hover {
    background:
        linear-gradient(
            135deg,
            #f05a63,
            #d93240
        );

    border-color:
        rgba(255,255,255,.25);
}

.simarsip-logout svg {
    width: 15px;
    height: 15px;
}


/* =========================================================
   MAIN PAGE
========================================================= */

.pimpinan-page {
    min-height:
        calc(100vh - 70px);

    padding:
        32px 24px 55px;

    background:
        radial-gradient(
            circle at 0% 0%,
            rgba(18,100,216,.10),
            transparent 25%
        ),

        radial-gradient(
            circle at 100% 5%,
            rgba(20,184,212,.08),
            transparent 22%
        ),

        linear-gradient(
            135deg,
            #f8fbfe 0%,
            #f0f6fb 55%,
            #eaf2f9 100%
        );
}


/* =========================================================
   CONTAINER
========================================================= */

.pimpinan-container {

    /*
       INI YANG MEMBUAT CARD TIDAK TERLALU LEBAR
    */

    width: 100%;

    max-width: 1180px;

    margin:
        0 auto;
}


/* =========================================================
   HEADER
========================================================= */

.pimpinan-header {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;
}

.pimpinan-heading {
    display: flex;
    align-items: center;

    gap: 13px;
}

.pimpinan-heading-icon {
    width: 52px;
    height: 52px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 14px;

    background:
        linear-gradient(
            145deg,
            #18c6df,
            #1474d4 55%,
            #092d64
        );

    color: white;

    box-shadow:
        0 10px 25px rgba(10,83,158,.20);
}

.pimpinan-heading-icon svg {
    width: 23px;
    height: 23px;
}

.pimpinan-heading-text h1 {
    margin: 0;

    color:
        var(--navy-900);

    font-size: 23px;
    font-weight: 850;

    line-height: 1.25;
}

.pimpinan-heading-text p {
    margin:
        4px 0 0;

    color:
        var(--text-soft);

    font-size: 10px;
}


/* =========================================================
   INFO
========================================================= */

.pimpinan-info {
    display: flex;
    align-items: center;

    gap: 8px;

    padding:
        10px 14px;

    border:
        1px solid #d5e3ed;

    border-radius: 10px;

    background:
        rgba(255,255,255,.80);

    color:
        #657d92;

    font-size: 8px;
    font-weight: 700;

    box-shadow:
        0 5px 15px rgba(9,42,78,.05);
}

.pimpinan-info-dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    background:
        #13b8d1;

    box-shadow:
        0 0 0 4px rgba(19,184,209,.10);
}


/* =========================================================
   STATISTICS
========================================================= */

.pimpinan-stats {
    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 14px;

    margin-bottom: 20px;
}

.pimpinan-stat {
    position: relative;

    min-height: 108px;

    padding:
        19px;

    overflow: hidden;

    border:
        1px solid var(--border);

    border-radius: 15px;

    background:
        rgba(255,255,255,.95);

    box-shadow:
        0 8px 25px rgba(9,42,78,.07);

    transition: .25s ease;
}

.pimpinan-stat:hover {
    transform:
        translateY(-3px);

    box-shadow:
        0 14px 30px rgba(9,42,78,.10);
}

.pimpinan-stat::before {
    content: "";

    position: absolute;

    left: 0;
    top: 0;

    width: 100%;
    height: 3px;

    background:
        linear-gradient(
            90deg,
            var(--blue),
            var(--cyan)
        );
}

.pimpinan-stat-label {
    color:
        #70879d;

    font-size: 8px;
    font-weight: 800;

    letter-spacing: .5px;
}

.pimpinan-stat-number {
    margin-top: 7px;

    color:
        var(--navy-900);

    font-size: 28px;
    font-weight: 850;
}

.pimpinan-stat-icon {
    position: absolute;

    top: 19px;
    right: 19px;

    width: 39px;
    height: 39px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 11px;

    background:
        #e7f4ff;

    color:
        var(--blue);
}

.pimpinan-stat-icon svg {
    width: 17px;
    height: 17px;
}


/* =========================================================
   CARD TABEL
========================================================= */

.pimpinan-card {

    /*
       CARD DIBUAT LEBIH KECIL
    */

    width: 100%;

    max-width: 1180px;

    margin:
        0 auto;

    overflow: hidden;

    border:
        1px solid #d5e1eb;

    border-radius: 15px;

    background:
        #ffffff;

    box-shadow:
        0 12px 35px rgba(9,42,78,.08);
}


/* =========================================================
   CARD HEADER
========================================================= */

.pimpinan-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;

    min-height: 68px;

    padding:
        14px 18px;

    border-bottom:
        1px solid #dce7ef;

    background:
        linear-gradient(
            110deg,
            #f8fbfe,
            #eef6fc
        );
}

.pimpinan-card-title {
    display: flex;
    align-items: center;

    gap: 10px;
}

.pimpinan-card-title-icon {
    width: 35px;
    height: 35px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    background:
        linear-gradient(
            145deg,
            #157ee0,
            #0a4fa8
        );

    color: white;
}

.pimpinan-card-title-icon svg {
    width: 16px;
    height: 16px;
}

.pimpinan-card-title strong {
    display: block;

    color:
        var(--navy-900);

    font-size: 12px;
    font-weight: 850;
}

.pimpinan-card-title span {
    display: block;

    margin-top: 2px;

    color:
        #8498aa;

    font-size: 8px;
}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.pimpinan-table-wrapper {

    /*
       Tidak memenuhi layar.
    */

    width: 100%;

    overflow-x: auto;

    background:
        #ffffff;

    scrollbar-width: thin;

    scrollbar-color:
        #c6d6e3
        transparent;
}

.pimpinan-table-wrapper::-webkit-scrollbar {
    height: 6px;
}

.pimpinan-table-wrapper::-webkit-scrollbar-track {
    background:
        #f4f8fb;
}

.pimpinan-table-wrapper::-webkit-scrollbar-thumb {
    background:
        #c5d5e2;

    border-radius:
        10px;
}


/* =========================================================
   TABLE
========================================================= */

.pimpinan-table {

    /*
       Tidak lagi menggunakan min-width 980px
       yang membuat tabel terlalu lebar.
    */

    width: 100%;

    border-collapse:
        collapse;

    table-layout:
        fixed;
}


/* =========================================================
   LEBAR KOLOM
========================================================= */

/*
    Total = 100%

    No           = 6%
    Nomor Surat  = 18%
    Pengirim     = 19%
    Perihal      = 29%
    Tanggal      = 13%
    Aksi         = 15%
*/

.pimpinan-table th:nth-child(1),
.pimpinan-table td:nth-child(1) {
    width: 6%;
}

.pimpinan-table th:nth-child(2),
.pimpinan-table td:nth-child(2) {
    width: 18%;
}

.pimpinan-table th:nth-child(3),
.pimpinan-table td:nth-child(3) {
    width: 19%;
}

.pimpinan-table th:nth-child(4),
.pimpinan-table td:nth-child(4) {
    width: 29%;
}

.pimpinan-table th:nth-child(5),
.pimpinan-table td:nth-child(5) {
    width: 13%;
}

.pimpinan-table th:nth-child(6),
.pimpinan-table td:nth-child(6) {
    width: 15%;
}


/* =========================================================
   TABLE HEADER
========================================================= */

.pimpinan-table th {

    /*
       Jarak horizontal diperkecil
    */

    padding:
        13px 9px;

    background:
        #f1f6fb;

    color:
        #526d84;

    border-bottom:
        1px solid #d7e3ed;

    text-align:
        left;

    font-size:
        10px;

    font-weight:
        850;

    letter-spacing:
        .35px;

    white-space:
        nowrap;
}


/* Header alignment */

.pimpinan-table th:first-child {
    text-align: center;
}

.pimpinan-table th:nth-child(5) {
    text-align: center;
}

.pimpinan-table th:nth-child(6) {
    text-align: center;
}


/* =========================================================
   TABLE BODY
========================================================= */

.pimpinan-table td {

    /*
       DIBUAT RAPAT
    */

    padding:
        12px 9px;

    color:
        #526b82;

    border-bottom:
        1px solid #e0e8ef;

    font-size:
        12px;

    line-height:
        1.45;

    vertical-align:
        middle;
}


/* =========================================================
   HOVER ROW
========================================================= */

.pimpinan-table tbody tr {
    transition:
        background .18s ease;
}

.pimpinan-table tbody tr:hover {
    background:
        #f7fbff;
}

.pimpinan-table tbody tr:last-child td {
    border-bottom:
        none;
}


/* =========================================================
   NO URUT
========================================================= */

.pimpinan-table td:first-child {
    text-align:
        center;
}

.nomor-urut {

    width:
        32px;

    height:
        32px;

    display:
        inline-flex;

    align-items:
        center;

    justify-content:
        center;

    border-radius:
        9px;

    background:
        linear-gradient(
            135deg,
            #edf5fc,
            #e0edf8
        );

    color:
        #416783;

    border:
        1px solid #d0e0ec;

    font-size:
        11px;

    font-weight:
        800;
}


/* =========================================================
   NOMOR SURAT
========================================================= */

.nomor-surat {

    display:
        block;

    color:
        #0b4d91;

    font-size:
        12px;

    font-weight:
        850;

    line-height:
        1.45;

    word-break:
        break-word;
}


/* =========================================================
   PENGIRIM
========================================================= */

.pimpinan-table td:nth-child(3) {

    color:
        #506b83;

    font-size:
        12px;

    font-weight:
        600;

    line-height:
        1.45;

    overflow-wrap:
        break-word;
}


/* =========================================================
   PERIHAL
========================================================= */

.perihal {

    width:
        100%;

    max-width:
        100%;

    color:
        #50677d;

    font-size:
        12px;

    font-weight:
        500;

    line-height:
        1.5;

    white-space:
        normal;

    word-break:
        break-word;

    overflow-wrap:
        anywhere;
}


/* =========================================================
   TANGGAL
========================================================= */

.pimpinan-table td:nth-child(5) {
    text-align:
        center;
}

.tanggal-surat {

    display:
        inline-block;

    color:
        #607a91;

    font-size:
        11px;

    font-weight:
        600;

    white-space:
        nowrap;
}


/* =========================================================
   AKSI
========================================================= */

.pimpinan-table td:nth-child(6) {
    text-align:
        center;
}


/* =========================================================
   BUTTON ARAHAN
========================================================= */

.btn-arahan {

    display:
        inline-flex;

    align-items:
        center;

    justify-content:
        center;

    gap:
        6px;

    padding:
        8px 10px;

    border-radius:
        8px;

    background:
        linear-gradient(
            135deg,
            #f45d65,
            #df3945 55%,
            #c92835
        );

    color:
        #ffffff;

    text-decoration:
        none;

    font-size:
        10px;

    font-weight:
        800;

    white-space:
        nowrap;

    box-shadow:
        0 6px 16px rgba(218,49,62,.18);

    transition:
        .2s ease;
}

.btn-arahan:hover {

    color:
        white;

    transform:
        translateY(-1px);

    box-shadow:
        0 9px 20px rgba(218,49,62,.25);
}

.btn-arahan svg {

    width:
        14px;

    height:
        14px;

    flex-shrink:
        0;
}


/* =========================================================
   STATUS SELESAI
========================================================= */

.status-selesai {

    display:
        inline-flex;

    align-items:
        center;

    justify-content:
        center;

    gap:
        5px;

    padding:
        8px 9px;

    border:
        1px solid #bfe6d5;

    border-radius:
        8px;

    background:
        linear-gradient(
            135deg,
            #effcf6,
            #e1f7ec
        );

    color:
        var(--success);

    font-size:
        10px;

    font-weight:
        800;

    white-space:
        nowrap;
}

.status-selesai svg {

    width:
        14px;

    height:
        14px;

    flex-shrink:
        0;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.pimpinan-empty {

    padding:
        65px 20px;

    text-align:
        center;

    background:
        linear-gradient(
            135deg,
            #f8fbfe,
            #eef7fd
        );
}

.pimpinan-empty-icon {

    width:
        58px;

    height:
        58px;

    margin:
        0 auto 14px;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    border-radius:
        16px;

    background:
        #e6f5fc;

    color:
        var(--blue);
}

.pimpinan-empty-icon svg {

    width:
        24px;

    height:
        24px;
}

.pimpinan-empty strong {

    display:
        block;

    color:
        var(--navy-800);

    font-size:
        11px;

    font-weight:
        800;
}

.pimpinan-empty p {

    margin:
        5px 0 0;

    color:
        #8ba0b2;

    font-size:
        9px;
}


/* =========================================================
   LOGOUT MODAL
========================================================= */

.simarsip-modal {

    position:
        fixed;

    inset:
        0;

    z-index:
        9999;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    padding:
        20px;

    background:
        rgba(3,20,43,.72);

    backdrop-filter:
        blur(8px);

    opacity:
        0;

    visibility:
        hidden;

    transition:
        opacity .2s ease,
        visibility .2s ease;
}

.simarsip-modal.show {

    opacity:
        1;

    visibility:
        visible;
}

.simarsip-modal-box {

    width:
        390px;

    max-width:
        100%;

    padding:
        28px;

    text-align:
        center;

    border:
        1px solid rgba(255,255,255,.85);

    border-radius:
        18px;

    background:
        linear-gradient(
            145deg,
            #ffffff,
            #eef7ff
        );

    box-shadow:
        0 25px 70px rgba(0,0,0,.28);

    transform:
        scale(.94);

    transition:
        transform .2s ease;
}

.simarsip-modal.show .simarsip-modal-box {

    transform:
        scale(1);
}

.simarsip-modal-icon {

    width:
        56px;

    height:
        56px;

    margin:
        0 auto 14px;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    border-radius:
        50%;

    background:
        #e7f4ff;

    color:
        var(--blue);
}

.simarsip-modal-icon svg {

    width:
        23px;

    height:
        23px;
}

.simarsip-modal-box h3 {

    margin:
        0 0 6px;

    color:
        var(--navy-900);

    font-size:
        16px;

    font-weight:
        850;
}

.simarsip-modal-box p {

    margin:
        0 0 21px;

    color:
        #71869a;

    font-size:
        10px;

    line-height:
        1.5;
}

.simarsip-modal-actions {

    display:
        flex;

    gap:
        9px;
}

.simarsip-modal-actions button {

    flex:
        1;

    padding:
        10px;

    border:
        none;

    border-radius:
        8px;

    cursor:
        pointer;

    font-size:
        10px;

    font-weight:
        800;
}

.simarsip-btn-cancel {

    background:
        #e9f0f6;

    color:
        #536a7f;
}

.simarsip-btn-logout {

    background:
        linear-gradient(
            135deg,
            #1264d8,
            #084da5
        );

    color:
        white;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 900px) {

    .pimpinan-container {
        max-width:
            100%;
    }

    .pimpinan-stats {
        grid-template-columns:
            repeat(2, 1fr);
    }

    .pimpinan-info {
        display:
            none;
    }

    .simarsip-user-info {
        display:
            none;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 650px) {

    .simarsip-navbar-inner {
        padding:
            9px 15px;
    }

    .simarsip-brand-text span {
        display:
            none;
    }

    .simarsip-brand-text strong {
        font-size:
            13px;
    }

    .simarsip-menu a {
        padding:
            9px 12px;

        font-size:
            9px;
    }

    .simarsip-user-profile {
        display:
            none;
    }

    .simarsip-logout {
        width:
            38px;

        padding:
            0;
    }

    .simarsip-logout span {
        display:
            none;
    }

    .pimpinan-page {

        padding:
            24px 14px 45px;
    }

    .pimpinan-header {
        margin-bottom:
            18px;
    }

    .pimpinan-heading-icon {
        width:
            45px;

        height:
            45px;
    }

    .pimpinan-heading-text h1 {
        font-size:
            19px;
    }

    .pimpinan-heading-text p {
        font-size:
            9px;
    }

    .pimpinan-stats {
        grid-template-columns:
            1fr;

        gap:
            10px;
    }

    .pimpinan-stat {
        min-height:
            100px;
    }

    .pimpinan-card-header {
        padding:
            13px 14px;
    }

    /*
       Di HP tabel tetap memiliki ukuran
       minimum yang wajar agar teks tidak hancur.
    */

    .pimpinan-table {
        min-width:
            880px;
    }

    .pimpinan-table th {
        padding:
            12px 8px;

        font-size:
            9px;
    }

    .pimpinan-table td {
        padding:
            11px 8px;

        font-size:
            12px;
    }

    .nomor-surat,
    .pimpinan-table td:nth-child(3),
    .perihal {
        font-size:
            12px;
    }

    .tanggal-surat {
        font-size:
            10px;
    }

}


/* =========================================================
   EXTRA SMALL
========================================================= */

@media (max-width: 420px) {

    .simarsip-navbar-inner {
        padding:
            8px 11px;
    }

    .simarsip-brand-icon {
        width:
            38px;

        height:
            38px;
    }

    .simarsip-brand-text strong {
        font-size:
            12px;
    }

    .simarsip-menu a {
        padding:
            8px 10px;
    }

    .pimpinan-page {
        padding-left:
            10px;

        padding-right:
            10px;
    }

}

</style>


{{-- =========================================================
     NAVBAR
========================================================= --}}

<header class="simarsip-navbar">

    <div class="simarsip-navbar-inner">


        {{-- BRAND --}}

        <a
            href="{{ route('dashboard') }}"
            class="simarsip-brand"
        >

            <div class="simarsip-brand-icon">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <path
                        d="M4 5.5C4 4.67 4.67 4 5.5 4H18.5C19.33 4 20 4.67 20 5.5V18.5C20 19.33 19.33 20 18.5 20H5.5C4.67 20 4 19.33 4 18.5V5.5Z"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />

                    <path
                        d="M8 8H16M8 12H16M8 16H13"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />

                </svg>

            </div>


            <div class="simarsip-brand-text">

                <strong>
                    SIMARSIP
                </strong>

                <span>
                    Sistem Informasi Manajemen Arsip
                </span>

            </div>

        </a>


        {{-- MENU --}}

        <nav class="simarsip-menu">

            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >

                <svg
                    class="simarsip-menu-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                >

                    <path
                        d="M3 10.5L12 3L21 10.5V20C21 20.55 20.55 21 20 21H4C3.45 21 3 20.55 3 20V10.5Z"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linejoin="round"
                    />

                    <path
                        d="M9 21V14H15V21"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />

                </svg>

                <span>
                    Beranda
                </span>

            </a>

        </nav>


        {{-- USER --}}

        <div class="simarsip-user">

            <div class="simarsip-user-profile">

                <div class="simarsip-avatar">

                    {{ strtoupper(
                        substr(
                            auth()->user()->nama ?? 'US',
                            0,
                            2
                        )
                    ) }}

                </div>

                <div class="simarsip-user-info">

                    <strong>
                        {{ auth()->user()->nama ?? 'User SIMARSIP' }}
                    </strong>

                    <span>
                        {{ auth()->user()->role->nama ?? 'Pimpinan' }}
                    </span>

                </div>

            </div>


            <button
                type="button"
                class="simarsip-logout"
                onclick="openSimarsipLogout()"
                title="Keluar"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                >

                    <path
                        d="M10 4H5C4.45 4 4 4.45 4 5V19C4 19.55 4.45 20 5 20H10"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />

                    <path
                        d="M14 8L18 12L14 16"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />

                    <path
                        d="M18 12H9"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />

                </svg>

                <span>
                    Keluar
                </span>

            </button>

        </div>

    </div>

</header>



{{-- =========================================================
     MAIN
========================================================= --}}

<div class="pimpinan-page">

    <div class="pimpinan-container">


        {{-- =================================================
             HEADER
        ================================================== --}}

        <div class="pimpinan-header">

            <div class="pimpinan-heading">

                <div class="pimpinan-heading-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                    >

                        <path
                            d="M4 5.5C4 4.67 4.67 4 5.5 4H18.5C19.33 4 20 4.67 20 5.5V18.5C20 19.33 19.33 20 18.5 20H5.5C4.67 20 4 19.33 4 18.5V5.5Z"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M8 8H16M8 12H16M8 16H13"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                    </svg>

                </div>


                <div class="pimpinan-heading-text">

                    <h1>
                        Disposisi Pimpinan
                    </h1>

                    <p>
                        Surat masuk yang perlu ditindaklanjuti oleh pimpinan.
                    </p>

                </div>

            </div>


            <div class="pimpinan-info">

                <span class="pimpinan-info-dot"></span>

                Surat diteruskan oleh bagian umum

            </div>

        </div>



        {{-- =================================================
             STATISTIK
        ================================================== --}}

        @php

            $totalSurat =
                $suratMasukPimpinan->count();

            $suratMenunggu =
                $suratMasukPimpinan
                    ->where(
                        'status_pimpinan',
                        'menunggu'
                    )
                    ->count();

            $suratSelesai =
                $suratMasukPimpinan
                    ->where(
                        'status_pimpinan',
                        'selesai'
                    )
                    ->count();

        @endphp


        <div class="pimpinan-stats">


            {{-- TOTAL --}}

            <div class="pimpinan-stat">

                <div class="pimpinan-stat-label">
                    TOTAL SURAT MASUK
                </div>

                <div class="pimpinan-stat-number">
                    {{ $totalSurat }}
                </div>

                <div class="pimpinan-stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                    >

                        <path
                            d="M4 5H20V19H4V5Z"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M4 6L12 12L20 6"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                    </svg>

                </div>

            </div>


            {{-- MENUNGGU --}}

            <div class="pimpinan-stat">

                <div class="pimpinan-stat-label">
                    MENUNGGU ARAHAN
                </div>

                <div class="pimpinan-stat-number">
                    {{ $suratMenunggu }}
                </div>

                <div class="pimpinan-stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                    >

                        <circle
                            cx="12"
                            cy="12"
                            r="8"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M12 7V12L15 14"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                    </svg>

                </div>

            </div>


            {{-- SELESAI --}}

            <div class="pimpinan-stat">

                <div class="pimpinan-stat-label">
                    SUDAH DIARAHKAN
                </div>

                <div class="pimpinan-stat-number">
                    {{ $suratSelesai }}
                </div>

                <div class="pimpinan-stat-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                    >

                        <circle
                            cx="12"
                            cy="12"
                            r="8"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M8.5 12L11 14.5L15.5 9.5"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                    </svg>

                </div>

            </div>

        </div>



        {{-- =================================================
             CARD TABEL
        ================================================== --}}

        <div class="pimpinan-card">


            {{-- CARD HEADER --}}

            <div class="pimpinan-card-header">

                <div class="pimpinan-card-title">

                    <div class="pimpinan-card-title-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                        >

                            <path
                                d="M6 3H15L19 7V21H6V3Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M14 3V8H19"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <path
                                d="M9 12H16M9 16H16"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                            />

                        </svg>

                    </div>


                    <div>

                        <strong>
                            Daftar Surat Masuk Pimpinan
                        </strong>

                        <span>
                            Surat yang membutuhkan arahan pimpinan
                        </span>

                    </div>

                </div>

            </div>



            {{-- =================================================
                 DATA TABEL
            ================================================== --}}

            @if($suratMasukPimpinan->count())


                <div class="pimpinan-table-wrapper">

                    <table class="pimpinan-table">

                        <thead>

                            <tr>

                                <th>
                                    No
                                </th>

                                <th>
                                    Nomor Surat
                                </th>

                                <th>
                                    Pengirim
                                </th>

                                <th>
                                    Perihal
                                </th>

                                <th>
                                    Tanggal
                                </th>

                                <th>
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach(
                                $suratMasukPimpinan
                                as $key => $surat
                            )

                                <tr>


                                    {{-- NO --}}

                                    <td>

                                        <span class="nomor-urut">

                                            {{ $key + 1 }}

                                        </span>

                                    </td>


                                    {{-- NOMOR SURAT --}}

                                    <td>

                                        <strong class="nomor-surat">

                                            {{ $surat->nomor_surat }}

                                        </strong>

                                    </td>


                                    {{-- PENGIRIM --}}

                                    <td>

                                        {{ $surat->pengirim }}

                                    </td>


                                    {{-- PERIHAL --}}

                                    <td>

                                        <div class="perihal">

                                            {{ $surat->perihal }}

                                        </div>

                                    </td>


                                    {{-- TANGGAL --}}

                                    <td>

                                        <span class="tanggal-surat">
    {{ $surat->tanggal_surat
        ? \Carbon\Carbon::parse($surat->tanggal_surat)->format('d/m/Y')
        : '-' }}
</span>

                                    </td>


                                    {{-- AKSI --}}

                                    <td>

                                        @if(
                                            $surat->status_pimpinan
                                            === 'menunggu'
                                        )

                                            <a
                                                href="{{ route(
                                                    'surat-masuk.arahan',
                                                    $surat->id
                                                ) }}"
                                                class="btn-arahan"
                                            >

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                >

                                                    <path
                                                        d="M12 20H21"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                        stroke-linecap="round"
                                                    />

                                                    <path
                                                        d="M16.5 3.5C17.33 2.67 18.67 2.67 19.5 3.5C20.33 4.33 20.33 5.67 19.5 6.5L8 18L4 19L5 15L16.5 3.5Z"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                        stroke-linejoin="round"
                                                    />

                                                </svg>

                                                Beri Arahan

                                            </a>


                                        @elseif(
                                            $surat->status_pimpinan
                                            === 'selesai'
                                        )

                                            <span class="status-selesai">

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                >

                                                    <circle
                                                        cx="12"
                                                        cy="12"
                                                        r="8"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                    />

                                                    <path
                                                        d="M8.5 12L11 14.5L15.5 9.5"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />

                                                </svg>

                                                Sudah Diarahkan

                                            </span>
                                    <div style="
    display:inline-block;
    margin-top:5px;
    padding:5px 10px;
    border-radius:8px;
    background:#e8f3ff;
    color:#1677c8;
    font-size:11px;
    font-weight:600;
">
    → {{ $surat->disposisis->last()->bidang_tujuan ?? '-' }}
</div>
</small>
                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


            @else


                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="pimpinan-empty">

                    <div class="pimpinan-empty-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                        >

                            <path
                                d="M4 6H20V18H4V6Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M4 7L12 13L20 7"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                        </svg>

                    </div>


                    <strong>
                        Belum ada surat masuk
                    </strong>

                    <p>
                        Belum ada surat yang perlu ditindaklanjuti oleh pimpinan.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>



{{-- =========================================================
     LOGOUT MODAL
========================================================= --}}

<div
    id="simarsipLogoutModal"
    class="simarsip-modal"
>

    <div class="simarsip-modal-box">


        <div class="simarsip-modal-icon">

            <svg
                viewBox="0 0 24 24"
                fill="none"
            >

                <path
                    d="M10 4H5C4.45 4 4 4.45 4 5V19C4 19.55 4.45 20 5 20H10"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                />

                <path
                    d="M14 8L18 12L14 16"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

                <path
                    d="M18 12H9"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                />

            </svg>

        </div>


        <h3>
            Keluar dari SIMARSIP?
        </h3>


        <p>
            Anda akan keluar dari akun pimpinan saat ini.
        </p>


        <div class="simarsip-modal-actions">

            <button
                type="button"
                class="simarsip-btn-cancel"
                onclick="closeSimarsipLogout()"
            >
                Batal
            </button>


            <button
                type="button"
                class="simarsip-btn-logout"
                onclick="confirmSimarsipLogout()"
            >
                Ya, Keluar
            </button>

        </div>

    </div>

</div>



{{-- =========================================================
     LOGOUT FORM
========================================================= --}}

<form
    id="simarsipLogoutForm"
    action="{{ route('logout') }}"
    method="POST"
    style="display:none;"
>

    @csrf

</form>



<script>

/* =========================================================
   OPEN LOGOUT
========================================================= */

function openSimarsipLogout() {

    const modal =
        document.getElementById(
            'simarsipLogoutModal'
        );

    if (modal) {

        modal.classList.add('show');

    }

}


/* =========================================================
   CLOSE LOGOUT
========================================================= */

function closeSimarsipLogout() {

    const modal =
        document.getElementById(
            'simarsipLogoutModal'
        );

    if (modal) {

        modal.classList.remove('show');

    }

}


/* =========================================================
   CONFIRM LOGOUT
========================================================= */

function confirmSimarsipLogout() {

    const form =
        document.getElementById(
            'simarsipLogoutForm'
        );

    if (form) {

        form.submit();

    }

}


/* =========================================================
   CLICK OUTSIDE MODAL
========================================================= */

const logoutModal =
    document.getElementById(
        'simarsipLogoutModal'
    );

if (logoutModal) {

    logoutModal.addEventListener(
        'click',
        function(event) {

            if (
                event.target === this
            ) {

                closeSimarsipLogout();

            }

        }
    );

}


/* =========================================================
   ESCAPE
========================================================= */

document.addEventListener(
    'keydown',
    function(event) {

        if (
            event.key === 'Escape'
        ) {

            closeSimarsipLogout();

        }

    }
);

</script>

@endsection