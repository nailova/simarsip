@extends('layouts.app')

@section('content')

@include('layouts.sidebar')
@if(auth()->user()->role_id == 5)
    <div style="
        background:#eaf4ff;
        border:1px solid #cfe5ff;
        color:#075ca8;
        padding:12px 16px;
        border-radius:8px;
        margin-bottom:18px;
        font-size:12px;">
        Anda login sebagai Pimpinan. Berikut disposisi yang ditujukan kepada Anda.
    </div>
@endif
<style>
    body {
        margin: 0;
        background: #f3f7fb;
        font-family: 'Inter', Arial, sans-serif;
        color: #102a43;
    }

    .main-content {
        margin-left: 225px;
        min-height: 100vh;
    }

    .topbar {
        height: 76px;
        background: white;
        border-bottom: 1px solid #e5edf5;
        display: flex;
        align-items: center;
        padding: 0 28px;
        justify-content: space-between;
    }

    .page-title {
        font-size: 13px;
        font-weight: 600;
    }

    .user-info {
        font-size: 11px;
        font-weight: 600;
    }

    .content {
        padding: 28px;
    }

    .heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .heading h1 {
        margin: 0;
        font-size: 23px;
        color: #071f3d;
    }

    .heading p {
        margin: 5px 0 0;
        color: #7890aa;
        font-size: 11px;
    }

    .card {
        background: white;
        border: 1px solid #e1e9f1;
        border-radius: 10px;
        overflow: hidden;
    }

    .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #edf1f5;
    }

    .card-header strong {
        font-size: 13px;
    }

    .card-header span {
        display: block;
        font-size: 10px;
        color: #8a9caf;
        margin-top: 4px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f7fafd;
        color: #71849a;
        font-size: 9px;
        font-weight: 600;
        text-align: left;
        padding: 13px 15px;
        border-bottom: 1px solid #e8eef4;
    }

    td {
        padding: 15px;
        font-size: 10px;
        border-bottom: 1px solid #edf1f5;
        color: #496075;
    }

    td strong {
        color: #15395b;
        font-size: 10px;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 8px;
        background: #fff3d6;
        color: #b87900;
    }

    .btn-proses {
        border: none;
        background: #0788f5;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 9px;
        cursor: pointer;
    }

    .btn-proses:hover {
        background: #0574d1;
    }

    .empty {
        padding: 40px;
        text-align: center;
        color: #8a9caf;
        font-size: 11px;
    }
</style>

<div class="main-content">

    <div class="topbar">
        <div class="page-title">
            ☰ &nbsp; Disposisi
        </div>

        <div class="user-info">
            {{ auth()->user()->nama ?? 'Pengguna' }}
        </div>
    </div>

    <div class="content">

        <div class="heading">
            <div>
                <h1>Disposisi Masuk</h1>
                <p>Kelola surat dan arahan disposisi dari pimpinan.</p>
            </div>
        </div>

        <div class="card">

            <div class="card-header">
                <strong>Daftar Disposisi</strong>
                <span>Surat yang membutuhkan tindak lanjut.</span>
            </div>

            @if($disposisis->count())

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Surat</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th>Tujuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($disposisis as $key => $disposisi)

                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>
                                    <strong>
                                        {{ $disposisi->suratMasuk->nomor_surat ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $disposisi->suratMasuk->pengirim ?? '-' }}
                                </td>

                                <td>
                                    {{ $disposisi->suratMasuk->perihal ?? '-' }}
                                </td>

                                <td>
                                    {{ $disposisi->bidang_tujuan }}
                                </td>

                                <td>
                                    <span class="status">
                                        {{ ucfirst($disposisi->status) }}
                                    </span>
                                </td>

                                <td>
                                <a href="{{ route('disposisi.show', $disposisi->id) }}"
class="btn-proses">
    Proses
</a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="empty">
                    Belum ada disposisi masuk.
                </div>

            @endif

        </div>

    </div>

</div>

@endsection