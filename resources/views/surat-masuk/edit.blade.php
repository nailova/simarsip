<div class="edit-modal-overlay" id="editModalOverlay">
    <div class="edit-modal">

        {{-- HEADER --}}
        <div class="edit-modal-header">
            <div>
                <h2>Edit Surat Masuk</h2>
                <p>Perbarui informasi surat masuk.</p>
            </div>

            <button type="button"
                    class="edit-close-btn"
                    onclick="closeEditModal()">
                &times;
            </button>
        </div>

        {{-- FORM --}}
        <form action="{{ route('surat-masuk.update', $suratMasuk->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Data yang tidak ditampilkan di desain Figma --}}
            <input type="hidden"
                   name="nomor_agenda"
                   value="{{ old('nomor_agenda', $suratMasuk->nomor_agenda) }}">

            <input type="hidden"
                   name="tanggal_diterima"
                   value="{{ old('tanggal_diterima', $suratMasuk->tanggal_diterima) }}">

            <input type="hidden"
                   name="alamat_pengirim"
                   value="{{ old('alamat_pengirim', $suratMasuk->alamat_pengirim) }}">

            <input type="hidden"
                   name="klasifikasi"
                   value="{{ old('klasifikasi', $suratMasuk->klasifikasi) }}">

            <input type="hidden"
                   name="keterangan"
                   value="{{ old('keterangan', $suratMasuk->keterangan) }}">

            <div class="edit-form-body">

                {{-- NOMOR SURAT --}}
                <div class="edit-form-group">
                    <label for="edit_nomor_surat">
                        Nomor Surat
                    </label>

                    <input type="text"
                           id="edit_nomor_surat"
                           name="nomor_surat"
                           value="{{ old('nomor_surat', $suratMasuk->nomor_surat) }}"
                           placeholder="Contoh: SM/2025/VI/009"
                           required>

                    @error('nomor_surat')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TANGGAL SURAT --}}
                <div class="edit-form-group">
                    <label for="edit_tanggal_surat">
                        Tanggal Surat
                    </label>

                    <input type="date"
                           id="edit_tanggal_surat"
                           name="tanggal_surat"
                           value="{{ old('tanggal_surat', $suratMasuk->tanggal_surat) }}"
                           required>

                    @error('tanggal_surat')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- PENGIRIM --}}
                <div class="edit-form-group">
                    <label for="edit_pengirim">
                        Asal Surat
                    </label>

                    <input type="text"
                           id="edit_pengirim"
                           name="pengirim"
                           value="{{ old('pengirim', $suratMasuk->pengirim) }}"
                           placeholder="Nama instansi pengirim"
                           required>

                    @error('pengirim')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- PERIHAL --}}
                <div class="edit-form-group">
                    <label for="edit_perihal">
                        Perihal
                    </label>

                    <input type="text"
                           id="edit_perihal"
                           name="perihal"
                           value="{{ old('perihal', $suratMasuk->perihal) }}"
                           placeholder="Perihal surat"
                           required>

                    @error('perihal')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- SIFAT + STATUS --}}
                <div class="edit-two-column">

                    {{-- SIFAT SURAT --}}
                    <div class="edit-form-group">
                        <label for="edit_sifat_surat">
                            Sifat Surat
                        </label>

                        <select id="edit_sifat_surat"
                                name="sifat_surat"
                                required>

                            <option value="biasa"
                                {{ old('sifat_surat', $suratMasuk->sifat_surat) == 'biasa' ? 'selected' : '' }}>
                                Biasa
                            </option>

                            <option value="penting"
                                {{ old('sifat_surat', $suratMasuk->sifat_surat) == 'penting' ? 'selected' : '' }}>
                                Penting
                            </option>

                            <option value="segera"
                                {{ old('sifat_surat', $suratMasuk->sifat_surat) == 'segera' ? 'selected' : '' }}>
                                Segera
                            </option>

                            <option value="rahasia"
                                {{ old('sifat_surat', $suratMasuk->sifat_surat) == 'rahasia' ? 'selected' : '' }}>
                                Rahasia
                            </option>

                        </select>

                        @error('sifat_surat')
                            <small class="edit-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- STATUS --}}
                    <div class="edit-form-group">
                        <label for="edit_status">
                            Status
                        </label>

                        <select id="edit_status"
                                name="status"
                                required>

                            <option value="diterima"
                                {{ old('status', $suratMasuk->status) == 'diterima' ? 'selected' : '' }}>
                                Diterima
                            </option>

                            <option value="diproses"
                                {{ old('status', $suratMasuk->status) == 'diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="didisposisi"
                                {{ old('status', $suratMasuk->status) == 'didisposisi' ? 'selected' : '' }}>
                                Didisposisi
                            </option>

                            <option value="diarsipkan"
                                {{ old('status', $suratMasuk->status) == 'diarsipkan' ? 'selected' : '' }}>
                                Diarsipkan
                            </option>

                        </select>

                        @error('status')
                            <small class="edit-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- FILE SURAT --}}
                <div class="edit-form-group">

                    <label for="edit_file_surat">
                        Upload Dokumen
                    </label>

                    <div class="edit-upload-box">

                        <input type="file"
                               id="edit_file_surat"
                               name="file_surat"
                               accept=".pdf,.doc,.docx">

                        <div class="edit-upload-icon">
                            ↑
                        </div>

                        <div class="edit-upload-text">
                            <strong>Klik atau seret file PDF ke sini</strong>
                            <span>Maksimal 5MB</span>
                        </div>

                    </div>

                    @if($suratMasuk->file_surat)
                        <div class="edit-current-file">
                            File saat ini:
                            <strong>
                                {{ basename($suratMasuk->file_surat) }}
                            </strong>
                        </div>
                    @endif

                    @error('file_surat')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="edit-modal-footer">

                <button type="button"
                        class="edit-btn-cancel"
                        onclick="closeEditModal()">
                    Batal
                </button>

                <button type="submit"
                        class="edit-btn-save">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>


<style>
    .edit-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(8, 30, 52, 0.48);
        backdrop-filter: blur(1.5px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .edit-modal {
        width: 100%;
        max-width: 520px;
        max-height: 92vh;
        overflow-y: auto;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.20);
        animation: editModalShow 0.18s ease-out;
    }

    @keyframes editModalShow {
        from {
            opacity: 0;
            transform: translateY(10px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .edit-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 19px 20px 15px;
        border-bottom: 1px solid #e8edf3;
    }

    .edit-modal-header h2 {
        margin: 0;
        color: #082b4c;
        font-size: 17px;
        font-weight: 700;
    }

    .edit-modal-header p {
        margin: 4px 0 0;
        color: #8291a3;
        font-size: 11px;
    }

    .edit-close-btn {
        border: none;
        background: transparent;
        color: #8291a3;
        font-size: 25px;
        line-height: 20px;
        cursor: pointer;
        padding: 0;
    }

    .edit-close-btn:hover {
        color: #0b4f83;
    }

    .edit-form-body {
        padding: 18px 20px;
    }

    .edit-form-group {
        margin-bottom: 14px;
    }

    .edit-form-group label {
        display: block;
        margin-bottom: 6px;
        color: #183b5b;
        font-size: 11px;
        font-weight: 600;
    }

    .edit-form-group input,
    .edit-form-group select {
        width: 100%;
        height: 38px;
        padding: 0 11px;
        border: 1px solid #cfdae5;
        border-radius: 6px;
        background: #ffffff;
        color: #183b5b;
        font-size: 12px;
        outline: none;
        transition: 0.15s;
    }

    .edit-form-group input:focus,
    .edit-form-group select:focus {
        border-color: #0784e8;
        box-shadow: 0 0 0 2px rgba(7, 132, 232, 0.08);
    }

    .edit-two-column {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .edit-upload-box {
        position: relative;
        min-height: 82px;
        border: 1px dashed #b9d0e5;
        border-radius: 7px;
        background: #fbfdff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        overflow: hidden;
    }

    .edit-upload-box input[type="file"] {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .edit-upload-icon {
        color: #7da8cc;
        font-size: 22px;
        line-height: 20px;
        margin-bottom: 3px;
    }

    .edit-upload-text {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        color: #8ba0b5;
        font-size: 9px;
    }

    .edit-upload-text strong {
        font-weight: 500;
    }

    .edit-upload-text span {
        color: #a3b4c4;
    }

    .edit-current-file {
        margin-top: 6px;
        font-size: 10px;
        color: #71869a;
    }

    .edit-current-file strong {
        color: #0b4f83;
    }

    .edit-error {
        display: block;
        margin-top: 4px;
        color: #dc3545;
        font-size: 10px;
    }

    .edit-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 13px 20px;
        border-top: 1px solid #e8edf3;
    }

    .edit-btn-cancel,
    .edit-btn-save {
        height: 36px;
        padding: 0 16px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .edit-btn-cancel {
        background: #ffffff;
        color: #36516a;
        border: 1px solid #ccd8e3;
    }

    .edit-btn-save {
        background: #0784e8;
        color: #ffffff;
        border: 1px solid #0784e8;
    }

    .edit-btn-save:hover {
        background: #066fc4;
    }

    @media (max-width: 600px) {
        .edit-modal {
            max-width: 100%;
        }

        .edit-two-column {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>


<script>
    function closeEditModal() {
        const modal = document.getElementById('editModalOverlay');

        if (modal) {
            modal.remove();
        }
    }

    document.getElementById('editModalOverlay')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
</script>