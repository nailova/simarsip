<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - SIMARSIP</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
/* FIX SIDEBAR */
.sidebar {
    z-index: 100;
}

.admin-user {
    margin-top: auto;
    padding: 18px 16px;
    border-top: 1px solid rgba(255,255,255,.08);
}

.admin-box {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 34px;
    height: 34px;
    min-width: 34px;
    border-radius: 50%;
    background: #0d8cff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
}

.admin-info {
    min-width: 0;
}

.admin-info strong {
    display: block;
    color: white;
    font-size: 12px;
    white-space: nowrap;
}

.admin-info span {
    display: block;
    color: #8fa4c2;
    font-size: 10px;
    margin-top: 3px;
}

/* CONTENT FIX */
.main {
    margin-left: 250px;
    width: calc(100% - 250px);
    min-height: 100vh;
}

.content {
    padding: 28px;
}

/* AGAR TABEL TIDAK TERLALU MELEBAR */
.table-card {
    width: 100%;
}

th,
td {
    white-space: nowrap;
}

/* MODAL LEBIH RAPI */
.modal-box {
    width: 420px;
    max-width: calc(100% - 30px);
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

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #071b3a;
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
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
            font-size: 19px;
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
            color: #cbd8eb;
            text-decoration: none;
            font-size: 13px;
        }

        .menu a:hover,
        .menu a.active {
            background: #173c64;
            color: white;
        }

        .icon {
            width: 18px;
            text-align: center;
        }

        /* CONTENT */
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .page-title h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .page-title p {
            font-size: 12px;
            color: #8794a8;
        }

        .btn-primary {
            border: none;
            background: #07376d;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #0b4b91;
        }

        /* CARDS ROLE */
        .role-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }

        .role-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
        }

        .role-card .number {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .role-card .label {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
        }

        .administrator .label {
            background: #dcecff;
            color: #1764ad;
        }

        .operator .label {
            background: #d8f8e9;
            color: #16815a;
        }

        .pimpinan .label {
            background: #eee1ff;
            color: #7438c0;
        }

        /* SEARCH */
        .search-box {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 14px;
        }

        .search-box input {
            width: 260px;
            padding: 10px 13px;
            border: 1px solid #dce3ec;
            border-radius: 6px;
            font-size: 12px;
            outline: none;
        }

        /* TABLE */
        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            color: #66758a;
            font-size: 10px;
            font-weight: 600;
            text-align: left;
            padding: 13px;
        }

        td {
            padding: 13px;
            border-top: 1px solid #edf1f5;
            font-size: 11px;
        }

        .user-name {
            font-weight: 600;
        }

        .username {
            color: #7d899b;
        }

        .badge {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
        }

        .badge-admin {
            background: #dcecff;
            color: #1764ad;
        }

        .badge-operator {
            background: #d8f8e9;
            color: #16815a;
        }

        .badge-pimpinan {
            background: #eee1ff;
            color: #7438c0;
        }

        .badge-aktif {
            background: #d8f8e9;
            color: #16815a;
        }

        .badge-nonaktif {
            background: #ffe1e1;
            color: #d72c2c;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .action-btn {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background: #f1f5f9;
        }

        .action-btn.edit {
            color: #f59e0b;
        }

        .action-btn.delete {
            color: #ef4444;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(7, 27, 58, .55);
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            width: 420px;
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(0,0,0,.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            font-size: 16px;
        }

        .close {
            border: none;
            background: none;
            font-size: 20px;
            cursor: pointer;
            color: #8794a8;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 38px;
            border: 1px solid #dce3ec;
            border-radius: 6px;
            padding: 0 11px;
            font-size: 11px;
            outline: none;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 20px;
        }

        .btn-cancel {
            padding: 10px 15px;
            border: 1px solid #dce3ec;
            background: white;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    <main class="main">

        <div class="topbar">
            <div class="breadcrumb">
                Dashboard &nbsp;›&nbsp; <span>Manajemen Pengguna</span>
            </div>
        </div>

        <div class="content">

            <div class="page-header">
                <div class="page-title">
                    <h1>Manajemen Pengguna</h1>
                    <p>Kelola akun dan hak akses pengguna sistem</p>
                </div>

                <button class="btn-primary" onclick="openModal()">
                    + Tambah Pengguna
                </button>
            </div>

            {{-- ROLE CARDS --}}
            <div class="role-cards">

                <div class="role-card administrator">
                    <div class="number">
                        {{ $users->where('role.name', 'Administrator')->count() }}
                    </div>
                    <span class="label">Administrator</span>
                </div>

                <div class="role-card operator">
                    <div class="number">
                        {{ $users->where('role.name', 'Operator')->count() }}
                    </div>
                    <span class="label">Operator</span>
                </div>

                <div class="role-card pimpinan">
                    <div class="number">
                        {{ $users->where('role.name', 'Pimpinan')->count() }}
                    </div>
                    <span class="label">Pimpinan</span>
                </div>

            </div>

            {{-- SEARCH --}}
            <div class="search-box">
                <input type="text" placeholder="Cari nama atau username...">
            </div>

            {{-- TABLE --}}
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <span class="user-name">{{ $user->nama }}</span>
                                </td>

                                <td class="username">
                                    {{ $user->username }}
                                </td>

                                <td>
                                    @if($user->role)
                                        <span class="badge
                                            @if(strtolower($user->role->name) == 'administrator') badge-admin
                                            @elseif(strtolower($user->role->name) == 'operator') badge-operator
                                            @else badge-pimpinan
                                            @endif">
                                            {{ $user->role->name }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge {{ $user->status == 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>

                                <td>-</td>

                                <td>
                                    <div class="actions">
                                        <button class="action-btn edit">✎</button>
                                        <button class="action-btn">◉</button>
                                        <button class="action-btn delete">♜</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;">
                                    Belum ada pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </main>
</div>

{{-- MODAL TAMBAH PENGGUNA --}}
<div class="modal" id="userModal">

    <div class="modal-box">

        <div class="modal-header">
            <h2>Tambah Pengguna</h2>
            <button class="close" onclick="closeModal()">×</button>
        </div>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama beserta gelar" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="username.login" required>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Role</label>
                    <select name="role_id" required>
                        <option value="">Pilih Role</option>

                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">
                    Batal
                </button>

                <button type="submit" class="btn-primary">
                    Tambah Pengguna
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    function openModal() {
        document.getElementById('userModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('userModal').classList.remove('show');
    }

    document.getElementById('userModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>

</body>
</html>