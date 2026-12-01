<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   // dapat diakses baik login maupun guest
}
?>

<style>
    .manual-book-page {
        min-height: calc(100vh - var(--header-height));
        padding: 24px !important;
        color: #1e293b;
        background: #f8fafc !important;
    }
    .manual-book-hero {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 28px 32px;
        margin-bottom: 20px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15);
        position: relative;
        overflow: hidden;
    }
    .manual-book-hero::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(249, 115, 22, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .manual-book-hero h1 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .manual-book-hero p {
        margin: 0;
        font-size: 13px;
        color: #94a3b8;
        max-width: 750px;
        line-height: 1.5;
    }

    /* SEARCH & ACTION BAR */
    .manual-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .manual-search-box {
        flex: 1;
        min-width: 280px;
        position: relative;
    }
    .manual-search-box input {
        width: 100%;
        height: 42px;
        padding: 10px 16px 10px 42px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 13px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
    .manual-search-box input:focus {
        outline: none;
        border-color: #f97316;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.18);
    }
    .manual-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 18px;
    }
    .manual-btn-group {
        display: flex;
        gap: 8px;
    }
    .manual-btn-group button {
        height: 42px;
        padding: 0 16px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .manual-btn-group button:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }

    /* COLLAPSIBLE MODULE CARD */
    .module-accordion-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: all 0.25s ease;
    }
    .module-accordion-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.04);
    }
    .module-accordion-header {
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        background: #ffffff;
        user-select: none;
        transition: background 0.2s ease;
    }
    .module-accordion-header:hover {
        background: #fafafa;
    }
    .module-accordion-card.active .module-accordion-header {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
    }

    .module-title-area {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .module-badge-num {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #1e293b;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .module-title-info h3 {
        font-size: 15px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .module-title-info p {
        margin: 2px 0 0;
        font-size: 12px;
        color: #64748b;
    }

    .module-header-action {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .toggle-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: transform 0.3s ease, background 0.2s ease;
    }
    .module-accordion-card.active .toggle-icon {
        transform: rotate(180deg);
        background: #f97316;
        color: #ffffff;
    }

    /* CARD BODY CONTENT */
    .module-accordion-body {
        padding: 20px 24px 24px;
        display: none;
        background: #ffffff;
    }
    .module-accordion-card.active .module-accordion-body {
        display: block;
    }

    /* STEP BY STEP ITEM */
    .step-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 10px;
    }
    .step-item {
        display: flex;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 12px 16px;
    }
    .step-number {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #334155;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .step-content {
        flex: 1;
    }
    .step-content h4 {
        font-size: 13.5px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #0f172a;
    }
    .step-content p {
        font-size: 12px;
        color: #475569;
        margin: 0;
        line-height: 1.5;
    }
    .step-content ul {
        margin: 6px 0 0 16px;
        padding: 0;
        font-size: 12px;
        color: #475569;
    }
    .step-content li {
        margin-bottom: 3px;
    }

    /* TIP BADGE */
    .feature-tip {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 10px 14px;
        margin-top: 12px;
        font-size: 12px;
        color: #9a3412;
    }
    .feature-tip i {
        font-size: 16px;
        color: #ea580c;
        margin-top: 2px;
    }

    /* BACK TO TOP BUTTON */
    .back-top-btn {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #f97316;
        color: #ffffff;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);
        cursor: pointer;
        transition: all 0.2s ease;
        z-index: 99;
        opacity: 0;
        visibility: hidden;
    }
    .back-top-btn.show {
        opacity: 1;
        visibility: visible;
    }
    .back-top-btn:hover {
        background: #ea580c;
        transform: translateY(-2px);
    }
</style>

<div class="main-panel">
    <div class="content manual-book-page">
        <div class="container-fluid">

            <!-- HERO HEADER -->
            <section class="manual-book-hero">
                <h1><i class="la la-book"></i> Manual Book & Panduan Penggunaan</h1>
                <p>Daftar modul aplikasi OCU RahMan (Dinas Perumahan & Kawasan Permukiman Kabupaten Kampar). Klik pada modul untuk membuka rincian panduan penggunaan secara bertahap.</p>
            </section>

            <!-- SEARCH & TOOLBAR -->
            <div class="manual-toolbar">
                <div class="manual-search-box">
                    <i class="la la-search"></i>
                    <input type="text" id="manualSearch" placeholder="Cari modul (misal: login, dashboard, main data, verifikasi, perumahan)..." onkeyup="filterModules()">
                </div>
                <div class="manual-btn-group">
                    <button type="button" onclick="window.print()" style="background: #2563eb; color: #ffffff;">
                        <i class="la la-print"></i> Cetak / Simpan PDF
                    </button>
                    <button type="button" onclick="expandAllModules()">
                        <i class="la la-angle-double-down"></i> Buka Semua
                    </button>
                    <button type="button" onclick="collapseAllModules()">
                        <i class="la la-angle-double-up"></i> Tutup Semua
                    </button>
                </div>
            </div>

            <!-- DAFTAR 12 MODUL INTERAKTIF -->

            <!-- 1. LOGIN SYSTEM -->
            <div class="module-accordion-card guide-card" id="card-modul-1">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-1')">
                    <div class="module-title-area">
                        <div class="module-badge-num">1</div>
                        <div class="module-title-info">
                            <h3><i class="la la-key text-primary"></i> Modul 1: Login System & Otentikasi</h3>
                            <p>Tata cara masuk aplikasi, kredensial pengguna, pengenalan role, dan proteksi akun</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-primary px-3 py-2 d-none d-md-inline-block">Autentikasi</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    
                    <!-- ILUSTRASI VISUAL UI MOCKUP LAYAR LOGIN -->
                    <div class="row align-items-center my-3 p-3" style="background: #f1f5f9; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <div class="col-md-5 mb-3 mb-md-0">
                            <!-- Visual Box Form Login Mockup -->
                            <div style="background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08); border: 1px solid #cbd5e1; text-align: center;">
                                <div style="width: 48px; height: 48px; background: #eef5ff; color: #2563eb; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 10px;">
                                    <i class="la la-lock"></i>
                                </div>
                                <h5 style="font-weight: 800; font-size: 15px; color: #0f172a; margin-bottom: 4px;">Sistem Login OCU RahMan</h5>
                                <p style="font-size: 11px; color: #64748b; margin-bottom: 14px;">Masukkan Username & Password Akun</p>
                                
                                <div style="text-align: left; margin-bottom: 10px;">
                                    <small style="font-size: 10.5px; font-weight: 700; color: #475569;">Username</small>
                                    <div style="display: flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 7px; padding: 6px 10px; background: #f8fafc; margin-top: 2px;">
                                        <i class="la la-user" style="color: #94a3b8; font-size: 15px; margin-right: 6px;"></i>
                                        <span style="font-size: 11.5px; color: #334155;">admin_perkim</span>
                                    </div>
                                </div>

                                <div style="text-align: left; margin-bottom: 14px;">
                                    <small style="font-size: 10.5px; font-weight: 700; color: #475569;">Password</small>
                                    <div style="display: flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 7px; padding: 6px 10px; background: #f8fafc; margin-top: 2px;">
                                        <i class="la la-key" style="color: #94a3b8; font-size: 15px; margin-right: 6px;"></i>
                                        <span style="font-size: 11.5px; color: #334155;">••••••••••••</span>
                                    </div>
                                </div>

                                <button type="button" style="width: 100%; height: 36px; background: #2563eb; color: #ffffff; border: none; border-radius: 7px; font-weight: 700; font-size: 12px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                    <i class="la la-sign-in"></i> MASUK KE SISTEM
                                </button>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <h5 style="font-weight: 800; font-size: 15px; color: #0f172a; margin-bottom: 6px;">
                                <i class="la la-info-circle text-primary"></i> Ringkasan Modul Login
                            </h5>
                            <p style="font-size: 12.5px; color: #475569; line-height: 1.5; margin-bottom: 12px;">
                                Halaman login digunakan untuk meverifikasi kredensial akun pengguna sebelum mengelola data perumahan dan permukiman di Kabupaten Kampar.
                            </p>

                            <!-- Role Badges Graphic Grid -->
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px;">
                                <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 10px; display: flex; align-items: center; gap: 8px;">
                                    <i class="la la-user-shield" style="font-size: 20px; color: #dc2626;"></i>
                                    <div>
                                        <strong style="font-size: 11.5px; display: block; color: #0f172a;">Super Admin</strong>
                                        <span style="font-size: 10px; color: #64748b;">Akses Penuh Seluruh Menu</span>
                                    </div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 10px; display: flex; align-items: center; gap: 8px;">
                                    <i class="la la-check-circle" style="font-size: 20px; color: #ea580c;"></i>
                                    <div>
                                        <strong style="font-size: 11.5px; display: block; color: #0f172a;">Verifikator</strong>
                                        <span style="font-size: 10px; color: #64748b;">Verifikasi Data Survei</span>
                                    </div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 10px; display: flex; align-items: center; gap: 8px;">
                                    <i class="la la-map-marker" style="font-size: 20px; color: #16a34a;"></i>
                                    <div>
                                        <strong style="font-size: 11.5px; display: block; color: #0f172a;">Surveyor</strong>
                                        <span style="font-size: 10px; color: #64748b;">Input Pendataan Lapangan</span>
                                    </div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 10px; display: flex; align-items: center; gap: 8px;">
                                    <i class="la la-eye" style="font-size: 20px; color: #2563eb;"></i>
                                    <div>
                                        <strong style="font-size: 11.5px; display: block; color: #0f172a;">Guest / Publik</strong>
                                        <span style="font-size: 10px; color: #64748b;">Lihat Statistik & Informasi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP BY STEP LIST DETIL -->
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Membuka Halaman Login</h4>
                                <p>Akses alamat website <code>http://localhost/perkimbaru/login</code> pada peramban (browser) atau klik tombol <strong>Login</strong> pada bagian kanan atas bar navigasi utama.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h4>Memasukkan Username dan Password Akun</h4>
                                <p>Ketikkan <strong>Username</strong> dan <strong>Password</strong> akun resmi Anda, kemudian klik tombol biru <strong>Masuk Ke Sistem</strong>.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h4>Otentikasi & Redirect Ke Dashboard</h4>
                                <p>Jika kredensial sesuai, sistem akan secara otomatis mengarahkan Anda ke halaman utama <strong>Dashboard PERKIM</strong> sesuai dengan tingkat hak akses role akun Anda.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h4>Proses Keluar Sistem (Logout)</h4>
                                <p>Untuk mengakhiri sesi, klik foto/nama profil pada pojok kanan atas navbar lalu klik <strong>Logout</strong> untuk menjaga keamanan akun Anda.</p>
                            </div>
                        </div>
                    </div>

                    <div class="feature-tip">
                        <i class="la la-shield text-danger"></i>
                        <div><strong>Tips Keamanan Akun:</strong> Jangan membagikan password akun Anda kepada pihak lain. Apabila lupa password, hubungi Super Admin untuk proses reset password melalui <strong>Modul Data User</strong>.</div>
                    </div>
                </div>
            </div>

            <!-- 2. DASHBOARD -->
            <div class="module-accordion-card guide-card" id="card-modul-2">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-2')">
                    <div class="module-title-area">
                        <div class="module-badge-num">2</div>
                        <div class="module-title-info">
                            <h3><i class="la la-dashboard text-success"></i> Modul 2: Dashboard Eksekutif</h3>
                            <p>Ringkasan statistik real-time, 6 kartu indikator rumah, 8 navigasi modul utama, dan prioritas kerja</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-success px-3 py-2 d-none d-md-inline-block">Statistik Real</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    
                    <!-- ILUSTRASI REAL MOCKUP DASHBOARD -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        
                        <!-- 1. Real Banner Hero Mockup -->
                        <div style="background: linear-gradient(135deg, rgba(124, 45, 18, 0.95), rgba(234, 88, 12, 0.9)), url('<?= base_url('assets/img/bgrahman2.jpeg') ?>') center/cover; border-radius: 10px; padding: 20px; color: #ffffff; margin-bottom: 16px; box-shadow: 0 8px 24px rgba(124, 45, 18, 0.2);">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                                <div>
                                    <span style="background: #ffffff; color: #7c2d12; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 999px; text-transform: uppercase;">
                                        <i class="la la-chart-line"></i> Dashboard PERKIM
                                    </span>
                                    <h4 style="font-size: 20px; font-weight: 900; margin: 8px 0 4px; color: #ffffff;">Halo, Admin PERKIM Kampar</h4>
                                    <p style="font-size: 11.5px; margin: 0; color: rgba(255,255,255,0.9);">Kelola data perumahan dan permukiman Kabupaten Kampar dari satu ruang kerja.</p>
                                </div>
                                <div style="background: rgba(255,255,255,0.15); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.3); padding: 10px 14px; border-radius: 8px; text-align: center;">
                                    <small style="font-size: 10px; text-transform: uppercase; color: rgba(255,255,255,0.8); font-weight: 700;">Status Sistem</small>
                                    <strong style="display: block; font-size: 14px; color: #ffffff;">● Aktif & Terverifikasi</strong>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Real Stat Grid 6 Tile Mockup -->
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 10px;"><i class="la la-chart-bar text-primary"></i> 6 Kartu Ringkasan Data Real-time</h6>
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 16px;">
                            <div style="background: #ffffff; border: 1px solid #fed7aa; padding: 10px 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; background: #fff7ed; color: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="la la-city"></i>
                                </div>
                                <div>
                                    <small style="font-size: 9.5px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Total Rumah</small>
                                    <strong style="font-size: 14px; color: #0f172a;">Data Terverifikasi</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #fed7aa; padding: 10px 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; background: #fff7ed; color: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="la la-home"></i>
                                </div>
                                <div>
                                    <small style="font-size: 9.5px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Rumah Umum</small>
                                    <strong style="font-size: 14px; color: #0f172a;">Komposisi Umum</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #fed7aa; padding: 10px 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; background: #fff7ed; color: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="la la-building"></i>
                                </div>
                                <div>
                                    <small style="font-size: 9.5px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Rumah Susun</small>
                                    <strong style="font-size: 14px; color: #0f172a;">Rusunawa Kampar</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #fed7aa; padding: 10px 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; background: #fff7ed; color: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="la la-key"></i>
                                </div>
                                <div>
                                    <small style="font-size: 9.5px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Rumah Khusus</small>
                                    <strong style="font-size: 14px; color: #0f172a;">Unit Rusus</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #fed7aa; padding: 10px 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; background: #fff7ed; color: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="la la-landmark"></i>
                                </div>
                                <div>
                                    <small style="font-size: 9.5px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Tradisional</small>
                                    <strong style="font-size: 14px; color: #0f172a;">Uma Lontiok</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #fed7aa; padding: 10px 12px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; background: #fff7ed; color: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="la la-store"></i>
                                </div>
                                <div>
                                    <small style="font-size: 9.5px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Komersil</small>
                                    <strong style="font-size: 14px; color: #0f172a;">Perumahan Swasta</strong>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Real 8 Module Shortcut Cards Grid -->
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 10px;"><i class="la la-th-large text-success"></i> 8 Modul Navigasi Utama Dashboard</h6>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;">
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #f97316; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-home text-warning"></i> Perumahan</strong>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #14b8a6; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-map-marked text-info"></i> Permukiman</strong>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-clipboard-list text-primary"></i> Perencanaan</strong>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #16a34a; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-balance-scale text-success"></i> Perizinan</strong>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #7c3aed; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-users text-purple"></i> Pokja PKP</strong>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #dc2626; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-newspaper-o text-danger"></i> Publikasi</strong>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #475569; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-database text-secondary"></i> Bank Data</strong>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #d97706; padding: 8px 10px; border-radius: 6px;">
                                <strong style="font-size: 11px; color: #0f172a; display: flex; align-items: center; gap: 4px;"><i class="la la-layer-group text-warning"></i> Serba Serbi</strong>
                            </div>
                        </div>

                    </div>

                    <!-- STEP BY STEP LIST DETIL -->
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Membuka Halaman Dashboard</h4>
                                <p>Setalah berhasil login, Anda akan disambut oleh Banner Hero Eksekutif dengan nama pengguna terautentikasi dan status sistem yang aktif.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h4>Melihat 6 Indikator Ringkasan Data</h4>
                                <p>Kartu indikator menampilkan data jumlah unit rumah yang terhitung secara otomatis dari basis data yang telah lolos verifikasi (Rumah Umum, Susun, Khusus, Tradisional, dan Komersil).</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h4>Navigasi Pintas 8 Modul Utama</h4>
                                <p>Klik pada salah satu dari 8 kartu modul untuk langsung menuju ke ruang kerja modul terkait tanpa perlu mencari di menu sidebar.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h4>Panel Prioritas Kerja & Akses Cepat</h4>
                                <p>Di bagian bawah dashboard terdapat petunjuk prioritas kerja serta tombol pintas membuka <strong>Bank Data</strong> untuk berkas digital dan <strong>Publikasi</strong> untuk update berita.</p>
                            </div>
                        </div>
                    </div>

                    <div class="feature-tip">
                        <i class="la la-lightbulb-o text-warning"></i>
                        <div><strong>Petunjuk Dashboard:</strong> Data pada statistik dashboard terhubung secara otomatis dengan modul <strong>Verifikasi Data</strong>. Hanya data survei yang telah disetujui (status <code>verif = 1</code>) yang akan terakumulasi pada angka dashboard.</div>
                    </div>
                </div>
            </div>

            <!-- 3. MASTER DATA -->
            <div class="module-accordion-card guide-card" id="card-modul-3">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-3')">
                    <div class="module-title-area">
                        <div class="module-badge-num">3</div>
                        <div class="module-title-info">
                            <h3><i class="la la-server text-warning"></i> Modul 3: Master Data Rekapitulasi</h3>
                            <p>Agregasi data terverifikasi per Kecamatan / Desa, 8 kartu statistik wilayah, filter pencarian & export Excel</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-warning px-3 py-2 d-none d-md-inline-block">Master Data</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    
                    <!-- ILUSTRASI REAL MOCKUP MASTER DATA -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        
                        <!-- 1. Real Summary Cards Grid Mockup -->
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 10px;"><i class="la la-cubes text-warning"></i> 8 Ringkasan Agregat Wilayah Master Data</h6>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 16px;">
                            <div style="background: #ffffff; border: 1px solid #bfdbfe; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-map-marker" style="font-size: 22px; color: #2563eb;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Wilayah Desa</small>
                                    <strong style="font-size: 12px; color: #0f172a;">251 Desa / Kel.</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #bbf7d0; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-home" style="font-size: 22px; color: #16a34a;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Total Rumah</small>
                                    <strong style="font-size: 12px; color: #0f172a;">Data Agregat</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #99f6e4; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-check-circle" style="font-size: 22px; color: #0d9488;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Rumah RLH</small>
                                    <strong style="font-size: 12px; color: #0f172a;">Layak Huni</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #fef08a; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-exclamation-circle" style="font-size: 22px; color: #d97706;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Rumah RTLH</small>
                                    <strong style="font-size: 12px; color: #0f172a;">Tidak Layak Huni</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #cbd5e1; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-file-signature" style="font-size: 22px; color: #475569;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Ber-IMB / PBG</small>
                                    <strong style="font-size: 12px; color: #0f172a;">Memiliki Izin</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #c7d2fe; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-building" style="font-size: 22px; color: #4f46e5;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Komersil / Subsidi</small>
                                    <strong style="font-size: 12px; color: #0f172a;">Perumahan Swasta</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #a5f3fc; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-hands-helping" style="font-size: 22px; color: #0891b2;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Swadaya Ditangani</small>
                                    <strong style="font-size: 12px; color: #0f172a;">Bedah Rumah</strong>
                                </div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid #fecaca; padding: 8px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                                <i class="la la-house-damage" style="font-size: 22px; color: #dc2626;"></i>
                                <div>
                                    <small style="font-size: 9px; font-weight: 800; color: #64748b; text-transform: uppercase; display: block;">Terdampak Bencana</small>
                                    <strong style="font-size: 12px; color: #0f172a;">Rutena Bencana</strong>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Real Datatable Filter & Toolbar Mockup -->
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px;"><i class="la la-filter text-primary"></i> Real Filter & Toolbar Master Data</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; margin-bottom: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                <div style="display: flex; gap: 8px;">
                                    <select style="font-size: 11px; padding: 5px 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff;">
                                        <option>-- Semua Kecamatan --</option>
                                        <option>Bangkinang</option>
                                        <option>Bangkinang Kota</option>
                                        <option>Tapung</option>
                                    </select>
                                    <select style="font-size: 11px; padding: 5px 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff;">
                                        <option>-- Semua Desa --</option>
                                    </select>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <input type="text" placeholder="Cari Desa/Kecamatan..." style="font-size: 11px; padding: 5px 10px; border-radius: 6px; border: 1px solid #cbd5e1;">
                                    <button type="button" style="background: #16a34a; color: #ffffff; border: none; padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 700; display: flex; align-items: center; gap: 4px;">
                                        <i class="la la-file-excel-o"></i> Export Excel
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Real Table Columns Mockup -->
                        <div style="overflow-x: auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;">
                            <table style="width: 100%; font-size: 10.5px; border-collapse: collapse; text-align: center;">
                                <thead style="background: #334155; color: #ffffff;">
                                    <tr>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">NO</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">KECAMATAN</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">DESA / KELURAHAN</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569; background: #2563eb;">TOTAL RUMAH</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">RUMAH UMUM</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">RLH</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">RTLH</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">KOMERSIL</th>
                                        <th style="padding: 8px 6px; border: 1px solid #475569;">SWADAYA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="background: #f8fafc;">
                                        <td style="padding: 6px; border: 1px solid #e2e8f0;">1</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0; font-weight: 700;">Bangkinang Kota</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0;">Langgini</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0; font-weight: 800; color: #2563eb;">Rekap Terverifikasi</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0;">Akumulasi Unit</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0; color: #16a34a; font-weight: 700;">Unit RLH</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0; color: #ea580c; font-weight: 700;">Unit RTLH</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0;">Unit Komersil</td>
                                        <td style="padding: 6px; border: 1px solid #e2e8f0;">Bedah Rumah</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- STEP BY STEP LIST DETIL -->
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Membuka Modul Master Data</h4>
                                <p>Klik menu <strong>Master Data</strong> pada sidebar. Halaman ini akan menampilkan tabel rekapitulasi data rumah yang telah lolos verifikasi dari seluruh wilayah Kabupaten Kampar.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h4>Menggunakan Filter Wilayah & Pencarian</h4>
                                <p>Pilih nama <strong>Kecamatan</strong> atau <strong>Desa/Kelurahan</strong> dari dropdown filter, atau ketikkan kata kunci pada kolom pencarian untuk memfilter baris data secara instan.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h4>Mengunduh Laporan Master Data (Export Excel)</h4>
                                <p>Klik tombol hijau <strong>Export Excel</strong> pada toolbar atas untuk mendownload file laporan rekapitulasi lengkap berformat <code>.xlsx</code> beserta akumulasi total rumah per wilayah.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h4>Memahami Kolom Matriks Perumahan</h4>
                                <p>Tabel menyajikan klasifikasi lengkap meliputi Rumah Umum, RLH, RTLH, Rumah Tradisional (Lontiok & Pabung 5), Perumahan Komersil, Swadaya Bedah Rumah, Rusunawa, Rusus, dan Rumah Terdampak Bencana.</p>
                            </div>
                        </div>
                    </div>

                    <div class="feature-tip">
                        <i class="la la-info-circle text-primary"></i>
                        <div><strong>Keterangan Master Data:</strong> Seluruh data pada tabel Master Data dihitung dari data survei yang berstatus <strong>Terverifikasi (`verif = 1`)</strong>. Data survei yang masih dalam antrean verifikasi tidak akan dihitung pada tabel ini.</div>
                    </div>
                </div>
            </div>

            <!-- 4. MAIN DATA -->
            <div class="module-accordion-card guide-card" id="card-modul-4" style="border-left: 4px solid #ea580c;">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-4')">
                    <div class="module-title-area">
                        <div class="module-badge-num" style="background:#ea580c;">4</div>
                        <div class="module-title-info">
                            <h3><i class="la la-desktop text-danger"></i> Modul 4: Main Data (Data User, Pemetaan, Verifikasi)</h3>
                            <p>Tiga menu operasional utama: <strong>4.1 Data User</strong>, <strong>4.2 Data Pemetaan GIS</strong>, dan <strong>4.3 Verifikasi Data Survei</strong></p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-danger px-3 py-2 d-none d-md-inline-block">Modul Utama</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    
                    <!-- =====================================
                         4.1 MENU DATA USER
                    ===================================== -->
                    <div class="p-3 mb-4" style="background: #eff6ff; border-radius: 10px; border: 1px solid #bfdbfe;">
                        <h5 style="font-weight: 800; font-size: 14px; color: #1e40af; margin-bottom: 8px;">
                            <i class="la la-users text-primary"></i> 4.1 Menu Data User (Manajemen Akun & Role)
                        </h5>
                        <p style="font-size: 12px; color: #334155; margin-bottom: 12px;">
                            Digunakan untuk menambah akun baru, mereset password, dan mengelola hak akses per menu (`menu_access`).
                        </p>

                        <!-- Real Mockup Table Data User -->
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; overflow-x: auto;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <strong style="font-size: 11px; color: #0f172a;"><i class="la la-table"></i> Daftar Pengguna Sistem</strong>
                                <button type="button" style="background: #2563eb; color: #ffffff; border: none; border-radius: 6px; padding: 4px 10px; font-size: 10.5px; font-weight: 700;">
                                    <i class="la la-user-plus"></i> + Tambah User Baru
                                </button>
                            </div>
                            <table style="width: 100%; font-size: 10.5px; border-collapse: collapse; text-align: left;">
                                <thead style="background: #1e293b; color: #ffffff;">
                                    <tr>
                                        <th style="padding: 6px 8px;">NO</th>
                                        <th style="padding: 6px 8px;">USERNAME</th>
                                        <th style="padding: 6px 8px;">NAMA LENGKAP</th>
                                        <th style="padding: 6px 8px;">LEVEL / ROLE</th>
                                        <th style="padding: 6px 8px;">HAK AKSES MENU</th>
                                        <th style="padding: 6px 8px;">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <td style="padding: 6px 8px;">1</td>
                                        <td style="padding: 6px 8px; font-weight: 700;">admin_main</td>
                                        <td style="padding: 6px 8px;">Administrator Utama</td>
                                        <td style="padding: 6px 8px;"><span style="background: #fee2e2; color: #991b1b; padding: 2px 6px; border-radius: 4px; font-weight: 800; font-size: 9.5px;">Super Admin</span></td>
                                        <td style="padding: 6px 8px;"><span style="background: #dbeafe; color: #1e40af; padding: 2px 6px; border-radius: 4px; font-size: 9.5px;">Akses Penuh</span></td>
                                        <td style="padding: 6px 8px;">
                                            <button style="background: #d97706; color: #fff; border: none; padding: 2px 6px; border-radius: 4px; font-size: 9px;"><i class="la la-key"></i> Menu</button>
                                            <button style="background: #0284c7; color: #fff; border: none; padding: 2px 6px; border-radius: 4px; font-size: 9px;"><i class="la la-edit"></i> Edit</button>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #e2e8f0; background: #f8fafc;">
                                        <td style="padding: 6px 8px;">2</td>
                                        <td style="padding: 6px 8px; font-weight: 700;">verifikator_disperkim</td>
                                        <td style="padding: 6px 8px;">Verifikator Dinas</td>
                                        <td style="padding: 6px 8px;"><span style="background: #ffedd5; color: #9a3412; padding: 2px 6px; border-radius: 4px; font-weight: 800; font-size: 9.5px;">Verifikator</span></td>
                                        <td style="padding: 6px 8px;"><span style="background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; font-size: 9.5px;">Verifikasi & Master</span></td>
                                        <td style="padding: 6px 8px;">
                                            <button style="background: #d97706; color: #fff; border: none; padding: 2px 6px; border-radius: 4px; font-size: 9px;"><i class="la la-key"></i> Menu</button>
                                            <button style="background: #0284c7; color: #fff; border: none; padding: 2px 6px; border-radius: 4px; font-size: 9px;"><i class="la la-edit"></i> Edit</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- =====================================
                         4.2 MENU DATA PEMETAAN (GIS MAPS)
                    ===================================== -->
                    <div class="p-3 mb-4" style="background: #f0fdf4; border-radius: 10px; border: 1px solid #bbf7d0;">
                        <h5 style="font-weight: 800; font-size: 14px; color: #166534; margin-bottom: 8px;">
                            <i class="la la-map-marker text-success"></i> 4.2 Menu Data Pemetaan (Peta Spasial GIS & Marker Rumah)
                        </h5>
                        <p style="font-size: 12px; color: #334155; margin-bottom: 12px;">
                            Menampilkan peta sebaran koordinat titik rumah interaktif dengan indikator marker kelayakan hunian.
                        </p>

                        <!-- Real Mockup Map Container -->
                        <div style="background: url('<?= base_url('assets/img/bgrahman.jpeg') ?>') center/cover; border-radius: 8px; border: 1px solid #cbd5e1; height: 180px; position: relative; overflow: hidden; padding: 12px;">
                            <div style="position: absolute; top: 10px; left: 10px; background: rgba(255,255,255,0.92); border-radius: 6px; padding: 6px 10px; font-size: 10px; border: 1px solid #cbd5e1; font-weight: 700;">
                                <i class="la la-layer-group text-primary"></i> Peta Spasial PERKIM Kampar
                            </div>

                            <!-- Real Marker Pin Icons -->
                            <div style="position: absolute; top: 70px; left: 35%; cursor: pointer;" title="Rumah RLH (Hijau)">
                                <img src="<?= base_url('assets/img/location-hijau.png') ?>" width="28" alt="Marker RLH">
                            </div>
                            <div style="position: absolute; top: 50px; left: 55%; cursor: pointer;" title="Rumah RTLH (Merah)">
                                <img src="<?= base_url('assets/img/location-merah.png') ?>" width="28" alt="Marker RTLH">
                            </div>

                            <!-- Real Popup Info Window Mockup -->
                            <div style="position: absolute; bottom: 10px; right: 10px; background: #ffffff; border-radius: 8px; padding: 8px; border: 1px solid #cbd5e1; width: 220px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; gap: 8px; align-items: center;">
                                <img src="<?= base_url('assets/img/rumah/layak1.jpeg') ?>" width="54" height="42" style="border-radius: 5px; object-fit: cover;" alt="Foto Rumah">
                                <div>
                                    <strong style="font-size: 10.5px; display: block; color: #0f172a;">Ahmad Subagio</strong>
                                    <small style="font-size: 9.5px; color: #64748b; display: block;">Desa Langgini, Bangkinang Kota</small>
                                    <span style="background: #dcfce7; color: #15803d; font-size: 8.5px; font-weight: 800; padding: 1px 4px; border-radius: 3px; display: inline-block; margin-top: 2px;">RLH (Layak Huni)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- =====================================
                         4.3 MENU VERIFIKASI DATA & VIEW DATA
                    ===================================== -->
                    <div class="p-3 mb-3" style="background: #fff7ed; border-radius: 10px; border: 1px solid #fed7aa;">
                        <h5 style="font-weight: 800; font-size: 14px; color: #9a3412; margin-bottom: 8px;">
                            <i class="la la-check-circle text-danger"></i> 4.3 Menu Verifikasi Data, View Data & Export Excel
                        </h5>
                        <p style="font-size: 12px; color: #334155; margin-bottom: 12px;">
                            Verifikator meninjau antrean survei lapangan (`verif = 0`), membuka <strong>View Data</strong> (rincian foto & koordinat GPS), menyetujui data (`verif = 1`), serta mengunduh rekapitulasi Excel per tahun.
                        </p>

                        <!-- 1. Real Table Verifikasi Data Mockup -->
                        <h6 style="font-weight: 800; font-size: 12px; color: #0f172a; margin-bottom: 6px;"><i class="la la-list text-primary"></i> Tabel Antrean Verifikasi & Tombol Aksi</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; margin-bottom: 14px; overflow-x: auto;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                                <span style="font-size: 11px; font-weight: 700; color: #475569;"><i class="la la-clock-o text-warning"></i> Antrean: 14 Data Belum Terverifikasi</span>
                                <div style="display: flex; gap: 6px;">
                                    <button type="button" style="background: #c2410c; color: #ffffff; border: none; padding: 5px 10px; border-radius: 6px; font-size: 10px; font-weight: 700;">
                                        <i class="la la-chart-bar"></i> Progres Surveyor
                                    </button>
                                    <button type="button" style="background: #16a34a; color: #ffffff; border: none; padding: 5px 10px; border-radius: 6px; font-size: 10px; font-weight: 700;">
                                        <i class="la la-file-excel-o"></i> Export Data
                                    </button>
                                </div>
                            </div>
                            <table style="width: 100%; font-size: 10.5px; border-collapse: collapse; text-align: left;">
                                <thead style="background: #243447; color: #ffffff;">
                                    <tr>
                                        <th style="padding: 6px 8px;">KATEGORI</th>
                                        <th style="padding: 6px 8px;">NAMA PEMILIK</th>
                                        <th style="padding: 6px 8px;">ALAMAT</th>
                                        <th style="padding: 6px 8px;">KELURAHAN</th>
                                        <th style="padding: 6px 8px;">KECAMATAN</th>
                                        <th style="padding: 6px 8px;">SURVEYOR</th>
                                        <th style="padding: 6px 8px;">TGL INPUT</th>
                                        <th style="padding: 6px 8px; text-align: center;">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="border-bottom: 1px solid #e2e8f0; background: #fff7ed;">
                                        <td style="padding: 6px 8px;"><span style="background: #dbeafe; color: #1e40af; padding: 2px 6px; border-radius: 4px; font-size: 9px; font-weight: 700;">Rumah Umum</span></td>
                                        <td style="padding: 6px 8px; font-weight: 700;">Ahmad Subagio</td>
                                        <td style="padding: 6px 8px;">Jl. Sudirman No. 12</td>
                                        <td style="padding: 6px 8px;">Langgini</td>
                                        <td style="padding: 6px 8px;">Bangkinang Kota</td>
                                        <td style="padding: 6px 8px;">Budi Surveyor</td>
                                        <td style="padding: 6px 8px;">15/08/2026</td>
                                        <td style="padding: 6px 8px; text-align: center;">
                                            <button type="button" style="background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; padding: 3px 6px; border-radius: 4px; font-size: 9.5px; font-weight: 700;" title="View Data (Detail)">
                                                <i class="la la-eye"></i> View
                                            </button>
                                            <button type="button" style="background: #16a34a; color: #fff; border: none; padding: 3px 6px; border-radius: 4px; font-size: 9.5px;" title="Setujui Verifikasi"><i class="la la-check"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- 2. Real View Data Modal UI Mockup -->
                        <h6 style="font-weight: 800; font-size: 12px; color: #0f172a; margin-bottom: 6px;"><i class="la la-eye text-primary"></i> Real Modal View Data (Detail & Audit Rumah)</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px; margin-bottom: 14px; box-shadow: 0 4px 14px rgba(0,0,0,0.06);">
                            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; margin-bottom: 10px;">
                                <strong style="font-size: 12px; color: #0f172a;"><i class="la la-home text-primary"></i> View Data Detail Rumah: Ahmad Subagio</strong>
                                <span style="background: #dcfce7; color: #15803d; font-size: 9.5px; font-weight: 800; padding: 2px 8px; border-radius: 4px;">Status: RLH (Layak Huni)</span>
                            </div>

                            <div style="display: grid; grid-template-columns: 140px 1fr; gap: 12px; align-items: start;">
                                <!-- Photo & GPS -->
                                <div>
                                    <img src="<?= base_url('assets/img/rumah/layak1.jpeg') ?>" style="width: 100%; height: 95px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;" alt="Foto Rumah Real">
                                    <small style="font-size: 9px; color: #64748b; display: block; margin-top: 4px; text-align: center;">
                                        <i class="la la-map-marker text-danger"></i> Lat: -0.3421, Long: 101.0234
                                    </small>
                                </div>
                                <!-- Specs & Identitas -->
                                <div style="font-size: 11px; color: #334155; line-height: 1.5;">
                                    <table style="width: 100%; font-size: 10.5px;">
                                        <tr><td style="width: 35%; color: #64748b; font-weight: 700;">Nama Pemilik:</td><td><strong>Ahmad Subagio</strong> (NIK: 1401032801...)</td></tr>
                                        <tr><td style="color: #64748b; font-weight: 700;">Alamat:</td><td>Jl. Sudirman No. 12, Kel. Langgini</td></tr>
                                        <tr><td style="color: #64748b; font-weight: 700;">Kecamatan:</td><td>Bangkinang Kota</td></tr>
                                        <tr><td style="color: #64748b; font-weight: 700;">Luas Bangunan:</td><td>36 m² (Atap Seng, Dinding Bata, Keramik)</td></tr>
                                        <tr><td style="color: #64748b; font-weight: 700;">Sanitasi & Air:</td><td>Jamban Septic Tank / PDAM Terhubung</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Real Export Modal UI Mockup -->
                        <h6 style="font-weight: 800; font-size: 12px; color: #0f172a; margin-bottom: 6px;"><i class="la la-file-excel-o text-success"></i> Modal Export Data Per Tahun (2024 - 2026)</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; max-width: 380px; margin: 0 auto; box-shadow: 0 4px 14px rgba(0,0,0,0.08);">
                            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; margin-bottom: 10px;">
                                <strong style="font-size: 11.5px; color: #0f172a;"><i class="la la-file-excel-o text-success"></i> Export Data Verifikasi Per Tahun</strong>
                                <span style="font-size: 14px; color: #94a3b8;">&times;</span>
                            </div>
                            <div style="margin-bottom: 10px;">
                                <label style="font-size: 10.5px; font-weight: 700; color: #475569;">Pilih Tahun Data:</label>
                                <select style="width: 100%; font-size: 11px; padding: 6px; border-radius: 6px; border: 1px solid #cbd5e1; background: #f8fafc; margin-top: 2px;">
                                    <option>-- Semua Tahun --</option>
                                    <option selected>2026</option>
                                    <option>2025</option>
                                    <option>2024</option>
                                </select>
                            </div>
                            <div style="display: flex; justify-content: flex-end; gap: 6px;">
                                <button type="button" style="background: #e2e8f0; color: #475569; border: none; padding: 5px 10px; border-radius: 5px; font-size: 10px; font-weight: 700;">Batal</button>
                                <button type="button" style="background: #16a34a; color: #ffffff; border: none; padding: 5px 12px; border-radius: 5px; font-size: 10px; font-weight: 700;">
                                    <i class="la la-download"></i> Export Excel (.xlsx)
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP BY STEP LIST DETIL MAIN DATA -->
                    <div class="step-list">
                        <div class="step-item" style="border-left: 3px solid #2563eb;">
                            <div class="step-number" style="background:#2563eb;">1</div>
                            <div class="step-content">
                                <h4>Pengelolaan User & Perizinan Akses (Data User)</h4>
                                <p>Super Admin dapat menambah user baru, mengatur role (Super Admin, Verifikator, Surveyor), dan menentukan hak akses menu melalui tombol <strong>Akses Menu (`menu_access`)</strong>.</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #16a34a;">
                            <div class="step-number" style="background:#16a34a;">2</div>
                            <div class="step-content">
                                <h4>Analisis Spasial GIS (Data Pemetaan)</h4>
                                <p>Gunakan Peta GIS untuk melihat sebaran titik rumah di Kabupaten Kampar. Filter area peta berdasarkan batas tampilan layar (*bounds*), dan klik marker untuk melihat foto fisik serta status RLH/RTLH.</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #ea580c;">
                            <div class="step-number" style="background:#ea580c;">3</div>
                            <div class="step-content">
                                <h4>Proses Audit & Persetujuan Survei (Verifikasi Data)</h4>
                                <p>Verifikator mengulas antrean survei lapangan. Periksa kebenaran koordinat GPS dan foto fisik rumah. Jika valid, klik <strong>Setujui (`verif = 1`)</strong> agar data masuk ke statistik Dashboard & Master Data.</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #16a34a;">
                            <div class="step-number" style="background:#16a34a;">4</div>
                            <div class="step-content">
                                <h4>Export Data Rekap Per Tahun (Modal Export)</h4>
                                <p>Klik tombol <strong>Export Data</strong> di sebelah tombol *Progres Surveyor*. Pilih filter tahun (Semua Tahun, 2026, 2025, 2024) untuk mengunduh rekapitulasi data format Excel `.xlsx`.</p>
                            </div>
                        </div>
                    </div>

                    <div class="feature-tip">
                        <i class="la la-exclamation-triangle text-danger"></i>
                        <div><strong>Penting bagi Verifikator:</strong> Pastikan foto kondisi rumah dan koordinat GPS sudah sesuai dengan lokasi fisik sebelum melakukan approval. Data yang disetujui akan langsung memperbarui agregat di Master Data.</div>
                    </div>
                </div>
            </div>

            <!-- 5. PERUMAHAN -->
            <div class="module-accordion-card guide-card" id="card-modul-5">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-5')">
                    <div class="module-title-area">
                        <div class="module-badge-num">5</div>
                        <div class="module-title-info">
                            <h3><i class="la la-home text-danger"></i> Modul 5: Perumahan (Rumah Umum, Tradisional, Komersil, Swadaya, Rusun, Bencana)</h3>
                            <p>6 Sub-kategori: <strong>1. Rumah Umum</strong>, <strong>2. Rumah Tradisional</strong>, <strong>3. Komersil</strong>, <strong>4. Swadaya</strong>, <strong>5. Rusunawa</strong>, <strong>6. Bencana</strong></p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-danger px-3 py-2 d-none d-md-inline-block">Perumahan</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    
                    <!-- ILUSTRASI REAL MOCKUP DETAIL DATA RUMAH / PERUMAHAN -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 10px;">
                            <i class="la la-home text-danger"></i> Tampilan Real Detail Data Rumah & Spesifikasi Bangunan
                        </h6>

                        <!-- Real Mockup Panel Detail Rumah -->
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px; margin-bottom: 14px; box-shadow: 0 4px 14px rgba(0,0,0,0.06);">
                            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 12px; flex-wrap: wrap; gap: 6px;">
                                <div>
                                    <strong style="font-size: 13px; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                        <i class="la la-home text-danger" style="font-size: 18px;"></i> Rincian Detail Rumah: Ahmad Subagio
                                    </strong>
                                    <small style="font-size: 10px; color: #64748b;">ID Rumah: #RMH-2026-0412 | Kategori: Rumah Umum Tapak</small>
                                </div>
                                <div style="display: flex; gap: 6px;">
                                    <span style="background: #dcfce7; color: #15803d; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 4px; border: 1px solid #bbf7d0;">
                                        ● RLH (Rumah Layak Huni)
                                    </span>
                                    <span style="background: #dbeafe; color: #1e40af; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 4px; border: 1px solid #bfdbfe;">
                                        SHM & IMB Ada
                                    </span>
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 220px 1fr; gap: 14px; align-items: start;">
                                <!-- Left Column: Real Photos & Spasial GPS -->
                                <div>
                                    <div style="position: relative; margin-bottom: 8px;">
                                        <img src="<?= base_url('assets/img/rumah/layak1.jpeg') ?>" style="width: 100%; height: 130px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;" alt="Foto Utama Rumah Real">
                                        <span style="position: absolute; bottom: 6px; left: 6px; background: rgba(15,23,42,0.8); color: #ffffff; font-size: 8.5px; padding: 2px 6px; border-radius: 4px; font-weight: 700;">
                                            <i class="la la-camera"></i> Foto Tampak Depan
                                        </span>
                                    </div>
                                    
                                    <div style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px; font-size: 10px; color: #334155;">
                                        <strong style="display: block; color: #0f172a; margin-bottom: 3px;"><i class="la la-map-marker text-danger"></i> Titik Koordinat GPS:</strong>
                                        <div>Latitude: <strong>-0.342154</strong></div>
                                        <div>Longitude: <strong>101.023481</strong></div>
                                        <small style="color: #64748b; font-size: 9px; display: block; margin-top: 3px;">Kec. Bangkinang Kota, Kel. Langgini</small>
                                    </div>
                                </div>

                                <!-- Right Column: Complete Specs & Owner Info -->
                                <div style="font-size: 11px; color: #334155;">
                                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 10px;">
                                        <!-- Sub Box 1: Identitas -->
                                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px;">
                                            <strong style="font-size: 10.5px; color: #1e293b; display: block; margin-bottom: 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px;">
                                                <i class="la la-user text-primary"></i> Data Pemilik Bangunan
                                            </strong>
                                            <div style="line-height: 1.6; font-size: 10px;">
                                                <div>Nama Pemilik: <strong>Ahmad Subagio</strong></div>
                                                <div>NIK KTP: <strong>1401032801750002</strong></div>
                                                <div>Pekerjaan: <strong>Wiraswasta / Pedagang</strong></div>
                                                <div>Jumlah Penghuni: <strong>4 Jiwa (1 KK)</strong></div>
                                            </div>
                                        </div>

                                        <!-- Sub Box 2: Spesifikasi Bangunan -->
                                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px;">
                                            <strong style="font-size: 10.5px; color: #1e293b; display: block; margin-bottom: 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px;">
                                                <i class="la la-wrench text-warning"></i> Spesifikasi Fisik Bangunan
                                            </strong>
                                            <div style="line-height: 1.6; font-size: 10px;">
                                                <div>Jenis Atap: <strong>Seng Metal (Kondisi Baik)</strong></div>
                                                <div>Jenis Dinding: <strong>Batu Bata di-Plester</strong></div>
                                                <div>Jenis Lantai: <strong>Keramik 40x40 cm</strong></div>
                                                <div>Luas Bangunan/Lahan: <strong>36 m² / 72 m²</strong></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sub Box 3: Sanitasi & Utilitas -->
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px;">
                                        <strong style="font-size: 10.5px; color: #1e293b; display: block; margin-bottom: 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px;">
                                            <i class="la la-tint text-info"></i> Fasilitas Sanitasi & Utilitas
                                        </strong>
                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; font-size: 9.5px;">
                                            <div>Sanitasi: <strong>Jamban Sendiri (Septic Tank)</strong></div>
                                            <div>Sumber Air: <strong>PDAM Tirta Kampar</strong></div>
                                            <div>Listrik: <strong>PLN 900 VA (Token)</strong></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Real Datatable & Filter Perumahan Mockup -->
                        <h6 style="font-weight: 800; font-size: 12px; color: #0f172a; margin-bottom: 6px;"><i class="la la-table text-primary"></i> Real Filter & Tabel Data Perumahan</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; overflow-x: auto;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                                <div style="display: flex; gap: 6px;">
                                    <select style="font-size: 10.5px; padding: 4px 8px; border-radius: 5px; border: 1px solid #cbd5e1;">
                                        <option>-- Semua Kategori Perumahan --</option>
                                        <option selected>Rumah Umum</option>
                                        <option>Rumah Tradisional</option>
                                        <option>Komersil</option>
                                        <option>Swadaya</option>
                                    </select>
                                    <select style="font-size: 10.5px; padding: 4px 8px; border-radius: 5px; border: 1px solid #cbd5e1;">
                                        <option>-- Filter Kecamatan --</option>
                                    </select>
                                </div>
                                <button type="button" style="background: #dc2626; color: #ffffff; border: none; padding: 4px 10px; border-radius: 5px; font-size: 10.5px; font-weight: 700;">
                                    <i class="la la-plus-circle"></i> + Tambah Data Perumahan
                                </button>
                            </div>
                            <table style="width: 100%; font-size: 10.5px; border-collapse: collapse; text-align: left;">
                                <thead style="background: #1e293b; color: #ffffff;">
                                    <tr>
                                        <th style="padding: 6px 8px;">NO</th>
                                        <th style="padding: 6px 8px;">FOTO</th>
                                        <th style="padding: 6px 8px;">KATEGORI</th>
                                        <th style="padding: 6px 8px;">NAMA PEMILIK</th>
                                        <th style="padding: 6px 8px;">KECAMATAN</th>
                                        <th style="padding: 6px 8px;">DESA</th>
                                        <th style="padding: 6px 8px;">KONDISI</th>
                                        <th style="padding: 6px 8px;">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <td style="padding: 6px 8px;">1</td>
                                        <td style="padding: 6px 8px;"><img src="<?= base_url('assets/img/rumah/layak1.jpeg') ?>" width="36" height="26" style="border-radius: 4px; object-fit: cover;" alt="Rumah"></td>
                                        <td style="padding: 6px 8px;"><span style="background: #dbeafe; color: #1e40af; padding: 2px 6px; border-radius: 4px; font-weight: 700; font-size: 9px;">Rumah Umum</span></td>
                                        <td style="padding: 6px 8px; font-weight: 700;">Ahmad Subagio</td>
                                        <td style="padding: 6px 8px;">Bangkinang Kota</td>
                                        <td style="padding: 6px 8px;">Langgini</td>
                                        <td style="padding: 6px 8px;"><span style="background: #dcfce7; color: #15803d; padding: 2px 6px; border-radius: 4px; font-weight: 700; font-size: 9px;">RLH</span></td>
                                        <td style="padding: 6px 8px;">
                                            <button style="background: #0284c7; color: #fff; border: none; padding: 2px 6px; border-radius: 4px; font-size: 9px;"><i class="la la-eye"></i> Detail</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- STEP BY STEP LIST DETIL PERUMAHAN -->
                    <div class="step-list">
                        <div class="step-item" style="border-left: 3px solid #2563eb;">
                            <div class="step-number" style="background:#2563eb;">5.1</div>
                            <div class="step-content">
                                <h4>Menu Rumah Umum (Rumah Tapak Masyarakat)</h4>
                                <p>Menampilkan seluruh pendataan fisik rumah tapak umum masyarakat Kabupaten Kampar, klasifikasi status <strong>RLH (Rumah Layak Huni)</strong> dan <strong>RTLH (Rumah Tidak Layak Huni)</strong>, serta kelengkapan sanitasi dan air bersih.</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #854d0e;">
                            <div class="step-number" style="background:#854d0e;">5.2</div>
                            <div class="step-content">
                                <h4>Menu Rumah Tradisional (Uma Lontiok & Pabung 5)</h4>
                                <p>Pengelolaan dan pelestarian data Rumah Adat Kampar <strong>Uma Lontiok (Rumah Lantik)</strong> dan <strong>Uma Pabung 5</strong> beserta lokasi persebaran budaya spasial.</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #3730a3;">
                            <div class="step-number" style="background:#3730a3;">5.3</div>
                            <div class="step-content">
                                <h4>Menu Rumah Komersil & Subsidi (Developer)</h4>
                                <p>Data komplek perumahan swasta yang dibangun oleh pengembang/developer, status perizinan IMB/PBG, lokasi siteplan, serta jumlah unit per perumahan.</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #0891b2;">
                            <div class="step-number" style="background:#0891b2;">5.4</div>
                            <div class="step-content">
                                <h4>Menu Rumah Swadaya (Penanganan Bedah Rumah & BSPS)</h4>
                                <p>Data penanganan Rumah Tidak Layak Huni melalui program Bantuan Stimulan Perumahan Swadaya (BSPS), Pembangunan Baru (PB), dan Peningkatan Kualitas (PK).</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #334155;">
                            <div class="step-number" style="background:#334155;">5.5</div>
                            <div class="step-content">
                                <h4>Menu Rumah Susun (Rusunawa Kampar)</h4>
                                <p>Pengelolaan data Rumah Susun Sederhana Sewa (Rusunawa), kapasitas twin block, tipe unit hunian, dan tata kelola penyewa.</p>
                            </div>
                        </div>

                        <div class="step-item" style="border-left: 3px solid #dc2626;">
                            <div class="step-number" style="background:#dc2626;">5.6</div>
                            <div class="step-content">
                                <h4>Menu Rumah Terdampak Bencana (Rutena)</h4>
                                <p>Pendataan rumah yang mengalami kerusakan akibat bencana alam (banjir / tanah longsor) serta rencana relokasi dan bantuan pemukiman kembali.</p>
                            </div>
                        </div>
                    </div>

                    <div class="feature-tip">
                        <i class="la la-home text-danger"></i>
                        <div><strong>Kategori Perumahan:</strong> Setiap data perumahan dilengkapi dengan foto kondisi fisik bangunan, NIK pemilik, koordinat lokasi GPS, dan dokumen sertifikat kepemilikan tanah.</div>
                    </div>
                </div>
            </div>

            <!-- 6. PERMUKIMAN -->
            <div class="module-accordion-card guide-card" id="card-modul-6">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-6')">
                    <div class="module-title-area">
                        <div class="module-badge-num">6</div>
                        <div class="module-title-info">
                            <h3><i class="la la-building-o text-info"></i> Modul 6: Permukiman (Kawasan Kumuh, PISEW, Sanitasi)</h3>
                            <p>3 Sub-modul: <strong>6.1 Kawasan Kumuh</strong>, <strong>6.2 Program PISEW</strong>, dan <strong>6.3 Capaian Sanitasi</strong></p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-info px-3 py-2 d-none d-md-inline-block">Permukiman</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    <!-- Real Visual UI Mockup Permukiman -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 10px;"><i class="la la-map-marked text-info"></i> 3 Sub-Modul Kawasan Permukiman</h6>
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px;">
                            <div style="background: #ffffff; border: 1px solid #bae6fd; border-radius: 8px; padding: 10px;">
                                <strong style="font-size: 11.5px; color: #0284c7; display: block; margin-bottom: 2px;"><i class="la la-map"></i> 6.1 Kawasan Kumuh</strong>
                                <small style="font-size: 9.5px; color: #64748b;">SK Bupati, DED, & Luas Penanganan Hektar</small>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px;">
                                <strong style="font-size: 11.5px; color: #16a34a; display: block; margin-bottom: 2px;"><i class="la la-road"></i> 6.2 Program PISEW</strong>
                                <small style="font-size: 9.5px; color: #64748b;">Pengembangan Infrastruktur Sosial Ekonomi</small>
                            </div>
                            <div style="background: #ffffff; border: 1px solid #99f6e4; border-radius: 8px; padding: 10px;">
                                <strong style="font-size: 11.5px; color: #0d9488; display: block; margin-bottom: 2px;"><i class="la la-tint"></i> 6.3 Capaian Sanitasi</strong>
                                <small style="font-size: 9.5px; color: #64748b;">Tangki Septik Individual & IPAL Komunal</small>
                            </div>
                        </div>
                    </div>
                    <div class="step-list">
                        <div class="step-item" style="border-left: 3px solid #0284c7;">
                            <div class="step-number" style="background:#0284c7;">6.1</div>
                            <div class="step-content">
                                <h4>Kawasan Kumuh (Perencanaan & Penanganan)</h4>
                                <p>Mengunggah SK Penetapan Kawasan Kumuh Bupati Kampar, Dokumen DED, serta rekapitulasi penanganan kawasan kumuh per kecamatan dalam hektar (Ha).</p>
                            </div>
                        </div>
                        <div class="step-item" style="border-left: 3px solid #16a34a;">
                            <div class="step-number" style="background:#16a34a;">6.2</div>
                            <div class="step-content">
                                <h4>Program PISEW (Infrastruktur Perdesaan)</h4>
                                <p>Pencatatan kegiatan pembangunan jalan produksi perdesaan, tambatan perahu, dan drainase lingkungan antar desa.</p>
                            </div>
                        </div>
                        <div class="step-item" style="border-left: 3px solid #0d9488;">
                            <div class="step-number" style="background:#0d9488;">6.3</div>
                            <div class="step-content">
                                <h4>Modul Sanitasi & Air Minum</h4>
                                <p>Monitoring capaian akses sarana sanitasi layak, bantuan tangki septik individual, dan pembangunan IPAL Komunal.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 7. PERENCANAAN PER-KIM -->
            <div class="module-accordion-card guide-card" id="card-modul-7">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-7')">
                    <div class="module-title-area">
                        <div class="module-badge-num">7</div>
                        <div class="module-title-info">
                            <h3><i class="la la-clipboard text-primary"></i> Modul 7: Perencanaan PER-KIM</h3>
                            <p>Dokumen strategis RP3KP, RPIN, dan program kerja prioritas pembangunan perumahan</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-primary px-3 py-2 d-none d-md-inline-block">Perencanaan</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    <!-- Real Visual UI Mockup Perencanaan -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px;"><i class="la la-file-text text-primary"></i> Dokumen Perencanaan PER-KIM</h6>
                        <div style="background: #ffffff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 10px; display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <i class="la la-file-pdf-o text-danger" style="font-size: 24px;"></i>
                                <div>
                                    <strong style="font-size: 11px; color: #0f172a;">RP3KP Kabupaten Kampar (Tahun 2024 - 2044)</strong>
                                    <small style="font-size: 9.5px; color: #64748b; display: block;">Dokumen Rencana Pembangunan dan Pengembangan Perumahan & Kawasan Permukiman</small>
                                </div>
                            </div>
                            <button style="background: #2563eb; color: #fff; border: none; padding: 4px 10px; border-radius: 5px; font-size: 10px; font-weight: 700;"><i class="la la-download"></i> Unduh Document</button>
                        </div>
                    </div>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Pengelolaan Dokumen Strategis PER-KIM</h4>
                                <p>Menyimpan berkas perencanaan teknis, dokumen RP3KP, kajian akademis perumahan, dan peta matriks program kerja prioritas.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 8. POKJA PKP -->
            <div class="module-accordion-card guide-card" id="card-modul-8">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-8')">
                    <div class="module-title-area">
                        <div class="module-badge-num">8</div>
                        <div class="module-title-info">
                            <h3><i class="la la-users text-purple" style="color:#c084fc;"></i> Modul 8: Pokja PKP</h3>
                            <p>Kelompok Kerja Perumahan & Kawasan Permukiman, SK Bupati, dan berkas rapat koordinasi</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-dark px-3 py-2 d-none d-md-inline-block">Pokja PKP</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    <!-- Real Visual UI Mockup Pokja PKP -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px;"><i class="la la-id-badge text-purple"></i> Kelembagaan Pokja PKP Kampar</h6>
                        <div style="background: #ffffff; border: 1px solid #e9d5ff; border-radius: 8px; padding: 10px; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <strong style="font-size: 11px; color: #581c87;">SK Bupati Kampar Pembentukan Pokja PKP</strong>
                                <small style="font-size: 9.5px; color: #64748b; display: block;">Profil Anggota Lintas Sektor & Notula Rapat Koordinasi</small>
                            </div>
                            <span style="background: #f3e8ff; color: #7e22ce; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 4px;">SK Resmi Terverifikasi</span>
                        </div>
                    </div>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Manajemen Berkas Legalitas Pokja PKP</h4>
                                <p>Menyimpan Surat Keputusan (SK) Bupati, daftar pengurus kelembagaan Pokja, dan risalah rapat koordinasi antar instansi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 9. PUBLIKASI -->
            <div class="module-accordion-card guide-card" id="card-modul-9">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-9')">
                    <div class="module-title-area">
                        <div class="module-badge-num">9</div>
                        <div class="module-title-info">
                            <h3><i class="la la-newspaper-o text-danger"></i> Modul 9: Publikasi Website</h3>
                            <p>Pengelolaan artikel berita kegiatan dinas, galeri foto media, dan video sosialisasi</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-danger px-3 py-2 d-none d-md-inline-block">Publikasi</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    <!-- Real Visual UI Mockup Publikasi -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px;"><i class="la la-newspaper-o text-danger"></i> Pengelolaan Konten Website</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; display: flex; gap: 10px; align-items: center;">
                            <img src="<?= base_url('assets/img/ocurahman.jpg') ?>" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px;" alt="Publikasi Real">
                            <div>
                                <strong style="font-size: 11px; color: #0f172a;">Sosialisasi Program PERKIM Kabupaten Kampar</strong>
                                <small style="font-size: 9.5px; color: #64748b; display: block;">Berita Kegiatan & Dokumentasi Media Publik</small>
                            </div>
                        </div>
                    </div>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Mengunggah Berita & Media Publikasi</h4>
                                <p>Admin publikasi dapat menulis artikel kegiatan dinas, mengunggah dokumentasi foto kegiatan, dan menayangkan video sosialisasi pada portal umum.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 10. PERIZINAN -->
            <div class="module-accordion-card guide-card" id="card-modul-10">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-10')">
                    <div class="module-title-area">
                        <div class="module-badge-num">10</div>
                        <div class="module-title-info">
                            <h3><i class="la la-balance-scale text-warning"></i> Modul 10: Perizinan Perumahan</h3>
                            <p>Poster regulasi perizinan, rekomendasi siteplan pengembang, dan tracking perizinan</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-warning px-3 py-2 d-none d-md-inline-block">Perizinan</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    <!-- Real Visual UI Mockup Perizinan -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px;"><i class="la la-legal text-warning"></i> Layanan Rekomendasi Perizinan Perumahan</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong style="font-size: 11px; color: #0f172a;">Rekomendasi Siteplan & Izin Perumahan Pengembang</strong>
                                <small style="font-size: 9.5px; color: #64748b; display: block;">Pengawasan Kepatuhan Prasarana & Utilitas Umum (PSU)</small>
                            </div>
                            <span style="background: #eff6ff; color: #1d4ed8; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 4px;">Status Terverifikasi</span>
                        </div>
                    </div>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Manajemen Rekomendasi Izin Siteplan</h4>
                                <p>Mengelola pengajuan rekomendasi teknis perumahan pengembang, pengawasan PSU (Prasarana, Sarana, Utilitas), dan penerbitan rekomendasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 11. BANK DATA -->
            <div class="module-accordion-card guide-card" id="card-modul-11">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-11')">
                    <div class="module-title-area">
                        <div class="module-badge-num">11</div>
                        <div class="module-title-info">
                            <h3><i class="la la-database text-info"></i> Modul 11: Bank Data Digital</h3>
                            <p>Repository digital PERKIM, arsip dokumen teknis, regulasi perundang-undangan & acuan data</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-info px-3 py-2 d-none d-md-inline-block">Bank Data</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    <!-- Real Visual UI Mockup Bank Data -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px;"><i class="la la-folder-open text-info"></i> Repositori Dokumen Digital PERKIM</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <i class="la la-file-text-o text-primary" style="font-size: 22px;"></i>
                                <div>
                                    <strong style="font-size: 11px; color: #0f172a;">Arsip Data & Regulasi Perumahan Kampar</strong>
                                    <small style="font-size: 9.5px; color: #64748b; display: block;">Perbup, Perda, & Dokumen Teknis Dinas</small>
                                </div>
                            </div>
                            <button style="background: #0284c7; color: #fff; border: none; padding: 4px 10px; border-radius: 5px; font-size: 10px; font-weight: 700;"><i class="la la-download"></i> Unduh File</button>
                        </div>
                    </div>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Penyimpanan Berkas Digital</h4>
                                <p>Pusat repositori file digital mencakup regulasi daerah, Peraturan Bupati, standar teknis bangunan, dan arsip data tahunan PERKIM.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 12. SERBA SERBI -->
            <div class="module-accordion-card guide-card" id="card-modul-12">
                <div class="module-accordion-header" onclick="toggleModule('card-modul-12')">
                    <div class="module-title-area">
                        <div class="module-badge-num">12</div>
                        <div class="module-title-info">
                            <h3><i class="la la-layer-group text-secondary"></i> Modul 12: Serba Serbi & Regulasi</h3>
                            <p>Informasi tambahan, galeri foto serba serbi, & regulasi pendukung aplikasi OCU RahMan</p>
                        </div>
                    </div>
                    <div class="module-header-action">
                        <span class="badge badge-secondary px-3 py-2 d-none d-md-inline-block">Serba Serbi</span>
                        <div class="toggle-icon"><i class="la la-angle-down"></i></div>
                    </div>
                </div>
                <div class="module-accordion-body">
                    <!-- Real Visual UI Mockup Serba Serbi -->
                    <div class="my-3 p-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #cbd5e1;">
                        <h6 style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px;"><i class="la la-image text-warning"></i> Galeri Kegiatan Serba Serbi PERKIM</h6>
                        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; display: flex; gap: 10px; align-items: center;">
                            <img src="<?= base_url('assets/img/ocurahman.jpg') ?>" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px;" alt="Serba Serbi Real">
                            <div>
                                <strong style="font-size: 11px; color: #0f172a;">Dokumentasi Lapangan & Edukasi Perumahan</strong>
                                <small style="font-size: 9.5px; color: #64748b; display: block;">Infografis & Regulasi Pendukung Pembangunan</small>
                            </div>
                        </div>
                    </div>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h4>Membuka Modul Serba Serbi</h4>
                                <p>Menampilkan konten informasi edukatif, dokumentasi lapangan, infografis perumahan, serta regulasi pendukung sistem OCU RahMan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- BACK TO TOP BUTTON -->
<button class="back-top-btn" id="backTopBtn" onclick="scrollToTop()" title="Kembali ke Atas">
    <i class="la la-angle-up"></i>
</button>

<script>
    // TOGGLE SINGLE MODULE ACCORDION
    function toggleModule(cardId) {
        const card = document.getElementById(cardId);
        if (card) {
            card.classList.toggle('active');
        }
    }

    // EXPAND ALL MODULES
    function expandAllModules() {
        const cards = document.querySelectorAll('.guide-card');
        cards.forEach(card => {
            if (card.style.display !== 'none') {
                card.classList.add('active');
            }
        });
    }

    // COLLAPSE ALL MODULES
    function collapseAllModules() {
        const cards = document.querySelectorAll('.guide-card');
        cards.forEach(card => {
            card.classList.remove('active');
        });
    }

    // LIVE FILTER MODULES BY SEARCH
    function filterModules() {
        const input = document.getElementById('manualSearch').value.toLowerCase();
        const cards = document.querySelectorAll('.guide-card');
        
        cards.forEach(card => {
            const text = card.innerText.toLowerCase();
            if (text.includes(input)) {
                card.style.display = 'block';
                if (input.length > 2) {
                    card.classList.add('active');
                }
            } else {
                card.style.display = 'none';
                card.classList.remove('active');
            }
        });

        if (input.length === 0) {
            collapseAllModules();
        }
    }

    // BACK TO TOP SCROLL
    window.onscroll = function() {
        const btn = document.getElementById("backTopBtn");
        if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
            btn.classList.add("show");
        } else {
            btn.classList.remove("show");
        }
    };

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>
