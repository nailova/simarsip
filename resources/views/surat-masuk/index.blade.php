<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Surat Masuk - SIMARSIP</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>
        /* ==============================
   MODAL DETAIL SURAT
   ============================== */

.view-modal {
    width: 620px;
    max-width: 95%;
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.25);
    animation: viewModalShow .2s ease-out;
}

@keyframes viewModalShow {
    from {
        opacity: 0;
        transform: translateY(12px) scale(.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.view-modal-header {
    padding: 18px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #edf1f5;
}

.view-modal-header h3 {
    margin: 0;
    font-size: 15px;
    color: #102a43;
    font-weight: 700;
}

.view-modal-header span {
    display: block;
    margin-top: 4px;
    font-size: 9px;
    color: #8795a8;
}

.view-modal-header button {
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 7px;
    background: #f3f6fa;
    color: #718096;
    font-size: 20px;
    cursor: pointer;
    transition: .2s;
}

.view-modal-header button:hover {
    background: #ffe8e8;
    color: #df4141;
}

.view-modal-body {
    padding: 22px;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.detail-item {
    padding: 13px 14px;
    border: 1px solid #e5ebf2;
    border-radius: 9px;
    background: #f9fbfd;
}

.detail-item.full {
    grid-column: 1 / -1;
}

.detail-item label,
.file-detail label {
    display: block;
    margin-bottom: 6px;
    font-size: 9px;
    color: #8492a6;
    font-weight: 600;
}

.detail-item strong {
    display: block;
    font-size: 11px;
    color: #183b56;
    font-weight: 600;
}

.file-detail {
    margin-top: 18px;
}

.file-button {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 13px;
    border-radius: 7px;
    background: #087ee8;
    color: white;
    text-decoration: none;
    font-size: 10px;
    font-weight: 600;
    transition: .2s;
}

.file-button:hover {
    background: #066bc5;
}

.view-modal-footer {
    padding: 13px 22px;
    border-top: 1px solid #edf1f5;
    display: flex;
    justify-content: flex-end;
}

.view-modal-footer button {
    padding: 8px 16px;
    border: 1px solid #d8e1eb;
    border-radius: 7px;
    background: white;
    color: #536477;
    font-size: 10px;
    cursor: pointer;
}
.view-modal-footer {
    gap: 8px;
    align-items: center;
}

.view-btn {
    height: 32px;
    padding: 0 13px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    text-decoration: none;
    font-family: inherit;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s ease;
}

.view-btn-edit {
    background: #fff7e6;
    color: #c28100;
    border: 1px solid #f1d79c;
}

.view-btn-download {
    background: #e8f7f1;
    color: #0b9c6c;
    border: 1px solid #bce7d5;
}

.view-btn-close {
    background: #f4f7fa;
    color: #536477;
    border: 1px solid #d8e1eb;
}

.view-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.97);
}

.view-modal-footer button:hover {
    background: #f4f7fa;
}
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #172033;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
        SIDEBAR
        ========================= */

        .sidebar {
            width: 250px;
            background: #071b3a;
            color: white;
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
        }

        .logo-area {
            height: 76px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 22px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: linear-gradient(135deg, #0d8cff, #0870df);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-text strong {
            display: block;
            font-size: 16px;
        }

        .logo-text span {
            font-size: 9px;
            color: #9fb1cc;
        }

        .menu-title {
            font-size: 10px;
            color: #6680a5;
            font-weight: 600;
            letter-spacing: 1px;
            margin: 25px 18px 9px;
        }

        .menu {
            padding: 0 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 42px;
            padding: 0 14px;
            margin-bottom: 4px;
            border-radius: 7px;
            color: #aebed5;
            text-decoration: none;
            font-size: 12px;
        }

        .menu a:hover,
        .menu a.active {
            background: #263b5d;
            color: white;
        }

        .icon {
            width: 18px;
            text-align: center;
        }

        .admin-user {
            margin-top: auto;
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .admin-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,.05);
            border-radius: 9px;
            padding: 10px;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #078cff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
        }

        .admin-info strong {
            display: block;
            font-size: 10px;
        }

        .admin-info span {
            font-size: 8px;
            color: #91a5c2;
        }

        /* =========================
           MAIN
        ========================= */

        .main {
    flex: 1;
    min-width: 0;
    min-height: 100vh;
    margin-left: 250px;
}
        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e5eaf1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .top-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .hamburger {
            color: #718096;
        }

        .page-title {
            font-size: 13px;
            font-weight: 600;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-top {
            width: 210px;
            height: 36px;
            border: 1px solid #dce3ec;
            border-radius: 6px;
            padding: 0 13px;
            font-size: 11px;
            outline: none;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .profile-info strong {
            display: block;
            font-size: 10px;
        }

        .profile-info span {
            font-size: 8px;
            color: #8491a5;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            padding: 18px 25px 25px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-heading h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .page-heading p {
            font-size: 11px;
            color: #8290a4;
        }

        .btn-add {
            background: #063b6f;
            color: white;
            border: none;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-add:hover {
            background: #075a9f;
        }

        /* =========================
           FILTER
        ========================= */

        .filter-card {
            background: white;
            border: 1px solid #e3e8ef;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 16px;
        }

        .filter {
            display: flex;
            gap: 10px;
        }

        .search-input,
        .filter select {
            height: 38px;
            border: 1px solid #dce3ec;
            border-radius: 6px;
            padding: 0 12px;
            font-size: 10px;
            outline: none;
            background: white;
        }

        .search-input {
            width: 300px;
        }

        .filter select {
            width: 150px;
        }

        /* =========================
           TABLE
        ========================= */

        .table-card {
            background: white;
            border: 1px solid #e3e8ef;
            border-radius: 9px;
            overflow: hidden;
        }

        .table-header {
            padding: 16px 18px;
            border-bottom: 1px solid #edf0f4;
        }

        .table-header h3 {
            font-size: 12px;
        }
        .table-scroll {
    width: 100%;
    overflow-x: auto;
}

.table-scroll::-webkit-scrollbar {
    height: 7px;
}

.table-scroll::-webkit-scrollbar-track {
    background: #f1f5f9;
}

.table-scroll::-webkit-scrollbar-thumb {
    background: #c5d3e1;
    border-radius: 10px;
}

.table-scroll table {
    min-width: 1050px;
}

        .table-header p {
            margin-top: 3px;
            color: #8995a7;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background: #edf4fb !important;
            color: #234b70 !important;
            font-size: 8px;
            font-weight: 700;
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid #d9e5f0;
        }

        td {
            padding: 12px 14px;
            border-top: 1px solid #e8eef5;
            font-size: 9px;
            color: #526a80;
            vertical-align: middle;
            background: #ffffff;
        }

        tbody tr:hover td {
            background: #f7fbff;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        td strong {
            color: #27364c;
            font-size: 9px;
        }

        /* =========================
           STATUS
        ========================= */

        .status {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 7px;
            font-weight: 600;
        }

        .status-diterima {
            background: #e2f0ff;
            color: #1782dc;
        }

        .status-diproses {
            background: #fff2cf;
            color: #d89500;
        }

        .status-didiposisi {
            background: #eee8ff;
            color: #7653d6;
        }

        .status-diarsipkan {
            background: #dff8ed;
            color: #0b9c6c;
        }
        .actions {
            width: 100%;
            min-width: 210px;
            display: flex;
            flex-wrap: nowrap;
            gap: 6px;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .actions a,
        .actions button {
            width: 30px !important;
            height: 30px !important;
            min-width: 30px !important;
            max-width: 30px !important;
            padding: 0 !important;
            margin: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: none !important;
            border-radius: 7px !important;
            font-size: 12px !important;
            line-height: 1 !important;
            cursor: pointer !important;
            flex: 0 0 30px !important;
        }

        .actions .action {
            transition: transform .2s, background .2s, color .2s;
        }

        .actions .action-view {
            background: #e8f2ff !important;
            color: #1875c1 !important;
        }

        .actions .action-view:hover {
            background: #cfe5ff !important;
            color: #125e9c !important;
            transform: translateY(-1px);
        }

        .actions .action-edit {
            background: #fff2d7 !important;
            color: #c28100 !important;
        }

        .actions .action-edit:hover {
            background: #ffe5ad !important;
            color: #9b6500 !important;
            transform: translateY(-1px);
        }

        .actions .action-download {
            background: #dff8ed !important;
            color: #0b9c6c !important;
        }

        .actions .action-download:hover {
            background: #c2f0dc !important;
            color: #087752 !important;
            transform: translateY(-1px);
        }

        .actions .action-disposisi {
            background: #eee8ff !important;
            color: #7653d6 !important;
        }

        .actions .action-disposisi:hover {
            background: #ddd2ff !important;
            color: #5d3fc0 !important;
            transform: translateY(-1px);
        }

        .actions .action-delete {
            background: #ffe7e7 !important;
            color: #d23e3e !important;
        }

        .actions .action-delete:hover {
            background: #ffd0d0 !important;
            color: #b52c2c !important;
            transform: translateY(-1px);
        }

        table th:last-child,
        table td:last-child {
            width: 220px !important;
            min-width: 220px !important;
            text-align: center !important;
        }

.empty {
            text-align: center;
            padding: 45px 20px;
            color: #8a96a8;
            font-size: 11px;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 15px;
            font-size: 10px;
        }

        .alert-success {
            background: #e5f8ef;
            color: #087b53;
        }

        /* =====================================================
        MODAL TAMBAH SURAT MASUK
        ===================================================== */

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(7, 20, 40, 0.52);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            width: 360px;
            max-width: 100%;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .22);
            overflow: hidden;
            animation: modalShow .18s ease-out;
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            height: 54px;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #edf0f4;
        }

        .modal-header h2 {
            font-size: 13px;
            color: #102a43;
            font-weight: 700;
        }

        .modal-close {
            width: 25px;
            height: 25px;
            border: 0;
            background: transparent;
            color: #8b98a9;
            font-size: 18px;
            cursor: pointer;
        }

        .modal-body {
            padding: 16px;
        }

        .modal-form-group {
            margin-bottom: 12px;
        }

        .modal-form-group label {
            display: block;
            font-size: 9px;
            color: #34495e;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .modal-form-group input,
        .modal-form-group select {
            width: 100%;
            height: 30px;
            border: 1px solid #d7e0ea;
            border-radius: 6px;
            padding: 0 10px;
            font-family: inherit;
            font-size: 9px;
            color: #34495e;
            outline: none;
            background: white;
        }

        .modal-form-group input:focus,
        .modal-form-group select:focus {
            border-color: #087ee8;
            box-shadow: 0 0 0 2px rgba(8,126,232,.08);
        }

        .modal-two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        /* UPLOAD */

        .upload-area {
            width: 100%;
            min-height: 76px;
            border: 1px dashed #cbd9e8;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            background: #fbfdff;
        }

        .upload-area:hover {
            border-color: #087ee8;
            background: #f7fbff;
        }

        .upload-content {
            color: #8ba0b7;
            font-size: 8px;
            line-height: 1.6;
        }

        .upload-icon {
            display: block;
            font-size: 18px;
            margin-bottom: 2px;
            color: #9ab0c6;
        }

        .file-name {
            margin-top: 5px;
            color: #087ee8;
            font-size: 8px;
            word-break: break-all;
        }

        #file_surat {
            display: none;
        }

        /* MODAL FOOTER */

        .modal-footer {
            padding: 12px 16px;
            border-top: 1px solid #edf0f4;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .btn-cancel,
        .btn-save {
            height: 32px;
            padding: 0 14px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 9px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-cancel {
            background: white;
            color: #506176;
            border: 1px solid #d7e0ea;
        }

        .btn-save {
            background: #087ee8;
            color: white;
            border: 1px solid #087ee8;
        }

        .btn-save:hover {
            background: #066dcc;
        }

        /* ERROR */

        .form-error {
            margin-top: 4px;
            color: #df4141;
            font-size: 8px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 70px;
            }

            .logo-text,
            .menu-title,
            .menu a span:not(.icon),
            .admin-info {
                display: none;
            }

            .logo-area {
                justify-content: center;
                padding: 0;
            }

            .menu a {
                justify-content: center;
            }

        .main {
    margin-left: 250px !important;
    width: calc(100% - 250px) !important;
    min-height: 100vh;
    position: relative;
    top: 0;
}

            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 850px;
            }
        }
        .btn-download {
    background: #e0f2fe;
    color: #0284c7;
}

.btn-download:hover {
    background: #bae6fd;
}

        @media (max-width: 600px) {
            .modal {
                width: 100%;
            }

            .content {
                padding: 15px;
            }

            .filter {
                flex-wrap: wrap;
            }

            .search-input {
                width: 100%;
            }

        }
    
        @media (max-width: 900px) {
            .actions {
                min-width: 210px;
            }

            table th:last-child,
            table td:last-child {
                width: 220px !important;
                min-width: 220px !important;
            }
        }
        .confirm-modal {
    width: 400px;
    max-width: 90%;
    background: #fff;
    border-radius: 18px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
}

.confirm-icon {
    width: 55px;
    height: 55px;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: #eaf4ff;
    color: #1976d2;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    font-weight: 600;
}

.confirm-modal h3 {
    margin: 0 0 8px;
    font-size: 20px;
    color: #172b4d;
}

.confirm-modal p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}

.confirm-footer {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 25px;
}

    </style>
</head>

<body>

<div class="layout">

    
@include('layouts.sidebar')

    {{-- =====================================================
        MAIN
    ====================================================== --}}

    <main class="main">

        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="top-left">

                <div class="hamburger">☰</div>

                <div class="page-title">
                    Surat Masuk
                </div>

            </div>

            <div class="top-right">

                <input
                    type="text"
                    class="search-top"
                    placeholder="⌕  Cari dokumen..."
                >

                <div>♧</div>

                <div class="profile">

                    <div class="avatar">AD</div>

                    <div class="profile-info">
                        <strong>Admin SIMARSIP</strong>
                        <span>Administrator</span>
                    </div>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}

        <section class="content">

            <div class="page-heading">

                <div>
                    <h1>Surat Masuk</h1>

                    <p>
                        Kelola dan arsipkan seluruh surat yang masuk.
                    </p>
                </div>

                {{-- TOMBOL BUKA MODAL --}}
                <button
                    type="button"
                    class="btn-add"
                    onclick="openModal()"
                >
                    + Tambah Surat Masuk
                </button>

            </div>


            {{-- SUCCESS MESSAGE --}}

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif


            {{-- FILTER --}}

            <div class="filter-card">

                <form
                    method="GET"
                    action="{{ route('surat-masuk.index') }}"
                    class="filter"
                >

                    <input
                        type="text"
                        name="search"
                        class="search-input"
                        placeholder="Cari nomor, pengirim, atau perihal..."
                        value="{{ request('search') }}"
                    >

                    <select name="status">

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="diterima"
                            {{ request('status') == 'diterima' ? 'selected' : '' }}
                        >
                            Diterima
                        </option>

                        <option
                            value="diproses"
                            {{ request('status') == 'diproses' ? 'selected' : '' }}
                        >
                            Diproses
                        </option>

                        <option
                            value="didisposisi"
                            {{ request('status') == 'didisposisi' ? 'selected' : '' }}
                        >
                            Didisposisi
                        </option>

                        <option
                            value="diarsipkan"
                            {{ request('status') == 'diarsipkan' ? 'selected' : '' }}
                        >
                            Diarsipkan
                        </option>

                    </select>

                    <button
                        type="submit"
                        class="btn-add"
                    >
                        Cari
                    </button>

                </form>

            </div>


            {{-- TABLE --}}

            <div class="table-card">

                <div class="table-header">

                    <h3>
                        Daftar Surat Masuk
                    </h3>

                    <p>
                        Data surat masuk yang tersimpan dalam sistem.
                    </p>

                </div>


                @if($suratMasuk->count() > 0)
<div class="table-scroll">
                    <table>

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Tanggal Surat</th>
                                <th>Tanggal Diterima</th>
                                <th>Pengirim</th>
                                <th>Perihal</th>
                                <th>Sifat</th>
                                <th>Status</th>
                        <th style="width: 185px; text-align:center;">Aksi</th>
                            </tr>

                        </thead>


                        <tbody>

                            @foreach($suratMasuk as $surat)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $surat->nomor_surat }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $surat->tanggal_surat?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $surat->tanggal_diterima?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $surat->pengirim }}
                                    </td>

                                    <td>
                                        {{ $surat->perihal }}
                                    </td>

                                    <td>
                                        {{ ucfirst($surat->sifat_surat ?? '-') }}
                                    </td>

                                    <td>

                                        @if($surat->status === 'diterima')

                                            <span class="status status-diterima">
                                                Diterima
                                            </span>

                                        @elseif($surat->status === 'diproses')

                                            <span class="status status-diproses">
                                                Diproses
                                            </span>

                                        @elseif($surat->status === 'didisposisi')

                                            <span class="status status-didiposisi">
                                                Didisposisi
                                            </span>

                                        @elseif($surat->status === 'diarsipkan')

                                            <span class="status status-diarsipkan">
                                                Diarsipkan
                                            </span>

                                        @else

                                            <span class="status">
                                                {{ $surat->status }}
                                            </span>

                                        @endif

                                    </td>


                        <td style="width:185px;">
<div class="actions">

    {{-- LIHAT --}}
    <button
        type="button"
        class="action action-view"
        title="Lihat"
        onclick="openViewModal({{ $surat->id }}); return false;"
    >
        👁
    </button>

    

    
   
    @if($surat->status_pimpinan === 'belum_dikirim')
    <form
    id="formKirimPimpinan"
    action="{{ route('surat-masuk.kirim-pimpinan', $surat) }}"
    method="POST"
        style="display:inline;"
        onsubmit="return confirmKirimPimpinan({{ $surat->id }})"
    >
        @csrf

        <button
            type="submit"
            class="action action-view"
            title="Kirim ke Pimpinan"
        >
            👨‍💼
        </button>
    </form>
@endif
    <button
    type="button"
    class="action action-disposisi"
    title="Disposisi"
    onclick="confirmDisposisi(
        {{ $surat->id }},
        '{{ addslashes($surat->nomor_surat) }}',
        '{{ addslashes($surat->perihal) }}'
    )"
>
    ↗
</button>
{{-- ARSIP --}}
<form
    action="{{ route('surat-masuk.arsip', $surat) }}"
    method="POST"
    onsubmit="return confirm('Arsipkan surat ini?')"
    style="display:inline;"
>
    @csrf
    @method('PATCH')

    <button
        type="submit"
        class="action action-download"
        title="Arsipkan"
    >
        🗄
    </button>
</form>
    {{-- HAPUS --}}
    <form
        action="{{ route('surat-masuk.destroy', $surat) }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin menghapus surat ini?')"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="action action-delete"
            title="Hapus"
        >
            🗑
        </button>
    </form>

</div>
</td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
</div>

                @else

                    <div class="empty">
                        Belum ada data surat masuk.
                    </div>

                @endif

            </div>

        </section>

    </main>

</div>


{{-- =========================================================
     MODAL TAMBAH SURAT MASUK
========================================================= --}}

<div
    class="modal-overlay"
    id="modalTambahSurat"
    onclick="closeModalOutside(event)"
>

    <div
        class="modal"
        onclick="event.stopPropagation()"
    >

        {{-- HEADER MODAL --}}

        <div class="modal-header">

            <h2>
                Tambah Surat Masuk
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal()"
            >
                ×
            </button>

        </div>


        {{-- FORM --}}

        <form
            action="{{ route('surat-masuk.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <div class="modal-body">

                {{-- NOMOR AGENDA
                     Database NOT NULL.
                     Dibuat otomatis dan tidak perlu ditampilkan
                     karena tidak ada di desain Figma.
                --}}

                <input
                    type="hidden"
                    name="nomor_agenda"
                    id="nomor_agenda"
                    value="{{ old('nomor_agenda', 'AG-' . date('YmdHis')) }}"
                >


                {{-- TANGGAL DITERIMA
                     Database NOT NULL.
                     Default hari ini.
                --}}

                <input
                    type="hidden"
                    name="tanggal_diterima"
                    value="{{ old('tanggal_diterima', date('Y-m-d')) }}"
                >


                {{-- NOMOR SURAT --}}

                <div class="modal-form-group">

                    <label for="nomor_surat">
                        Nomor Surat
                    </label>

                    <input
                        type="text"
                        id="nomor_surat"
                        name="nomor_surat"
                        value="{{ old('nomor_surat') }}"
                        placeholder="SM/2025/VI/009"
                        required
                    >

                    @error('nomor_surat')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- TANGGAL SURAT --}}

                <div class="modal-form-group">

                    <label for="tanggal_surat">
                        Tanggal Surat
                    </label>

                    <input
                        type="date"
                        id="tanggal_surat"
                        name="tanggal_surat"
                        value="{{ old('tanggal_surat') }}"
                        required
                    >

                    @error('tanggal_surat')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- ASAL SURAT / PENGIRIM --}}

                <div class="modal-form-group">

                    <label for="pengirim">
                        Asal Surat
                    </label>

                    <input
                        type="text"
                        id="pengirim"
                        name="pengirim"
                        value="{{ old('pengirim') }}"
                        placeholder="Nama instansi pengirim"
                        required
                    >

                    @error('pengirim')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- PERIHAL --}}

                <div class="modal-form-group">

                    <label for="perihal">
                        Perihal
                    </label>

                    <input
                        type="text"
                        id="perihal"
                        name="perihal"
                        value="{{ old('perihal') }}"
                        placeholder="Perihal surat"
                        required
                    >

                    @error('perihal')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- SIFAT + STATUS --}}

                <div class="modal-two-column">

                    {{-- SIFAT SURAT --}}

                    <div class="modal-form-group">

                        <label for="sifat_surat">
                            Sifat Surat
                        </label>

                        <select
                            id="sifat_surat"
                            name="sifat_surat"
                            required
                        >

                            <option value="biasa"
                                {{ old('sifat_surat', 'biasa') == 'biasa' ? 'selected' : '' }}>
                                Biasa
                            </option>

                            <option value="penting"
                                {{ old('sifat_surat') == 'penting' ? 'selected' : '' }}>
                                Penting
                            </option>

                            <option value="segera"
                                {{ old('sifat_surat') == 'segera' ? 'selected' : '' }}>
                                Segera
                            </option>

                            <option value="rahasia"
                                {{ old('sifat_surat') == 'rahasia' ? 'selected' : '' }}>
                                Rahasia
                            </option>

                        </select>

                        @error('sifat_surat')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- STATUS --}}

                    <div class="modal-form-group">

                        <label for="status">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                        >

                            <option value="diterima"
                                {{ old('status', 'diterima') == 'diterima' ? 'selected' : '' }}>
                                Diterima
                            </option>

                            <option value="diproses"
                                {{ old('status') == 'diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="didisposisi"
                                {{ old('status') == 'didisposisi' ? 'selected' : '' }}>
                                Didisposisi
                            </option>

                            <option value="diarsipkan"
                                {{ old('status') == 'diarsipkan' ? 'selected' : '' }}>
                                Diarsipkan
                            </option>

                        </select>

                        @error('status')
                            <div class="form-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>


                {{-- UPLOAD DOKUMEN --}}

                <div class="modal-form-group">

                    <label>
                        Upload Dokumen
                    </label>

                    <label
                        for="file_surat"
                        class="upload-area"
                    >

                        <div class="upload-content">

                            <span class="upload-icon">
                                ⇧
                            </span>

                            <div>
                                Klik atau seret file PDF ke sini
                            </div>

                            <div>
                                Maksimal 5MB
                            </div>

                            <div
                                class="file-name"
                                id="fileName"
                            ></div>

                        </div>

                    </label>

                    <input
                        type="file"
                        id="file_surat"
                        name="file_surat"
                        accept=".pdf,.doc,.docx"
                    >

                    @error('file_surat')
                        <div class="form-error">
                            {{ $message }}
                        </div>
                    @enderror
<div id="fileSizeError" class="form-error" style="display:none;">
    Ukuran file terlalu besar. Maksimal 5MB.
</div>
                </div>

            </div>


            {{-- FOOTER MODAL --}}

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
                    Simpan Surat
                </button>

            </div>

        </form>

    </div>

</div>


<script>

    /*
    |--------------------------------------------------------------------------
    | MODAL
    |--------------------------------------------------------------------------
    */

    function openModal() {

        const modal = document.getElementById('modalTambahSurat');

        modal.classList.add('show');

        document.body.style.overflow = 'hidden';
    }


    function closeModal() {

        const modal = document.getElementById('modalTambahSurat');

        modal.classList.remove('show');

        document.body.style.overflow = '';
    }


    function closeModalOutside(event) {

        if (event.target === document.getElementById('modalTambahSurat')) {

            closeModal();

        }

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE UNTUK MENUTUP MODAL
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            closeModal();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | NAMA FILE
    |--------------------------------------------------------------------------
    */

    const fileInput = document.getElementById('file_surat');

    const fileName = document.getElementById('fileName');


    const fileSizeError = document.getElementById('fileSizeError');

fileInput.addEventListener('change', function() {
    fileSizeError.style.display = 'none';
    fileName.textContent = '';

    if (this.files.length > 0) {
        const file = this.files[0];
        const maxSize = 5 * 1024 * 1024; // 5MB

        if (file.size > maxSize) {
            fileSizeError.style.display = 'block';
            this.value = '';
            return;
        }

        fileName.textContent = file.name;
    }
});


    /*
    |--------------------------------------------------------------------------
    | BUKA MODAL OTOMATIS JIKA VALIDASI LARAVEL GAGAL
    |--------------------------------------------------------------------------
    */

    @if($errors->any())

        openModal();

    @endif

</script>

{{-- MODAL LIHAT SURAT --}}
<div id="viewModal" class="modal-overlay">
    <div class="view-modal">

        <div class="view-modal-header">
            <div>
                <h3>Detail Surat Masuk</h3>
                <span>Informasi lengkap surat yang tersimpan</span>
            </div>

            <button type="button" onclick="closeViewModal()">×</button>
        </div>

        <div class="view-modal-body">

            <div class="detail-grid">

                <div class="detail-item">
                    <label>Nomor Surat</label>
                    <strong id="view_nomor">-</strong>
                </div>

                <div class="detail-item">
                    <label>Tanggal Surat</label>
                    <strong id="view_tanggal">-</strong>
                </div>

                <div class="detail-item">
                    <label>Tanggal Diterima</label>
                    <strong id="view_diterima">-</strong>
                </div>

                <div class="detail-item">
                    <label>Pengirim</label>
                    <strong id="view_pengirim">-</strong>
                </div>

                <div class="detail-item full">
                    <label>Perihal</label>
                    <strong id="view_perihal">-</strong>
                </div>

                <div class="detail-item">
                    <label>Sifat Surat</label>
                    <strong id="view_sifat">-</strong>
                </div>

                <div class="detail-item">
                    <label>Status</label>
                    <span id="view_status" class="status"></span>
                </div>

            </div>

            <div class="file-detail">
                <label>File Surat</label>
                <a id="view_download"
                href="#"
                target="_blank"
                class="file-button">
                    📄 Lihat File Surat
                </a>
            </div>

        </div>

    <div class="view-modal-footer">

    <a id="view_edit" class="view-btn view-btn-edit">
        ✎ Edit
    </a>

    <a id="view_download"
       href="#"
       target="_blank"
       class="view-btn view-btn-download">
        ↓ Unduh
    </a>

    <button
        type="button"
        class="view-btn view-btn-close"
        onclick="closeViewModal()"
    >
        Tutup
    </button>

</div>

    

    </div>
</div>



</script>

{{-- =========================================================
    MODAL DISPOSISI
========================================================= --}}
<div id="disposisiModal" class="modal-overlay">
    <div class="modal" onclick="event.stopPropagation()">

        <div class="modal-header">
            <h2>Disposisi Surat</h2>
            <button type="button" class="modal-close" onclick="closeDisposisiModal()">×</button>
        </div>

        <form id="formDisposisi" method="POST">
            @csrf

            <div class="modal-body">

                <div class="modal-form-group">
                    <label for="disposisi_nomor">Nomor Surat</label>
                    <input type="text" id="disposisi_nomor" readonly>
                </div>

                <div class="modal-form-group">
                    <label for="disposisi_perihal">Perihal</label>
                    <input type="text" id="disposisi_perihal" readonly>
                </div>

            <div class="modal-form-group">
    <label>Bidang Tujuan</label>
   <input type="text" id="bidang_tujuan" name="bidang_tujuan" readonly>
</div>

                <div class="modal-form-group">
    <label>Arahan Pimpinan</label>
    <textarea
        id="arahan"
        name="arahan"
        rows="4"
        readonly
        style="width:100%; border:1px solid #d7e0ea; border-radius:6px; padding:10px; font-family:inherit; font-size:9px; resize:none;"
    ></textarea>
</div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeDisposisiModal()">
                    Batal
                </button>
                <button type="submit" class="btn-save">
                    Teruskan ke Bidang
                </button>
            </div>
        </form>

    </div>
</div>
{{-- MODAL KONFIRMASI DISPOSISI --}}
<div id="confirmDisposisiModal" class="modal-overlay">
    <div class="confirm-modal" onclick="event.stopPropagation()">

        <div class="confirm-icon">
            ↗
        </div>

        <h3>Konfirmasi Disposisi</h3>

        <p>Apakah yakin mengirim disposisi?</p>

        <div class="confirm-footer">
            <button
                type="button"
                class="btn-cancel"
                onclick="closeConfirmDisposisi()"
            >
                Batal
            </button>

            <button
                type="button"
                class="btn-save"
                onclick="lanjutDisposisi()"
            >
                Ya, Lanjut
            </button>
        </div>

    </div>
</div>

<script>
    const suratMasukData = @json($suratMasuk->keyBy('id'));

    function openViewModal(id) {
        const surat = suratMasukData[id];
        if (!surat) return;
        document.getElementById('view_edit').href =
    '/surat-masuk/' + id + '/edit';

        document.getElementById('view_nomor').textContent = surat.nomor_surat ?? '-';
        document.getElementById('view_tanggal').textContent = surat.tanggal_surat ?? '-';
        document.getElementById('view_diterima').textContent = surat.tanggal_diterima ?? '-';
        document.getElementById('view_pengirim').textContent = surat.pengirim ?? '-';
        document.getElementById('view_perihal').textContent = surat.perihal ?? '-';
        document.getElementById('view_sifat').textContent = surat.sifat_surat ?? '-';
        document.getElementById('view_status').textContent = surat.status ?? '-';

        const fileButton = document.getElementById('view_download');

        if (surat.file_surat) {
            fileButton.href = '/storage/' + surat.file_surat;
            fileButton.style.display = 'inline-flex';
        } else {
            fileButton.style.display = 'none';
        }

        document.getElementById('viewModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeViewModal() {
        document.getElementById('viewModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.getElementById('viewModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeViewModal();
        }
    });

    function openDisposisiModal(id, nomor, perihal) {
        document.getElementById('disposisi_nomor').value = nomor;
        document.getElementById('disposisi_perihal').value = perihal;
const surat = suratMasukData[id];

document.getElementById('bidang_tujuan').value =
    surat.bidang_tujuan ?? '-';

document.getElementById('arahan').value =
    surat.arahan_pimpinan ?? '-';
        document.getElementById('formDisposisi').action =
            '/surat-masuk/' + id + '/disposisi';

        document.getElementById('disposisiModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDisposisiModal() {
        document.getElementById('disposisiModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.getElementById('disposisiModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDisposisiModal();
        }
    });

    let disposisiData = {};

    function confirmDisposisi(id, nomor, perihal) {
        disposisiData = {
            id: id,
            nomor: nomor,
            perihal: perihal
        };

        document.getElementById('confirmDisposisiModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeConfirmDisposisi() {
        document.getElementById('confirmDisposisiModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    function lanjutDisposisi() {
        closeConfirmDisposisi();

        openDisposisiModal(
            disposisiData.id,
            disposisiData.nomor,
            disposisiData.perihal
        );
    }
</script>
{{-- MODAL KONFIRMASI KIRIM PIMPINAN --}}
<div id="confirmPimpinanModal" class="modal-overlay">
    <div class="confirm-modal" onclick="event.stopPropagation()">

        <div class="confirm-icon">
            👨‍💼
        </div>

        <h3>Konfirmasi Kirim</h3>

        <p>Apakah yakin mengirim surat ini ke pimpinan?</p>

        <div class="confirm-footer">
            <button
                type="button"
                class="btn-cancel"
                onclick="closeConfirmPimpinan()"
            >
                Batal
            </button>

            <button
                type="button"
                class="btn-save"
                onclick="lanjutKirimPimpinan()"
            >
                Ya, Lanjut
            </button>
        </div>

    </div>
</div>
<script>
let pimpinanId = null;

function confirmKirimPimpinan(id) {
    pimpinanId = id;
    document.getElementById('confirmPimpinanModal').classList.add('show');
    return false;
}

function closeConfirmPimpinan() {
    document.getElementById('confirmPimpinanModal').classList.remove('show');
}

function lanjutKirimPimpinan() {
    const form = document.getElementById('formKirimPimpinan');

    if (form) {
        form.submit();
    }
}
</script>


</body>
</html>
