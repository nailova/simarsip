@extends('layouts.app')

@section('content')

<div style="padding:30px; background:#f4f7fb; min-height:100vh;">

    <div style="max-width:900px; margin:auto; background:white; padding:30px; border-radius:12px;">

        <h2 style="margin-bottom:5px;">Buat Surat Keluar</h2>

        <p style="color:#8492a6; font-size:13px; margin-bottom:25px;">
            Isi data surat, kemudian sistem akan membuat template surat secara otomatis.
        </p>

        <form action="{{ route('surat-keluar.store') }}" method="POST">
            @csrf

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">

                <div>
                    <label>Nomor Surat</label>
                    <input type="text" name="nomor_surat"
                           value="{{ old('nomor_surat') }}" required>
                </div>

                <div>
                    <label>Tanggal Surat</label>
                    <input type="date" name="tanggal_surat"
                           value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
                </div>

                <div>
                    <label>Sifat Surat</label>
                    <select name="sifat_surat" required>
                        <option value="">Pilih Sifat</option>
                        <option value="biasa">Biasa</option>
                        <option value="penting">Penting</option>
                        <option value="segera">Segera</option>
                        <option value="rahasia">Rahasia</option>
                    </select>
                </div>

                <div>
                    <label>Lampiran</label>
                    <input type="text" name="lampiran"
                           value="{{ old('lampiran') }}"
                           placeholder="Contoh: 1 (satu) berkas">
                </div>

                <div style="grid-column:1 / -1;">
                    <label>Perihal</label>
                    <input type="text" name="perihal"
                           value="{{ old('perihal') }}" required>
                </div>

                <div>
                    <label>Tujuan</label>
                    <input type="text" name="tujuan"
                           value="{{ old('tujuan') }}" required>
                </div>

                <div>
                    <label>Alamat Tujuan</label>
                    <input type="text" name="alamat_tujuan"
                           value="{{ old('alamat_tujuan') }}">
                </div>

            </div>

            <div style="margin-top:20px;">
                <label>Isi Surat</label>
                <textarea name="isi_surat" rows="10"
                          placeholder="Tuliskan isi surat di sini..." required>{{ old('isi_surat') }}</textarea>
            </div>

            <div style="margin-top:20px;">
                <label>Penandatangan</label>
                <input type="text" name="penandatangan"
                       value="{{ old('penandatangan', 'MUHAMMAD FARIJ, S.STP, M. SP') }}"
                       placeholder="Nama pejabat">
            </div>

            <div style="margin-top:15px;">
                <label>Jabatan Penandatangan</label>
                <input type="text" name="jabatan_penandatangan"
                       value="{{ old('jabatan_penandatangan', 'KEPALA DINAS KOMUNIKASI INFORMATIKA DAN PERSANDIAN KABUPATEN ACEH TAMIANG') }}">
            </div>

            <div style="margin-top:20px;">
                <label>Tembusan</label>
                <textarea name="tembusan" rows="5"
                          placeholder="Satu tujuan per baris">{{ old('tembusan') }}</textarea>
            </div>

            <div style="margin-top:20px;">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
            </div>

            <div style="margin-top:25px; display:flex; gap:10px;">

                <a href="{{ route('surat-keluar.index') }}"
                   style="padding:10px 18px; border:1px solid #d5dee9;
                          border-radius:6px; text-decoration:none; color:#536273;">
                    Kembali
                </a>

                <button type="submit"
                        style="padding:10px 20px; border:0; border-radius:6px;
                               background:#087ee8; color:white; cursor:pointer;">
                    Buat Surat
                </button>

            </div>

        </form>

    </div>

</div>

<style>
    label {
        display:block;
        font-size:12px;
        font-weight:600;
        color:#34495e;
        margin-bottom:6px;
    }

    input, select, textarea {
        width:100%;
        box-sizing:border-box;
        border:1px solid #d7e0ea;
        border-radius:6px;
        padding:9px 10px;
        font-size:12px;
        outline:none;
    }

    input:focus, select:focus, textarea:focus {
        border-color:#087ee8;
        box-shadow:0 0 0 2px rgba(8,126,232,.08);
    }

    textarea {
        resize:vertical;
    }
</style>

@endsection