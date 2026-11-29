<style>
    * {
        box-sizing: border-box;
    }

    .sidebar {
        width: 225px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        z-index: 1000;

        display: flex;
        flex-direction: column;

        background:
            radial-gradient(circle at 20% 80%, rgba(0, 132, 255, .12), transparent 30%),
            linear-gradient(180deg, #061d3a 0%, #06284b 55%, #041b35 100%);

        color: white;
        font-family: 'Inter', Arial, sans-serif;
        overflow-y: auto;
overflow-x: hidden;

        border-right: 1px solid rgba(255,255,255,.05);
    }

    /* ================= LOGO ================= */

    .logo-area {
        height: 78px;
        padding: 0 18px;
        display: flex;
        align-items: center;
        gap: 11px;

        border-bottom: 1px solid rgba(255,255,255,.07);
    }

    .logo-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(135deg, #0798ff, #086bd8);
        box-shadow: 0 7px 20px rgba(0,132,255,.25);

        font-size: 17px;
        font-weight: 700;
    }

    .logo-text strong {
        display: block;
        font-size: 15px;
        letter-spacing: .3px;
    }

    .logo-text span {
        display: block;
        margin-top: 3px;

        font-size: 8px;
        color: #89a8c9;
        letter-spacing: .2px;
    }

    /* ================= MENU ================= */

    .menu-title {
        margin: 20px 17px 8px;

        font-size: 8px;
        font-weight: 700;
        letter-spacing: 1.3px;
        color: #5f86ae;
    }

    .menu {
        padding: 0 9px;
    }

    .menu a {
        height: 40px;
        padding: 0 13px;
        margin-bottom: 4px;

        display: flex;
        align-items: center;
        gap: 11px;

        border-radius: 9px;

        color: #c4d4e6;
        text-decoration: none;

        font-size: 11px;
        font-weight: 500;

        transition: .2s ease;
    }

    .menu a:hover {
        background: rgba(31, 145, 255, .10);
        color: #ffffff;
        transform: translateX(2px);
    }

    .menu a.active {
        background: linear-gradient(
            90deg,
            rgba(8, 137, 245, .95),
            rgba(15, 103, 207, .82)
        );

        color: white;

        box-shadow:
            0 7px 18px rgba(0, 111, 220, .18),
            inset 0 1px 0 rgba(255,255,255,.08);
    }

    .icon {
        width: 19px;
        min-width: 19px;

        display: flex;
        justify-content: center;
        align-items: center;

        color: #82a9cf;
        font-size: 13px;

        transition: .2s;
    }

    .menu a:hover .icon,
    .menu a.active .icon {
        color: white;
    }

    /* ================= USER ================= */

    .admin-user {
        margin-top: auto;
        padding: 13px 12px 15px;

        border-top: 1px solid rgba(255,255,255,.07);
    }

    .admin-box {
        padding: 10px 9px;

        display: flex;
        align-items: center;
        gap: 10px;

        border-radius: 11px;

        background: rgba(255,255,255,.055);
        border: 1px solid rgba(255,255,255,.06);

        transition: .2s ease;
    }

    .admin-box:hover {
        background: rgba(255,255,255,.085);
    }

    .avatar {
        width: 35px;
        height: 35px;
        min-width: 35px;

        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(135deg, #0798ff, #0967d5);

        color: white;
        font-size: 10px;
        font-weight: 800;

        box-shadow: 0 5px 15px rgba(0,130,255,.2);
    }

    .admin-info {
        min-width: 0;
        flex: 1;
    }

    .admin-info strong {
        display: block;

        max-width: 130px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;

        font-size: 10px;
        color: white;
    }

    .admin-info span {
        display: block;
        margin-top: 3px;

        max-width: 130px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;

        font-size: 8px;
        color: #8ba8c7;
    }

    .online-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #32d583;
        box-shadow: 0 0 8px rgba(50,213,131,.6);
        margin-left: auto;
    }
    .logout-btn {
    width: 100%;
    margin-top: 9px;
    padding: 9px 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid rgba(255,255,255,.06);
    border-radius: 9px;
    background: transparent;
    color: #9db3ca;
    font-family: inherit;
    font-size: 10px;
    cursor: pointer;
    transition: .2s ease;
}

.logout-btn:hover {
    background: rgba(255,255,255,.07);
    color: #ffffff;
}

.logout-btn .icon {
    color: #82a9cf;
    font-size: 13px;
}
.logout-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(3, 15, 30, .55);
    backdrop-filter: blur(4px);
    opacity: 0;
    visibility: hidden;
    transition: .2s ease;
}

.logout-modal.show {
    opacity: 1;
    visibility: visible;
}

.logout-modal-box {
    width: 350px;
    padding: 26px;
    text-align: center;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    transform: scale(.95);
    transition: .2s ease;
}

.logout-modal.show .logout-modal-box {
    transform: scale(1);
}

.logout-modal-icon {
    width: 45px;
    height: 45px;
    margin: 0 auto 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eaf5ff;
    color: #087ee5;
    font-size: 20px;
}

.logout-modal-box h3 {
    margin: 0 0 7px;
    color: #102a43;
    font-size: 17px;
}

.logout-modal-box p {
    margin: 0 0 22px;
    color: #718096;
    font-size: 12px;
}

.logout-modal-actions {
    display: flex;
    gap: 9px;
}

.logout-modal-actions button {
    flex: 1;
    padding: 10px;
    border: 0;
    border-radius: 8px;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
}

.btn-batal {
    background: #edf2f7;
    color: #526274;
}

.btn-keluar {
    background: #087ee5;
    color: white;
}

.btn-batal:hover {
    background: #e2e8f0;
}

.btn-keluar:hover {
    background: #066dcc;
}
</style>


<aside class="sidebar">

    {{-- ================= LOGO ================= --}}
    <div class="logo-area">

        <div class="logo-icon">
            ▣
        </div>

        <div class="logo-text">
            <strong>SIMARSIP</strong>
            <span>Administrasi Surat</span>
        </div>

    </div>


    {{-- ================= MENU UTAMA ================= --}}
    <div class="menu-title">
        MENU UTAMA
    </div>

    <nav class="menu">

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon">⌂</span>
            <span>Dashboard</span>
        </a>


        <a href="{{ route('surat-masuk.index') }}"
           class="{{ request()->routeIs('surat-masuk.*') ? 'active' : '' }}">
            <span class="icon">▣</span>
            <span>Surat Masuk</span>
        </a>


        @if(in_array(auth()->user()->role_id, [3, 5]))

            <a href="{{ route('disposisi.index') }}"
               class="{{ request()->routeIs('disposisi.*') ? 'active' : '' }}">
                <span class="icon">↗</span>
                <span>Disposisi</span>
            </a>

        @endif


        <a href="{{ route('surat-keluar.index') }}"
           class="{{ request()->routeIs('surat-keluar.*') ? 'active' : '' }}">
            <span class="icon">➤</span>
            <span>Surat Keluar</span>
        </a>


        <a href="{{ route('spt.index') }}"
           class="{{ request()->routeIs('spt.*') ? 'active' : '' }}">
            <span class="icon">▤</span>
            <span>SPT</span>
        </a>


        <a href="{{ route('arsip.index') }}"
           class="{{ request()->routeIs('arsip.*') ? 'active' : '' }}">
            <span class="icon">▱</span>
            <span>Arsip</span>
        </a>

    </nav>


    {{-- ================= ADMINISTRASI ================= --}}
    @if(auth()->user()->role_id == 3)

        <div class="menu-title">
            ADMINISTRASI
        </div>

        <nav class="menu">

            <a href="{{ route('laporan.index') }}"
   class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
    <span class="icon">⌁</span>
    <span>Laporan</span>
</a>


            <a href="{{ route('users.index') }}"
               class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="icon">♙</span>
                <span>Manajemen Pengguna</span>
            </a>


            <a href="{{ route('pengaturan.index') }}"
               class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                <span class="icon">⚙</span>
                <span>Pengaturan</span>
            </a>

        </nav>

    @endif


    {{-- ================= USER LOGIN ================= --}}
    <div class="admin-user">

        <div class="admin-box">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->nama ?? 'AD', 0, 2)) }}
            </div>

            <div class="admin-info">

               <strong>
    {{ auth()->user()->nama ?? 'User SIMARSIP' }}
</strong>

<span>
    @if(auth()->user()->role_id == 3)
        Administrator
    @elseif(auth()->user()->role_id == 5)
        Kepala Dinas
    @else
        Operator Bidang {{ auth()->user()->bidang ?? '-' }}
    @endif
</span>

            </div>

            <div class="online-dot">

            </div>
        </div>

    <form id="logoutForm" action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="button" class="logout-btn" onclick="openLogoutModal()">
        <span class="icon">↪</span>
        <span>Logout</span>
    </button>
</form>

    </div>

<!-- MODAL LOGOUT -->
<div id="logoutModal" class="logout-modal">
    <div class="logout-modal-box">
        <div class="logout-modal-icon">↪</div>

        <h3>Apakah Anda yakin?</h3>
        <p>Anda akan keluar dari akun SIMARSIP.</p>

        <div class="logout-modal-actions">
            <button type="button" class="btn-batal" onclick="closeLogoutModal()">
                Batal
            </button>

            <button type="button" class="btn-keluar" onclick="confirmLogout()">
                Ya, Keluar
            </button>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        document.getElementById('logoutModal').classList.add('show');
    }

    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.remove('show');
    }

    function confirmLogout() {
        document.getElementById('logoutForm').submit();
    }

    document.getElementById('logoutModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLogoutModal();
        }
    });
</script>
</aside>