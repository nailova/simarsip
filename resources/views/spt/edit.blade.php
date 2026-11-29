<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit SPT - SIMARSIP</title>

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

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 200px;
            height: 100vh;
            background: #071b3a;
            color: white;
            padding: 22px 11px;
            z-index: 1000;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 8px 30px;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #0b82e6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 15px;
            font-weight: bold;
        }

        .logo-text strong {
            font-size: 15px;
            color: white;
        }

        .logo-text span {
            display: block;
            font-size: 7px;
            color: #8fa8c4;
            margin-top: 2px;
        }

        .menu-title {
            font-size: 8px;
            color: #6e89a8;
            margin: 5px 9px 9px;
            text-transform: uppercase;
        }

        .menu {
            margin-bottom: 24px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 11px;
            margin-bottom: 3px;
            border-radius: 7px;
            color: #d9e5f1;
            text-decoration: none;
            font-size: 11px;
        }

        .menu a:hover {
            background: rgba(255,255,255,.06);
        }

        .menu a.active {
            background: #0788e8;
            color: white;
        }

        /* CONTENT */
        .main {
            margin-left: 200px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e1e7ef;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 25px;
        }

        .profile {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #0788e8;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: bold;
        }

        .content {
            padding: 28px 25px;
        }

        .breadcrumb {
            font-size: 10px;
            color: #7890a8;
            margin-bottom: 20px;
        }

        .breadcrumb span {
            color: #0788e8;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 20px;
            color: #06345b;
            margin-bottom: 5px;
        }

        .page-header p {
            font-size: 10px;
            color: #7890a8;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border: 1px solid #dce4ed;
            border-radius: 9px;
            max-width: 900px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        input,
        textarea,
        select {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px 11px;
            font-size: 11px;
            color: #334155;
            outline: none;
            background: white;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #0788e8;
        }

        textarea {
            resize: vertical;
            min-height: 75px;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
            margin-top: 5px;
        }

        .btn {
            padding: 10px 17px;
            border-radius: 6px;
            border: none;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel {
            background: white;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .btn-primary {
            background: #06345b;
            color: white;
        }

        .btn-primary:hover {
            background: #052b4c;
        }

        @media(max-width:700px) {
            .sidebar {
                width: 170px;
            }

            .main {
                margin-left: 170px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo-area">
            <div class="logo-icon">▣</div>

            <div class="logo-text">
                <strong>SIMARSIP</strong>
                <span>Administrasi Surat</span>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <div class="menu">
            <a href="{{ url('/dashboard') }}">▦ &nbsp; Dashboard</a>
            <a href="#">▣ &nbsp; Surat Masuk</a>
            <a href="#">➤ &nbsp; Surat Keluar</a>

            <a href="{{ route('spt.index') }}" class="active">
                ▤ &nbsp; SPT
            </a>

            <a href="#">▱ &nbsp; Arsip</a>
        </div>

        <div class="menu-title">ADMINISTRASI</div>

        <div class="menu">
            <a href="#">⌁ &nbsp; Laporan</a>
            <a href="#">♟ &nbsp; Manajemen Pengguna</a>
            <a href="#">⚙ &nbsp; Pengaturan</a>
        </div>

    </aside>


    <!-- MAIN -->
    <main class="main">

        <div class="topbar">
            <div class="profile">AD</div>
        </div>

        <div class="content">

            <div class="breadcrumb">
                Dashboard &nbsp;›&nbsp;
                SPT &nbsp;›&nbsp;
                <span>Edit SPT</span>
            </div>

            <div class="page-header">
                <h2>Edit Surat Perintah Tugas</h2>
                <p>Perbarui informasi surat perintah tugas</p>
            </div>


            <div class="form-card">

                <form action="{{ route('spt.update', $spt->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- NOMOR + TANGGAL -->
                    <div class="form-row">

                        <div class="form-group">
                            <label>Nomor SPT</label>

                            <input
                                type="text"
                                name="nomor_spt"
                                value="{{ old('nomor_spt', $spt->nomor_spt) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Tanggal SPT</label>

                            <input
                                type="date"
                                name="tanggal_spt"
                                value="{{ old('tanggal_spt', $spt->tanggal_spt) }}"
                                required
                            >
                        </div>

                    </div>


                    <!-- DASAR -->
                    <div class="form-group">

                        <label>Dasar SPT</label>

                        <input
                            type="text"
                            name="dasar_spt"
                            value="{{ old('dasar_spt', $spt->dasar_spt) }}"
                            placeholder="Surat Keputusan / Peraturan dasar penugasan"
                        >

                    </div>


                    <!-- MAKSUD -->
                    <div class="form-group">

                        <label>Maksud / Perintah Tugas</label>

                        <textarea
                            name="maksud_tugas"
                            rows="3"
                            required
                        >{{ old('maksud_tugas', $spt->maksud_tugas) }}</textarea>

                    </div>


                    <!-- TEMPAT -->
                    <div class="form-group">

                        <label>Tempat Tugas</label>

                        <input
                            type="text"
                            name="tempat_tugas"
                            value="{{ old('tempat_tugas', $spt->tempat_tugas) }}"
                            placeholder="Alamat / lokasi tugas"
                            required
                        >

                    </div>


                    <!-- TANGGAL MULAI + SELESAI -->
                    <div class="form-row">

                        <div class="form-group">

                            <label>Tanggal Mulai</label>

                            <input
                                type="date"
                                name="tanggal_mulai"
                                value="{{ old('tanggal_mulai', $spt->tanggal_mulai) }}"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label>Tanggal Selesai</label>

                            <input
                                type="date"
                                name="tanggal_selesai"
                                value="{{ old('tanggal_selesai', $spt->tanggal_selesai) }}"
                                required
                            >

                        </div>

                    </div>


                    <!-- STATUS -->
                    <div class="form-group">

                        <label>Status</label>

                        <select name="status">

                            <option value="Draft"
                                {{ old('status', $spt->status) == 'Draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="Aktif"
                                {{ old('status', $spt->status) == 'Aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="Selesai"
                                {{ old('status', $spt->status) == 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                            <option value="Dibatalkan"
                                {{ old('status', $spt->status) == 'Dibatalkan' ? 'selected' : '' }}>
                                Dibatalkan
                            </option>

                        </select>

                    </div>


                    <!-- KETERANGAN -->
                    <div class="form-group">

                        <label>Keterangan</label>

                        <textarea
                            name="keterangan"
                            rows="3"
                            placeholder="Catatan tambahan (opsional)"
                        >{{ old('keterangan', $spt->keterangan) }}</textarea>

                    </div>


                    <!-- BUTTON -->
                    <div class="form-footer">

                        <a
                            href="{{ route('spt.index') }}"
                            class="btn btn-cancel"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</body>
</html>