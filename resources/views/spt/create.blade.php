
<div id="createSptModal" class="modal-overlay" style="display: none;">

    <div class="modal-container">

        <div class="modal-header">
            <h3>Buat Surat Perintah Tugas</h3>

            <button type="button"
                    class="modal-close"
                    onclick="closeSptModal()">
                &times;
            </button>
        </div>

       
        <form action="{{ route('spt.store') }}"
              method="POST">
            @csrf

            <div class="modal-body">

                <!-- Nomor SPT + Tanggal -->
                <div class="form-row">

                    <div class="form-group">
                        <label>Nomor SPT</label>
                        <input type="text"
                               name="nomor_spt"
                               placeholder="Contoh: SPT/2026/VI/001"
                               value="{{ old('nomor_spt') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal SPT</label>
                        <input type="date"
                               name="tanggal_spt"
                               value="{{ old('tanggal_spt') }}"
                               required>
                    </div>

                </div>

                <!-- Dasar SPT -->
                <div class="form-group">
                    <label>Dasar SPT</label>

                    <input type="text"
                           name="dasar_spt"
                           placeholder="Contoh: Surat Keputusan / Peraturan / Dasar penugasan"
                           value="{{ old('dasar_spt') }}">
                </div>



                <div class="form-group">

                    <label>Pegawai yang Ditugaskan</label>

                    <div class="pegawai-select" id="pegawaiSelect">

                        <!-- BUTTON -->
                        <button type="button"
                                class="pegawai-select-button"
                                id="pegawaiSelectButton">

                            <span id="pegawaiPlaceholder">
                                Pilih pegawai
                            </span>

                            <span class="dropdown-arrow">⌄</span>

                        </button>


                        <!-- DROPDOWN -->
                        <div class="pegawai-dropdown"
                             id="pegawaiDropdown">

                            <!-- SEARCH -->
                            <div class="pegawai-search">

                                <span>⌕</span>

                                <input type="text"
                                       id="pegawaiSearch"
                                       placeholder="Cari pegawai..."
                                       autocomplete="off">

                            </div>


                            <!-- LIST PEGAWAI -->
                            <div class="pegawai-list"
                                 id="pegawaiList">

                                @foreach($pegawais as $pegawai)

                                    <label class="pegawai-option"
                                           data-search="{{ strtolower($pegawai->nama . ' ' . $pegawai->nip . ' ' . $pegawai->jabatan) }}">

                                        <input type="checkbox"
                                               name="pegawai_ids[]"
                                               value="{{ $pegawai->id }}">

                                        <div class="pegawai-icon">
                                            ♙
                                        </div>

                                        <div class="pegawai-info">

                                            <strong>
                                                {{ $pegawai->nama }}
                                            </strong>

                                            <span>
                                                NIP. {{ $pegawai->nip }}
                                            </span>

                                            <small>
                                                {{ $pegawai->jabatan }}
                                            </small>

                                        </div>

                                        <span class="pegawai-check">
                                            ✓
                                        </span>

                                    </label>

                                @endforeach

                            </div>

                        </div>


                        <!-- PEGAWAI TERPILIH -->
                        <div class="pegawai-selected"
                             id="pegawaiSelected">
                        </div>

                    </div>

                    <small class="form-help">
                        Pilih satu atau beberapa pegawai yang akan ditugaskan.
                    </small>

                </div>


                <!-- Tujuan + Lokasi -->
                <div class="form-row">

                    <div class="form-group">

                        <label>Tujuan Tugas</label>

                        <input type="text"
                               name="tujuan_tugas"
                               placeholder="Kota / Instansi tujuan"
                               value="{{ old('tujuan_tugas') }}"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Lokasi</label>

                        <input type="text"
                               name="tempat_tugas"
                               placeholder="Alamat lengkap"
                               value="{{ old('tempat_tugas') }}">

                    </div>

                </div>


                <!-- Maksud / Perintah Tugas -->
                <div class="form-group">

                    <label>Maksud / Perintah Tugas</label>

                    <textarea name="maksud_tugas"
                              placeholder="Uraian maksud dan tujuan penugasan"
                              rows="3"
                              required>{{ old('maksud_tugas') }}</textarea>

                </div>


                <!-- Tanggal Mulai + Selesai -->
                <div class="form-row">

                    <div class="form-group">

                        <label>Tanggal Mulai</label>

                        <input type="date"
                               name="tanggal_mulai"
                               value="{{ old('tanggal_mulai') }}"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Tanggal Selesai</label>

                        <input type="date"
                               name="tanggal_selesai"
                               value="{{ old('tanggal_selesai') }}"
                               required>

                    </div>

                </div>


                <!-- Keterangan -->
                <div class="form-group">

                    <label>Keterangan</label>

                    <textarea name="keterangan"
                              placeholder="Catatan tambahan (opsional)"
                              rows="2">{{ old('keterangan') }}</textarea>

                </div>

            </div>


            <!-- FOOTER -->
            <div class="modal-footer">

                <button type="button"
                        class="btn-secondary"
                        onclick="closeSptModal()">
                    Batal
                </button>

                

                <button type="submit"
                        class="btn-primary">
                    ▣ Simpan SPT
                </button>

            </div>

        </form>

    </div>

</div>


<style>

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(8, 32, 52, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-container {
    width: 620px;
    max-width: 95%;
    max-height: 90vh;
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,.2);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    border-bottom: 1px solid #e5e7eb;
}

.modal-header h3 {
    margin: 0;
    font-size: 17px;
    color: #06345b;
}

.modal-close {
    border: none;
    background: none;
    font-size: 22px;
    color: #64748b;
    cursor: pointer;
}


/* ============================= */
/* BODY */
/* ============================= */

.modal-body {
    padding: 20px 24px;
    max-height: 62vh;
    overflow-y: auto;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 7px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    padding: 10px 12px;
    font-size: 12px;
    outline: none;
    color: #334155;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #0d8bea;
    box-shadow: 0 0 0 2px rgba(13,139,234,.08);
}

.form-group textarea {
    resize: vertical;
}
.pegawai-select {
    position: relative;
    width: 100%;
}

.pegawai-select-button {
    width: 100%;
    min-height: 44px;
    padding: 10px 13px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    font-size: 12px;
    text-align: left;
}

.pegawai-select-button.active {
    border-color: #0d8bea;
}

.pegawai-dropdown {
    position: absolute;
    left: 0;
    right: 0;
    top: calc(100% + 5px);
    background: #fff;
    border: 1px solid #dbe3ec;
    border-radius: 9px;
    box-shadow: 0 12px 30px rgba(15,23,42,.15);
    z-index: 10000;
    display: none;
    overflow: hidden;
}

.pegawai-dropdown.show {
    display: block;
}

.pegawai-search {
    padding: 10px 12px;
    border-bottom: 1px solid #eef2f7;
    display: flex;
    align-items: center;
    gap: 8px;
}

.pegawai-search input {
    width: 100%;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    padding: 6px !important;
    font-size: 12px;
}

.pegawai-list {
    max-height: 220px;
    overflow-y: auto;
}

.pegawai-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
}

.pegawai-option:hover,
.pegawai-option:has(input:checked) {
    background: #f0f7ff;
}

.pegawai-option input {
    display: none;
}

.pegawai-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #eef6ff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.pegawai-info {
    flex: 1;
}

.pegawai-info strong {
    display: block;
    font-size: 12px;
    color: #1e293b;
}

.pegawai-info span,
.pegawai-info small {
    display: block;
    font-size: 10px;
    color: #64748b;
    margin-top: 2px;
}

.pegawai-check {
    width: 20px;
    height: 20px;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
}

.pegawai-option:has(input:checked) .pegawai-check {
    background: #0d8bea;
    border-color: #0d8bea;
    color: white;
}

.pegawai-selected {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}

.selected-badge {
    background: #eaf4ff;
    color: #075985;
    border: 1px solid #cce5ff;
    border-radius: 6px;
    padding: 5px 8px;
    font-size: 10px;
}

.form-help {
    display: block;
    margin-top: 6px;
    color: #94a3b8;
    font-size: 10px;
}
/* ============================= */
/* FOOTER */
/* ============================= */

.modal-footer {
    display: flex;
    justify-content: flex-end;

    gap: 8px;

    padding: 14px 24px;

    border-top: 1px solid #e5e7eb;
}

.modal-footer button {
    padding: 9px 14px;

    border-radius: 7px;

    border: 1px solid #cbd5e1;

    font-size: 11px;

    cursor: pointer;
}

.btn-secondary {
    background: #fff;
    color: #475569;
}



.btn-primary {
    background: #06345b;
    color: white;

    border-color: #06345b !important;
}


/* ============================= */
/* RESPONSIVE */
/* ============================= */

@media (max-width: 600px) {

    .form-row {
        grid-template-columns: 1fr;
    }

}

</style>


<script>

function openSptModal() {
    document.getElementById('createSptModal').style.display = 'flex';
}

function closeSptModal() {
    document.getElementById('createSptModal').style.display = 'none';
}




/* ================================= */
/* CUSTOM DROPDOWN PEGAWAI */
/* ================================= */

document.addEventListener('DOMContentLoaded', function () {

    const pegawaiButton =
        document.getElementById('pegawaiSelectButton');

    const pegawaiDropdown =
        document.getElementById('pegawaiDropdown');

    const pegawaiSearch =
        document.getElementById('pegawaiSearch');

    const pegawaiSelected =
        document.getElementById('pegawaiSelected');

    const pegawaiPlaceholder =
        document.getElementById('pegawaiPlaceholder');

    const pegawaiSelect =
        document.getElementById('pegawaiSelect');


    if (!pegawaiButton) return;


    /* BUKA DROPDOWN */

    pegawaiButton.addEventListener('click', function (event) {

        event.stopPropagation();

        pegawaiDropdown.classList.toggle('show');

        pegawaiButton.classList.toggle('active');

        if (pegawaiDropdown.classList.contains('show')) {
            setTimeout(() => {
                pegawaiSearch.focus();
            }, 100);
        }

    });


    /* SEARCH PEGAWAI */

    pegawaiSearch.addEventListener('input', function () {

        const keyword =
            this.value.toLowerCase().trim();

        document
            .querySelectorAll('.pegawai-option')
            .forEach(function (option) {

                const text =
                    option.dataset.search;

                option.style.display =
                    text.includes(keyword)
                        ? 'flex'
                        : 'none';

            });

    });


    /* PILIH PEGAWAI */

    document
        .querySelectorAll('.pegawai-option input')
        .forEach(function (checkbox) {

            checkbox.addEventListener('change', function () {

                updateSelectedPegawai();

            });

        });


    /* UPDATE PEGAWAI TERPILIH */

    function updateSelectedPegawai() {

        const selected =
            document.querySelectorAll(
                '.pegawai-option input:checked'
            );

        if (selected.length === 0) {

            pegawaiPlaceholder.textContent =
                'Pilih pegawai';

            pegawaiSelected.style.display =
                'none';

            return;
        }


        pegawaiPlaceholder.textContent =
            selected.length + ' pegawai dipilih';


        pegawaiSelected.innerHTML = '';


        selected.forEach(function (checkbox) {

            const option =
                checkbox.closest('.pegawai-option');

            const nama =
                option.querySelector('strong').textContent.trim();


            const badge =
                document.createElement('span');

            badge.className =
                'selected-badge';

            badge.textContent =
                nama;

            pegawaiSelected.appendChild(badge);

        });


        pegawaiSelected.style.display =
            'flex';

    }


    /* KLIK DI LUAR DROPDOWN */

    document.addEventListener('click', function (event) {

        if (!pegawaiSelect.contains(event.target)) {

            pegawaiDropdown.classList.remove('show');

            pegawaiButton.classList.remove('active');

        }

    });

});


/* KLIK LUAR MODAL */

window.addEventListener('click', function (event) {

    const modal =
        document.getElementById('createSptModal');

    if (event.target === modal) {

        closeSptModal();

    }

});

</script>