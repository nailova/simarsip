<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Surat Keluar - SIMARSIP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            color: #16324f;
        }

        .page {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 25px 50px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0 0 7px;
            font-size: 25px;
            color: #082f52;
        }

        .header p {
            margin: 0;
            color: #7b8b9d;
            font-size: 14px;
        }

        .form-card {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(20, 50, 80, 0.05);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #08365d;
            margin-bottom: 22px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf1f5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #344b62;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d8e1eb;
            border-radius: 8px;
            padding: 11px 13px;
            font-size: 14px;
            color: #243b53;
            background: #fff;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #087ee8;
            box-shadow: 0 0 0 3px rgba(8, 126, 232, .08);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .current-file {
            margin-top: 8px;
            padding: 9px 12px;
            background: #f5f8fc;
            border-radius: 7px;
            font-size: 12px;
            color: #64748b;
        }

        .current-file strong {
            color: #334155;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #edf1f5;
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-save {
            background: #087ee8;
            color: white;
        }

        .btn-save:hover {
            background: #066dcc;
        }

        .btn-cancel:hover {
            background: #e5eaf0;
        }

        @media (max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="header">
        <h2>Edit Surat Keluar</h2>
        <p>Perbarui data surat keluar.</p>
    </div>

    <div class="form-card">

        <div class="section-title">
            Informasi Surat
        </div>

        <form action="{{ route('surat-keluar.update', $suratKeluar) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Nomor Agenda</label>
                    <input type="text"
                           name="nomor_agenda"
                           value="{{ old('nomor_agenda', $suratKeluar->nomor_agenda) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Nomor Surat</label>
                    <input type="text"
                           name="nomor_surat"
                           value="{{ old('nomor_surat', $suratKeluar->nomor_surat) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Tanggal Surat</label>
                    <input type="date"
                           name="tanggal_surat"
                           value="{{ old('tanggal_surat', optional($suratKeluar->tanggal_surat)->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Tujuan</label>
                    <input type="text"
                           name="tujuan"
                           value="{{ old('tujuan', $suratKeluar->tujuan) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Alamat Tujuan</label>
                    <input type="text"
                           name="alamat_tujuan"
                           value="{{ old('alamat_tujuan', $suratKeluar->alamat_tujuan) }}">
                </div>

                <div class="form-group">
                    <label>Perihal</label>
                    <input type="text"
                           name="perihal"
                           value="{{ old('perihal', $suratKeluar->perihal) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Sifat Surat</label>
                    <select name="sifat_surat" required>
                        @foreach(['biasa','penting','segera','rahasia'] as $sifat)
                            <option value="{{ $sifat }}"
                                {{ old('sifat_surat', $suratKeluar->sifat_surat) == $sifat ? 'selected' : '' }}>
                                {{ ucfirst($sifat) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Klasifikasi</label>
                    <input type="text"
                           name="klasifikasi"
                           value="{{ old('klasifikasi', $suratKeluar->klasifikasi) }}">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        @foreach(['draft','diperiksa','disetujui','dikirim','diarsipkan'] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', $suratKeluar->status) == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>File Surat</label>
                    <input type="file"
                           name="file_surat"
                           accept=".pdf,.doc,.docx">

                    @if($suratKeluar->file_surat)
                        <div class="current-file">
                            📄 File saat ini:
                            <strong>{{ basename($suratKeluar->file_surat) }}</strong>
                        </div>
                    @endif
                </div>

                <div class="form-group full">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                              rows="4">{{ old('keterangan', $suratKeluar->keterangan) }}</textarea>
                </div>

            </div>

            <div class="actions">

                <a href="{{ route('surat-keluar.index') }}"
                   class="btn btn-cancel">
                    Kembali
                </a>

                <button type="submit"
                        class="btn btn-save">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>