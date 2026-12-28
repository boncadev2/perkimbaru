<!DOCTYPE html>
<html>
<head>
<?php $this->load->view('_partials/csrf'); ?>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Ocu RahMan - Profesional Dashboard</title>
<link rel="icon" type="image/x-icon" href="<?=base_url('assets/img/favicon-32x32.png')?>">

	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
	
	<!-- Fonts and Icons -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
	
	<!-- Line Awesome Icons -->
<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">


	<!-- CSS Files -->
	<link rel="stylesheet" href="<?=base_url('assets/css/bootstrap.min.css')?>">
	<link rel="stylesheet" href="<?=base_url('assets/css/custom-dashboard.css?v=' . (file_exists(FCPATH . 'assets/css/custom-dashboard.css') ? filemtime(FCPATH . 'assets/css/custom-dashboard.css') : time()))?>">
	<link rel="stylesheet" href="<?=base_url('assets/css/dataTables.bootstrap4.min.css')?>">
	<link rel="stylesheet" href="<?=base_url('assets/css/responsive.bootstrap4.min.css')?>">
	<link rel="stylesheet" href="<?=base_url('assets/css/select2.min.css')?>">
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	
	<style>
		@keyframes l26 { 100% {transform:rotate(1turn)} }
		.non-underline-link { text-decoration: none !important; }
		.navbar-toggle { display: block; }
		label.col-form-label{
			padding-top:6px;
			padding-bottom:6px;
			font-size:13px;
			font-weight:600;
		}

		/* ===== Header / logo — tema oranye tetap, tampilan dirapikan ===== */
		.wrapper .main-header {
			box-shadow: 0 2px 14px rgba(124, 45, 18, .28);
		}

		.logo-header {
			padding-left: 12px !important;
		}

		.logo-header .app-brand {
			gap: 11px;
			margin-left: 0;
			padding: 6px 4px 6px 0;
			border-radius: 10px;
			transition: background .15s ease;
		}

		.logo-header .app-brand:hover {
			background: rgba(255, 255, 255, .10);
		}

		.logo-header .brand-mark {
			display: inline-grid;
			place-items: center;
			width: 54px;
			height: 54px;
			flex: 0 0 54px;
			overflow: hidden;
			border: 2px solid rgba(255, 255, 255, .65);
			border-radius: 50%;
			background: #ffffff;
			box-shadow: 0 2px 8px rgba(124, 45, 18, .35);
		}

		.logo-header .brand-mark img {
			/* Diperbesar supaya gambar memenuhi bingkai lingkaran,
			   margin putih bawaan gambar terdorong keluar */
			width: 132%;
			height: 132%;
			max-width: none;
			object-fit: cover;
			display: block;
		}

		.logo-header .brand-copy {
			display: flex;
			flex-direction: column;
			line-height: 1.15;
		}

		.logo-header .brand-copy strong {
			color: #ffffff;
			font-size: 20px;
			font-weight: 800;
			letter-spacing: .02em;
			white-space: nowrap;
		}

		.logo-header .brand-copy small {
			color: rgba(255, 237, 213, .92);
			font-size: 11.5px;
			font-weight: 700;
			letter-spacing: .14em;
			text-transform: uppercase;
			white-space: nowrap;
		}
	</style>
</head>
<body>
<script src="<?=base_url('assets/jquery/jquery.min.js')?>"></script>
<script src="<?= base_url('assets/js/sweetalert2@11.js') ?>"></script>
<script src="<?= base_url('assets/js/psu_map_style.js?v=' . (defined('ENVIRONMENT') && ENVIRONMENT === 'development' ? time() : '2.2')) ?>"></script>

    <div class="wrapper">
        <div class="main-header">
            
            <div class="logo-header d-flex align-items-center">
                
                <a href="<?=base_url('dashboard')?>" class="app-brand logo d-flex align-items-center non-underline-link">
                    <span class="brand-mark">
                        <img src="<?=base_url('assets/img/ocurahman.jpg')?>" alt="Logo">
                    </span>
                    <span class="brand-copy">
                        <strong>OCU RahMan</strong>
                        <small>PERKIM Kampar</small>
                    </span>
                </a>

                <button class="navbar-toggler sidenav-toggler mobile-sidenav-toggler ml-auto d-lg-none" type="button" data-toggle="collapse" data-target="collapse" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation" style="border: none; background: transparent; color: #fff; font-size: 22px; padding: 4px 8px;">
                    <i class="la la-bars"></i>
                </button>
                <style>
                    @media (min-width: 992px) {
                        .mobile-sidenav-toggler { display: none !important; }
                    }
                </style>

            </div>
