@extends('layouts.app')

@section('content')

<style>
.content{padding:30px}
.page-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px}
.page-heading h1{margin:0;color:#07345c}
.page-heading p{color:#7890a5}
.btn-add{background:#0788e8;color:white;border:0;padding:12px 18px;border-radius:7px;cursor:pointer}
.table-card{background:white;border:1px solid #dce6ef;border-radius:12px;overflow:hidden}
.table-header{padding:20px;border-bottom:1px solid #e5edf4}
.table-header h3{margin:0;color:#07345c}
.table-header p{margin:6px 0;color:#7890a5}
table{width:100%;border-collapse:collapse}
th,td{padding:14px;text-align:left;border-bottom:1px solid #edf1f5}
th{background:#f7fafc;color:#42627d;font-size:13px}
td{color:#334e68}
.modal{display:none;position:fixed;inset:0;background:#0006;align-items:center;justify-content:center}
.modal-box{background:white;width:450px;padding:25px;border-radius:12px}
.modal-box h2{color:#07345c;margin-top:0}
.modal-box input{width:100%;padding:11px;margin:6px 0;border:1px solid #ccd9e5;border-radius:6px;box-sizing:border-box}
</style>

<div class="content">

    <div class="page-heading">
        <div>
            <h1>Data Pegawai</h1>
            <p>Kelola data pegawai untuk digunakan dalam pembuatan SPT.</p>
        </div>

        <button class="btn-add" onclick="openModal()">
            + Tambah Pegawai
        </button>
    </div>

    @if(session('success'))
        <div style="background:#e8f7ef;padding:12px;border-radius:7px;margin-bottom:20px">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <div class="table-header">
            <h3>Daftar Pegawai</h3>
            <p>Data pegawai yang tersedia dalam sistem.</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Golongan</th>
                    <th>Unit Kerja</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pegawais as $pegawai)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pegawai->nip }}</td>
                        <td>{{ $pegawai->nama }}</td>
                        <td>{{ $pegawai->jabatan }}</td>
                        <td>{{ $pegawai->golongan ?? '-' }}</td>
                        <td>{{ $pegawai->unit_kerja ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:35px">
                            Belum ada data pegawai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<div class="modal" id="pegawaiModal">
    <div class="modal-box">
        <h2>Tambah Pegawai</h2>

        <form action="{{ route('pegawai.store') }}" method="POST">
            @csrf

            <input name="nip" placeholder="NIP" required>
            <input name="nama" placeholder="Nama Pegawai" required>
            <input name="jabatan" placeholder="Jabatan" required>
            <input name="golongan" placeholder="Golongan">
            <input name="unit_kerja" placeholder="Unit Kerja">

            <button class="btn-add" type="submit">Simpan Pegawai</button>
            <button type="button" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
function openModal(){
    document.getElementById('pegawaiModal').style.display='flex';
}
function closeModal(){
    document.getElementById('pegawaiModal').style.display='none';
}
</script>

@endsection