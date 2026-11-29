<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-simarsip.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Arsip - SIMARSIP</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #123b5d;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 225px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1000;

            display: flex;
            flex-direction: column;

            background:
                radial-gradient(circle at 20% 80%, rgba(0, 132, 255, .12), transparent 30%),
                linear-gradient(180deg, #061d3a 0%, #06284b 55%, #041b35 100%);

            color: white;
            font-family: 'Inter', Arial, sans-serif;
            overflow: hidden;

            border-right: 1px solid rgba(255,255,255,.05);
        }

        .logo-area {
            height: 78px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            gap: 11px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .logo-icon {
            width: 39px;
            height: 39px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0798ff, #086bd8);
            box-shadow: 0 7px 20px rgba(0,132,255,.25);
            font-size: 17px;
            font-weight: 700;
        }

        .logo-text strong {
            display: block;
            font-size: 15px;
            letter-spacing: .3px;
        }

        .logo-text span {
            display: block;
            margin-top: 3px;
            font-size: 8px;
            color: #89a8c9;
            letter-spacing: .2px;
        }

        .menu-title {
            margin: 20px 17px 8px;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1.3px;
            color: #5f86ae;
        }

        .menu {
            padding: 0 9px;
        }

        .menu a {
            height: 40px;
            padding: 0 13px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 11px;
            border-radius: 9px;
            color: #c4d4e6;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            transition: .2s ease;
        }

        .menu a:hover {
            background: rgba(31, 145, 255, .10);
            color: #ffffff;
            transform: translateX(2px);
        }

        .menu a.active {
            background: linear-gradient(90deg, rgba(8, 137, 245, .95), rgba(15, 103, 207, .82));
            color: white;
            box-shadow: 0 7px 18px rgba(0, 111, 220, .18), inset 0 1px 0 rgba(255,255,255,.08);
        }

        .menu .icon {
            width: 19px;
            min-width: 19px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #82a9cf;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover .icon,
        .menu a.active .icon {
            color: white;
        }

        .admin-user {
            margin-top: auto;
            padding: 13px 12px 15px;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        .admin-box {
            padding: 10px 9px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 11px;
            background: rgba(255,255,255,.055);
            border: 1px solid rgba(255,255,255,.06);
            transition: .2s ease;
        }

        .admin-box:hover {
            background: rgba(255,255,255,.085);
        }

        .admin-user .avatar {
            width: 35px;
            height: 35px;
            min-width: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0798ff, #0967d5);
            color: white;
            font-size: 10px;
            font-weight: 800;
            box-shadow: 0 5px 15px rgba(0,130,255,.2);
        }

        .admin-info {
            min-width: 0;
            flex: 1;
        }

        .admin-info strong {
            display: block;
            max-width: 130px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 10px;
            color: white;
        }

        .admin-info span {
            display: block;
            margin-top: 3px;
            max-width: 130px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 8px;
            color: #8ba8c7;
        }

        /* ================= MAIN ================= */

        .main {
            margin-left: 225px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e4eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8192a5;
        }

        .breadcrumb strong {
            color: #0b82e6;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .search-top {
            width: 210px;
            height: 36px;
            padding: 0 13px;
            border: 1px solid #dce5ed;
            border-radius: 7px;
            font-size: 10px;
            outline: none;
        }

        .notification {
            color: #66798c;
        }

        .avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #0b82e6;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 11px;
        }

        /* ================= CONTENT ================= */

        .content {
            padding: 28px 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-title h1 {
            font-size: 21px;
            color: #092f52;
            margin-bottom: 5px;
        }

        .page-title p {
            color: #7b8fa3;
            font-size: 10px;
        }

        .btn-upload {
            background: #063b6f;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-upload:hover {
            background: #066dbf;
        }

        /* ================= STAT CARDS ================= */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e1e8ef;
            border-radius: 8px;
            padding: 16px;
        }

        .stat-number {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 9px;
            color: #71869a;
        }

        .stat-card:nth-child(1) .stat-number {
            color: #1677d2;
        }

        .stat-card:nth-child(2) .stat-number {
            color: #079b65;
        }

        .stat-card:nth-child(3) .stat-number {
            color: #7445d4;
        }

        .stat-card:nth-child(4) .stat-number {
            color: #c66a00;
        }

        /* ================= FILTER ================= */

        .filter-card {
            background: white;
            border: 1px solid #e1e8ef;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 14px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex: 1;
            height: 38px;
            border: 1px solid #d8e2ea;
            border-radius: 6px;
            padding: 0 12px;
            font-size: 10px;
            outline: none;
        }

        .filter-select {
            width: 125px;
            height: 38px;
            border: 1px solid #d8e2ea;
            border-radius: 6px;
            padding: 0 10px;
            background: white;
            color: #52687c;
            font-size: 10px;
            outline: none;
        }

        .btn-search {
            height: 38px;
            padding: 0 17px;
            border: none;
            border-radius: 6px;
            background: #063b6f;
            color: white;
            font-size: 10px;
            cursor: pointer;
        }

        /* ================= TABLE ================= */

        .table-card {
            background: white;
            border: 1px solid #e1e8ef;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-header {
            padding: 16px 18px;
            border-bottom: 1px solid #e7edf2;
        }

        .table-header h3 {
            font-size: 12px;
            color: #073b60;
            margin-bottom: 4px;
        }

        .table-header p {
            font-size: 9px;
            color: #8195a5;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            color: #60758a;
            font-size: 9px;
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #e2e9ef;
            white-space: nowrap;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #edf2f5;
            font-size: 10px;
            color: #31536b;
            vertical-align: middle;
        }

        tr:hover td {
            background: #fbfdff;
        }

        /* ================= JENIS ================= */

        .jenis {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
        }

        .jenis-masuk {
            background: #e1f0ff;
            color: #1672c4;
        }

        .jenis-keluar {
            background: #dff8ed;
            color: #07845b;
        }

        .jenis-spt {
            background: #eee5ff;
            color: #7044c9;
        }

        .jenis-lain {
            background: #fff0d7;
            color: #b56b00;
        }

        /* ================= FILE ================= */

        .file-name {
            max-width: 130px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: inline-block;
            color: #65798b;
        }

        /* ================= ACTION ================= */

        .actions {
            display: flex;
            gap: 5px;
        }

        .action-btn {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            font-size: 10px;
        }

        .btn-view {
            background: #e5f2ff;
            color: #0876bd;
        }

        .btn-download {
            background: #e1f7ed;
            color: #07845b;
        }

        .btn-delete {
            background: #ffe7e7;
            color: #d64040;
        }

        /* ================= EMPTY ================= */

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #8ca0af;
            font-size: 10px;
        }

        /* ================= FOOTER ================= */

        .table-footer {
            padding: 13px 18px;
            font-size: 9px;
            color: #8195a5;
        }

        /* ================= MODAL ================= */

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(5, 24, 45, .55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 99999;
        }

        .modal {
            width: 470px;
            max-width: 94%;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0,0,0,.2);
            overflow: hidden;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 17px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-header h3 {
            font-size: 15px;
            color: #073b60;
        }

        .close {
            border: none;
            background: none;
            font-size: 22px;
            color: #718096;
            cursor: pointer;
        }

        .modal-body {
            padding: 18px 20px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 9px 10px;
            font-size: 10px;
            outline: none;
        }

        .form-group textarea {
            resize: vertical;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 13px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .btn-cancel {
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: white;
            color: #475569;
            font-size: 10px;
            cursor: pointer;
        }

        .btn-save {
            padding: 9px 14px;
            border: none;
            border-radius: 6px;
            background: #06345b;
            color: white;
            font-size: 10px;
            cursor: pointer;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-form {
                flex-wrap: wrap;
            }

            .search-input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->

<aside class="sidebar">

    {{-- ================= LOGO ================= --}}
    <div class="logo-area">

        <div class="logo-icon">
            ▣
        </div>

        <div class="logo-text">
            <strong>SIMARSIP</strong>
            <span>Administrasi Surat</span>
        </div>

    </div>


    {{-- ================= MENU UTAMA ================= --}}
    <div class="menu-title">
        MENU UTAMA
    </div>

    <nav class="menu">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon">⌂</span>
            <span>Dashboard</span>
        </a>


        {{-- Surat Masuk --}}
        <a href="{{ route('surat-masuk.index') }}"
           class="{{ request()->routeIs('surat-masuk.*') ? 'active' : '' }}">
            <span class="icon">▣</span>
            <span>Surat Masuk</span>
        </a>


        {{-- Disposisi --}}
        @if(in_array(auth()->user()->role_id, [3, 5]))

            <a href="{{ route('disposisi.index') }}"
               class="{{ request()->routeIs('disposisi.*') ? 'active' : '' }}">
                <span class="icon">↗</span>
                <span>Disposisi</span>
            </a>

        @endif


        {{-- Surat Keluar --}}
        <a href="{{ route('surat-keluar.index') }}"
           class="{{ request()->routeIs('surat-keluar.*') ? 'active' : '' }}">
            <span class="icon">➤</span>
            <span>Surat Keluar</span>
        </a>


        {{-- SPT --}}
        <a href="{{ route('spt.index') }}"
           class="{{ request()->routeIs('spt.*') ? 'active' : '' }}">
            <span class="icon">▤</span>
            <span>SPT</span>
        </a>


        {{-- Arsip --}}
        <a href="{{ route('arsip.index') }}"
           class="{{ request()->routeIs('arsip.*') ? 'active' : '' }}">
            <span class="icon">▱</span>
            <span>Arsip</span>
        </a>

    </nav>


    {{-- ================= ADMINISTRASI ================= --}}
    @if(auth()->user()->role_id == 3)

        <div class="menu-title">
            ADMINISTRASI
        </div>

        <nav class="menu">

            {{-- Laporan --}}
            <a href="{{ route('laporan.index') }}"
               class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <span class="icon">⌁</span>
                <span>Laporan</span>
            </a>


            {{-- Manajemen Pengguna --}}
            <a href="{{ route('users.index') }}"
               class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="icon">♙</span>
                <span>Manajemen Pengguna</span>
            </a>


            {{-- Pengaturan --}}
            <a href="{{ route('pengaturan.index') }}"
               class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                <span class="icon">⚙</span>
                <span>Pengaturan</span>
            </a>

        </nav>

    @endif


    {{-- ================= USER LOGIN ================= --}}
    <div class="admin-user">

        <div class="admin-box">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->nama ?? 'AD', 0, 2)) }}
            </div>

            <div class="admin-info">

                <strong>
                    {{ auth()->user()->nama ?? 'User SIMARSIP' }}
                </strong>

                <span>
                    {{ auth()->user()->role->nama ?? 'User' }}
                </span>

            </div>

        </div>

    </div>

</aside>


<!-- ================= MAIN ================= -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="breadcrumb">
            Dashboard &nbsp; › &nbsp;
            <strong>Arsip</strong>
        </div>

        <div class="top-right">

            <input
                type="text"
                class="search-top"
                placeholder="Cari dokumen..."
            >

            <span class="notification">♧</span>

           <div class="admin-avatar">
    {{ strtoupper(substr(auth()->user()->nama ?? 'AD', 0, 2)) }}
</div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <!-- HEADER -->

        <div class="page-header">

            <div class="page-title">

                <h1>Arsip Dokumen</h1>

                <p>
                    Pusat penyimpanan seluruh dokumen
                </p>

            </div>

            <button
                type="button"
                class="btn-upload"
                onclick="openUploadModal()"
            >
                ↑ Upload Dokumen
            </button>

        </div>


        <!-- ================= STATISTIK ================= -->

        <div class="stats">

            <div class="stat-card">
                <div class="stat-number">
                    {{ $arsips->where('jenis', 'surat_masuk')->count() }}
                </div>
                <div class="stat-label">
                    Surat Masuk
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-number">
                    {{ $arsips->where('jenis', 'surat_keluar')->count() }}
                </div>
                <div class="stat-label">
                    Surat Keluar
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-number">
                    {{ $arsips->where('jenis', 'spt')->count() }}
                </div>
                <div class="stat-label">
                    SPT
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-number">
                    {{ $arsips->where('jenis', 'dokumen_lain')->count() }}
                </div>
                <div class="stat-label">
                    Dokumen Lain
                </div>
            </div>

        </div>


        <!-- ================= FILTER ================= -->

        <div class="filter-card">

            <form
                action="{{ route('arsip.index') }}"
                method="GET"
                class="filter-form"
            >

                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Cari nomor atau perihal dokumen..."
                    value="{{ request('search') }}"
                >

                <select
                    name="jenis"
                    class="filter-select"
                >

                    <option value="">
                        Semua
                    </option>

                    <option
                        value="surat_masuk"
                        {{ request('jenis') == 'surat_masuk' ? 'selected' : '' }}
                    >
                        Surat Masuk
                    </option>

                    <option
                        value="surat_keluar"
                        {{ request('jenis') == 'surat_keluar' ? 'selected' : '' }}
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
                        value="dokumen_lain"
                        {{ request('jenis') == 'dokumen_lain' ? 'selected' : '' }}
                    >
                        Dokumen Lain
                    </option>

                </select>


                <select
                    name="tahun"
                    class="filter-select"
                >

                    <option value="">
                        Semua
                    </option>

                    @for($tahun = date('Y'); $tahun >= date('Y') - 5; $tahun--)

                        <option
                            value="{{ $tahun }}"
                            {{ request('tahun') == $tahun ? 'selected' : '' }}
                        >
                            {{ $tahun }}
                        </option>

                    @endfor

                </select>


                <button
                    type="submit"
                    class="btn-search"
                >
                    Cari
                </button>

            </form>

        </div>


        <!-- ================= TABLE ================= -->

        <div class="table-card">

            <div class="table-header">

                <h3>
                    Daftar Arsip
                </h3>

                <p>
                    Seluruh dokumen yang tersimpan dalam sistem.
                </p>

            </div>


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Jenis Dokumen</th>

                            <th>Nomor Dokumen</th>

                            <th>Tanggal</th>

                            <th>Perihal</th>

                            <th>Tahun</th>

                            <th>File</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($arsips as $arsip)

                            @php

                                $jenisClass = match($arsip->jenis) {

                                    'surat_masuk'
                                        => 'jenis-masuk',

                                    'surat_keluar'
                                        => 'jenis-keluar',

                                    'spt'
                                        => 'jenis-spt',

                                    default
                                        => 'jenis-lain',

                                };

                                $jenisLabel = match($arsip->jenis) {

                                    'surat_masuk'
                                        => 'Surat Masuk',

                                    'surat_keluar'
                                        => 'Surat Keluar',

                                    'spt'
                                        => 'SPT',

                                    default
                                        => 'Dokumen Lain',

                                };

                            @endphp


                            <tr>

                                <td>
                                    {{ $arsips->firstItem() + $loop->index }}
                                </td>


                                <td>

                                    <span class="jenis {{ $jenisClass }}">
                                        {{ $jenisLabel }}
                                    </span>

                                </td>


                                <td>
                                    {{ $arsip->nomor_dokumen ?? '-' }}
                                </td>


                                <td>

                                    {{ $arsip->tanggal_dokumen
                                        ? \Carbon\Carbon::parse($arsip->tanggal_dokumen)->format('d/m/Y')
                                        : '-'
                                    }}

                                </td>


                                <td>
                                    {{ $arsip->nama_arsip }}
                                </td>


                                <td>

                                    {{ $arsip->tanggal_dokumen
                                        ? \Carbon\Carbon::parse($arsip->tanggal_dokumen)->format('Y')
                                        : '-'
                                    }}

                                </td>


                                <td>

                                    @if($arsip->file)

                                        <span
                                            class="file-name"
                                            title="{{ basename($arsip->file) }}"
                                        >
                                            📄 {{ basename($arsip->file) }}
                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>


                                <td>

                                    <div class="actions">

                                        @if($arsip->file)

                                            <a
                                                href="{{ asset('storage/' . $arsip->file) }}"
                                                target="_blank"
                                                class="action-btn btn-view"
                                                title="Lihat"
                                            >
                                                👁
                                            </a>

                                            <a
                                                href="{{ asset('storage/' . $arsip->file) }}"
                                                download
                                                class="action-btn btn-download"
                                                title="Download"
                                            >
                                                ↓
                                            </a>

                                        @endif


                                        <form
                                            action="{{ route('arsip.destroy', $arsip->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus arsip ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-btn btn-delete"
                                                title="Hapus"
                                            >
                                                🗑
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="empty"
                                >
                                    Belum ada dokumen arsip.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- FOOTER -->

            <div class="table-footer">

                @if($arsips->count())

                    Menampilkan
                    {{ $arsips->firstItem() }}
                    -
                    {{ $arsips->lastItem() }}
                    dari
                    {{ $arsips->total() }}
                    dokumen.

                @else

                    Menampilkan 0 dokumen.

                @endif

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     MODAL UPLOAD DOKUMEN
===================================================== -->

<div
    id="uploadModal"
    class="modal-overlay"
>

    <div class="modal">

        <div class="modal-header">

            <h3>
                Upload Dokumen
            </h3>

            <button
                type="button"
                class="close"
                onclick="closeUploadModal()"
            >
                &times;
            </button>

        </div>


        <form
            action="{{ route('arsip.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="modal-body">

                <div class="form-group">

                    <label>
                        Nama / Perihal Dokumen
                    </label>

                    <input
                        type="text"
                        name="nama_arsip"
                        placeholder="Contoh: Surat Undangan Rapat"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Jenis Dokumen
                    </label>

                    <select
                        name="jenis"
                        required
                    >

                        <option value="">
                            Pilih jenis dokumen
                        </option>

                        <option value="surat_masuk">
                            Surat Masuk
                        </option>

                        <option value="surat_keluar">
                            Surat Keluar
                        </option>

                        <option value="spt">
                            SPT
                        </option>

                        <option value="dokumen_lain">
                            Dokumen Lain
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Nomor Dokumen
                    </label>

                    <input
                        type="text"
                        name="nomor_dokumen"
                        placeholder="Nomor surat / dokumen"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Tanggal Dokumen
                    </label>

                    <input
                        type="date"
                        name="tanggal_dokumen"
                    >

                </div>


                <div class="form-group">

                    <label>
                        File Dokumen
                    </label>

                    <input
                        type="file"
                        name="file"
                        accept=".pdf,.doc,.docx,.xls,.xlsx"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        rows="3"
                        placeholder="Keterangan tambahan..."
                    ></textarea>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-cancel"
                    onclick="closeUploadModal()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-save"
                >
                    Simpan Arsip
                </button>

            </div>

        </form>

    </div>

</div>


<!-- ================= JAVASCRIPT ================= -->

<script>

    function openUploadModal() {
        document.getElementById('uploadModal').style.display = 'flex';
    }

    function closeUploadModal() {
        document.getElementById('uploadModal').style.display = 'none';
    }

    window.addEventListener('click', function(event) {

        const modal = document.getElementById('uploadModal');

        if (event.target === modal) {
            closeUploadModal();
        }

    });

</script>

</body>
</html>