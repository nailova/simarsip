<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-simarsip.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=5">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keluar - SIMARSIP</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f7fb;
            color: #0f172a;
            font-size: 13px;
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


/* ================= LOGO ================= */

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


/* ================= MENU ================= */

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
    background: linear-gradient(
        90deg,
        rgba(8, 137, 245, .95),
        rgba(15, 103, 207, .82)
    );

    color: white;

    box-shadow:
        0 7px 18px rgba(0, 111, 220, .18),
        inset 0 1px 0 rgba(255,255,255,.08);
}

.icon {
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


/* ================= USER ================= */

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
            height: 78px;
            background: #fff;
            border-bottom: 1px solid #e1e9f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #64748b;
            font-size: 12px;
        }

        .breadcrumb strong {
            color: #0b5da8;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-top {
            width: 210px;
            height: 38px;
            border: 1px solid #d6e0e9;
            border-radius: 6px;
            padding: 0 12px;
            outline: none;
            font-size: 11px;
        }

        .top-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #078bf3;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
        }

        .page {
            padding: 30px 28px 50px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .page-title {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            color: #071d31;
        }

        .page-subtitle {
            margin-top: 5px;
            color: #7890a5;
            font-size: 11px;
        }

        .btn-primary {
            border: none;
            background: #063b6f;
            color: white;
            height: 39px;
            padding: 0 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #067bd8;
        }

        /* ================= FILTER ================= */

        .filter-card {
            background: #fff;
            border: 1px solid #dce6ee;
            border-radius: 9px;
            padding: 14px;
            margin-bottom: 16px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 160px 160px 65px;
            gap: 8px;
        }

        .input,
        .select {
            height: 39px;
            width: 100%;
            border: 1px solid #d4e0e9;
            border-radius: 6px;
            padding: 0 12px;
            outline: none;
            background: white;
            color: #334155;
            font-size: 11px;
        }

        .input:focus,
        .select:focus {
            border-color: #078bf3;
        }

        .btn-search {
            border: none;
            border-radius: 6px;
            background: #063b6f;
            color: white;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
        }

        /* ================= TABLE ================= */

        .table-card {
            background: #fff;
            border: 1px solid #dce6ee;
            border-radius: 9px;
            overflow: hidden;
        }

        .table-header {
            padding: 16px 18px;
            border-bottom: 1px solid #e5edf3;
        }

        .table-title {
            font-size: 13px;
            font-weight: 700;
            color: #12344d;
        }

        .table-description {
            margin-top: 3px;
            font-size: 9px;
            color: #8499aa;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f7fafc;
            color: #536b7d;
            font-size: 9px;
            font-weight: 600;
            text-align: left;
            padding: 12px 13px;
            border-bottom: 1px solid #e2eaf0;
            white-space: nowrap;
        }

        td {
            padding: 13px;
            font-size: 10px;
            color: #34495a;
            border-bottom: 1px solid #edf2f6;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f9fcff;
        }

        .text-number {
            color: #0b5da8;
            font-weight: 600;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 8px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-biasa {
            background: #edf3f8;
            color: #557087;
        }

        .badge-penting {
            background: #fff2d8;
            color: #b77900;
        }

        .badge-segera {
            background: #ffe5e5;
            color: #d23d3d;
        }

        .badge-rahasia {
            background: #f0e5ff;
            color: #7541b8;
        }

        .badge-draft {
            background: #edf2f7;
            color: #61778a;
        }

        .badge-diperiksa {
            background: #fff2d8;
            color: #b77900;
        }

        .badge-disetujui {
            background: #e6f1ff;
            color: #1970c4;
        }

        .badge-dikirim {
            background: #dcf8ea;
            color: #17834e;
        }

        .badge-diarsipkan {
            background: #e8eef4;
            color: #53697c;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-action {
            width: 29px;
            height: 29px;
            padding: 0;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            line-height: 1;
            text-decoration: none;
            transition: .18s ease;
        }

        .btn-action:hover {
            transform: translateY(-1px);
            filter: brightness(.97);
        }

        .btn-action.view { background: #e8f2ff; color: #1875c1; }
        .btn-action.edit { background: #fff2d7; color: #c28100; }
        .btn-action.delete { background: #ffe7e7; color: #d23e3e; }
        .btn-action.process { background: #fff2d8; color: #b77900; }
        .btn-action.approve { background: #e6f1ff; color: #1970c4; }
        .btn-action.send { background: #dcf8ea; color: #17834e; }
        .btn-action.archive { background: #e8eef4; color: #53697c; }

        .empty {
            text-align: center;
            padding: 55px 20px;
            color: #8da0b0;
            font-size: 11px;
        }

        .table-footer {
            padding: 12px 18px;
            color: #8295a5;
            font-size: 9px;
        }

        /* ================= MODAL ================= */

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(8, 30, 49, .55);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            width: 620px;
            max-width: 100%;
            max-height: 92vh;
            overflow-y: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,.22);
        }

        .modal-header {
            padding: 20px 22px;
            border-bottom: 1px solid #e5ebf0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 15px;
            font-weight: 700;
            color: #092d4c;
        }

        .modal-close {
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            color: #7890a0;
            cursor: pointer;
            font-size: 19px;
        }

        .modal-body {
            padding: 20px 22px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            color: #334e63;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            height: 39px;
            border: 1px solid #d4e0e9;
            border-radius: 6px;
            padding: 0 11px;
            font-size: 10px;
            outline: none;
        }

        textarea.form-control {
            height: 75px;
            padding-top: 10px;
            resize: vertical;
        }

        .form-control:focus {
            border-color: #078bf3;
        }

        .upload-box {
            border: 1px dashed #b9cfdf;
            border-radius: 7px;
            padding: 20px;
            text-align: center;
            background: #fbfdff;
        }

        .upload-box input {
            width: 100%;
            font-size: 10px;
        }

        .upload-info {
            color: #8aa0b2;
            font-size: 9px;
            margin-top: 7px;
        }

        .modal-footer {
            padding: 15px 22px;
            border-top: 1px solid #e5ebf0;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn-cancel {
            height: 38px;
            padding: 0 16px;
            background: white;
            border: 1px solid #d2dfe8;
            border-radius: 6px;
            cursor: pointer;
            color: #52697b;
            font-size: 10px;
        }

        .btn-save {
            height: 38px;
            padding: 0 18px;
            background: #078bf3;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 10px;
            font-weight: 600;
        }

        .error {
            color: #dc2626;
            font-size: 9px;
            margin-top: 4px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->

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

<main class="main">

    <header class="topbar">

        <div class="breadcrumb">
            <span>☰</span>
            <span>Dashboard</span>
            <span>›</span>
            <strong>Surat Keluar</strong>
        </div>

        <div class="top-right">

            <input
                type="text"
                class="search-top"
                placeholder="⌕  Cari dokumen..."
            >

            <span>♧</span>

            <div class="avatar">
    {{ strtoupper(substr(auth()->user()->nama ?? 'AD', 0, 2)) }}
</div>

        </div>

    </header>


    <section class="page">

        <!-- HEADER -->

        <div class="page-header">

            <div>
                <h1 class="page-title">Surat Keluar</h1>

                <div class="page-subtitle">
                    Kelola seluruh surat keluar instansi
                </div>
            </div>

            <button
                type="button"
                class="btn-primary"
                onclick="openModal()"
            >
                + Tambah Surat Keluar
            </button>

        </div>


        <!-- FILTER -->

        <div class="filter-card">

            <form
                action="{{ route('surat-keluar.index') }}"
                method="GET"
                class="filter-form"
            >

                <input
                    type="text"
                    name="search"
                    class="input"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor, perihal, tujuan..."
                >

                <select name="sifat_surat" class="select">

                    <option value="">Semua</option>

                    <option value="biasa"
                        {{ request('sifat_surat') == 'biasa' ? 'selected' : '' }}>
                        Biasa
                    </option>

                    <option value="penting"
                        {{ request('sifat_surat') == 'penting' ? 'selected' : '' }}>
                        Penting
                    </option>

                    <option value="segera"
                        {{ request('sifat_surat') == 'segera' ? 'selected' : '' }}>
                        Segera
                    </option>

                    <option value="rahasia"
                        {{ request('sifat_surat') == 'rahasia' ? 'selected' : '' }}>
                        Rahasia
                    </option>

                </select>

                <select name="status" class="select">

                    <option value="">Semua</option>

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

                <button type="submit" class="btn-search">
                    Cari
                </button>

            </form>

        </div>


        <!-- TABLE -->

        <div class="table-card">

            <div class="table-header">

                <div class="table-title">
                    Daftar Surat Keluar
                </div>

                <div class="table-description">
                    Data surat keluar yang tersimpan dalam sistem.
                </div>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal</th>
                            <th>Tujuan</th>
                            <th>Perihal</th>
                            <th>Sifat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($suratKeluars as $surat)

                            <tr>

                                <td class="text-number">
                                    {{ $loop->iteration + (($suratKeluars->currentPage() - 1) * $suratKeluars->perPage()) }}
                                </td>

                                <td>
                                    {{ $surat->nomor_surat }}
                                </td>

                                <td>
                                    {{ $surat->tanggal_surat
                                        ? \Carbon\Carbon::parse($surat->tanggal_surat)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $surat->tujuan }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($surat->perihal, 35) }}
                                </td>

                                <td>

                                    @php
                                        $sifat = strtolower($surat->sifat_surat ?? '');
                                    @endphp

                                    <span class="badge badge-{{ $sifat }}">
                                        {{ ucfirst($surat->sifat_surat ?? '-') }}
                                    </span>

                                </td>

                                <td>

                                    @php
                                        $status = strtolower($surat->status ?? '');
                                    @endphp

                                    <span class="badge badge-{{ $status }}">
                                        {{ ucfirst($surat->status ?? '-') }}
                                    </span>

                                </td>

           
        

                                        

                                        

                                <td>
    <div class="action-buttons">

        {{-- LIHAT --}}
       <a href="{{ route('surat-keluar.show', $surat) }}"
           class="btn-action view"
           title="Lihat">
            👁
        </a>

        {{-- OPERATOR BIDANG --}}
        @if(auth()->user()->role_id == 4)

            @if($surat->status == 'draft')

                <a href="{{ route('surat-keluar.edit', $surat) }}"
                   class="btn-action edit"
                   title="Edit">
                    ✏️
                </a>

                <button type="button"
                        class="btn-action delete"
                        title="Hapus"
                        onclick="openDeleteModal('{{ route('surat-keluar.destroy', $surat) }}')">
                    🗑
                </button>

            @endif

        {{-- ADMIN / UMUM --}}
        @elseif(auth()->user()->role_id == 3)

            @if($surat->status == 'draft')

                <form action="{{ route('surat-keluar.update', $surat) }}"
                      method="POST"
                      style="display:inline;">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="status" value="diperiksa">

                    <button type="submit"
                            class="btn-action process"
                            title="Periksa">
                        ✓
                    </button>
                </form>

                <button type="button"
                        class="btn-action delete"
                        title="Hapus"
                        onclick="openDeleteModal('{{ route('surat-keluar.destroy', $surat) }}')">
                    🗑
                </button>

            @elseif($surat->status == 'diperiksa')

                <form action="{{ route('surat-keluar.archive', $surat) }}"
                      method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('Arsipkan surat ini?')">
                    @csrf

                    <button type="submit"
                            class="btn-action archive"
                            title="Arsipkan">
                        📦
                    </button>
                </form>
            @endif

        @endif

    </div>
</td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8">

                                    <div class="empty">
                                        Belum ada data surat keluar.
                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="table-footer">

                @if($suratKeluars->count() > 0)

                    Menampilkan
                    {{ $suratKeluars->firstItem() }}
                    -
                    {{ $suratKeluars->lastItem() }}
                    dari
                    {{ $suratKeluars->total() }}
                    data surat keluar.

                @else

                    Menampilkan 0 data surat keluar.

                @endif

            </div>

        </div>

    </section>

</main>


<!-- ================= MODAL TAMBAH ================= -->

<div
    class="modal-overlay"
    id="modalTambah"
    onclick="closeModalOutside(event)"
>
    <div class="modal">

        <div class="modal-header">
            <div class="modal-title">
                Buat Surat Keluar
            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal()"
            >
                ×
            </button>
        </div>

        <form
            action="{{ route('surat-keluar.store') }}"
            method="POST"
        >
            @csrf

            <div class="modal-body">

                {{-- NOMOR SURAT --}}
                <div class="form-group">
                    <label class="form-label">Nomor Surat</label>
                    <input
                        type="text"
                        name="nomor_surat"
                        class="form-control"
                        value="{{ old('nomor_surat') }}"
                        placeholder="Contoh: 005/123/DISKOMINFO/2026"
                        required
                    >
                    @error('nomor_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- TANGGAL + SIFAT --}}
                <div class="form-row">

                    <div class="form-group">
                        <label class="form-label">Tanggal Surat</label>
                        <input
                            type="date"
                            name="tanggal_surat"
                            class="form-control"
                            value="{{ old('tanggal_surat', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sifat Surat</label>
                        <select
                            name="sifat_surat"
                            class="form-control"
                            required
                        >
                            <option value="biasa">Biasa</option>
                            <option value="penting">Penting</option>
                            <option value="segera">Segera</option>
                            <option value="rahasia">Rahasia</option>
                        </select>
                    </div>

                </div>

                {{-- LAMPIRAN --}}
                <div class="form-group">
                    <label class="form-label">Lampiran</label>
                    <input
                        type="text"
                        name="lampiran"
                        class="form-control"
                        value="{{ old('lampiran') }}"
                        placeholder="Contoh: 1 (satu) berkas"
                    >
                </div>

                {{-- PERIHAL --}}
                <div class="form-group">
                    <label class="form-label">Perihal</label>
                    <input
                        type="text"
                        name="perihal"
                        class="form-control"
                        value="{{ old('perihal') }}"
                        placeholder="Perihal surat"
                        required
                    >
                </div>

                {{-- TUJUAN + ALAMAT --}}
                <div class="form-row">

                    <div class="form-group">
                        <label class="form-label">Tujuan</label>
                        <input
                            type="text"
                            name="tujuan"
                            class="form-control"
                            value="{{ old('tujuan') }}"
                            placeholder="Nama instansi / penerima"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat Tujuan</label>
                        <input
                            type="text"
                            name="alamat_tujuan"
                            class="form-control"
                            value="{{ old('alamat_tujuan') }}"
                            placeholder="Alamat tujuan"
                        >
                    </div>

                </div>

                {{-- ISI SURAT --}}
                <div class="form-group">
                    <label class="form-label">Isi Surat</label>
                    <textarea
                        name="isi_surat"
                        class="form-control"
                        rows="10"
                        placeholder="Tuliskan isi surat di sini..."
                        required
                    >{{ old('isi_surat') }}</textarea>

                    @error('isi_surat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PENANDATANGAN --}}
                <div class="form-group">
                    <label class="form-label">Penandatangan</label>
                    <input
                        type="text"
                        name="penandatangan"
                        class="form-control"
                        value="{{ old('penandatangan', 'MUHAMMAD FARIJ, S.STP, M. SP') }}"
                        placeholder="Nama pejabat"
                    >
                </div>

                {{-- JABATAN --}}
                <div class="form-group">
                    <label class="form-label">Jabatan Penandatangan</label>
                    <input
                        type="text"
                        name="jabatan_penandatangan"
                        class="form-control"
                        value="{{ old('jabatan_penandatangan', 'KEPALA DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN KABUPATEN ACEH TAMIANG') }}"
                    >
                </div>

                {{-- TEMBUSAN --}}
                <div class="form-group">
                    <label class="form-label">Tembusan</label>
                    <textarea
                        name="tembusan"
                        class="form-control"
                        rows="5"
                        placeholder="Satu tujuan per baris"
                    >{{ old('tembusan') }}</textarea>
                </div>

                {{-- KETERANGAN --}}
                <div class="form-group">
                    <label class="form-label">Keterangan</label>
                    <textarea
                        name="keterangan"
                        class="form-control"
                        rows="3"
                        placeholder="Keterangan tambahan (opsional)"
                    >{{ old('keterangan') }}</textarea>
                </div>

                {{-- STATUS OTOMATIS --}}
                <input type="hidden" name="status" value="draft">

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-cancel"
                    onclick="closeModal()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-save"
                >
                    Buat Surat
                </button>

            </div>

        </form>

    </div>
</div>




<!-- ================= MODAL HAPUS ================= -->

<div
    class="modal-overlay"
    id="modalDelete"
    onclick="closeDeleteModalOutside(event)"
>
    <div class="modal" style="max-width:420px;">

        <div class="modal-header">
            <div class="modal-title">Hapus Surat</div>

            <button
                type="button"
                class="modal-close"
                onclick="closeDeleteModal()"
            >
                ×
            </button>
        </div>

        <div class="modal-body" style="text-align:center;">
            <div style="font-size:34px; margin-bottom:10px;">🗑️</div>

            <div style="font-size:13px; color:#334e63; margin-bottom:6px;">
                Yakin ingin menghapus surat ini?
            </div>

            <div style="font-size:10px; color:#8499aa;">
                Data yang dihapus tidak dapat dikembalikan.
            </div>
        </div>

        <div class="modal-footer">
            <button
                type="button"
                class="btn-cancel"
                onclick="closeDeleteModal()"
            >
                Batal
            </button>

            <form id="deleteForm" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="btn-save"
                    style="background:#dc3d3d;"
                >
                    Ya, Hapus
                </button>
            </form>
        </div>

    </div>
</div>

<script>

    function openDeleteModal(action) {
        document.getElementById('deleteForm').action = action;
        document.getElementById('modalDelete').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.remove('show');
        document.body.style.overflow = '';
    }

    function closeDeleteModalOutside(event) {
        if (event.target === document.getElementById('modalDelete')) {
            closeDeleteModal();
        }
    }


    function openModal() {
        document.getElementById('modalTambah').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('modalTambah').classList.remove('show');
        document.body.style.overflow = '';
    }

    function closeModalOutside(event) {

        if (event.target === document.getElementById('modalTambah')) {
            closeModal();
        }

    }

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeModal();
        }

    });

    @if($errors->any())
        openModal();
    @endif

</script>
@if(isset($suratKeluar))
<div class="modal-overlay">
    <div class="detail-modal">

        <div class="modal-header">
            <h3>Detail Surat Keluar</h3>

            <a href="{{ route('surat-keluar.index') }}" class="modal-close">
                &times;
            </a>
        </div>

        <div class="modal-body">

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Nomor Surat</span>
                    <strong>{{ $suratKeluar->nomor_surat ?? '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal</span>
                    <strong>
                        {{ $suratKeluar->tanggal_surat
                            ? \Carbon\Carbon::parse($suratKeluar->tanggal_surat)->format('d/m/Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Tujuan</span>
                    <strong>{{ $suratKeluar->tujuan ?? '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Perihal</span>
                    <strong>{{ $suratKeluar->perihal ?? '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Sifat Surat</span>
                    <span class="badge sifat-{{ $suratKeluar->sifat_surat }}">
                        {{ ucfirst($suratKeluar->sifat_surat ?? '-') }}
                    </span>
                </div>

                <div class="detail-item">
                    <span>Status Pengiriman</span>
                    <span class="badge status-{{ $suratKeluar->status }}">
                        {{ ucfirst($suratKeluar->status ?? '-') }}
                    </span>
                </div>

            </div>

            {{-- ALUR STATUS --}}
            <div class="section-title">
                Alur Status Surat
            </div>

            <div class="status-flow">

                <div class="flow-step {{ in_array($suratKeluar->status, ['draft','diperiksa','diarsipkan']) ? 'active' : '' }}">
                    <div class="circle">✓</div>
                    <span>Konsep</span>
                </div>

                <div class="flow-line"></div>

                <div class="flow-step {{ in_array($suratKeluar->status, ['diperiksa','diarsipkan']) ? 'active' : '' }}">
                    <div class="circle">✓</div>
                    <span>Diperiksa</span>
                </div>

                <div class="flow-line"></div>

                <div class="flow-step {{ $suratKeluar->status == 'diarsipkan' ? 'active' : '' }}">
                    <div class="circle">✓</div>
                    <span>Diarsipkan</span>
                </div>

            </div>

            {{-- DOKUMEN --}}
            <div class="section-title">
                Dokumen Terlampir
            </div>

            @if($suratKeluar->file_surat)
                <div class="document-box">

                    <div class="document-name">
                        📄
                        <span>
                            {{ basename($suratKeluar->file_surat) }}
                        </span>
                    </div>

                    <a
    href="{{ route('surat-keluar.download', $suratKeluar->id) }}"
    class="download-btn"
>
    ↓ Download
</a>

                </div>
            @else
                <div class="document-empty">
                    Tidak ada dokumen terlampir.
                </div>
            @endif

            {{-- KETERANGAN --}}
            @if($suratKeluar->keterangan)
                <div class="section-title">
                    Keterangan
                </div>

                <div class="keterangan">
                    {{ $suratKeluar->keterangan }}
                </div>
            @endif

        </div>

        <div class="modal-footer">

            <a
                href="{{ route('surat-keluar.index') }}"
                class="btn-tutup"
            >
                Tutup
            </a>

            {{-- EDIT: hanya Operator Bidang untuk surat Draft --}}
            @if(auth()->user()->role_id == 4 && $suratKeluar->status == 'draft')
                <a
                    href="{{ route('surat-keluar.edit', $suratKeluar) }}"
                    class="btn-edit-detail"
                >
                    ✏️ Edit
                </a>
            @endif

            {{-- TEMPLATE SURAT: surat dibuat dari data form --}}
            <a
                href="{{ route('surat-keluar.template', $suratKeluar) }}"
                target="_blank"
                class="btn-cetak"
            >
                📄 Lihat Template Surat
            </a>

            {{-- DOWNLOAD FILE LAMA: tetap dipertahankan jika ada --}}
            @if($suratKeluar->file_surat)
                <a
                    href="{{ asset('storage/' . $suratKeluar->file_surat) }}"
                    target="_blank"
                    class="btn-download-detail"
                >
                    ↓ Download
                </a>
            @endif

        </div>

    </div>
</div>

<style>
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(3, 24, 45, 0.58);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 25px;
}

.detail-modal {
    width: 100%;
    max-width: 680px;
    max-height: 90vh;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #e5eaf0;
}

.modal-header h3 {
    margin: 0;
    color: #062b4f;
    font-size: 18px;
}

.modal-close {
    color: #8a99a8;
    font-size: 24px;
    text-decoration: none;
}

.modal-body {
    padding: 22px 24px;
    overflow-y: auto;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px 35px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.detail-item span:first-child {
    color: #8a99a8;
    font-size: 12px;
}

.detail-item strong {
    color: #123d63;
    font-size: 13px;
    font-weight: 500;
}

.section-title {
    margin-top: 25px;
    margin-bottom: 12px;
    color: #8292a3;
    font-size: 12px;
}

.badge {
    display: inline-flex;
    width: fit-content;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 11px;
}

.sifat-biasa {
    background: #edf2f7;
    color: #536577;
}

.sifat-penting {
    background: #fff1cc;
    color: #a56b00;
}

.sifat-segera {
    background: #ffe1e1;
    color: #c23b3b;
}

.sifat-rahasia {
    background: #eee1ff;
    color: #7543a8;
}

.status-draft {
    background: #edf2f7;
    color: #536577;
}

.status-diperiksa {
    background: #fff1cc;
    color: #a56b00;
}

.status-disetujui {
    background: #e4efff;
    color: #2564a5;
}

.status-dikirim {
    background: #d8f7e8;
    color: #16834d;
}

.status-diarsipkan {
    background: #e8e8e8;
    color: #555;
}

.status-flow {
    display: flex;
    align-items: flex-start;
    margin-top: 15px;
}

.flow-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    min-width: 65px;
}

.flow-step span {
    font-size: 11px;
    color: #8392a2;
}

.circle {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #dce4eb;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
}

.flow-step.active .circle {
    background: #073b6d;
}

.flow-step.active span {
    color: #073b6d;
}

.flow-line {
    height: 2px;
    background: #d8e0e8;
    flex: 1;
    margin-top: 10px;
}

.document-box {
    border: 1px solid #dce5ed;
    border-radius: 7px;
    padding: 13px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.document-name {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #315d83;
    font-size: 12px;
}

.download-btn {
    border: 1px solid #d5dfe8;
    border-radius: 6px;
    padding: 7px 12px;
    color: #315d83;
    text-decoration: none;
    font-size: 11px;
}

.document-empty {
    border: 1px dashed #d5dfe8;
    padding: 14px;
    text-align: center;
    color: #9aa8b5;
    font-size: 12px;
}

.keterangan {
    background: #f7f9fb;
    border-radius: 7px;
    padding: 12px;
    color: #526477;
    font-size: 12px;
}

.modal-footer {
    border-top: 1px solid #e5eaf0;
    padding: 15px 24px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.btn-tutup,
.btn-cetak {
    padding: 9px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
}

.btn-tutup {
    border: 1px solid #d5dfe8;
    color: #456078;
    background: white;
}

.btn-cetak {
    background: #06396b;
    color: white;
}

@media (max-width: 600px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }

    .detail-modal {
        max-height: 95vh;
    }
}
</style>
@endif
</body>
</html>