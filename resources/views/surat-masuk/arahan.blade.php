@extends('layouts.app')

@section('content')

{{-- Bootstrap Icons --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* =========================================================
       GLOBAL
    ========================================================= */
    * {
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        margin: 0;
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        background: #eaf4fb;
        color: #183452;
    }

    a,
    button,
    input,
    textarea,
    select {
        font-family: inherit;
    }

    /* =========================================================
       MAIN PAGE
    ========================================================= */
    .arahan-page {
        min-height: 100vh;
        padding: 32px 30px 70px;

        background:
            radial-gradient(
                circle at 5% 3%,
                rgba(8, 126, 229, 0.14),
                transparent 28%
            ),
            radial-gradient(
                circle at 96% 8%,
                rgba(17, 193, 223, 0.13),
                transparent 28%
            ),
            linear-gradient(
                180deg,
                #f2f9ff 0%,
                #e8f4fc 48%,
                #dcecf8 100%
            );
    }

    .arahan-container {
        width: 100%;
        max-width: 1380px;
        margin: 0 auto;
    }

    /* =========================================================
       BACK BUTTON
    ========================================================= */
    .arahan-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;

        margin-bottom: 28px;
        padding: 8px 13px 8px 8px;

        color: #17669f;
        text-decoration: none;

        font-size: 11px;
        font-weight: 750;

        background: rgba(255, 255, 255, 0.75);
        border: 1px solid #d2e5f2;
        border-radius: 11px;

        box-shadow:
            0 6px 18px rgba(20, 75, 115, 0.06);

        transition:
            transform .2s ease,
            color .2s ease,
            background .2s ease,
            box-shadow .2s ease;
    }

    .arahan-back i {
        width: 31px;
        height: 31px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 9px;

        color: #ffffff;

        background: linear-gradient(
            145deg,
            #0b96ec,
            #075eb2
        );

        font-size: 14px;

        box-shadow:
            0 6px 14px rgba(8, 110, 200, 0.22);

        transition:
            transform .2s ease,
            box-shadow .2s ease;
    }

    .arahan-back:hover {
        color: #075da5;
        transform: translateX(-3px);

        background: #ffffff;

        box-shadow:
            0 9px 23px rgba(20, 75, 115, 0.10);
    }

    .arahan-back:hover i {
        transform: translateX(-2px);

        box-shadow:
            0 8px 18px rgba(8, 110, 200, 0.30);
    }

    /* =========================================================
       PAGE HEADER
    ========================================================= */
    .arahan-header {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 25px;
        margin-bottom: 27px;
    }

    .arahan-heading {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .arahan-heading-icon {
        position: relative;

        width: 56px;
        height: 56px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 16px;

        color: #ffffff;

        background:
            linear-gradient(
                145deg,
                #0a9cf3 0%,
                #086bc8 52%,
                #064487 100%
            );

        font-size: 20px;

        box-shadow:
            0 12px 28px rgba(8, 106, 198, 0.23),
            inset 0 1px 1px rgba(255, 255, 255, 0.28);
    }

    .arahan-heading-icon::after {
        content: "";

        position: absolute;
        right: -4px;
        top: -4px;

        width: 12px;
        height: 12px;

        border-radius: 50%;

        background: #19c6df;
        border: 3px solid #eaf4fb;
    }

    .arahan-heading-text h1 {
        margin: 0;

        color: #0a3155;

        font-size: 26px;
        font-weight: 850;

        letter-spacing: -0.6px;
        line-height: 1.25;
    }

    .arahan-heading-text p {
        margin: 6px 0 0;

        color: #7893ab;

        font-size: 10px;
        line-height: 1.5;
    }

    .arahan-header-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 11px 15px;

        border: 1px solid #cfe5f4;
        border-radius: 12px;

        background:
            linear-gradient(
                135deg,
                rgba(255, 255, 255, .95),
                rgba(232, 246, 255, .92)
            );

        color: #54728e;

        font-size: 9px;
        font-weight: 750;

        box-shadow:
            0 7px 20px rgba(30, 80, 120, .06);
    }

    .arahan-header-badge i {
        color: #0788e7;
        font-size: 13px;
    }

    /* =========================================================
       MAIN CARD
    ========================================================= */
    .arahan-card {
        position: relative;

        overflow: hidden;

        border: 1px solid #cfe2ef;
        border-radius: 19px;

        background: rgba(255, 255, 255, 0.96);

        box-shadow:
            0 18px 45px rgba(20, 72, 110, 0.10);
    }

    .arahan-card::before {
        content: "";

        position: absolute;
        left: 0;
        top: 0;

        width: 100%;
        height: 4px;

        background:
            linear-gradient(
                90deg,
                #064487 0%,
                #087ee5 48%,
                #11c1df 100%
            );
    }

    /* =========================================================
       CARD HEADER
    ========================================================= */
    .arahan-card-header {
        position: relative;

        display: flex;
        align-items: center;
        gap: 14px;

        min-height: 102px;

        padding: 24px 28px;

        overflow: hidden;

        color: #ffffff;

        background:
            radial-gradient(
                circle at 96% 10%,
                rgba(17, 193, 223, .22),
                transparent 27%
            ),
            linear-gradient(
                135deg,
                #063d79 0%,
                #075da9 52%,
                #078ed2 100%
            );
    }

    .arahan-card-header::after {
        content: "";

        position: absolute;

        width: 210px;
        height: 210px;

        right: -70px;
        top: -125px;

        border-radius: 50%;

        border: 1px solid rgba(255, 255, 255, .13);

        background: rgba(255, 255, 255, .06);
    }

    .arahan-card-header::before {
        content: "";

        position: absolute;

        width: 90px;
        height: 90px;

        right: 105px;
        bottom: -65px;

        border-radius: 50%;

        background: rgba(17, 193, 223, .10);
    }

    .arahan-card-icon {
        position: relative;
        z-index: 2;

        width: 49px;
        height: 49px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 13px;

        background: rgba(255, 255, 255, .13);
        border: 1px solid rgba(255, 255, 255, .24);

        color: #ffffff;

        font-size: 19px;

        box-shadow:
            inset 0 1px 2px rgba(255, 255, 255, .13);
    }

    .arahan-card-header-text {
        position: relative;
        z-index: 2;
    }

    .arahan-card-header-text strong {
        display: block;

        font-size: 14px;
        font-weight: 850;

        letter-spacing: -.1px;
    }

    .arahan-card-header-text span {
        display: block;

        margin-top: 5px;

        color: rgba(255, 255, 255, .73);

        font-size: 9px;
    }

    /* =========================================================
       CARD BODY
    ========================================================= */
    .arahan-card-body {
        padding: 28px;
    }

    /* =========================================================
       SECTION LABEL
    ========================================================= */
    .section-caption {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 10px;

        color: #53718a;

        font-size: 9px;
        font-weight: 800;

        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .section-caption i {
        color: #087ee5;
        font-size: 12px;
    }

    /* =========================================================
       DETAIL SURAT
    ========================================================= */
    .surat-detail {
        display: grid;
        grid-template-columns: 155px 1fr;

        margin-bottom: 25px;

        overflow: hidden;

        border: 1px solid #d9e9f4;
        border-radius: 13px;

        background: #f8fcff;
    }

    .surat-detail-row {
        display: contents;
    }

    .surat-detail-label {
        display: flex;
        align-items: center;
        gap: 7px;

        padding: 14px 16px;

        color: #69859d;

        font-size: 9px;
        font-weight: 750;

        background: #edf7fd;

        border-bottom: 1px solid #dfedf6;
    }

    .surat-detail-label i {
        color: #178bd4;
        font-size: 11px;
    }

    .surat-detail-value {
        display: flex;
        align-items: center;

        min-width: 0;

        padding: 14px 16px;

        color: #173f62;

        font-size: 10px;
        font-weight: 700;

        border-bottom: 1px solid #dfedf6;

        word-break: break-word;
    }

    .surat-detail-row:last-child .surat-detail-label,
    .surat-detail-row:last-child .surat-detail-value {
        border-bottom: none;
    }

    /* =========================================================
       DOCUMENT
    ========================================================= */
    .dokumen-wrapper {
        margin-bottom: 27px;

        padding: 17px;

        border: 1px solid #dcebf5;
        border-radius: 12px;

        background:
            linear-gradient(
                135deg,
                #f9fdff,
                #f1f9fe
            );
    }

    .dokumen-title {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 10px;

        color: #54718b;

        font-size: 9px;
        font-weight: 800;
    }

    .dokumen-title i {
        color: #087ee5;
        font-size: 13px;
    }

    .dokumen-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 10px 15px;

        border: 1px solid #c7e3f7;
        border-radius: 9px;

        background:
            linear-gradient(
                135deg,
                #edf8ff,
                #e0f1ff
            );

        color: #0876c9;

        text-decoration: none;

        font-size: 9px;
        font-weight: 800;

        box-shadow:
            0 6px 16px rgba(8, 126, 229, .06);

        transition:
            transform .2s ease,
            box-shadow .2s ease,
            background .2s ease;
    }

    .dokumen-button:hover {
        color: #075fa8;

        background:
            linear-gradient(
                135deg,
                #e5f5ff,
                #d8edfc
            );

        transform: translateY(-2px);

        box-shadow:
            0 10px 22px rgba(8, 126, 229, .12);
    }

    .dokumen-button .file-icon {
        font-size: 14px;
    }

    .dokumen-button .external-icon {
        font-size: 10px;
        opacity: .75;
    }

    .dokumen-empty {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 9px 12px;

        border-radius: 8px;

        background: #f1f6f9;

        color: #8c9eac;

        font-size: 9px;
        font-weight: 600;
    }

    .dokumen-empty i {
        color: #94a9b8;
    }

    /* =========================================================
       FORM SECTION
    ========================================================= */
    .form-section {
        padding-top: 25px;

        border-top: 1px solid #e3edf4;
    }

    .form-title {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 5px;

        color: #173c60;

        font-size: 11px;
        font-weight: 850;
    }

    .form-title i {
        color: #087ee5;
        font-size: 13px;
    }

    .form-help {
        margin-bottom: 11px;

        color: #91a4b5;

        font-size: 8.5px;
        line-height: 1.5;
    }

    /* =========================================================
       TEXTAREA
    ========================================================= */
    .textarea-wrapper {
        position: relative;
    }

    textarea {
        display: block;

        width: 100%;
        min-height: 130px;

        padding: 14px 15px;

        border: 1px solid #d3e3ee;
        border-radius: 11px;

        outline: none;

        background: #fbfdff;

        color: #24445f;

        font-size: 10px;
        line-height: 1.65;

        resize: vertical;

        transition:
            border .2s ease,
            box-shadow .2s ease,
            background .2s ease;
    }

    textarea::placeholder {
        color: #a6b5c2;
    }

    textarea:focus {
        background: #ffffff;

        border-color: #1294e5;

        box-shadow:
            0 0 0 3px rgba(18, 148, 229, .10);
    }

    /* =========================================================
       FIELD GROUP
    ========================================================= */
    .field-group {
        margin-top: 21px;
    }

    .field-group label {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 8px;

        color: #173c60;

        font-size: 10px;
        font-weight: 850;
    }

    .field-group label i {
        color: #087ee5;
        font-size: 12px;
    }

    .select-wrapper {
        position: relative;
        width: 100%;
    }

    .select-wrapper select {
        width: 100%;
        height: 47px;

        padding: 0 45px 0 14px;

        border: 1px solid #d3e3ee;
        border-radius: 10px;

        outline: none;

        background: #fbfdff;

        color: #24445f;

        font-size: 10px;
        font-weight: 650;

        appearance: none;
        -webkit-appearance: none;

        cursor: pointer;

        transition:
            border .2s ease,
            box-shadow .2s ease,
            background .2s ease;
    }

    .select-wrapper select:focus {
        background: #ffffff;

        border-color: #1294e5;

        box-shadow:
            0 0 0 3px rgba(18, 148, 229, .10);
    }

    .select-wrapper select option {
        color: #24445f;
        background: #ffffff;
    }

    .select-icon {
        position: absolute;

        right: 15px;
        top: 50%;

        width: 27px;
        height: 27px;

        display: flex;
        align-items: center;
        justify-content: center;

        transform: translateY(-50%);

        border-radius: 7px;

        background: #e9f6ff;

        color: #087fd6;

        font-size: 11px;

        pointer-events: none;
    }

    /* =========================================================
       FORM ACTION
    ========================================================= */
    .form-actions {
        display: flex;
        justify-content: flex-end;

        margin-top: 23px;
        padding-top: 19px;

        border-top: 1px solid #edf2f6;
    }

    .btn-simpan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        min-width: 155px;

        padding: 12px 18px;

        border: none;
        border-radius: 10px;

        background:
            linear-gradient(
                135deg,
                #098fea 0%,
                #076bc4 55%,
                #06498e 100%
            );

        color: #ffffff;

        font-size: 9.5px;
        font-weight: 850;

        cursor: pointer;

        box-shadow:
            0 9px 21px rgba(7, 105, 196, .22);

        transition:
            transform .2s ease,
            box-shadow .2s ease,
            filter .2s ease;
    }

    .btn-simpan:hover {
        color: #ffffff;

        transform: translateY(-2px);

        filter: brightness(1.05);

        box-shadow:
            0 12px 26px rgba(7, 105, 196, .30);
    }

    .btn-simpan:active {
        transform: translateY(0);
    }

    .btn-simpan i {
        font-size: 12px;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */
    @media (max-width: 900px) {
        .arahan-page {
            padding: 27px 20px 55px;
        }

        .arahan-header {
            align-items: flex-start;
        }

        .arahan-header-badge {
            display: none;
        }

        .arahan-heading-text h1 {
            font-size: 23px;
        }
    }

    @media (max-width: 650px) {
        .arahan-page {
            padding: 22px 15px 45px;
        }

        .arahan-back {
            margin-bottom: 21px;
        }

        .arahan-heading {
            align-items: flex-start;
            gap: 11px;
        }

        .arahan-heading-icon {
            width: 46px;
            height: 46px;

            border-radius: 13px;

            font-size: 17px;
        }

        .arahan-heading-text h1 {
            font-size: 19px;
        }

        .arahan-heading-text p {
            font-size: 8.5px;
        }

        .arahan-card {
            border-radius: 15px;
        }

        .arahan-card-header {
            min-height: 88px;
            padding: 19px;
        }

        .arahan-card-icon {
            width: 41px;
            height: 41px;

            border-radius: 11px;

            font-size: 16px;
        }

        .arahan-card-header-text strong {
            font-size: 11px;
        }

        .arahan-card-header-text span {
            font-size: 8px;
        }

        .arahan-card-body {
            padding: 18px;
        }

        /* Detail menjadi vertical */
        .surat-detail {
            display: block;
        }

        .surat-detail-row {
            display: block;
        }

        .surat-detail-label {
            padding: 10px 12px;

            border-bottom: none;
        }

        .surat-detail-value {
            padding: 8px 12px 12px;

            border-bottom: 1px solid #dfedf6;
        }

        .surat-detail-row:last-child .surat-detail-value {
            border-bottom: none;
        }

        .dokumen-wrapper {
            padding: 14px;
        }

        .dokumen-button {
            width: 100%;
            justify-content: center;
        }

        .form-actions {
            justify-content: stretch;
        }

        .btn-simpan {
            width: 100%;
        }
    }

    @media (max-width: 400px) {
        .arahan-heading-text h1 {
            font-size: 17px;
        }

        .arahan-heading-text p {
            font-size: 8px;
        }

        .arahan-card-body {
            padding: 15px;
        }
    }
</style>


<div class="arahan-page">

    <div class="arahan-container">

        {{-- =====================================================
             BACK
        ====================================================== --}}
        <a href="{{ route('dashboard') }}" class="arahan-back">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Beranda</span>
        </a>


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}
        <div class="arahan-header">

            <div class="arahan-heading">

                <div class="arahan-heading-icon">
                    <i class="bi bi-send-check-fill"></i>
                </div>

                <div class="arahan-heading-text">

                    <h1>
                        Beri Arahan Pimpinan
                    </h1>

                    <p>
                        Berikan instruksi dan tentukan bidang tujuan surat.
                    </p>

                </div>

            </div>


            <div class="arahan-header-badge">

                <i class="bi bi-shield-check"></i>

                <span>
                    Panel Arahan Pimpinan
                </span>

            </div>

        </div>


        {{-- =====================================================
             MAIN CARD
        ====================================================== --}}
        <div class="arahan-card">


            {{-- =================================================
                 CARD HEADER
            ================================================== --}}
            <div class="arahan-card-header">

                <div class="arahan-card-icon">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>

                <div class="arahan-card-header-text">

                    <strong>
                        Detail Surat Masuk
                    </strong>

                    <span>
                        Periksa informasi surat sebelum memberikan arahan.
                    </span>

                </div>

            </div>


            {{-- =================================================
                 CARD BODY
            ================================================== --}}
            <div class="arahan-card-body">


                {{-- =================================================
                     DETAIL SURAT
                ================================================== --}}
                <div class="section-caption">
                    <i class="bi bi-info-circle-fill"></i>
                    Informasi Surat
                </div>

                <div class="surat-detail">

                    {{-- Nomor Surat --}}
                    <div class="surat-detail-row">

                        <div class="surat-detail-label">
                            <i class="bi bi-hash"></i>
                            Nomor Surat
                        </div>

                        <div class="surat-detail-value">
                            {{ $suratMasuk->nomor_surat }}
                        </div>

                    </div>


                    {{-- Pengirim --}}
                    <div class="surat-detail-row">

                        <div class="surat-detail-label">
                            <i class="bi bi-person-fill"></i>
                            Pengirim
                        </div>

                        <div class="surat-detail-value">
                            {{ $suratMasuk->pengirim }}
                        </div>

                    </div>


                    {{-- Perihal --}}
                    <div class="surat-detail-row">

                        <div class="surat-detail-label">
                            <i class="bi bi-card-text"></i>
                            Perihal
                        </div>

                        <div class="surat-detail-value">
                            {{ $suratMasuk->perihal }}
                        </div>

                    </div>

                </div>


                {{-- =================================================
                     DOKUMEN SURAT
                ================================================== --}}
                <div class="dokumen-wrapper">

                    <div class="dokumen-title">

                        <i class="bi bi-paperclip"></i>

                        <span>
                            Dokumen Surat
                        </span>

                    </div>


                    @if($suratMasuk->file_surat)

                        <a
                            href="{{ asset('storage/' . $suratMasuk->file_surat) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="dokumen-button"
                        >

                            <i class="bi bi-file-earmark-pdf-fill file-icon"></i>

                            <span>
                                Lihat Dokumen Surat
                            </span>

                            <i class="bi bi-box-arrow-up-right external-icon"></i>

                        </a>

                    @else

                        <span class="dokumen-empty">

                            <i class="bi bi-info-circle-fill"></i>

                            Dokumen surat belum tersedia.

                        </span>

                    @endif

                </div>


                {{-- =================================================
                     FORM ARAHAN
                ================================================== --}}
                <form
                    action="{{ route('surat-masuk.simpan-arahan', $suratMasuk->id) }}"
                    method="POST"
                >

                    @csrf


                    <div class="form-section">


                        {{-- =================================================
                             ARAHAN PIMPINAN
                        ================================================== --}}
                        <div class="form-title">

                            <i class="bi bi-pencil-square"></i>

                            <span>
                                Arahan Pimpinan
                            </span>

                        </div>

                        <div class="form-help">
                            Tuliskan instruksi yang akan diteruskan kepada bidang terkait.
                        </div>


                        <div class="textarea-wrapper">

                            <textarea
                                name="arahan_pimpinan"
                                placeholder="Tuliskan arahan pimpinan..."
                                required
                            ></textarea>

                        </div>


                        {{-- =================================================
                             BIDANG TUJUAN
                        ================================================== --}}
                        <div class="field-group">

                            <label for="bidang_tujuan">

                                <i class="bi bi-diagram-3-fill"></i>

                                <span>
                                    Bidang Tujuan
                                </span>

                            </label>


                            <div class="select-wrapper">

                                <select
                                    name="bidang_tujuan"
                                    id="bidang_tujuan"
                                    required
                                >

                                    <option value="">
                                        Pilih bidang tujuan
                                    </option>

                                    <option value="Sekeretariat">
                                        Sekeretariat
                                    </option>

                                    <option value="TIK">
                                        TIK
                                    </option>

                                    <option value="Media">
                                        Media   
                                    </option>

                                    <option value="Data">
                                        Umum
                                    </option>

                                </select>


                                <span class="select-icon">
                                    <i class="bi bi-chevron-down"></i>
                                </span>

                            </div>

                        </div>


                        {{-- =================================================
                             SUBMIT
                        ================================================== --}}
                        <div class="form-actions">

                            <button
                                type="submit"
                                class="btn-simpan"
                            >

                                <i class="bi bi-send-fill"></i>

                                <span>
                                    Simpan Arahan
                                </span>

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection