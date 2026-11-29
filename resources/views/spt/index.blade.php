<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-simarsip.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPT - SIMARSIP</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #082f52;
        }
        /* ================= MODAL DUPLICATE SPT ================= */

.duplicate-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(7, 27, 58, .55);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999999;
}

.duplicate-modal {
    width: 390px;
    max-width: 90%;
    background: #fff;
    border-radius: 18px;
    padding: 30px;
    text-align: center;
    position: relative;
    box-shadow: 0 25px 70px rgba(0, 0, 0, .22);
    animation: duplicateModalIn .2s ease;
}

@keyframes duplicateModalIn {
    from {
        opacity: 0;
        transform: translateY(12px) scale(.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.duplicate-close {
    position: absolute;
    top: 12px;
    right: 15px;
    width: 30px;
    height: 30px;
    border: none;
    background: #f1f5f9;
    border-radius: 50%;
    color: #64748b;
    font-size: 20px;
    cursor: pointer;
}

.duplicate-close:hover {
    background: #e2e8f0;
}

.duplicate-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: #fff4df;
    color: #e89400;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    font-weight: bold;
}

.duplicate-modal h3 {
    margin-bottom: 9px;
    color: #082f52;
    font-size: 17px;
}

.duplicate-modal p {
    color: #718096;
    font-size: 11px;
    line-height: 1.7;
    margin-bottom: 22px;
}

.duplicate-modal p strong {
    color: #082f52;
}

.duplicate-button {
    width: 100%;
    border: none;
    border-radius: 9px;
    padding: 11px;
    background: #0b82e6;
    color: white;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.duplicate-button:hover {
    background: #0878ca;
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

        .avatar {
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
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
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

        .btn-tambah-spt {
            background: #063b6f;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 9px 16px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-tambah-spt:hover {
            background: #0878ca;
        }

        /* ================= SEARCH ================= */

        .search-card {
            background: white;
            border: 1px solid #e1e8ef;
            border-radius: 9px;
            padding: 12px;
            margin-bottom: 16px;
        }

        .search-form {
            display: flex;
            gap: 9px;
        }

        .search-input {
            flex: 1;
            height: 38px;
            border: 1px solid #d8e2ea;
            border-radius: 6px;
            padding: 0 13px;
            font-size: 10px;
            outline: none;
        }

        .filter {
            width: 145px;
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
            padding: 0 18px;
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
            border-radius: 9px;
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
            padding: 13px 12px;
            border-bottom: 1px solid #edf2f5;
            font-size: 10px;
            color: #31536b;
        }

        tr:hover td {
            background: #fbfdff;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 8px;
            font-weight: bold;
        }

        .status-draft {
            background: #edf1f5;
            color: #607485;
        }

        .status-diperiksa {
            background: #fff1d7;
            color: #b36b00;
        }

        .status-disetujui {
            background: #e1f4ff;
            color: #0878b9;
        }

        .status-dikirim {
            background: #dff8ed;
            color: #00845a;
        }

        .status-diarsipkan {
            background: #e8e3ff;
            color: #654ac4;
        }

        /* ================= ACTION ================= */

       

       /* ================= ACTION ================= */

.actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border: 1px solid transparent;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    cursor: pointer;
    transition: all .2s ease;
}

.action-btn svg {
    width: 15px;
    height: 15px;
    stroke-width: 2;
}

.btn-view {
    background: #edf6ff;
    color: #1683d8;
    border-color: #d8ecfc;
}

.btn-view:hover {
    background: #1683d8;
    color: white;
    transform: translateY(-2px);
}

.btn-edit {
    background: #fff7e8;
    color: #d89418;
    border-color: #f9e7bf;
}

.btn-edit:hover {
    background: #d89418;
    color: white;
    transform: translateY(-2px);
}

.btn-download {
    background: #f0efff;
    color: #6659d9;
    border-color: #e2dfff;
}

.btn-download:hover {
    background: #6659d9;
    color: white;
    transform: translateY(-2px);
}

.btn-archive {
    background: #eef0ff;
    color: #6558d8;
    border-color: #dedbff;
}

.btn-archive:hover {
    background: #6558d8;
    color: white;
    transform: translateY(-2px);
}

.btn-delete {
    background: #fff0f1;
    color: #df4b57;
    border-color: #f9dadd;
}

.btn-delete:hover {
    background: #df4b57;
    color: white;
    transform: translateY(-2px);
}

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #8ca0af;
            font-size: 10px;
        }

        .table-footer {
            padding: 13px 18px;
            font-size: 9px;
            color: #8195a5;
        }

        /* ================= MODAL ================= */

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(8, 32, 52, .55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 99999;
        }

        .modal-container {
            width: 500px;
            max-width: 95%;
            max-height: 90vh;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 15px;
            color: #06345b;
        }

        .modal-close {
            border: none;
            background: none;
            font-size: 22px;
            color: #64748b;
            cursor: pointer;
        }

        .modal-body {
            padding: 18px 20px;
            max-height: 62vh;
            overflow-y: auto;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 9px 10px;
            font-size: 11px;
            outline: none;
            color: #334155;
            background: white;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #0d8bea;
        }

        .form-group textarea {
            resize: vertical;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 14px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .modal-footer button {
            padding: 9px 14px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            font-size: 11px;
            cursor: pointer;
        }

        .btn-secondary {
            background: white;
            color: #475569;
        }

        .btn-primary {
            background: #06345b;
            color: white;
            border-color: #06345b !important;
        }

        .btn-primary:hover {
            background: #0b82e6;
        }
.pegawai-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
}

.pegawai-row select {
    flex: 1;
}

.btn-remove {
    width: 38px;
    border: none;
    border-radius: 6px;
    background: #ffe7e7;
    color: #dc4040;
    font-size: 18px;
    cursor: pointer;
}

.btn-add-pegawai {
    margin-top: 5px;
    border: 1px dashed #0d8bea;
    background: #f4faff;
    color: #0d8bea;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 10px;
    cursor: pointer;
}
        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .search-form {
                flex-wrap: wrap;
            }

            .search-input {
                width: 100%;
            }

            .filter {
                flex: 1;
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
            <strong>SPT</strong>
        </div>

        <div class="top-right">

            <input
                type="text"
                class="search-top"
                placeholder="Cari dokumen..."
            >

            <span class="notification">♧</span>

            <div class="avatar">
                AD
            </div>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="content">

        <!-- PAGE HEADER -->

        <div class="page-header">

            <div class="page-title">

                <h1>Surat Perintah Tugas</h1>

                <p>
                    Kelola seluruh surat perintah tugas instansi
                </p>

            </div>

            <button
                type="button"
                class="btn-tambah-spt"
                onclick="openSptModal()"
            >
                ＋ Tambah SPT
            </button>

        </div>


        <!-- SEARCH -->

        <div class="search-card">

            <form
                action="{{ route('spt.index') }}"
                method="GET"
                class="search-form"
            >

                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Cari nomor SPT, maksud tugas..."
                    value="{{ request('search') }}"
                >

                <select name="status" class="filter">

                    <option value="">
                        Semua Status
                    </option>

                    <option value="draft"
                        {{ request('status') == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="diperiksa"
                        {{ request('status') == 'diperiksa' ? 'selected' : '' }}>
                        Diperiksa
                    </option>

                    <option value="disetujui"
                        {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                        Disetujui
                    </option>

                    <option value="dikirim"
                        {{ request('status') == 'dikirim' ? 'selected' : '' }}>
                        Dikirim
                    </option>

                    <option value="diarsipkan"
                        {{ request('status') == 'diarsipkan' ? 'selected' : '' }}>
                        Diarsipkan
                    </option>

                </select>


                <select name="tahun" class="filter">

                    <option value="">
                        Semua Tahun
                    </option>

                    @for (
                        $tahun = date('Y');
                        $tahun >= date('Y') - 5;
                        $tahun--
                    )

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


        <!-- TABLE -->

        <div class="table-card">

            <div class="table-header">

                <h3>Daftar SPT</h3>

                <p>
                    Data surat perintah tugas yang tersimpan dalam sistem.
                </p>

            </div>


            <div style="overflow-x:auto;">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nomor SPT</th>
                            <th>Tanggal</th>
                            <th>Maksud Tugas</th>
                            <th>Tempat Tugas</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($spts as $spt)

                            <tr>

                                <td>
                                    {{ $spts->firstItem() + $loop->index }}
                                </td>


                                <td>
                                    {{ $spt->nomor_spt }}
                                </td>


                                <td>
                                    {{ \Carbon\Carbon::parse($spt->tanggal_spt)->format('d/m/Y') }}
                                </td>


                                <td>
                                    {{ \Illuminate\Support\Str::limit($spt->maksud_tugas, 35) }}
                                </td>


                                <td>
                                    {{ $spt->tempat_tugas ?? '-' }}
                                </td>


                                <td>
                                    {{ $spt->tanggal_mulai
                                        ? \Carbon\Carbon::parse($spt->tanggal_mulai)->format('d/m/Y')
                                        : '-'
                                    }}
                                </td>


                                <td>
                                    {{ $spt->tanggal_selesai
                                        ? \Carbon\Carbon::parse($spt->tanggal_selesai)->format('d/m/Y')
                                        : '-'
                                    }}
                                </td>


                                <td>

                                    @php

                                        $statusClass = match($spt->status) {

                                            'draft'
                                                => 'status-draft',

                                            'diperiksa'
                                                => 'status-diperiksa',

                                            'disetujui'
                                                => 'status-disetujui',

                                            'dikirim'
                                                => 'status-dikirim',

                                            'diarsipkan'
                                                => 'status-diarsipkan',

                                            default
                                                => 'status-draft',

                                        };

                                    @endphp


                                    <span class="status {{ $statusClass }}">
                                        {{ ucfirst($spt->status) }}
                                    </span>

                                </td>


                                <!-- AKSI -->
<!-- AKSI -->
<td>
    <div class="actions">

        {{-- LIHAT --}}
        <a href="{{ route('spt.show', $spt->id) }}"
           class="action-btn btn-view"
           title="Lihat">
            👁
        </a>

        {{-- EDIT --}}
        <button type="button"
                class="action-btn btn-edit"
                title="Edit"
                onclick='openEditSptModal(@json($spt))'>
            ✎
        </button>

        {{-- DOWNLOAD --}}
        @if($spt->file_spt)
            <a href="{{ route('spt.download', $spt->id) }}"
               class="action-btn btn-download"
               title="Download">
                ↓
            </a>
        @endif

        {{-- ARSIP --}}
        @if($spt->status !== 'diarsipkan')
            <button type="button"
                    class="action-btn btn-archive"
                    title="Arsipkan"
                    onclick="openArchiveModal(
                        {{ $spt->id }},
                        @js($spt->nomor_spt),
                        @js(\Carbon\Carbon::parse($spt->tanggal_spt)->format('d/m/Y'))
                    )">
                🗄
            </button>
        @endif

        {{-- HAPUS --}}
        <form action="{{ route('spt.destroy', $spt->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus SPT ini?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="action-btn btn-delete"
                    title="Hapus">
                🗑
            </button>
        </form>

    </div>
</td>
                            

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="9"
                                    class="empty"
                                >
                                    Belum ada data SPT.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="table-footer">

                @if($spts->count())

                    Menampilkan
                    {{ $spts->firstItem() }}
                    -
                    {{ $spts->lastItem() }}
                    dari
                    {{ $spts->total() }}
                    data SPT.

                @else

                    Menampilkan 0 data SPT.

                @endif

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     MODAL TAMBAH SPT
===================================================== -->

<div
    id="createSptModal"
    class="modal-overlay"
>

    <div class="modal-container">

        <div class="modal-header">

            <h3>
                Buat Surat Perintah Tugas
            </h3>

            <button
                type="button"
                class="modal-close"
                onclick="closeSptModal()"
            >
                &times;
            </button>

        </div>


        <form action="{{ route('spt.store') }}" method="POST" enctype="multipart/form-data">

            @csrf


            <div class="modal-body">

                <div class="form-row">

                    <div class="form-group">

                        <label>Nomor SPT</label>

                        <input
                            type="text"
                            name="nomor_spt"
                            placeholder="SPT/2026/VI/001"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Tanggal SPT</label>

                        <input
                            type="date"
                            name="tanggal_spt"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>Dasar SPT</label>

                    <input
                        type="text"
                        name="dasar_spt"
                        placeholder="Surat Keputusan / Peraturan dasar penugasan"
                    >

                </div>

<div class="form-group">
    <label>Pegawai yang Ditugaskan</label>

    <div id="pegawai-container">

        <div class="pegawai-row">
            <select name="pegawai_ids[]" required>
                <option value="">Pilih Pegawai</option>

                @foreach($pegawais as $pegawai)
                    <option value="{{ $pegawai->id }}">
                        {{ $pegawai->nama }} — {{ $pegawai->nip }}
                    </option>
                @endforeach
            </select>

            <button type="button"
                    class="btn-remove"
                    onclick="removePegawai(this)">
                ×
            </button>
        </div>

    </div>

    <button type="button"
            class="btn-add-pegawai"
            onclick="addPegawai()">
        ＋ Tambah Pegawai
    </button>
</div>
                


                <div class="form-row">

                    <div class="form-group">

                        <label>Tujuan Tugas</label>

                        <input
                            type="text"
                            name="tujuan_tugas"
                            placeholder="Kota / Instansi tujuan"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Lokasi</label>

                        <input
                            type="text"
                            name="tempat_tugas"
                            placeholder="Alamat lengkap"
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>Maksud / Perintah Tugas</label>

                    <textarea
                        name="maksud_tugas"
                        rows="3"
                        placeholder="Uraian maksud dan tujuan penugasan"
                        required
                    ></textarea>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>Tanggal Mulai</label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Tanggal Selesai</label>

                        <input
                            type="date"
                            name="tanggal_selesai"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>Keterangan</label>

                    <textarea
                        name="keterangan"
                        rows="2"
                        placeholder="Catatan tambahan (opsional)"
                    ></textarea>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-secondary"
                    onclick="closeSptModal()"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    class="btn-primary"
                >
                    Simpan SPT
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     MODAL EDIT SPT
===================================================== -->

<div
    id="editSptModal"
    class="modal-overlay"
>

    <div class="modal-container">

        <div class="modal-header">

            <h3>
                Edit Surat Perintah Tugas
            </h3>

            <button
                type="button"
                class="modal-close"
                onclick="closeEditSptModal()"
            >
                &times;
            </button>

        </div>


        <form
            id="editSptForm"
            method="POST"
        >

            @csrf

            @method('PUT')


            <div class="modal-body">

                <div class="form-row">

                    <div class="form-group">

                        <label>Nomor SPT</label>

                        <input
                            type="text"
                            name="nomor_spt"
                            id="edit_nomor_spt"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Tanggal SPT</label>

                        <input
                            type="date"
                            name="tanggal_spt"
                            id="edit_tanggal_spt"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>Dasar SPT</label>

                    <input
                        type="text"
                        name="dasar_spt"
                        id="edit_dasar_spt"
                    >

                </div>
<div class="form-group">
    <label>Pegawai yang Ditugaskan</label>

    <div id="edit-pegawai-container">
        <!-- Pegawai akan diisi otomatis lewat JavaScript -->
    </div>

    <button
        type="button"
        class="btn-add-pegawai"
        onclick="addEditPegawai()"
    >
        ＋ Tambah Pegawai
    </button>
</div>


                <div class="form-row">

                    <div class="form-group">

                        <label>Tujuan Tugas</label>

                        <input
                            type="text"
                            name="tujuan_tugas"
                            id="edit_tujuan_tugas"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Lokasi</label>

                        <input
                            type="text"
                            name="tempat_tugas"
                            id="edit_tempat_tugas"
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>Maksud / Perintah Tugas</label>

                    <textarea
                        name="maksud_tugas"
                        id="edit_maksud_tugas"
                        rows="3"
                        required
                    ></textarea>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>Tanggal Mulai</label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            id="edit_tanggal_mulai"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Tanggal Selesai</label>

                        <input
                            type="date"
                            name="tanggal_selesai"
                            id="edit_tanggal_selesai"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label>Status</label>

                    <select
                        name="status"
                        id="edit_status"
                    >

                        <option value="draft">
                            Draft
                        </option>

                        <option value="diperiksa">
                            Diperiksa
                        </option>

                        <option value="disetujui">
                            Disetujui
                        </option>

                        <option value="dikirim">
                            Dikirim
                        </option>

                        <option value="diarsipkan">
                            Diarsipkan
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Keterangan</label>

                    <textarea
                        name="keterangan"
                        id="edit_keterangan"
                        rows="2"
                    ></textarea>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-secondary"
                    onclick="closeEditSptModal()"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    class="btn-primary"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->
<style>
.archive-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(7, 27, 58, .58);
    backdrop-filter: blur(5px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 999999;
}

.archive-modal {
    width: 430px;
    max-width: 90%;
    background: white;
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 25px 70px rgba(0,0,0,.25);
    animation: archiveIn .2s ease;
}

@keyframes archiveIn {
    from {
        opacity: 0;
        transform: translateY(15px) scale(.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.archive-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #eeecff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.archive-modal h3 {
    color: #092f52;
    font-size: 20px;
    margin-bottom: 8px;
}

.archive-modal p {
    color: #718096;
    font-size: 12px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.archive-info {
    background: #f7f8fc;
    border: 1px solid #e8eaf3;
    border-radius: 12px;
    padding: 14px 16px;
    text-align: left;
    margin-bottom: 22px;
}

.archive-info div {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    padding: 5px 0;
}

.archive-info span:first-child {
    color: #8290a3;
}

.archive-info span:last-child {
    color: #183b5d;
    font-weight: 600;
}

.archive-footer {
    display: flex;
    gap: 10px;
}

.archive-footer button {
    flex: 1;
    height: 42px;
    border: none;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.archive-cancel {
    background: #f1f4f8;
    color: #536579;
}

.archive-confirm {
    background: #6558d8;
    color: white;
}

.archive-confirm:hover {
    background: #5548c5;
}
</style>

<!-- MODAL KONFIRMASI ARSIP -->
<div id="archiveSptModal" class="archive-modal-overlay">

    <div class="archive-modal">

        <div class="archive-icon">🗄</div>

        <h3>Arsipkan SPT?</h3>

        <p>
            SPT ini akan dipindahkan ke menu Arsip
            dan statusnya menjadi <b>Diarsipkan</b>.
        </p>

        <div class="archive-info">
            <div>
                <span>Nomor SPT</span>
                <span id="archiveNomor">-</span>
            </div>

            <div>
                <span>Tanggal</span>
                <span id="archiveTanggal">-</span>
            </div>
        </div>

        <div class="archive-footer">

            <button type="button"
                    class="archive-cancel"
                    onclick="closeArchiveModal()">
                Batal
            </button>

            <form id="archiveSptForm"
                  method="POST"
                  style="flex:1;">

                @csrf
                @method('PATCH')

                <button type="submit"
                        class="archive-confirm"
                        style="width:100%;">
                    🗄 &nbsp; Ya, Arsipkan
                </button>

            </form>

        </div>

    </div>
</div>
<script>

    /* ================= TAMBAH ================= */

    function openSptModal() {

        document.getElementById('createSptModal').style.display = 'flex';

    }


    function closeSptModal() {

        document.getElementById('createSptModal').style.display = 'none';

    }


    /* ================= EDIT ================= */

    function openEditSptModal(data) {

        const modal = document.getElementById('editSptModal');

        modal.style.display = 'flex';


        document.getElementById('edit_nomor_spt').value =
            data.nomor_spt ?? '';


        document.getElementById('edit_tanggal_spt').value =
            data.tanggal_spt ?? '';


        document.getElementById('edit_dasar_spt').value =
            data.dasar_spt ?? '';


        const pegawaiContainer =
    document.getElementById('edit-pegawai-container');

pegawaiContainer.innerHTML = '';

const pegawaiIds = data.pegawai_ids ?? [];

if (pegawaiIds.length > 0) {
    pegawaiIds.forEach(function (pegawaiId) {
        addEditPegawai(pegawaiId);
    });
} else {
    addEditPegawai();
}


        document.getElementById('edit_tujuan_tugas').value =
            data.tujuan_tugas ?? '';


        document.getElementById('edit_tempat_tugas').value =
            data.tempat_tugas ?? '';


        document.getElementById('edit_maksud_tugas').value =
            data.maksud_tugas ?? '';


        document.getElementById('edit_tanggal_mulai').value =
            data.tanggal_mulai ?? '';


        document.getElementById('edit_tanggal_selesai').value =
            data.tanggal_selesai ?? '';


        document.getElementById('edit_status').value =
            data.status ?? 'draft';


        document.getElementById('edit_keterangan').value =
            data.keterangan ?? '';


        /*
         * Form diarahkan langsung ke:
         * /spt/{id}
         */

        document.getElementById('editSptForm').action =
            "{{ url('/spt') }}/" + data.id;

    }
function addEditPegawai(selectedId = '') {

    const container =
        document.getElementById('edit-pegawai-container');

    const row = document.createElement('div');

    row.className = 'pegawai-row';

    row.innerHTML = `
        <select name="pegawai_ids[]" required>
            <option value="">Pilih Pegawai</option>

            @foreach($pegawais as $pegawai)
                <option value="{{ $pegawai->id }}"
                    ${selectedId == '{{ $pegawai->id }}' ? 'selected' : ''}>
                    {{ $pegawai->nama }} — {{ $pegawai->nip }}
                </option>
            @endforeach
        </select>

        <button
            type="button"
            class="btn-remove"
            onclick="removePegawai(this)"
        >
            ×
        </button>
    `;

    container.appendChild(row);
}

function removePegawai(button) {
    button.closest('.pegawai-row').remove();
}
    function closeEditSptModal() {

        document.getElementById('editSptModal').style.display = 'none';

    }


    /* ================= KLIK LUAR MODAL ================= */

    window.addEventListener('click', function(event) {

        const createModal =
            document.getElementById('createSptModal');

        const editModal =
            document.getElementById('editSptModal');


        if (event.target === createModal) {

            closeSptModal();

        }


        if (event.target === editModal) {

            closeEditSptModal();

        }

    });
function addPegawai() {
    const container = document.getElementById('pegawai-container');

    const row = document.createElement('div');
    row.className = 'pegawai-row';

    row.innerHTML = `
        <select name="pegawai_ids[]" required>
            <option value="">Pilih Pegawai</option>

            @foreach($pegawais as $pegawai)
                <option value="{{ $pegawai->id }}">
                    {{ $pegawai->nama }} — {{ $pegawai->nip }}
                </option>
            @endforeach
        </select>

        <button type="button"
                class="btn-remove"
                onclick="removePegawai(this)">
            ×
        </button>
    `;

    container.appendChild(row);
}

function removePegawai(button) {
    const rows = document.querySelectorAll('.pegawai-row');

    if (rows.length > 1) {
        button.parentElement.remove();
    }
}
function closeDuplicateModal() {
    const modal = document.getElementById('duplicateSptModal');

    if (modal) {
        modal.style.display = 'none';
    }
}

window.addEventListener('click', function(event) {
    const modal = document.getElementById('duplicateSptModal');

    if (event.target === modal) {
        closeDuplicateModal();
    }
});
function openArchiveModal(id, nomor, tanggal) {

    document.getElementById('archiveNomor').textContent = nomor;
    document.getElementById('archiveTanggal').textContent = tanggal;

    document.getElementById('archiveSptForm').action =
        "{{ url('/spt') }}/" + id + "/archive";

    document.getElementById('archiveSptModal').style.display = 'flex';

    document.body.style.overflow = 'hidden';
}

function closeArchiveModal() {

    document.getElementById('archiveSptModal').style.display = 'none';

    document.body.style.overflow = '';
}

window.addEventListener('click', function(event) {

    const modal = document.getElementById('archiveSptModal');

    if (event.target === modal) {
        closeArchiveModal();
    }

});
</script>
<!-- MODAL NOMOR SPT SUDAH ADA -->
@if ($errors->has('nomor_spt'))
<div id="duplicateSptModal" class="duplicate-modal-overlay">

    <div class="duplicate-modal">

        <button class="duplicate-close" onclick="closeDuplicateModal()">
            &times;
        </button>

        <div class="duplicate-icon">
            !
        </div>

        <h3>Nomor SPT Sudah Terdaftar</h3>

        <p>
            Nomor SPT
            <strong>{{ old('nomor_spt') }}</strong>
            sudah digunakan.
            <br>
            Silakan gunakan nomor SPT yang berbeda.
        </p>

        <button
            type="button"
            class="duplicate-button"
            onclick="closeDuplicateModal(); openSptModal();"
        >
            Ubah Nomor SPT
        </button>

    </div>

</div>
@endif
</body>
</html>