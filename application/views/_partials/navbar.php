<style>
    /* Tombol hamburger sidebar diperkecil — menimpa ukuran Bootstrap & template */
    .navbar-header .navbar-toggler.sidenav-toggler.topbar-sidebar-toggler {
        width: 34px !important;
        height: 34px !important;
        min-width: 34px !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 16px !important;
        line-height: 1 !important;
        border: none !important;
        box-shadow: none !important;
        outline: none !important;
    }
    .navbar-header .navbar-toggler.sidenav-toggler.topbar-sidebar-toggler .navbar-toggler-icon {
        width: 18px !important;
        height: 18px !important;
        font-size: 18px !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .navbar-header .navbar-toggler.sidenav-toggler.topbar-sidebar-toggler .navbar-toggler-icon i {
        font-size: 18px !important;
        line-height: 1 !important;
    }
    .navbar-header { padding-left: 0 !important; }
    .navbar-header .container-fluid { padding-left: 0 !important; }

    /* Satu gradien utuh dari ujung ke ujung header, tema oranye tetap:
       oranye terang di kiri (#cc692e) ke oranye-merah di kanan (#903b1e) */
    .wrapper .main-header {
        background: linear-gradient(90deg, #cc692e 0%, #903b1e 100%) !important;
    }
    .wrapper .main-header .logo-header,
    .wrapper .main-header .navbar-header {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    .navbar-header .container-fluid {
        border: none !important;
        box-shadow: none !important;
    }
    .navbar-header .navbar-left,
    .navbar-header .topbar-title {
        border-left: none !important;
        box-shadow: none !important;
    }
    #navbarDropdown,
    #navbarDropdown:hover,
    #navbarDropdown:focus,
    #navbarDropdown:active,
    .nav-item.show > #navbarDropdown {
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        border: none !important;
        outline: none !important;
    }
    @media (max-width: 991.98px) {
        .navbar-header .container-fluid {
            display: flex !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
        }
        .navbar-header .navbar-left {
            order: 1 !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }
        .navbar-header .topbar-toggler {
            order: 2 !important;
            margin-left: 4px !important;
        }
        .navbar-header .navbar-toggler.sidenav-toggler.topbar-sidebar-toggler {
            order: 3 !important;
            margin-left: auto !important;
            margin-right: 4px !important;
            display: inline-flex !important;
            color: #fff !important;
        }
    }

    /* ===== Navbar dirapikan — tema gradasi oranye tetap ===== */
    .navbar-header .topbar-title {
        display: flex;
        flex-direction: column;
        justify-content: center;
        line-height: 1.2;
        padding-left: 6px;
    }
    .navbar-header .topbar-title strong {
        color: #ffffff;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: .01em;
        white-space: nowrap;
    }
    .navbar-header .topbar-title span {
        color: rgba(255, 237, 213, .9);
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }
    .navbar-header .navbar-toggler.sidenav-toggler.topbar-sidebar-toggler,
    .navbar-header .topbar-toggler {
        border-radius: 50% !important;
        color: #ffffff !important;
        transition: background .15s ease;
    }
    .navbar-header .navbar-toggler.sidenav-toggler.topbar-sidebar-toggler:hover,
    .navbar-header .topbar-toggler:hover {
        background: rgba(255, 255, 255, .16) !important;
    }
    .navbar-header .topbar-toggler {
        width: 34px;
        height: 34px;
        padding: 0;
        border: none;
        background: transparent;
        font-size: 18px;
        line-height: 1;
    }
    /* Lonceng dan profil sejajar tengah */
    .navbar-header .topbar-nav {
        align-items: center !important;
    }
    .navbar-header .topbar-nav > .nav-item {
        display: flex;
        align-items: center;
    }
    .navbar-header .topbar-nav > .nav-item > .nav-link {
        display: inline-flex !important;
        align-items: center;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        line-height: 1;
    }
    .navbar-header #navbarDropdown::after {
        display: none !important;
    }
    .navbar-header .nav-icon-btn {
        position: relative;
        display: inline-grid !important;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        color: #ffffff !important;
        font-size: 20px;
        transition: background .15s ease;
    }
    .navbar-header .nav-icon-btn,
    .navbar-header .nav-icon-btn:hover,
    .navbar-header .nav-icon-btn:focus,
    .navbar-header .nav-icon-btn:active {
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
    }
    .navbar-header .nav-icon-btn .notification {
        position: absolute;
        top: 2px;
        right: 0;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border: none;
        border-radius: 999px;
        color: #dc2626;
        background: #ffffff;
        box-shadow: 0 1px 4px rgba(124, 45, 18, .35);
        font-size: 10px;
        font-weight: 800;
        line-height: 13px;
        text-align: center;
    }
    .navbar-header #profileDropdown {
        gap: 2px;
        padding: 3px 10px 3px 4px !important;
        border-radius: 999px;
        color: #ffffff !important;
        transition: background .15s ease;
    }
    .navbar-header #profileDropdown:hover,
    .navbar-header #profileDropdown:focus {
        background: rgba(255, 255, 255, .16) !important;
    }
    .navbar-header #profileDropdown::after {
        margin-left: 6px;
        color: rgba(255, 237, 213, .95);
    }
    .navbar-header .topbar-avatar {
        width: 30px !important;
        height: 30px !important;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, .65);
        background: #ffffff;
    }
    .navbar-header .profile-meta { line-height: 1.15; }
    .navbar-header .profile-meta .font-weight-bold {
        color: #ffffff;
        font-size: 12px;
        font-weight: 800 !important;
        white-space: nowrap;
    }
    .navbar-header .profile-meta small {
        color: rgba(255, 237, 213, .9);
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }
    .navbar-header .btn-topbar-login {
        padding: 7px 18px;
        border: none;
        border-radius: 999px;
        color: #9a3412 !important;
        background: #ffffff;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 2px 8px rgba(124, 45, 18, .3);
        transition: background .15s ease;
    }
    .navbar-header .btn-topbar-login:hover { background: #ffedd5; }
    .navbar-header .dropdown-menu {
        margin-top: 10px;
        padding: 6px;
        border: 1px solid #f3e2d3;
        border-radius: 12px;
        box-shadow: 0 18px 42px rgba(124, 45, 18, .20);
    }
    .navbar-header .notif-box { min-width: 320px; }
    .navbar-header .notif-header {
        padding: 10px 12px 8px;
        border-bottom: 1px solid #ffedd5;
    }
    .navbar-header .notif-header .textnotif {
        color: #9a3412 !important;
        font-size: 13px;
        line-height: 1.45;
    }
    .navbar-header .notif-center {
        max-height: 320px;
        overflow-y: auto;
    }
    .navbar-header .notif-item {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 12px;
        border-radius: 9px;
        color: #334155;
        text-decoration: none !important;
        transition: background .15s ease;
    }
    .navbar-header .notif-item:hover { background: #fff7ed; }
    .navbar-header .notif-icon-circle {
        display: inline-grid;
        place-items: center;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        border-radius: 50%;
        color: #c2410c;
        background: #ffedd5;
        font-size: 18px;
    }
    .navbar-header .notif-content {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
        min-width: 0;
    }
    .navbar-header .notif-user {
        color: #1e293b;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .navbar-header .notif-time {
        color: #94a3b8;
        font-size: 11.5px;
    }
    .navbar-header .notif-footer {
        padding: 6px 6px 2px;
        border-top: 1px solid #ffedd5;
    }
    .navbar-header .notif-footer .see-all {
        padding: 8px 10px;
        border-radius: 8px;
        color: #c2410c !important;
        font-size: 13px;
        text-decoration: none !important;
        transition: background .15s ease;
    }
    .navbar-header .notif-footer .see-all:hover { background: #fff7ed; }
    .navbar-header .dropdown-user { min-width: 280px; }
    .navbar-header .dropdown-user .user-box { padding: 14px 14px 10px; }
    .navbar-header .dropdown-user .user-box img {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border: 2px solid #ffedd5;
        border-radius: 50%;
        background: #fff7ed;
    }
    .navbar-header .dropdown-user .user-box h5 {
        color: #1e293b;
        font-size: 15px;
        font-weight: 800;
    }
    .navbar-header .dropdown-user .user-email {
        font-size: 12px;
        word-break: break-all;
    }
    .navbar-header .dropdown-user .btn-primary {
        border: none;
        border-radius: 8px;
        background: #c2410c;
        font-weight: 700;
    }
    .navbar-header .dropdown-user .btn-primary:hover { background: #9a3412; }
    .navbar-header .dropdown-user .dropdown-divider {
        margin: 6px 8px;
        border-top-color: #ffedd5;
    }
    .navbar-header .dropdown-user #btnLogout {
        padding: 9px 14px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .navbar-header .dropdown-user #btnLogout:hover { background: #fef2f2; }
    @media (max-width: 991.98px) {
        .navbar-header .topbar-title strong { font-size: 13px; white-space: normal; }
        .navbar-header .topbar-title span { display: none; }
        .navbar-header .profile-meta { display: none; }
        .navbar-header #profileDropdown { padding-right: 6px !important; }
        .navbar-header #profileDropdown::after { display: none; }
    }

    /* Paksa lonceng tanpa background di semua keadaan (template memberi
       latar oval saat hover/fokus/dropdown terbuka) */
    .wrapper .main-header .navbar-header .topbar-nav .nav-item > #navbarDropdown,
    .wrapper .main-header .navbar-header .topbar-nav .nav-item > #navbarDropdown:hover,
    .wrapper .main-header .navbar-header .topbar-nav .nav-item > #navbarDropdown:focus,
    .wrapper .main-header .navbar-header .topbar-nav .nav-item > #navbarDropdown:active,
    .wrapper .main-header .navbar-header .topbar-nav .nav-item.show > #navbarDropdown,
    .wrapper .main-header .navbar-header .topbar-nav .nav-item > .nav-icon-btn,
    .wrapper .main-header .navbar-header .topbar-nav .nav-item > .nav-icon-btn:hover {
        background: transparent !important;
        background-color: transparent !important;
        background-image: none !important;
        border: none !important;
        box-shadow: none !important;
        outline: none !important;
    }
    .wrapper .main-header .navbar-header #navbarDropdown::before {
        display: none !important;
        background: transparent !important;
    }
    /* Angka notifikasi 3 digit tidak menimpa lonceng */
    .navbar-header .nav-icon-btn .notification {
        top: 0;
        right: -8px;
    }

    /* Ikon loncengnya sendiri tanpa background putih sama sekali */
    .wrapper .main-header .navbar-header #navbarDropdown .la-bell,
    .wrapper .main-header .navbar-header #navbarDropdown i,
    .wrapper .main-header .navbar-header .nav-icon-btn .la-bell,
    .wrapper .main-header .navbar-header .nav-icon-btn i {
        background: transparent !important;
        background-color: transparent !important;
        background-image: none !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
    .wrapper .main-header .navbar-header #navbarDropdown .la-bell::before,
    .wrapper .main-header .navbar-header .nav-icon-btn .la-bell::before {
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
    }
</style>

<nav class="navbar navbar-header navbar-expand-lg">
    <div class="container-fluid">
        <button class="navbar-toggler sidenav-toggler topbar-sidebar-toggler" type="button" data-toggle="collapse" data-target="collapse" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon small"><i class="la la-bars"></i></span>
        </button>

        <div class="navbar-left navbar-form nav-search mr-md-3">
            <div class="topbar-title">
                <strong>One Cloud Update: peRumAHan - permukiMAN</strong>
                <span>Mempercepat Gerak, Mempermudah Langkah</span>
            </div>
        </div>

        <button class="topbar-toggler ml-auto" type="button" aria-label="Toggle topbar">
            <i class="la la-ellipsis-v"></i>
        </button>
        
        <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
            <?php if($this->session->userdata('isLogin') == TRUE): ?>
            <!-- Bagian Item Dropdown Notifikasi -->
            <li class="nav-item dropdown hidden-caret mr-3">
                <a class="nav-link nav-icon-btn dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="la la-bell"></i>
                </a>
                <ul class="dropdown-menu notif-box dropdown-menu-right" aria-labelledby="navbarDropdown">
                    <li class="notif-header">
                        <div class="textnotif font-weight-bold text-dark"></div>
                    </li>
                    <li>
                        <div class="notif-center">
                            <!-- Daftar notifikasi dari AJAX akan masuk ke sini -->
                        </div>
                    </li>
                    <li class="notif-footer">
                        <a class="see-all d-flex justify-content-between align-items-center font-weight-bold text-dark" href="<?=base_url('verifikasi')?>"> 
                            <span>Lihat Semua Notifikasi</span> 
                            <i class="la la-angle-right"></i> 
                        </a>
                    </li>
                </ul>
            </li>
            
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle d-flex align-items-center"
       href="#"
       id="profileDropdown"
       data-toggle="dropdown"
       aria-haspopup="true"
       aria-expanded="false">

        <img src="<?=base_url('assets/img/defaultuser.png')?>"
             class="topbar-avatar rounded-circle"
             width="40"
             height="40">

        <div class="ml-2 text-left profile-meta">
            <div class="font-weight-bold">
                <?= $this->session->userdata('username') ?>
            </div>

            <small>
                <?= get_role_name(); ?>
            </small>
        </div>

    </a>

    <ul class="dropdown-menu dropdown-menu-right dropdown-user animated fadeIn">

            <li>
                <div class="user-box">

                    <div class="d-flex align-items-center">

                        <img src="<?=base_url('assets/img/defaultuser.png')?>">

                        <div class="ml-3">
                            <h5 class="mb-1 font-weight-bold">
                                <?= $this->session->userdata('username') ?>
                            </h5>

                            <small class="text-muted">
                                <?= get_role_name(); ?>
                            </small>

                            <div class="text-muted mt-1 user-email">
                                <?= isset($user[0]->email) ? $user[0]->email : '-' ?>
                            </div>

                            <a href="<?=base_url('User/getProfil')?>"
                            class="btn btn-primary btn-sm mt-3">
                                <i class="fa fa-user mr-1"></i>
                                View Profile
                            </a>

                        </div>

                    </div>

                </div>
            </li>

        <div class="dropdown-divider"></div>

        <a class="dropdown-item text-danger py-2" id="btnLogout">
            <i class="fa fa-power-off"></i> Logout
        </a>
    </ul>
</li>
            <?php else: ?>
            <li class=" button nav-item ">
                <a href="<?=base_url('login')?>"
                class="btn btn-topbar-login btn-sm">
                    <i class="fa fa-user mr-1"></i>
                    Login
                </a>
            </li>
            

            <?php endif; ?>
        </ul>
        
    </div>
</nav>
</div>

<script>
$(document).ready(()=>{
    //logout
    $('#btnLogout').click( e => {
        Swal.fire({
            title: "Konfirmasi Logout",
            text: "Apakah Anda yakin ingin keluar dari aplikasi?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#f97316",
            cancelButtonColor: "#64748b",
            confirmButtonText: "Ya, Keluar"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "<?=base_url('login/logout')?>";
            }
        });
    });

    //notifikasi
    <?php if (cekAkses(1, 'is_view') && cekAkses(6, 'is_view')): ?>
   //notifikasi
    $.ajax({
            url: '<?= base_url('dashboard/getNotifikasi') ?>',
            method: 'POST',
            dataType: 'JSON'
	}).done(resp => {
		if (resp.success) {
			var jumlah = resp.data2;
			var data = resp.data;
			
            // Menampilkan badge angka notifikasi merah
            if(jumlah.jumlah > 0){
                $(".la-bell").append(`<span class="notification">${jumlah.jumlah}</span>`);
            }
            // Judul Header Notifikasi
            $(".textnotif").html(`Ada ${jumlah.jumlah} data yang belum<br>Validasi`);

            // Mengisi daftar notifikasi
            for (i = 0; i < data.length; ++i) {
                $(".notif-center").append(`
                    <a href="<?=base_url('verifikasi')?>" class="notif-item">
                        <div class="notif-icon-circle"> 
                            <i class="la la-user-plus"></i> 
                        </div>
                        <div class="notif-content">
                            <span class="notif-user">${data[i].username}</span>
                            <span class="notif-time">${data[i].date_create}</span> 
                        </div>
                    </a>
                 `);
            }
		}
	});
    <?php endif; ?>
});
</script>
