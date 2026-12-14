<style>
/* =========================
   SIDEBAR UTAMA
========================= */
.sidebar {
    background-color: #1e293b !important;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
    border-right: 1px solid rgba(255, 255, 255, 0.06);
}

/* Label kecil di atas menu */
.sidebar .sidebar-wrapper > ul.nav::before {
    content: 'MENU UTAMA' !important;
    display: block;
    width: 100%;
    padding: 16px 24px 6px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: #64748b;
}

/* Animasi masuk menu utama (delay lewat --i, diisi JS kecil di bawah file) */
@keyframes sbItemIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}
.sidebar .sidebar-wrapper > ul.nav > li.nav-item {
    animation: sbItemIn 0.4s cubic-bezier(0.22, 0.61, 0.36, 1) both;
    animation-delay: calc(var(--i, 0) * 45ms);
}
@media (prefers-reduced-motion: reduce) {
    .sidebar .sidebar-wrapper > ul.nav > li.nav-item { animation: none; }
    .sidebar .nav .nav-item a,
    .sidebar .nav .nav-item a .caret { transition: none; }
}

/* =========================
   MENU ITEM UTAMA
========================= */
.sidebar .nav .nav-item a {
    color: #cbd5e1 !important;
    padding: 9px 12px !important;
    display: flex;
    align-items: center;
    transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.25s ease;
    font-size: 13px;
    font-weight: 500 !important;
    border-radius: 8px;
    margin: 3px 12px;
    box-shadow: inset 3px 0 0 transparent !important;
}

/* HOVER — slate lebih terang + garis oranye */
.sidebar .nav .nav-item a:hover {
    background-color: #2b3a52 !important;
    color: #ffffff !important;
    box-shadow: inset 3px 0 0 #f97316 !important;
}

/* ACTIVE — tint oranye + garis oranye */
.sidebar .nav .nav-item.active > a {
    background-color: rgba(249, 115, 22, 0.16) !important;
    color: #ffffff !important;
    box-shadow: inset 3px 0 0 #f97316 !important;
}

/* ICON */
.sidebar .nav .nav-item a i {
    width: 22px;
    margin-right: 10px;
    font-size: 16px;
    color: #94a3b8;
    transition: color 0.2s ease;
    flex-shrink: 0;
}

.sidebar .nav .nav-item a:hover i,
.sidebar .nav .nav-item.active > a i {
    color: #f97316;
}

/* Panah submenu — menghadap kanan, berputar ke bawah saat dibuka */
.sidebar .nav .nav-item a .caret {
    display: inline-block;
    width: 7px;
    height: 7px;
    margin-left: auto;
    flex-shrink: 0;
    border-top: 0 !important;
    border-left: 0 !important;
    border-right: 1.5px solid #94a3b8 !important;
    border-bottom: 1.5px solid #94a3b8 !important;
    transform: rotate(-45deg) !important;
    transition: transform 0.3s ease, border-color 0.2s ease;
}
.sidebar .nav .nav-item a[aria-expanded="true"] .caret {
    transform: rotate(45deg) !important;
    border-right-color: #f97316 !important;
    border-bottom-color: #f97316 !important;
}
.sidebar .nav .nav-item a:hover .caret {
    border-right-color: #f97316 !important;
    border-bottom-color: #f97316 !important;
}

/* =========================
   SUBMENU LEVEL SYSTEM
========================= */
.sidebar .nav-collapse > .nav-item > a {
    padding-left: 14px !important;
    font-size: 12px;
}

/* Submenu menempel pada rel kiri; rel memberi hirarki, bukan indent ekstra */
.sidebar .nav-collapse {
    position: relative;
    margin: 2px 12px 6px;
    padding: 2px 0;
    border-left: 2px solid rgba(148, 163, 184, 0.3);
    background: rgba(15, 23, 42, 0.18);
    transition: border-color 0.3s ease;
}

/* Rel jadi oranye saat cabangnya sedang dibuka */
.sidebar .nav-item.active > .collapse > .nav-collapse {
    border-left-color: rgba(249, 115, 22, 0.5) !important;
}

.sidebar .nav-collapse .nav-item > a {
    margin: 2px 10px 2px 0;
    border-radius: 0 8px 8px 0;
    box-shadow: none !important;
}
.sidebar .nav-collapse .nav-item > a:hover {
    background-color: rgba(255, 255, 255, 0.06) !important;
    color: #ffffff !important;
    box-shadow: none !important;
}
.sidebar .nav-collapse .nav-item.active > a {
    background-color: rgba(249, 115, 22, 0.14) !important;
    color: #ffffff !important;
    box-shadow: none !important;
}
.sidebar .nav-collapse .nav-item.active > a i {
    color: #f97316;
}

/* =========================
   HAPUS STYLE BAWAAN TEMPLATE
========================= */
.sidebar .nav .nav-item a::before,
.sidebar .nav .nav-item a::after,
.sidebar .nav .nav-item.active > a::before,
.sidebar .nav .nav-item.active > a::after {
    display: none !important;
    content: none !important;
}

/* NO RIGHT BORDER (ANTI BUG TEMPLATE) */
.sidebar .nav .nav-item a,
.sidebar .nav .nav-item.active > a,
.sidebar .nav .nav-item a:hover {
    border-right: none !important;
}

/* =========================
   INFORMASI & KONTAK SIDEBAR
========================= */
.sidebar .sidebar-wrapper {
    display: flex !important;
    flex-direction: column !important;
    min-height: calc(100vh - 60px) !important;
    padding-bottom: 0 !important;
}

.sidebar .nav {
    flex-grow: 1;
}

.sidebar-contact-card {
    margin-top: auto !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    margin-bottom: 0 !important;
    padding: 16px 16px 18px;
    background: rgba(15, 23, 42, 0.6);
    border: 0;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 0;
    color: #e2e8f0;
}

.sidebar-contact-card .contact-header {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 3px;
    font-size: 11px;
    font-weight: 700;
    color: #f8fafc;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.sidebar-contact-card .contact-header i {
    font-size: 14px;
    color: #f97316;
}

.sidebar-contact-card .contact-desc {
    font-size: 10.5px;
    color: #94a3b8;
    margin-bottom: 10px;
    line-height: 1.3;
}

.sidebar-contact-card .contact-buttons {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 5px;
    margin-bottom: 8px;
}

/* Tombol kontak: netral saat diam, warna brand saat hover */
.sidebar-contact-card .contact-icon-btn {
    flex: 1;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    text-decoration: none !important;
    transition: all 0.2s ease;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    background: rgba(255, 255, 255, 0.05) !important;
    color: #cbd5e1 !important;
}

.sidebar-contact-card .contact-icon-btn i {
    font-size: 16px;
    transition: transform 0.2s ease;
}

.sidebar-contact-card .contact-icon-btn:hover {
    transform: translateY(-2px);
    color: #ffffff !important;
}

.sidebar-contact-card .contact-icon-btn:hover i {
    transform: scale(1.15);
}

.sidebar-contact-card .btn-playstore:hover {
    background: #10b981 !important;
    border-color: #10b981;
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
}
.sidebar-contact-card .btn-ig:hover {
    background: #db2777 !important;
    border-color: #db2777;
    box-shadow: 0 4px 10px rgba(219, 39, 119, 0.3);
}
.sidebar-contact-card .btn-email:hover {
    background: #0284c7 !important;
    border-color: #0284c7;
    box-shadow: 0 4px 10px rgba(2, 132, 199, 0.3);
}
.sidebar-contact-card .btn-wa:hover {
    background: #22c55e !important;
    border-color: #22c55e;
    box-shadow: 0 4px 10px rgba(34, 197, 94, 0.3);
}
.sidebar-contact-card .btn-faq:hover {
    background: #a855f7 !important;
    border-color: #a855f7;
    box-shadow: 0 4px 10px rgba(168, 85, 247, 0.3);
}

.sidebar-contact-card .contact-address {
    display: flex;
    align-items: flex-start;
    gap: 5px;
    font-size: 10px;
    color: #cbd5e1;
    margin-top: 8px;
    margin-bottom: 0;
    line-height: 1.35;
    padding-top: 8px;
    border-top: 1px dashed rgba(255, 255, 255, 0.1);
}

.sidebar-contact-card .contact-address i {
    font-size: 13px;
    color: #f97316;
    flex-shrink: 0;
    margin-top: 1px;
}

/* =========================
   SCROLLBAR SIDEBAR
========================= */
.sidebar .scrollbar-inner > .scroll-element.scroll-y .scroll-bar {
    background-color: rgba(255, 255, 255, 0.16);
}
.sidebar .scrollbar-inner > .scroll-element.scroll-y:hover .scroll-bar {
    background-color: rgba(255, 255, 255, 0.28);
}
.sidebar .sidebar-wrapper::-webkit-scrollbar { width: 6px; }
.sidebar .sidebar-wrapper::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.16);
    border-radius: 3px;
}
.sidebar .sidebar-wrapper::-webkit-scrollbar-track { background: transparent; }
</style>

<div class="sidebar">
    <?php $uri = trim(uri_string(), '/'); ?>

    <div class="scrollbar-inner sidebar-wrapper">


        <?php 
        if($this->session->userdata('isLogin') == TRUE ) {  
            $uri = trim(uri_string(), '/');
            if (!isset($menus)) {
                $CI =& get_instance();
                $CI->load->model('menuModel');
                $menus = $CI->menuModel->getMenuByUser($CI->session->userdata('userid'));
            }

            function isMenuActive($menu, $currentUrl) {
				$menuUrl = trim($menu->url, '/');

				if ($menuUrl != '#' && $menuUrl == $currentUrl) {
					return true;
				}

				if (!empty($menu->child)) {
					foreach ($menu->child as $child) {
						if (isMenuActive($child, $currentUrl)) {
							return true;
						}
					}
				}

				return false;
			}

			
            function buildMenuTree($menus, $parent_id = 0) {
                $branch = [];
                foreach ($menus as $menu) {
                    if ($menu->parent_id == $parent_id) {
                        $children = buildMenuTree($menus, $menu->id);
                        if ($children) {
                            $menu->child = $children;
                        } else {
                            $menu->child = [];
                        }
                        $branch[] = $menu;
                    }
                }
                return $branch;
            }
            
            $menuTree = buildMenuTree($menus);

            function renderMenu($menus, $currentUrl, $level = 0) {
                foreach ($menus as $menu) {
                    $isActive = isMenuActive($menu, $currentUrl);
                    $activeClass = $isActive ? 'active' : '';
                    $collapseShow = $isActive ? 'show' : '';

                    $childActiveClass = '';
                    if (!empty($menu->child)) {
                        foreach ($menu->child as $c) {
                            if (isMenuActive($c, $currentUrl)) {
                                $childActiveClass = 'active';
                            }
                        }
                    }
                    ?>
                    <li class="nav-item <?= $activeClass . ' ' . $childActiveClass ?>">
                        <a <?= $menu->url == '#' ? 'data-toggle="collapse" href="#menu'.$menu->id.'"' : 'href="'.base_url($menu->url).'"' ?>>
                            <?php if (!empty($menu->icon)): ?>
                                <i class="<?= $menu->icon ?>"></i>
                            <?php endif ?>
                            <span><?= $menu->menu_name ?></span>
                            <?php if (!empty($menu->child)): ?>
                                <span class="caret"></span>
                            <?php endif ?>
                        </a>
            
                        <?php if (!empty($menu->child)): ?>
                            <div class="collapse <?= $collapseShow ?>" id="menu<?= $menu->id ?>">
                                <ul class="nav nav-collapse level-<?= $level + 1 ?>">
                                    <?php renderMenu($menu->child, $currentUrl, $level + 1); ?>
                                </ul>
                            </div>
                        <?php endif ?>
                    </li>
                <?php }
            }
        ?>
        
        <ul class="nav">
            <?php renderMenu($menuTree, $uri); ?>
        </ul>
            
       <?php } else { 
            // Ambil URI saat ini
            $uri = trim(uri_string(), '/');

            // --- LOGIKA DETEKSI MENU AKTIF (GUEST) ---
            // Parent Menu
            $is_perumahan  = (stripos($uri, 'rumahTradisional') !== false || stripos($uri, 'rumahKomersil') !== false || strpos($uri, 'swadaya') !== false || stripos($uri, 'rumahSusun') !== false || stripos($uri, 'RumahTerdampakBencana') !== false);
            $is_permukiman = (strpos($uri, 'permukiman') !== false);

            // Sub Menu Perumahan
            $is_tradisional = (stripos($uri, 'rumahTradisional') !== false);
            $is_komersil    = (stripos($uri, 'rumahKomersil') !== false);
            $is_swadaya     = (strpos($uri, 'swadaya') !== false);
            $is_bencana     = (stripos($uri, 'RumahTerdampakBencana') !== false);

            // Sub Menu Permukiman
            $is_kumuh    = (strpos($uri, 'permukiman/perencanaan') !== false || strpos($uri, 'permukiman/penanganan') !== false);
            $is_sanitasi = (strpos($uri, 'permukiman/sanitasicapain') !== false);
            $is_psu      = (strpos($uri, 'psu') !== false);
        ?>
            <ul class="nav">
                <li class="nav-item <?= (strtolower($uri) === '') ? 'active' : '' ?>">
                    <a href="<?=base_url()?>">
                        <i class="la la-dashboard"></i>
                        <span style="font-weight:normal" class="text-white">Dashboard</span>
                    </a>
                </li>
                
                <li class="nav-item <?= (strtolower($uri) === 'masterdata') ? 'active' : '' ?>">
                    <a href="<?=base_url('masterData')?>">
                        <i class="la la-desktop"></i>
                        <span style="font-weight:normal" class="text-white">Master Data</span>
                    </a>
                </li>

                <li class="nav-item <?= $is_perumahan ? 'active' : '' ?>">
                    <a data-toggle="collapse" href="#rumahumum" aria-expanded="<?= $is_perumahan ? 'true' : 'false' ?>">
                        <i class="la la-home"></i>
                        <span style="font-weight:normal" class="text-white">Perumahan</span>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse <?= $is_perumahan ? 'show' : '' ?>" id="rumahumum">
                        
                        <ul class="nav nav-collapse level-1">
                            
                            <li class="nav-item <?= $is_tradisional ? 'active' : '' ?>">
                                <a data-toggle="collapse" href="#rumahtradisioanl" aria-expanded="<?= $is_tradisional ? 'true' : 'false' ?>">
                                    <i class="la la-clipboard"></i>
                                    <span style="font-weight:normal" class="text-white">Rumah Tradisional</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse <?= $is_tradisional ? 'show' : '' ?>" id="rumahtradisioanl">
                                    
                                    <ul class="nav nav-collapse level-2">
                                        <li class="nav-item <?= (strtolower($uri) === 'rumahtradisional') ? 'active' : '' ?>">
                                            <a href="<?=base_url('rumahTradisional')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Rekap Tradisional</span>
                                            </a>
                                        </li>
                                        <li class="nav-item <?= (strtolower($uri) === 'rumahtradisional/rumahlontiok') ? 'active' : '' ?>">
                                            <a href="<?=base_url('rumahTradisional/rumahLontiok')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Uma Lontiok</span>
                                            </a>
                                        </li>
                                        <li class="nav-item <?= (strtolower($uri) === 'rumahtradisional/rumahpabung') ? 'active' : '' ?>">
                                            <a href="<?=base_url('rumahTradisional/rumahpabung')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Uma Pabung 5</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item <?= $is_komersil ? 'active' : '' ?>">
                                <a data-toggle="collapse" href="#komersil" aria-expanded="<?= $is_komersil ? 'true' : 'false' ?>">
                                    <i class="la la-clipboard"></i>
                                    <span style="font-weight:normal" class="text-white">Rumah Komersil & Subsidi</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse <?= $is_komersil ? 'show' : '' ?>" id="komersil">
                                    <ul class="nav nav-collapse level-2">
                                        <li class="nav-item <?= (strtolower($uri) === 'rumahkomersil/rekap') ? 'active' : '' ?>">
                                            <a href="<?=base_url('rumahKomersil/rekap')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Rekap</span>
                                            </a>
                                        </li>
                                        <li class="nav-item <?= (strtolower($uri) === 'rumahkomersil') ? 'active' : '' ?>">
                                            <a href="<?=base_url('rumahKomersil')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Rincian</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item <?= $is_swadaya ? 'active' : '' ?>">
                                <a data-toggle="collapse" href="#rumahswadaya" aria-expanded="<?= $is_swadaya ? 'true' : 'false' ?>">
                                    <i class="la la-clipboard"></i>
                                    <span style="font-weight:normal" class="text-white">Rumah Swadaya</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse <?= $is_swadaya ? 'show' : '' ?>" id="rumahswadaya">
                                    <ul class="nav nav-collapse level-2">
                                        <li class="nav-item <?= (strtolower($uri) === 'swadaya') ? 'active' : '' ?>">
                                            <a href="<?=base_url('swadaya')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Rekap Data</span>
                                            </a>
                                        </li>
                                        <li class="nav-item <?= (strtolower($uri) === 'swadaya/rtlh') ? 'active' : '' ?>">
                                            <a href="<?=base_url('swadaya/rtlh')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">RTLH</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item <?= (strtolower($uri) === 'rumahsusun') ? 'active' : '' ?>">
                                <a href="<?=base_url('rumahSusun')?>">
                                    <i class="la la-clipboard"></i>
                                    <span style="font-weight:normal" class="text-white">Rumah Susun</span>
                                </a>
                            </li>

                            <li class="nav-item <?= $is_bencana ? 'active' : '' ?>">
                                <a data-toggle="collapse" href="#bencana" aria-expanded="<?= $is_bencana ? 'true' : 'false' ?>">
                                    <i class="la la-clipboard"></i>
                                    <span style="font-weight:normal" class="text-white">Rumah Terdampak Bencana</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse <?= $is_bencana ? 'show' : '' ?>" id="bencana">
                                    <ul class="nav nav-collapse level-2">
                                        <li class="nav-item <?= (strtolower($uri) === 'rumahterdampakbencana/rekap') ? 'active' : '' ?>">
                                            <a href="<?=base_url('RumahTerdampakBencana/rekap')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Rekap Data Rutena</span>
                                            </a>
                                        </li>
                                        <li class="nav-item <?= (strtolower($uri) === 'rumahterdampakbencana') ? 'active' : '' ?>">
                                            <a href="<?=base_url('RumahTerdampakBencana')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Inventarisasi Ruten</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item <?= $is_permukiman ? 'active' : '' ?>">
                    <a data-toggle="collapse" href="#pemukiman" aria-expanded="<?= $is_permukiman ? 'true' : 'false' ?>">
                        <i class="la la-building-o"></i>
                        <span style="font-weight:normal" class="text-white">Permukiman</span>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse <?= $is_permukiman ? 'show' : '' ?>" id="pemukiman">
                        
                        <ul class="nav nav-collapse level-1">
                            <li class="nav-item <?= $is_kumuh ? 'active' : '' ?>">
                                <a data-toggle="collapse" href="#kumuh" aria-expanded="<?= $is_kumuh ? 'true' : 'false' ?>">
                                    <i class="la la-clone"></i>
                                    <span style="font-weight:normal" class="text-white">Kawasan Kumuh</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse <?= $is_kumuh ? 'show' : '' ?>" id="kumuh">
                                    <ul class="nav nav-collapse level-2">
                                        <li class="nav-item <?= (strtolower($uri) === 'permukiman/perencanaan') ? 'active' : '' ?>">
                                            <a href="<?=base_url('permukiman/perencanaan')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Perencanaan</span>
                                            </a>
                                        </li>
                                        <li class="nav-item <?= (strtolower($uri) === 'permukiman/penanganan') ? 'active' : '' ?>">
                                            <a href="<?=base_url('permukiman/penanganan')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Penanganan</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item <?= (strtolower($uri) === 'permukiman/pisew') ? 'active' : '' ?>">
                                <a href="<?=base_url('permukiman/pisew')?>">
                                    <i class="la la-clone"></i>
                                    <span style="font-weight:normal" class="text-white">PISEW</span>
                                </a>
                            </li>

                            <li class="nav-item <?= $is_sanitasi ? 'active' : '' ?>">
                                <a data-toggle="collapse" href="#sanitasi" aria-expanded="<?= $is_sanitasi ? 'true' : 'false' ?>">
                                    <i class="la la-clone"></i>
                                    <span style="font-weight:normal" class="text-white">Sanitasi</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse <?= $is_sanitasi ? 'show' : '' ?>" id="sanitasi">
                                    <ul class="nav nav-collapse level-2">
                                        <li class="nav-item <?= (strtolower($uri) === 'permukiman/sanitasicapain') ? 'active' : '' ?>">
                                            <a href="<?=base_url('permukiman/sanitasicapain')?>">
                                                <i class="la la-angle-right"></i>
                                                <span style="font-weight:normal" class="text-white">Capaian</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item <?= $is_psu ? 'active' : '' ?>">
                    <a data-toggle="collapse" href="#psuMenu" aria-expanded="<?= $is_psu ? 'true' : 'false' ?>">
                        <i class="la la-cube"></i>
                        <span style="font-weight:normal" class="text-white">PSU Kawasan</span>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse <?= $is_psu ? 'show' : '' ?>" id="psuMenu">
                        <ul class="nav nav-collapse level-1" style="margin: 2px 0 4px 10px;">
                            <li class="nav-item <?= (strtolower($uri) === 'psu/peta') ? 'active' : '' ?>">
                                <a href="<?=base_url('psu/peta')?>" style="min-height: 32px; padding: 5px 8px; font-size: 11.5px;">
                                    <i class="la la-globe" style="font-size: 13px;"></i>
                                    <span style="font-weight:normal" class="text-white">Peta GIS PSU</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item <?= (strtolower($uri) === 'pokja') ? 'active' : '' ?>">
                    <a href="<?=base_url('Pokja')?>">
                        <i class="la la-file-image-o"></i>
                        <span style="font-weight:normal" class="text-white">Pokja PKP</span>
                    </a>
                </li>
            
                <li class="nav-item <?= (strtolower($uri) === 'publikasi') ? 'active' : '' ?>">
                    <a href="<?=base_url('Publikasi')?>">
                        <i class="la la-film"></i>
                        <span style="font-weight:normal" class="text-white">Publikasi</span>
                    </a>
                </li>
            
                <li class="nav-item <?= (strtolower($uri) === 'perizinan') ? 'active' : '' ?>">
                    <a href="<?=base_url('Perizinan')?>">
                        <i class="la la-legal"></i>
                        <span style="font-weight:normal" class="text-white">Perizinan Perumahan</span>
                    </a>
                </li>
                
                <li class="nav-item <?= (strtolower($uri) === 'serbaserbi') ? 'active' : '' ?>">
                    <a href="<?=base_url('SerbaSerbi')?>">
                        <i class="la la-delicious"></i>
                        <span style="font-weight:normal" class="text-white">Serba Serbi</span>
                    </a>
                </li>
            </ul>
        <?php } ?>

        <!-- INFORMASI & KONTAK SIDEBAR -->
        <div class="sidebar-contact-card">
            <div class="contact-header">
                <i class="la la-info-circle"></i>
                <span>Informasi & Kontak</span>
            </div>
            <p class="contact-desc">Dinas Perumahan & Kawasan Permukiman Kab. Kampar</p>
            <div class="contact-buttons">
                <a href="https://play.google.com" target="_blank" class="contact-icon-btn btn-playstore" title="Google Play Store">
                    <i class="fa-brands fa-google-play"></i>
                </a>
                <a href="https://www.instagram.com/disperkimkampar?igsh=MW0wOGh3enJ3ZWg4" target="_blank" class="contact-icon-btn btn-ig" title="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=sipkpocurahman@gmail.com" target="_blank" onclick="window.open('mailto:disperkim@kamparkab.go.id', '_self');" class="contact-icon-btn btn-email" title="Kirim Email (disperkim@kamparkab.go.id)">
                    <i class="fa-solid fa-envelope"></i>
                </a>
                <a href="https://wa.me/6285358989437" target="_blank" class="contact-icon-btn btn-wa" title="WhatsApp Chat">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <a href="<?=base_url('faq')?>" class="contact-icon-btn btn-faq" title="Manual Book & FAQ">
                    <i class="fa-solid fa-circle-question"></i>
                </a>
            </div>
            <div class="contact-address">
                <i class="la la-map-marker"></i>
                <span>Jl. DT. Wan Abdulrahman / Jl. Lingkar Bangkinang</span>
            </div>
        </div>

    </div>
</div>

<script>
// Delay animasi masuk tiap menu utama (dipakai --i di CSS sidebar)
(function () {
    var items = document.querySelectorAll('.sidebar .sidebar-wrapper > ul.nav > li.nav-item');
    items.forEach(function (el, i) { el.style.setProperty('--i', i); });
})();
</script>
