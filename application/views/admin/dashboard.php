<?php
$dashboardRequireLogin = isset($dashboardRequireLogin) ? $dashboardRequireLogin : true;
$dashboardDataUrl = isset($dashboardDataUrl) ? $dashboardDataUrl : base_url('dashboard/getDataDashboard');
$dashboardUserName = isset($dashboardUserName) ? $dashboardUserName : ($this->session->userdata('username') ?: 'Admin');

if($dashboardRequireLogin && $this->session->userdata('isLogin') != TRUE ) {
   redirect('web');
}

$namaUser = $dashboardUserName;
$modules = [
	[
		'title' => 'Perumahan',
		'desc' => 'Kelola data rumah umum, susun, khusus, tradisional, dan komersil.',
		'icon' => 'la la-home',
		'url' => base_url('dashboardDetail/perumahan'),
		'menu' => 1,
		'accent' => 'orange'
	],
	[
		'title' => 'Permukiman',
		'desc' => 'Pantau kawasan kumuh, sanitasi, dan program permukiman.',
		'icon' => 'la la-map-marked',
		'url' => base_url('dashboardDetail/permukiman'),
		'menu' => 1,
		'accent' => 'teal'
	],
	[
		'title' => 'PSU Permukiman',
		'desc' => 'Delineasi kawasan, jaringan jalan permukiman, drainase & WebGIS.',
		'icon' => 'la la-cube',
		'url' => base_url('psu'),
		'menu' => [44, 45, 46, 47, 48],
		'accent' => 'cyan'
	],
	[
		'title' => 'Perencanaan',
		'desc' => 'Dokumen, rencana kerja, dan basis perencanaan PERKIM.',
		'icon' => 'la la-clipboard-list',
		'url' => base_url('PerencanaanPerkim'),
		'menu' => 37,
		'accent' => 'blue'
	],
	[
		'title' => 'Perizinan Perumahan',
		'desc' => 'Data proses perizinan dan administrasi perumahan.',
		'icon' => 'la la-balance-scale',
		'url' => base_url('Perizinan'),
		'menu' => 40,
		'accent' => 'green'
	],
	[
		'title' => 'Pokja PKP',
		'desc' => 'Koordinasi kelompok kerja dan dokumen pendukung PKP.',
		'icon' => 'la la-users',
		'url' => base_url('Pokja'),
		'menu' => 38,
		'accent' => 'purple'
	],
	[
		'title' => 'Publikasi',
		'desc' => 'Kelola berita, informasi publik, dan konten website.',
		'icon' => 'la la-newspaper-o',
		'url' => base_url('Publikasi'),
		'menu' => 39,
		'accent' => 'red'
	],
	[
		'title' => 'Bank Data',
		'desc' => 'Repositori data, dokumen, dan arsip digital PERKIM.',
		'icon' => 'la la-database',
		'url' => base_url('BankData'),
		'menu' => 41,
		'accent' => 'slate'
	],
	[
		'title' => 'Serba Serbi',
		'desc' => 'Data pendukung dan informasi tambahan lintas bidang.',
		'icon' => 'la la-layer-group',
		'url' => base_url('SerbaSerbi'),
		'menu' => 42,
		'accent' => 'amber'
	]
];

$dashboardLoggedIn = (bool)$this->session->userdata('isLogin');
$dashboardUrl = static function ($menu, $url) use ($dashboardLoggedIn) {
    if (cekAkses($menu, 'is_view')) {
        return $url;
    }
    if ($dashboardLoggedIn) {
        return null;
    }
    return in_array($menu, [37, 41], true) ? base_url('login') : $url;
};

$stats = [
	['label' => 'Total Rumah', 'class' => 'jumlah', 'value' => '-', 'icon' => 'la la-city'],
	['label' => 'Rumah Umum', 'class' => 'umum', 'value' => '-', 'icon' => 'la la-home'],
	['label' => 'Rumah Susun', 'class' => 'rusun', 'value' => '-', 'icon' => 'la la-building'],
	['label' => 'Rumah Khusus', 'class' => 'rusus', 'value' => '-', 'icon' => 'la la-key'],
	['label' => 'Tradisional', 'class' => 'tradisional', 'value' => '-', 'icon' => 'la la-landmark'],
	['label' => 'Komersil', 'class' => 'komersil', 'value' => '-', 'icon' => 'la la-store']
];

$namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggalHariIni = $namaHari[(int)date('w')] . ', ' . date('j') . ' ' . $namaBulan[(int)date('n')] . ' ' . date('Y');
?>

<style>
	/* Dashboard PERKIM — bahasa visual sama dengan halaman lain:
	   kartu putih rata, aksen oranye, tanpa gradasi besar. */
	.main-panel.dashboard-modern {
		background:
			linear-gradient(180deg, rgba(255, 247, 237, 0.14), rgba(248, 250, 252, 0.24)),
			url("<?=base_url('assets/img/bgrahman.jpeg')?>") center/cover fixed !important;
	}

	.main-panel.dashboard-modern > .content {
		background: transparent !important;
	}

	.dashboard-modern .content {
		padding: 24px 28px 32px;
	}

	.dashboard-shell {
		display: flex;
		flex-direction: column;
		max-width: 1240px;
		margin: 0 auto;
	}

	/* Hanya area Modul Utama ke bawah yang bergerak saat di-scroll;
	   kepala halaman dan Ringkasan Data tetap di tempat. */
	.module-scroll {
		flex: 1;
		min-height: 0;
		padding-bottom: 4px;
		scrollbar-width: thin;
		scrollbar-color: #fdba74 transparent;
	}

	.module-scroll::-webkit-scrollbar { width: 6px; }
	.module-scroll::-webkit-scrollbar-thumb {
		border-radius: 999px;
		background: #fdba74;
	}

	/* Kepala halaman */
	.dashboard-head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 20px;
		margin-bottom: 18px;
		padding: 20px 24px;
		border: 1px solid rgba(255, 255, 255, 0.6);
		border-radius: 12px;
		color: #ffffff;
		background:
			linear-gradient(135deg, rgba(124, 45, 18, 0.82), rgba(234, 88, 12, 0.66)),
			url("<?=base_url('assets/img/bgrahman.jpeg')?>") center/cover fixed;
		box-shadow: 0 18px 42px rgba(124, 45, 18, 0.22);
	}

	.dashboard-head .eyebrow {
		margin: 0 0 4px;
		color: #ffedd5;
		font-size: 11px;
		font-weight: 700;
		letter-spacing: .06em;
		text-transform: uppercase;
	}

	.dashboard-head h1 {
		margin: 0;
		color: #ffffff;
		font-size: 24px;
		font-weight: 800;
		line-height: 1.2;
	}

	.dashboard-head .sub {
		margin: 5px 0 0;
		color: rgba(255, 255, 255, 0.88);
		font-size: 13px;
	}

	.head-side {
		display: flex;
		align-items: center;
		gap: 18px;
		flex: 0 0 auto;
	}

	.head-date {
		text-align: right;
		color: rgba(255, 255, 255, 0.78);
		font-size: 12px;
		line-height: 1.5;
	}

	.head-date strong {
		display: block;
		color: #ffffff;
		font-size: 13px;
	}

	.head-actions {
		display: flex;
		gap: 8px;
	}

	.btn-dash {
		display: inline-flex;
		align-items: center;
		gap: 7px;
		height: 38px;
		padding: 0 16px;
		border-radius: 8px;
		font-size: 13px;
		font-weight: 700;
		text-decoration: none !important;
	}

	.btn-dash-primary {
		color: #ffffff;
		background: #c2410c;
	}

	.btn-dash-primary:hover { color: #ffffff; background: #9a3412; }

	.btn-dash-outline {
		color: #9a3412;
		border: 1px solid #fed7aa;
		background: #fff7ed;
	}

	.btn-dash-outline:hover { color: #9a3412; background: #ffedd5; }

	.dashboard-head .btn-dash-primary {
		color: #9a3412;
		background: #ffffff;
	}

	.dashboard-head .btn-dash-primary:hover { color: #7c2d12; background: #ffedd5; }

	.dashboard-head .btn-dash-outline {
		color: #ffffff;
		border-color: rgba(255, 255, 255, 0.46);
		background: rgba(255, 255, 255, 0.1);
	}

	.dashboard-head .btn-dash-outline:hover { color: #ffffff; background: rgba(255, 255, 255, 0.2); }

	/* Judul bagian */
	.section-heading {
		display: flex;
		align-items: baseline;
		justify-content: space-between;
		gap: 16px;
		margin: 22px 2px 12px;
	}

	.section-heading h2 {
		margin: 0;
		color: #0f172a;
		font-size: 16px;
		font-weight: 800;
		text-shadow: 0 1px 0 rgba(255, 255, 255, .65);
	}

	.section-heading p {
		margin: 0;
		color: #1e293b;
		font-size: 12px;
		text-shadow: 0 1px 0 rgba(255, 255, 255, .65);
	}

	/* Ringkasan: satu panel, sel dipisah garis tipis.
	   Sel pertama (total) oranye penuh sebagai penanda. */
	.stat-panel {
		display: grid;
		grid-template-columns: repeat(6, minmax(0, 1fr));
		overflow: hidden;
		border: 1px solid rgba(255, 255, 255, .55);
		border-radius: 12px;
		background: transparent;
	}

	.stat-tile {
		padding: 16px 18px;
		border-left: 1px solid rgba(255, 255, 255, .45);
		background: rgba(255, 255, 255, .48);
		backdrop-filter: blur(6px);
		-webkit-backdrop-filter: blur(6px);
		transition: background .18s ease;
	}

	.stat-tile:first-child {
		border-left: none;
		background: rgba(194, 65, 12, .88);
	}

	/* Warna oranye mengikuti kursor: saat panel di-hover, total kembali
	   putih dan sel yang disentuh kursor yang jadi oranye. */
	.stat-panel:hover .stat-tile:first-child:not(:hover) { background: rgba(255, 255, 255, .48); }
	.stat-panel .stat-tile:hover { background: rgba(194, 65, 12, .92); }

	.stat-label {
		display: flex;
		align-items: center;
		gap: 6px;
		margin: 0 0 7px;
		color: #64748b;
		font-size: 11px;
		font-weight: 700;
		letter-spacing: .04em;
		text-transform: uppercase;
		white-space: nowrap;
	}

	.stat-label i { color: #ea580c; font-size: 15px; }

	.stat-tile:first-child .stat-label { color: #ffedd5; }
	.stat-tile:first-child .stat-label i { color: #ffffff; }
	.stat-panel:hover .stat-tile:first-child:not(:hover) .stat-label { color: #64748b; }
	.stat-panel:hover .stat-tile:first-child:not(:hover) .stat-label i { color: #ea580c; }
	.stat-panel .stat-tile:hover .stat-label { color: #ffedd5; }
	.stat-panel .stat-tile:hover .stat-label i { color: #ffffff; }

	.stat-value {
		margin: 0;
		color: #1e293b;
		font-size: 21px;
		font-weight: 800;
		line-height: 1.15;
		font-variant-numeric: tabular-nums;
		white-space: nowrap;
	}

	.stat-tile:first-child .stat-value { color: #ffffff; }
	.stat-panel:hover .stat-tile:first-child:not(:hover) .stat-value { color: #1e293b; }
	.stat-panel .stat-tile:hover .stat-value { color: #ffffff; }

	/* Modul: kartu rata, ikon kecil satu warna, panah muncul saat hover */
	.module-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 14px;
	}

	.module-card {
		display: flex;
		flex-direction: column;
		padding: 18px;
		border: 1px solid #e7edf3;
		border-radius: 12px;
		color: #1f2937;
		background: #ffffff;
		text-decoration: none !important;
		transition: border-color .15s ease, background .15s ease;
	}

	.module-card:hover {
		color: #1f2937;
		border-color: #fdba74;
		background: #fffbf7;
	}

	.module-top {
		display: flex;
		align-items: center;
		gap: 12px;
		margin-bottom: 10px;
	}

	.module-icon {
		display: inline-grid;
		width: 40px;
		height: 40px;
		flex: 0 0 40px;
		place-items: center;
		border-radius: 10px;
		color: #c2410c;
		background: #fff7ed;
		font-size: 22px;
	}

	.module-card h3 {
		margin: 0;
		font-size: 15px;
		font-weight: 800;
		line-height: 1.3;
	}

	.module-card p {
		margin: 0 0 14px;
		color: #64748b;
		font-size: 12.5px;
		line-height: 1.6;
	}

	.module-link {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		margin-top: auto;
		color: #c2410c;
		font-size: 12px;
		font-weight: 700;
	}

	.module-link i { transition: transform .15s ease; }
	.module-card:hover .module-link i { transform: translateX(3px); }

	/* Panel bawah */
	.quick-panel {
		display: grid;
		grid-template-columns: 1.5fr 1fr;
		margin-top: 22px;
		overflow: hidden;
		border: 1px solid #e7edf3;
		border-radius: 12px;
		background: #ffffff;
	}

	.info-panel { padding: 20px 22px; }
	.info-panel + .info-panel { border-left: 1px solid #eef2f7; }

	.info-panel h3 {
		margin: 0 0 12px;
		color: #1e293b;
		font-size: 14px;
		font-weight: 800;
	}

	.info-panel p {
		margin: 0 0 14px;
		color: #64748b;
		font-size: 12.5px;
		line-height: 1.65;
	}

	.info-list {
		display: grid;
		gap: 9px;
		margin: 0;
		padding: 0;
		list-style: none;
	}

	.info-list li {
		display: flex;
		gap: 9px;
		align-items: flex-start;
		color: #475569;
		font-size: 12.5px;
		line-height: 1.6;
	}

	.info-list i {
		margin-top: 2px;
		color: #ea580c;
		font-size: 15px;
	}

	.quick-actions {
		display: grid;
		gap: 8px;
	}

	.quick-actions .btn-dash { justify-content: center; }

	@media (max-width: 1199px) {
		.stat-panel { grid-template-columns: repeat(3, minmax(0, 1fr)); }
		.stat-tile:nth-child(4) { border-left: none; }
		.stat-tile:nth-child(n+4) { border-top: 1px solid rgba(255, 255, 255, .45); }
	}

	@media (max-width: 991px) {
		.dashboard-modern .content { padding: 18px 16px 26px; }
		.dashboard-head { flex-direction: column; align-items: flex-start; }
		.head-side { width: 100%; justify-content: space-between; }
		.head-date { text-align: left; }
		.module-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
		.quick-panel { grid-template-columns: 1fr; }
		.info-panel + .info-panel { border-left: none; border-top: 1px solid rgba(255, 255, 255, .45); }
	}

	@media (min-width: 992px) and (min-height: 680px) {
		.main-panel.dashboard-modern { height: 100vh; height: 100dvh; }
		.dashboard-modern > .content { min-height: 0; }
		.dashboard-shell { height: 100%; }
		.dashboard-modern > .app-footer { flex-shrink: 0; }
		.module-scroll { overflow-y: auto; padding-right: 6px; }
	}

	@media (max-width: 575px) {
		.stat-panel { grid-template-columns: repeat(2, minmax(0, 1fr)); }
		.stat-tile:nth-child(odd) { border-left: none; }
		.stat-tile:nth-child(n+3) { border-top: 1px solid rgba(255, 255, 255, .45); }
		.module-grid { grid-template-columns: 1fr; }
		.head-actions { flex-wrap: wrap; }
	}
</style>

<div class="main-panel dashboard-modern">
	<div class="content">
		<div class="dashboard-shell">

			<section class="dashboard-head">
				<div>
					<p class="eyebrow">Dashboard · Kabupaten Kampar</p>
					<h1>Halo, <?=htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8')?></h1>
					<p class="sub">Ringkasan data perumahan dan permukiman, serta akses ke modul kerja PERKIM.</p>
				</div>
				<div class="head-side">
					<div class="head-date">
						<strong><?=$tanggalHariIni?></strong>
						Data terverifikasi
					</div>
					<div class="head-actions">
						<?php if ($shortcut = $dashboardUrl(1, base_url('dashboardDetail/perumahan'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn-dash btn-dash-primary">
							<i class="la la-home"></i> Perumahan
						</a><?php endif; ?>
						<?php if ($shortcut = $dashboardUrl(1, base_url('dashboardDetail/permukiman'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn-dash btn-dash-outline">
							<i class="la la-map"></i> Permukiman
						</a><?php endif; ?>
					</div>
				</div>
			</section>

			<div class="section-heading">
				<h2>Ringkasan Data</h2>
				<p>Data perumahan yang telah terverifikasi</p>
			</div>

			<section class="stat-panel" aria-label="Ringkasan data dashboard">
				<?php foreach ($stats as $stat): ?>
					<div class="stat-tile">
						<p class="stat-label"><i class="<?=$stat['icon']?>"></i><?=$stat['label']?></p>
						<h3 class="stat-value <?=$stat['class']?>"><?=$stat['value']?></h3>
					</div>
				<?php endforeach; ?>
			</section>

			<div class="section-heading">
				<h2>Modul Utama</h2>
				<p>Modul yang dapat Anda akses</p>
			</div>

			<div class="module-scroll">
			<section class="module-grid" aria-label="Modul utama dashboard">
				<?php foreach ($modules as $module): ?>
                    <?php $moduleUrl = $dashboardUrl($module['menu'], $module['url']); if ($moduleUrl === null) continue; ?>
					<a href="<?= html_escape($moduleUrl) ?>" class="module-card" data-accent="<?=$module['accent']?>">
						<div class="module-top">
							<span class="module-icon"><i class="<?=$module['icon']?>"></i></span>
							<h3><?=$module['title']?></h3>
						</div>
						<p><?=$module['desc']?></p>
						<span class="module-link">Buka modul <i class="la la-arrow-right"></i></span>
					</a>
				<?php endforeach; ?>
			</section>

			<section class="quick-panel">
				<div class="info-panel">
					<h3>Prioritas Kerja</h3>
					<ul class="info-list">
						<li><i class="la la-check-circle"></i><span>Gunakan modul perumahan untuk melihat komposisi data rumah umum, susun, khusus, tradisional, dan komersil.</span></li>
						<li><i class="la la-check-circle"></i><span>Gunakan modul permukiman untuk memantau data kawasan, sanitasi, dan program infrastruktur.</span></li>
						<li><i class="la la-check-circle"></i><span>Pastikan data baru sudah melalui proses verifikasi agar masuk ke ringkasan dashboard.</span></li>
					</ul>
				</div>
				<div class="info-panel">
					<h3>Akses Cepat</h3>
					<p>Buka bank data untuk dokumen pendukung atau publikasi untuk memperbarui informasi website.</p>
					<div class="quick-actions">
						<?php if ($shortcut = $dashboardUrl(41, base_url('BankData'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn-dash btn-dash-primary"><i class="la la-database"></i> Bank Data</a><?php endif; ?>
						<?php if ($shortcut = $dashboardUrl(39, base_url('Publikasi'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn-dash btn-dash-outline"><i class="la la-newspaper-o"></i> Publikasi</a><?php endif; ?>
					</div>
				</div>
			</section>
			</div>

		</div>
	</div>

<script>
$(document).ready(() => {
	const formatNumber = (value) => {
		const number = parseInt(value, 10);
		if (isNaN(number)) {
			return '0';
		}
		return number.toLocaleString('id-ID');
	};

	$.ajax({
		url:'<?= $dashboardDataUrl ?>',
		method:'POST',
		dataType:'JSON'
	}).done(resp => {
		if (!resp.success || !resp.data) {
			return;
		}

		const data = resp.data;
		$('.umum').html(formatNumber(data.umum) + ' unit');
		$('.rusun').html(formatNumber(data.rusun) + ' unit');
		$('.rusus').html(formatNumber(data.khusus) + ' unit');
		$('.tradisional').html(formatNumber(data.tradisional) + ' unit');
		$('.jumlah').html(formatNumber(data.jumlah) + ' unit');
		$('.komersil').html(formatNumber(data.komersil) + ' unit');
	}).fail(() => {
		$('.stat-value').html('0');
	});
});
</script>
