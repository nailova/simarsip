<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - SIMARSIP</title>
</head>

<body>

    <h1>Tambah Pengguna</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama</label>
            <input type="text" name="nama" required>
        </div>

        <br>

        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <br>

        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <br>

        <div>
            <label>No. HP</label>
            <input type="text" name="no_hp">
        </div>

        <br>

        <div>
            <label>Jabatan</label>
            <input type="text" name="jabatan">
        </div>

        <br>

        <div>
            <label>Role</label>
            <select name="role_id" required>
                <option value="">-- Pilih Role --</option>

                @foreach($roles as $role)
                    <option value="{{ $role->id }}">
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Status</label>
            <select name="status" required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        <br>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <div>
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <br>

        <button type="submit">Simpan Pengguna</button>

        <a href="{{ route('users.index') }}">
            Batal
        </a>

    </form>

</body>
</html>