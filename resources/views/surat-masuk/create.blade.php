<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Surat Masuk - SIMARSIP</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            color: #102a43;
        }

        /* BACKGROUND DASHBOARD */
        .page-bg {
            position: fixed;
            inset: 0;
            background: #eef3f8;
        }

        /* OVERLAY */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 10;
        }

        /* MODAL */
        .modal {
            width: 100%;
            max-width: 360px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }

        /* HEADER */
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 17px 18px 14px;
            border-bottom: 1px solid #edf2f7;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #102a43;
        }

        .close-btn {
            border: none;
            background: transparent;
            color: #94a3b8;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            padding: 0;
        }

        .close-btn:hover {
            color: #334155;
        }

        /* BODY */
        .modal-body {
            padding: 16px;
        }

        .form-group {
            margin-bottom: 13px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 10px;
            font-weight: 600;
            color: #334155;
        }

        input,
        select,
        textarea {
            width: 100%;
            height: 30px;
            padding: 0 10px;
            border: 1px solid #d8e1eb;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 10px;
            outline: none;
            font-family: Arial, Helvetica, sans-serif;
        }

        input::placeholder,
        textarea::placeholder {
            color: #9aa9b8;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #0b7ee5;
            box-shadow: 0 0 0 2px rgba(11, 126, 229, 0.08);
        }

        textarea {
            height: 70px;
            padding-top: 8px;
            resize: vertical;
        }

        /* FILE UPLOAD */
        .upload-box {
            position: relative;
            height: 76px;
            border: 1px dashed #cbd8e5;
            border-radius: 7px;
            background: #fbfdff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
        }

        .upload-box:hover {
            border-color: #1683e8;
            background: #f8fbff;
        }

        .upload-content {
            pointer-events: none;
        }

        .upload-icon {
            width: 20px;
            height: 20px;
            margin: 0 auto 4px;
            color: #a5b8cc;
            font-size: 18px;
        }

        .upload-text {
            font-size: 9px;
            color: #9aa9b8;
            line-height: 1.5;
        }

        .upload-text span {
            color: #8fa5bb;
        }

        #file_surat {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .selected-file {
            margin-top: 5px;
            font-size: 9px;
            color: #087fe5;
            display: none;
        }

        /* ERROR */
        .error {
            margin-top: 4px;
            color: #dc2626;
            font-size: 9px;
        }

        /* FOOTER */
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 13px 16px 16px;
            border-top: 1px solid #edf2f7;
        }

        .btn {
            height: 30px;
            padding: 0 14px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel {
            background: #ffffff;
            color: #475569;
            border: 1px solid #d6dee8;
        }

        .btn-cancel:hover {
            background: #f8fafc;
        }

        .btn-save {
            background: #062f63;
            color: #ffffff;
            border: 1px solid #062f63;
        }

        .btn-save:hover {
            background: #052650;
        }

        @media (max-width: 500px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .modal {
                max-width: 360px;
            }
        }
    </style>
</head>

<body>

    <div class="page-bg"></div>

    <div class="overlay">

        <div class="modal">

            {{-- HEADER --}}
            <div class="modal-header">
                <h2>Tambah Surat Masuk</h2>

                <a
                    href="{{ route('surat-masuk.index') }}"
                    class="close-btn"
                    title="Tutup"
                >
                    ×
                </a>
            </div>

            {{-- FORM --}}
            <form
                action="{{ route('surat-masuk.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="modal-body">

                    {{-- NOMOR SURAT --}}
                    <div class="form-group">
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
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- TANGGAL SURAT --}}
                    <div class="form-group">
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
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- TANGGAL DITERIMA --}}
                    {{-- Tidak ditampilkan karena mengikuti desain Figma.
                         Nilainya otomatis menggunakan tanggal hari ini. --}}
                    <input
                        type="hidden"
                        name="tanggal_diterima"
                        value="{{ old('tanggal_diterima', date('Y-m-d')) }}"
                    >


                    {{-- PENGIRIM --}}
                    <div class="form-group">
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
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- PERIHAL --}}
                    <div class="form-group">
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
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- SIFAT + STATUS --}}
                    <div class="form-row">

                        <div class="form-group">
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
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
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
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    {{-- FILE SURAT --}}
                    <div class="form-group">
                        <label for="file_surat">
                            Upload Dokumen
                        </label>

                        <div class="upload-box">

                            <input
                                type="file"
                                id="file_surat"
                                name="file_surat"
                                accept=".pdf,.doc,.docx"
                            >

                            <div class="upload-content">

                                <div class="upload-icon">
                                    ⇧
                                </div>

                                <div class="upload-text">
                                    Klik atau seret file PDF ke sini<br>
                                    <span>Maksimal 5MB</span>
                                </div>

                            </div>

                        </div>

                        <div
                            id="selected-file"
                            class="selected-file"
                        ></div>

                        @error('file_surat')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- FIELD DATABASE TAMBAHAN
                         Tidak ditampilkan agar desain tetap sesuai Figma. --}}

                    <input
                        type="hidden"
                        name="nomor_agenda"
                        value="{{ old('nomor_agenda') }}"
                    >

                    <input
                        type="hidden"
                        name="alamat_pengirim"
                        value="{{ old('alamat_pengirim') }}"
                    >

                    <input
                        type="hidden"
                        name="klasifikasi"
                        value="{{ old('klasifikasi') }}"
                    >

                    <input
                        type="hidden"
                        name="keterangan"
                        value="{{ old('keterangan') }}"
                    >

                </div>


                {{-- FOOTER --}}
                <div class="modal-footer">

                    <a
                        href="{{ route('surat-masuk.index') }}"
                        class="btn btn-cancel"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-save"
                    >
                        Simpan Surat
                    </button>

                </div>

            </form>

        </div>

    </div>


    <script>
        const fileInput = document.getElementById('file_surat');
        const selectedFile = document.getElementById('selected-file');

        fileInput.addEventListener('change', function () {

            if (this.files.length > 0) {

                selectedFile.style.display = 'block';
                selectedFile.textContent =
                    'File dipilih: ' + this.files[0].name;

            } else {

                selectedFile.style.display = 'none';
                selectedFile.textContent = '';

            }

        });
    </script>

</body>
</html>