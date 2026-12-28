<style>
    /* Tombol hamburger sidebar (navbar-toggler / sidenav-toggler /
       topbar-sidebar-toggler) diperkecil — menimpa ukuran Bootstrap & template */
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
        /* Hilangkan garis vertikal di kiri-kanan tombol (border & bayangan) */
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

    /* Tombol digeser ke kiri, rapat ke tepi kiri topbar (hilangkan padding kiri
       navbar & container-fluid yang membuat tombol menjorok ke dalam) */
    .navbar-header { padding-left: 0 !important; }
    .navbar-header .container-fluid { padding-left: 0 !important; }

    /* Satukan gradien header — satu gradien utuh dari ujung ke ujung.
       Gradien dipasang di .main-header (induk logo + navbar), lalu
       .logo-header dan .navbar-header dibuat transparan supaya gradien
       induk terlihat menyatu tanpa garis vertikal di pertemuan keduanya.
       Warna diambil dari header yang sekarang: oranye terang di kiri
       (#cc692e) meredup ke oranye-merah di kanan (#903b1e). */
    .wrapper .main-header {
        background: linear-gradient(90deg, #cc692e 0%, #903b1e 100%) !important;
    }
    .wrapper .main-header .logo-header,
    .wrapper .main-header .navbar-header {
        background: transparent !important;
        /* Hilangkan garis vertikal di samping kiri hamburger: border &
           bayangan pada logo-header (sisi kanan) dan navbar-header
           (sisi kiri) yang masih menempel meski gradien sudah menyatu */
        border: none !important;
        box-shadow: none !important;
    }
    .navbar-header .container-fluid {
        border: none !important;
        box-shadow: none !important;
    }
    /* Hilangkan garis pemisah vertikal di antara tombol hamburger dan judul */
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
