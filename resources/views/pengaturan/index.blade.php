<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - SIMARSIP</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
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

        /* MAIN */
        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e4eaf2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8290a5;
        }

        .breadcrumb span {
            color: #172033;
            font-weight: 600;
        }

        .content {
            padding: 28px;
        }

        .page-header {
            margin-bottom: 14px;
        }

        .page-header h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .page-header p {
            font-size: 12px;
            color: #8794a8;
        }

        /* TABS */
        .tabs {
            display: flex;
            width: fit-content;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 3px;
            margin-bottom: 12px;
        }

        .tab {
            border: none;
            background: transparent;
            padding: 9px 15px;
            border-radius: 6px;
            font-size: 11px;
            color: #607087;
            cursor: pointer;
        }

        .tab.active {
            background: #07376d;
            color: white;
            font-weight: 600;
        }

        /* PANEL */
        .panel {
            display: none;
            width: 448px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
        }

        .panel.active {
            display: block;
        }

        .panel-title {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-size: 9px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            height: 36px;
            border: 1px solid #d8e1eb;
            border-radius: 6px;
            padding: 0 10px;
            font-size: 10px;
            color: #27364a;
            outline: none;
            background: #f8fafc;
        }

        .form-group input:focus {
            border-color: #0d8cff;
            background: white;
        }

        .btn-primary {
            border: none;
            background: #07376d;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            float: right;
            margin-top: 4px;
        }

        .btn-primary:hover {
            background: #0b4b91;
        }

        /* NOTIFICATION */
        .setting-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 0;
            border-bottom: 1px solid #edf1f5;
        }

        .setting-row:last-child {
            border-bottom: none;
        }

        .setting-name {
            font-size: 10px;
            font-weight: 600;
        }

        .setting-desc {
            font-size: 8px;
            color: #91a0b4;
            margin-top: 3px;
        }

        /* SWITCH */
        .switch {
            position: relative;
            width: 30px;
            height: 17px;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            inset: 0;
            background: #dce4ed;
            border-radius: 20px;
            cursor: pointer;
        }

        .slider:before {
            content: "";
            position: absolute;
            width: 13px;
            height: 13px;
            left: 2px;
            top: 2px;
            background: white;
            border-radius: 50%;
            transition: .2s;
        }

        .switch input:checked + .slider {
            background: #07376d;
        }

        .switch input:checked + .slider:before {
            transform: translateX(13px);
        }

        /* PASSWORD INFO */
        .password-info {
            background: #fff8df;
            border: 1px solid #f5df9b;
            color: #bd7a00;
            padding: 9px;
            border-radius: 6px;
            font-size: 8px;
            margin-top: 4px;
        }

        .clearfix {
            clear: both;
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    <main class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <div class="breadcrumb">
                Dashboard &nbsp;›&nbsp; <span>Pengaturan</span>
            </div>
        </div>

        <div class="content">

            {{-- HEADER --}}
            <div class="page-header">
                <h1>Pengaturan</h1>
                <p>Konfigurasi sistem dan preferensi aplikasi</p>
            </div>

            {{-- TABS --}}
            <div class="tabs">
                <button class="tab active" onclick="showTab('profil', this)">
                    Profil Instansi
                </button>

                <button class="tab" onclick="showTab('notifikasi', this)">
                    Notifikasi
                </button>

                <button class="tab" onclick="showTab('keamanan', this)">
                    Keamanan
                </button>
                <button class="tab" onclick="showTab('pegawai', this)">
    Manajemen Pegawai
</button>
            </div>


                {{-- PROFIL INSTANSI --}}
<div class="panel active" id="profil">

    <div class="panel-title">
        Informasi Instansi
    </div>

    <form action="{{ route('pengaturan.profil') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Instansi</label>
            <input type="text"
                   name="nama_instansi"
                   value="{{ $pengaturan->nama_instansi ?? '' }}"
                   placeholder="Nama instansi"
                   required>
        </div>

        <div class="form-group">
            <label>Singkatan</label>
            <input type="text"
                name="singkatan"
                value="{{ $pengaturan->singkatan ?? '' }}"
                placeholder="Contoh: Diskominfosandi">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text"
                name="alamat"
                value="{{ $pengaturan->alamat ?? '' }}"
                placeholder="Alamat instansi">
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text"
                name="telepon"
                value="{{ $pengaturan->telepon ?? '' }}"
                placeholder="Nomor telepon">
        </div>

        <div class="form-group">
            <label>Email Resmi</label>
            <input type="email"
                name="email"
                value="{{ $pengaturan->email ?? '' }}"
                placeholder="Email resmi">
        </div>

        <div class="form-group">
            <label>Website</label>
            <input type="text"
                name="website"
                value="{{ $pengaturan->website ?? '' }}"
                placeholder="Website">
        </div>

        <button type="submit" class="btn-primary">
            Simpan Perubahan
        </button>

        <div class="clearfix"></div>
    </form>

</div>

     {{-- NOTIFIKASI --}}
<div class="panel" id="notifikasi">

    <div class="panel-title">
        Pengaturan Notifikasi
    </div>

    <form action="{{ route('pengaturan.notifikasi.update') }}" method="POST">
        @csrf

        <div class="setting-row">
            <div>
                <div class="setting-name">Surat masuk baru</div>
                <div class="setting-desc">
                    Notifikasi ketika ada surat masuk yang diterima
                </div>
            </div>

            <label class="switch">
                <input type="checkbox"
                       name="notif_surat_masuk"
                       {{ ($pengaturan->notif_surat_masuk ?? true) ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <div class="setting-row">
            <div>
                <div class="setting-name">Disposisi surat</div>
                <div class="setting-desc">
                    Notifikasi ketika surat didisposisikan
                </div>
            </div>

            <label class="switch">
                <input type="checkbox"
                       name="notif_disposisi"
                       {{ ($pengaturan->notif_disposisi ?? true) ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <div class="setting-row">
            <div>
                <div class="setting-name">SPT disetujui</div>
                <div class="setting-desc">
                    Notifikasi ketika SPT mendapat persetujuan
                </div>
            </div>

            <label class="switch">
                <input type="checkbox"
                       name="notif_spt"
                       {{ ($pengaturan->notif_spt ?? false) ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <div class="setting-row">
            <div>
                <div class="setting-name">Laporan bulanan</div>
                <div class="setting-desc">
                    Pengingat pembuatan laporan bulanan
                </div>
            </div>

            <label class="switch">
                <input type="checkbox"
                       name="notif_laporan"
                       {{ ($pengaturan->notif_laporan ?? true) ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <button type="submit" class="btn-primary">
            Simpan Perubahan
        </button>

        <div class="clearfix"></div>
    </form>

</div>           
            {{-- KEAMANAN --}}
            <div class="panel" id="keamanan">

                <div class="panel-title">
                    Ubah Password
                </div>

                <div class="form-group">
                    <label>Password Saat Ini</label>
                    <input type="password" placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" placeholder="••••••••">
                </div>

                <div class="password-info">
                    Password minimal 8 karakter, mengandung huruf besar,
                    huruf kecil, dan angka.
                </div>

                <button class="btn-primary">
                    Simpan Password
                </button>

                <div class="clearfix"></div>
            </div>
{{-- MANAJEMEN PEGAWAI --}}
<div class="panel" id="pegawai" style="width: 700px;">

    <div class="panel-title">
        Manajemen Pegawai
    </div>

    <form action="{{ route('pegawai.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" placeholder="Masukkan NIP" required>
        </div>

        <div class="form-group">
            <label>Nama Pegawai</label>
            <input type="text" name="nama" placeholder="Nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" placeholder="Jabatan" required>
        </div>

        <div class="form-group">
            <label>Golongan</label>
            <input type="text" name="golongan" placeholder="Golongan">
        </div>

        <div class="form-group">
            <label>Unit Kerja</label>
            <input type="text" name="unit_kerja" placeholder="Unit kerja">
        </div>

        <button type="submit" class="btn-primary">
            + Tambah Pegawai
        </button>

        <div class="clearfix"></div>
    </form>

    <div style="margin-top:25px;">

        <div class="panel-title">
            Daftar Pegawai
        </div>

        <table style="width:100%; border-collapse:collapse; font-size:10px;">
            <thead>
                <tr style="background:#f4f7fb;">
                    <th style="padding:10px; text-align:left;">NIP</th>
                    <th style="padding:10px; text-align:left;">Nama</th>
                    <th style="padding:10px; text-align:left;">Jabatan</th>
                    <th style="padding:10px; text-align:left;">Golongan</th>
                    <th style="padding:10px; text-align:left;">Unit Kerja</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pegawai as $p)
                    <tr>
                        <td style="padding:10px; border-bottom:1px solid #edf1f5;">
                            {{ $p->nip }}
                        </td>
                        <td style="padding:10px; border-bottom:1px solid #edf1f5;">
                            {{ $p->nama }}
                        </td>
                        <td style="padding:10px; border-bottom:1px solid #edf1f5;">
                            {{ $p->jabatan }}
                        </td>
                        <td style="padding:10px; border-bottom:1px solid #edf1f5;">
                            {{ $p->golongan ?? '-' }}
                        </td>
                        <td style="padding:10px; border-bottom:1px solid #edf1f5;">
                            {{ $p->unit_kerja ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:20px; text-align:center; color:#91a0b4;">
                            Belum ada data pegawai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>
        </div>

    </main>
</div>

<script>
    function showTab(tabId, button) {

        document.querySelectorAll('.panel').forEach(function(panel) {
            panel.classList.remove('active');
        });

        document.querySelectorAll('.tab').forEach(function(tab) {
            tab.classList.remove('active');
        });

        document.getElementById(tabId).classList.add('active');
        button.classList.add('active');
    }
</script>

</body>
</html>