@extends('layouts.app')
@section('title', 'Dashboard - SIMARSIP')

@section('content')

@include('layouts.sidebar')

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #eef4fb;
    color: #16324f;
}

.main {
    margin-left: 225px;
    min-height: 100vh;
}

/* ================= TOPBAR ================= */

.topbar {
    height: 72px;
    background: rgba(255,255,255,.96);
    border-bottom: 1px solid #dce8f5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    box-shadow: 0 2px 12px rgba(13, 71, 120, .04);
}

.top-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.menu-btn {
    font-size: 20px;
    color: #087fe5;
    cursor: pointer;
    transition: .2s;
}

.menu-btn:hover {
    color: #005fc1;
    transform: scale(1.08);
}

.page-title {
    font-size: 14px;
    font-weight: 700;
    color: #123b61;
}

.top-right {
    display: flex;
    align-items: center;
    gap: 18px;
}

.search {
    width: 220px;
    height: 38px;
    border: 1px solid #d8e5f2;
    border-radius: 11px;
    padding: 0 13px;
    outline: none;
    font-size: 11px;
    background: #f8fbff;
    transition: .25s;
}

.search:focus {
    border-color: #1597e5;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(21,151,229,.08);
}

.top-user {
    display: flex;
    align-items: center;
    gap: 9px;
}

.top-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg,#0788f5,#064caa);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(8,127,229,.25);
}

.top-user strong {
    display: block;
    font-size: 10px;
    color: #183b5c;
}

.top-user span {
    font-size: 8px;
    color: #8998aa;
}

/* ================= CONTENT ================= */

.content {
    padding: 25px;
}

/* ================= WELCOME ================= */

.welcome {
    background:
        radial-gradient(circle at 90% 10%, rgba(68,210,255,.25), transparent 30%),
        linear-gradient(120deg,#052d55,#087fe5 65%,#12a7ef);
    border-radius: 17px;
    padding: 25px 27px;
    color: #fff;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(4,79,145,.20);
}

.welcome::before {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    right: -90px;
    bottom: -130px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.16);
}

.welcome::after {
    content: "";
    position: absolute;
    width: 145px;
    height: 145px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
    right: -40px;
    top: -75px;
}

.welcome small {
    font-size: 8px;
    letter-spacing: 1.7px;
    opacity: .72;
}

.welcome h1 {
    margin: 7px 0 5px;
    font-size: 21px;
    position: relative;
    z-index: 2;
}

.welcome p {
    margin: 0;
    font-size: 10px;
    opacity: .82;
    position: relative;
    z-index: 2;
}

/* ================= STATS ================= */


/* =========================
   STAT CARDS
========================= */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}

/* support class .stat dan .stat-card */
.stat,
.stat-card {
    position: relative;
    overflow: hidden;
    min-height: 125px;
    padding: 18px 19px;
    background: #ffffff;
    border: 1px solid #dceaf6;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(20, 76, 120, .08);
    transition: .25s ease;
}

/* garis warna samping */
.stat:nth-child(1),
.stat-card:nth-child(1) {
    border-left: 4px solid #168cff;
}

.stat:nth-child(2),
.stat-card:nth-child(2) {
    border-left: 4px solid #14b8a6;
}

.stat:nth-child(3),
.stat-card:nth-child(3) {
    border-left: 4px solid #8b5cf6;
}

.stat:nth-child(4),
.stat-card:nth-child(4) {
    border-left: 4px solid #f59e0b;
}

/* lingkaran dekorasi */
.stat::before,
.stat-card::before {
    content: "";
    position: absolute;
    width: 115px;
    height: 115px;
    right: -45px;
    top: -55px;
    border-radius: 50%;
    opacity: .10;
}

.stat:nth-child(1)::before,
.stat-card:nth-child(1)::before {
    background: #168cff;
}

.stat:nth-child(2)::before,
.stat-card:nth-child(2)::before {
    background: #14b8a6;
}

.stat:nth-child(3)::before,
.stat-card:nth-child(3)::before {
    background: #8b5cf6;
}

.stat:nth-child(4)::before,
.stat-card:nth-child(4)::before {
    background: #f59e0b;
}

/* icon */
.stat-icon {
    position: relative;
    z-index: 2;
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    font-size: 15px;
}

/* warna icon */
.stat:nth-child(1) .stat-icon,
.stat-card:nth-child(1) .stat-icon {
    background: #e4f2ff;
    color: #087ff5;
}

.stat:nth-child(2) .stat-icon,
.stat-card:nth-child(2) .stat-icon {
    background: #e1f8f4;
    color: #0aa994;
}

.stat:nth-child(3) .stat-icon,
.stat-card:nth-child(3) .stat-icon {
    background: #f0e9ff;
    color: #8255df;
}

.stat:nth-child(4) .stat-icon,
.stat-card:nth-child(4) .stat-icon {
    background: #fff0d7;
    color: #ed9815;
}

/* angka */
.stat h2,
.stat-card h2 {
    position: relative;
    z-index: 2;
    margin: 0;
    font-size: 25px;
    line-height: 1;
    font-weight: 800;
    color: #123b61;
}

/* label */
.stat p,
.stat-card p {
    position: relative;
    z-index: 2;
    margin: 7px 0 0;
    font-size: 9px;
    color: #71869b;
}

/* badge kalau ada */
.stat .growth,
.stat-card .growth {
    position: absolute;
    right: 14px;
    top: 14px;
    z-index: 3;
    padding: 4px 7px;
    border-radius: 20px;
    background: #eefaf6;
    color: #079667;
    font-size: 7px;
    font-weight: 700;
}

/* hover */
.stat:hover,
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 28px rgba(20, 76, 120, .13);
}



/* ================= GRID ================= */

.grid {
    display: grid;
    grid-template-columns: 1.55fr .85fr;
    gap: 16px;
    margin-bottom: 18px;
}

.card,
.table-card {
    background: #fff;
    border: 1px solid #dfebf6;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(26,79,119,.045);
    transition: .25s;
}

.card:hover,
.table-card:hover {
    box-shadow: 0 9px 24px rgba(26,79,119,.075);
}

.card-head,
.card-header {
    padding: 17px 19px;
    border-bottom: 1px solid #edf3f8;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-head h3,
.card-header h3 {
    margin: 0;
    font-size: 12px;
    color: #153d61;
}

.card-head span,
.card-header span {
    font-size: 8px;
    color: #91a0b1;
}

/* ================= MONTHLY BAR CHART ================= */

.month-box {
    padding: 20px 20px 18px;
}

.chart-legend {
    display: flex;
    gap: 18px;
    align-items: center;
    margin-top: 5px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 8px;
    color: #7b8ea3;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.legend-dot.masuk {
    background: #168cff;
}

.legend-dot.keluar {
    background: #14b8a6;
}

.chart-area {
    height: 215px;
    display: flex;
    align-items: flex-end;
    gap: 7px;
    padding: 15px 5px 0;
    border-bottom: 1px solid #e6eef6;
}

.chart-column {
    flex: 1;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    min-width: 0;
}

.chart-bars {
    height: 185px;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 3px;
    position: relative;
}

.bar-wrap {
    height: 100%;
    width: 10px;
    display: flex;
    align-items: flex-end;
    position: relative;
    overflow: visible;
}

.chart-bar {
    width: 100%;
    min-height: 2px;
    border-radius: 5px 5px 2px 2px;
    position: relative;
    cursor: pointer;
    transition: .25s ease;
}

.chart-bar.masuk {
    background: linear-gradient(180deg, #168cff, #65b9ff);
    box-shadow: 0 4px 10px rgba(22,140,255,.18);
}

.chart-bar.keluar {
    background: linear-gradient(180deg, #14b8a6, #67d8ca);
    box-shadow: 0 4px 10px rgba(20,184,166,.16);
}

.chart-bar:hover {
    transform: translateY(-3px);
    filter: brightness(1.05);
}

.chart-bar::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 50%;
    bottom: calc(100% + 8px);
    transform: translateX(-50%) translateY(4px);
    background: #123b61;
    color: #fff;
    padding: 6px 8px;
    border-radius: 6px;
    white-space: nowrap;
    font-size: 7px;
    font-weight: 600;
    opacity: 0;
    pointer-events: none;
    transition: .2s ease;
    z-index: 20;
    box-shadow: 0 5px 15px rgba(18,59,97,.18);
}

.chart-bar:hover::after {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

.chart-month {
    margin-top: 9px;
    font-size: 8px;
    font-weight: 700;
    color: #7890a7;
}

.chart-column:hover .chart-month {
    color: #087ff5;
}

/* ================= Tbatas monthly ================= */

.activity{
    padding: 5px 18px 12px;
}

.activity-item {
    display: flex;
    gap: 11px;
    padding: 12px 0;
    border-bottom: 1px solid #edf2f6;
    transition: .2s;
}

.activity-item:hover {
    padding-left: 4px;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: linear-gradient(135deg,#e8f5ff,#dcefff);
    color: #0788f5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    flex-shrink: 0;
}

.activity-text {
    font-size: 9px;
    line-height: 1.5;
    color: #425b73;
}

.activity-text small {
    display: block;
    color: #9aa8b7;
    margin-top: 2px;
    font-size: 8px;
}

/* ================= TABLE ================= */

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: linear-gradient(180deg,#f8fbff,#f4f8fc);
    padding: 12px 14px;
    text-align: left;
    color: #71869c;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: .2px;
}

td {
    padding: 13px 14px;
    border-top: 1px solid #edf2f6;
    font-size: 9px;
    color: #526a80;
}

tr {
    transition: .2s;
}

tbody tr:hover {
    background: #f7fbff;
}

td:first-child {
    color: #163d63;
    font-weight: 700;
}

/* ================= STATUS ================= */

.status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 7px;
    font-weight: 700;
    letter-spacing: .1px;
}

.status.diterima {
    background: #e3f3ff;
    color: #087edc;
}

.status.diproses {
    background: #fff1d4;
    color: #d88b00;
}

.status.didisposisi {
    background: #eee7ff;
    color: #8055d8;
}

.status.diarsipkan {
    background: #e2f8ef;
    color: #079667;
}

/* ================= LINK ================= */

a {
    transition: .2s;
}

.see-all {
    color: #0788f5;
    font-size: 8px;
    font-weight: 600;
    text-decoration: none;
}

.see-all:hover {
    color: #005db5;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 1000px) {

    .stats {
        grid-template-columns: repeat(2,1fr);
    }

    .grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {

    .main {
        margin-left: 70px;
    }

    .search,
    .top-user div {
        display: none;
    }

    .content {
        padding: 15px;
    }

    .stats {
        gap: 10px;
    }

    .stat,
    .stat-card {
        padding: 14px;
    }
}
</style>

<div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="top-left">
            <div class="menu-btn">☰</div>
            <div class="page-title">Dashboard</div>
        </div>

        <div class="top-right">

            <input
                type="text"
                class="search"
                placeholder="⌕  Cari dokumen..."
            >

            <div class="top-user">
                <div class="top-avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'AD',0,2)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->nama ?? 'Admin SIMARSIP' }}</strong>
                    <span>{{ auth()->user()->role->nama ?? 'Administrator' }}</span>
                </div>
            </div>

        </div>
    </header>

    <section class="content">

        <!-- WELCOME -->
        <div class="welcome">
            <small>SIMARSIP · SISTEM MANAJEMEN ARSIP</small>

            <h1>
                Selamat Datang,
                {{ auth()->user()->nama ?? 'Admin SIMARSIP' }}
            </h1>

            <p>
                Pantau seluruh aktivitas surat dan arsip dalam satu dashboard.
            </p>
        </div>

        <!-- STAT -->
        <div class="stats">

            <div class="stat">
                <div class="stat-icon i-blue">▣</div>
                <h2>{{ $totalSuratMasuk }}</h2>
                <p>Total Surat Masuk</p>
            </div>

            <div class="stat">
                <div class="stat-icon i-green">➤</div>
                <h2>{{ $totalSuratKeluar }}</h2>
                <p>Total Surat Keluar</p>
            </div>

            <div class="stat">
                <div class="stat-icon i-purple">▤</div>
                <h2>{{ $totalSpt }}</h2>
                <p>Total SPT</p>
            </div>

            <div class="stat">
                <div class="stat-icon i-orange">◷</div>
                <h2>{{ $suratBulanIni }}</h2>
                <p>Surat Masuk Bulan Ini</p>
            </div>

        </div>

        <!-- MONTHLY + ACTIVITY -->
        <div class="grid">

            <div class="card">

                <div class="card-head">
                    <div>
                        <h3>Aktivitas Surat Bulanan</h3>
                        <span>{{ now()->format('Y') }}</span>
                    </div>
                </div>

                <div class="month-box">

    @php
        $namaBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $maxMasuk = max($suratMasukBulanan);
        $maxKeluar = max($suratKeluarBulanan);

        $maxChart = max($maxMasuk, $maxKeluar);
        $maxChart = $maxChart > 0 ? $maxChart : 1;
    @endphp

    <div class="chart-area">

        @foreach($namaBulan as $index => $nama)

            @php
                $masuk = $suratMasukBulanan[$index] ?? 0;
                $keluar = $suratKeluarBulanan[$index] ?? 0;

                $tinggiMasuk = $masuk > 0
                    ? max(($masuk / $maxChart) * 100, 6)
                    : 2;

                $tinggiKeluar = $keluar > 0
                    ? max(($keluar / $maxChart) * 100, 6)
                    : 2;
            @endphp

            <div class="chart-column">

                <div class="chart-bars">

                    <div class="bar-wrap">
                        <div
                            class="chart-bar masuk"
                            style="height: {{ $tinggiMasuk }}%;"
                            data-tooltip="Surat Masuk: {{ $masuk }}"
                        ></div>
                    </div>

                    <div class="bar-wrap">
                        <div
                            class="chart-bar keluar"
                            style="height: {{ $tinggiKeluar }}%;"
                            data-tooltip="Surat Keluar: {{ $keluar }}"
                        ></div>
                    </div>

                </div>

                <span class="chart-month">
                    {{ $nama }}
                </span>

            </div>

        @endforeach

    </div>

    <div class="chart-legend">

        <div class="legend-item">
            <span class="legend-dot masuk"></span>
            Surat Masuk
        </div>

        <div class="legend-item">
            <span class="legend-dot keluar"></span>
            Surat Keluar
        </div>

    </div>

</div>

            </div>

            <!-- AKTIVITAS -->
            <div class="card">

                <div class="card-head">
                    <h3>Aktivitas Terbaru</h3>
                    <span>Terbaru</span>
                </div>

                <div class="activity">

                    @forelse($suratMasukTerbaru->take(4) as $surat)

                        <div class="activity-item">

                            <div class="activity-icon">
                                ▣
                            </div>

                            <div class="activity-text">

                                Surat masuk
                                <strong>
                                    {{ $surat->nomor_surat }}
                                </strong>

                                <small>
                                    {{ $surat->pengirim }}
                                </small>

                            </div>

                        </div>

                    @empty

                        <div style="padding:25px;text-align:center;font-size:9px;color:#9aa8b7;">
                            Belum ada aktivitas.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        <!-- SURAT TERBARU -->
        <div class="table-card">

            <div class="card-head">
                <div>
                    <h3>Surat Masuk Terbaru</h3>
                    <span>Data terbaru dari sistem</span>
                </div>

                <a
                    href="{{ route('surat-masuk.index') }}"
                    style="font-size:8px;color:#0788f5;text-decoration:none;"
                >
                    Lihat semua →
                </a>
            </div>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($suratMasukTerbaru as $surat)

                            <tr>

                                <td>
                                    {{ $surat->nomor_surat ?? '-' }}
                                </td>

                                <td>
                                    {{ $surat->pengirim ?? '-' }}
                                </td>

                                <td>
                                    {{ $surat->perihal ?? '-' }}
                                </td>

                                <td>
                                    {{ $surat->tanggal_surat
                                        ? $surat->tanggal_surat->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="status {{ $surat->status }}">
                                        {{ ucfirst($surat->status ?? '-') }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    Belum ada surat masuk.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</div>

@if(request('login') === 'success')
<script>
setTimeout(function () {
    const modal = document.getElementById('loginSuccessModal');

    if (modal) {
        modal.remove();
    }
}, 2000);
</script>
@endif

@endsection