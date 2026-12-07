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
?>

<style>
	.dashboard-modern {
		min-height: 100vh;
		background-color: #f8fafc !important;
		background:
			linear-gradient(180deg, rgba(255, 247, 237, 0.42), rgba(248, 250, 252, 0.58)),
			url("<?=base_url('assets/img/bgrahman.jpeg')?>") center/cover fixed;
	}

	.main-panel.dashboard-modern,
	.main-panel.dashboard-modern > .content {
		background-color: transparent !important;
	}

	.main-panel.dashboard-modern > .content {
		min-height: calc(100vh - var(--header-height));
	}

	.main-panel.dashboard-modern {
		background:
			linear-gradient(180deg, rgba(255, 247, 237, 0.42), rgba(248, 250, 252, 0.58)),
			url("<?=base_url('assets/img/bgrahman.jpeg')?>") center/cover fixed !important;
	}

	.dashboard-modern .content {
		padding: 28px;
	}

	.dashboard-shell {
		max-width: 1280px;
		margin: 0 auto;
	}

	.dashboard-hero {
		position: relative;
		overflow: hidden;
		margin-bottom: 24px;
		padding: 32px;
		border: 1px solid rgba(255, 255, 255, 0.6);
		border-radius: 8px;
		color: #ffffff;
		background:
			linear-gradient(135deg, rgba(124, 45, 18, 0.96), rgba(234, 88, 12, 0.88)),
			url("<?=base_url('assets/img/bgrahman2.jpeg')?>") center/cover;
		box-shadow: 0 24px 60px rgba(124, 45, 18, 0.22);
	}

	.dashboard-hero::after {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(90deg, transparent, rgba(255, 237, 213, 0.14));
		pointer-events: none;
	}

	.hero-content {
		position: relative;
		z-index: 1;
		display: grid;
		grid-template-columns: minmax(0, 1fr) auto;
		gap: 28px;
		align-items: center;
	}

	.hero-kicker {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		margin-bottom: 16px;
		padding: 8px 12px;
		border-radius: 999px;
		color: #7c2d12;
		background: rgba(255, 255, 255, 0.9);
		font-size: 12px;
		font-weight: 800;
		text-transform: uppercase;
	}

	.dashboard-hero h1 {
		max-width: 700px;
		margin: 0 0 12px;
		font-size: clamp(28px, 4vw, 46px);
		font-weight: 900;
		line-height: 1.05;
		letter-spacing: 0;
	}

	.dashboard-hero p {
		max-width: 680px;
		margin: 0;
		color: rgba(255, 255, 255, 0.88);
		font-size: 15px;
		line-height: 1.75;
	}

	.hero-panel {
		min-width: 240px;
		padding: 20px;
		border: 1px solid rgba(255, 255, 255, 0.3);
		border-radius: 8px;
		background: rgba(255, 255, 255, 0.14);
		backdrop-filter: blur(12px);
	}

	.hero-panel span {
		display: block;
		color: rgba(255, 255, 255, 0.72);
		font-size: 12px;
		font-weight: 800;
		text-transform: uppercase;
	}

	.hero-panel strong {
		display: block;
		margin-top: 8px;
		font-size: 20px;
	}

	.hero-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
		margin-top: 24px;
	}

	.hero-actions .btn {
		border-radius: 8px;
	}

	.btn-hero-primary {
		color: #9a3412;
		background: #ffffff;
	}

	.btn-hero-primary:hover {
		color: #7c2d12;
		background: #ffedd5;
	}

	.btn-hero-outline {
		color: #ffffff;
		border: 1px solid rgba(255, 255, 255, 0.46);
		background: rgba(255, 255, 255, 0.1);
	}

	.btn-hero-outline:hover {
		color: #ffffff;
		background: rgba(255, 255, 255, 0.2);
	}

	.section-heading {
		display: flex;
		align-items: flex-end;
		justify-content: space-between;
		gap: 18px;
		margin: 24px 0 14px;
	}

	.section-heading h2 {
		margin: 0;
		color: #111827;
		font-size: 20px;
		font-weight: 900;
	}

	.section-heading p {
		margin: 4px 0 0;
		color: #64748b;
		font-size: 13px;
	}

	.stat-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 14px;
	}

	.stat-tile {
		display: flex;
		align-items: center;
		gap: 12px;
		min-height: 104px;
		padding: 18px;
		border: 1px solid #ffedd5;
		border-radius: 8px;
		background: rgba(255, 255, 255, 0.92);
		box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
	}

	.stat-icon {
		display: inline-grid;
		width: 44px;
		height: 44px;
		flex: 0 0 44px;
		place-items: center;
		border-radius: 8px;
		color: #ea580c;
		background: #fff7ed;
		font-size: 24px;
	}

	.stat-label {
		margin: 0 0 4px;
		color: #64748b;
		font-size: 12px;
		font-weight: 800;
		text-transform: uppercase;
	}

	.stat-value {
		margin: 0;
		color: #111827;
		font-size: 22px;
		font-weight: 900;
		line-height: 1.1;
	}

	.module-grid {
		display: grid;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		gap: 18px;
	}

	.module-card {
		position: relative;
		display: flex;
		min-height: 190px;
		padding: 22px;
		border: 1px solid #e5e7eb;
		border-radius: 8px;
		color: #1f2937;
		background: rgba(255, 255, 255, 0.94);
		box-shadow: 0 16px 40px rgba(15, 23, 42, 0.07);
		text-decoration: none !important;
		transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
	}

	.module-card:hover {
		color: #111827;
		border-color: #fdba74;
		transform: translateY(-4px);
		box-shadow: 0 22px 50px rgba(124, 45, 18, 0.14);
	}

	.module-card::before {
		content: "";
		position: absolute;
		inset: 0 auto 0 0;
		width: 5px;
		border-radius: 8px 0 0 8px;
		background: #f97316;
	}

	.module-card[data-accent="teal"]::before { background: #14b8a6; }
	.module-card[data-accent="blue"]::before { background: #2563eb; }
	.module-card[data-accent="green"]::before { background: #16a34a; }
	.module-card[data-accent="purple"]::before { background: #7c3aed; }
	.module-card[data-accent="red"]::before { background: #dc2626; }
	.module-card[data-accent="slate"]::before { background: #475569; }
	.module-card[data-accent="amber"]::before { background: #d97706; }

	.module-card-inner {
		display: flex;
		flex-direction: column;
		width: 100%;
	}

	.module-top {
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 14px;
		margin-bottom: 18px;
	}

	.module-icon {
		display: inline-grid;
		width: 52px;
		height: 52px;
		place-items: center;
		border-radius: 8px;
		color: #ea580c;
		background: #fff7ed;
		font-size: 30px;
	}

	.module-arrow {
		display: inline-grid;
		width: 34px;
		height: 34px;
		place-items: center;
		border-radius: 999px;
		color: #9ca3af;
		background: #f8fafc;
		transition: color 0.2s ease, background 0.2s ease;
	}

	.module-card:hover .module-arrow {
		color: #ffffff;
		background: #f97316;
	}

	.module-card h3 {
		margin: 0 0 10px;
		font-size: 17px;
		font-weight: 900;
		line-height: 1.25;
	}

	.module-card p {
		margin: 0;
		color: #64748b;
		font-size: 13px;
		line-height: 1.6;
	}

	.quick-panel {
		display: grid;
		grid-template-columns: 1.4fr 0.6fr;
		gap: 18px;
		margin-top: 24px;
	}

	.info-panel {
		padding: 22px;
		border: 1px solid #e5e7eb;
		border-radius: 8px;
		background: rgba(255, 255, 255, 0.94);
		box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
	}

	.info-panel h3 {
		margin: 0 0 12px;
		color: #111827;
		font-size: 17px;
		font-weight: 900;
	}

	.info-panel p,
	.info-list {
		color: #64748b;
		font-size: 13px;
		line-height: 1.75;
	}

	.info-list {
		display: grid;
		gap: 10px;
		margin: 0;
		padding: 0;
		list-style: none;
	}

	.info-list li {
		display: flex;
		gap: 10px;
		align-items: flex-start;
	}

	.info-list i {
		margin-top: 3px;
		color: #f97316;
	}

	@media (max-width: 1199px) {
		.module-grid {
			grid-template-columns: repeat(3, minmax(0, 1fr));
		}
	}

	@media (min-width: 1600px) {
		.stat-grid {
			grid-template-columns: repeat(6, minmax(0, 1fr));
		}
	}

	@media (max-width: 991px) {
		.dashboard-modern .content {
			padding: 22px 16px;
		}

		.hero-content,
		.quick-panel {
			grid-template-columns: 1fr;
		}

		.hero-panel {
			min-width: 0;
		}

		.stat-grid,
		.module-grid {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
	}

	@media (max-width: 575px) {
		.dashboard-hero {
			padding: 24px 20px;
		}

		.section-heading {
			display: block;
		}

		.stat-grid,
		.module-grid {
			grid-template-columns: 1fr;
		}

		.module-card {
			min-height: 170px;
		}
	}
</style>

<div class="main-panel dashboard-modern">
	<div class="content">
		<div class="dashboard-shell">
			<section class="dashboard-hero">
				<div class="hero-content">
					<div>
						<div class="hero-kicker"><i class="la la-chart-line"></i> Dashboard PERKIM</div>
						<h1>Halo, <?=htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8')?>.</h1>
						<p>Kelola data perumahan dan permukiman Kabupaten Kampar dari satu ruang kerja yang lebih ringkas, jelas, dan siap dipakai untuk pengambilan keputusan.</p>
						<div class="hero-actions">
							<?php if ($shortcut = $dashboardUrl(1, base_url('dashboardDetail/perumahan'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn btn-hero-primary">
								<i class="la la-home mr-1"></i> Lihat Perumahan
							</a><?php endif; ?>
							<?php if ($shortcut = $dashboardUrl(1, base_url('dashboardDetail/permukiman'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn btn-hero-outline">
								<i class="la la-map mr-1"></i> Lihat Permukiman
							</a><?php endif; ?>
						</div>
					</div>
					<div class="hero-panel">
						<span>Status Sistem</span>
						<strong>Aktif</strong>
						<p class="mt-2 mb-0">Data utama dimuat otomatis dari basis data terverifikasi.</p>
					</div>
				</div>
			</section>

			<div class="section-heading">
				<div>
					<h2>Ringkasan Data</h2>
					<p>Ikhtisar cepat data perumahan yang telah terverifikasi.</p>
				</div>
			</div>

			<section class="stat-grid" aria-label="Ringkasan data dashboard">
				<?php foreach ($stats as $stat): ?>
					<div class="stat-tile">
						<div class="stat-icon"><i class="<?=$stat['icon']?>"></i></div>
						<div>
							<p class="stat-label"><?=$stat['label']?></p>
							<h3 class="stat-value <?=$stat['class']?>"><?=$stat['value']?></h3>
						</div>
					</div>
				<?php endforeach; ?>
			</section>

			<div class="section-heading">
				<div>
					<h2>Modul Utama</h2>
					<p>Akses cepat ke fitur operasional yang paling sering dipakai.</p>
				</div>
			</div>

			<section class="module-grid" aria-label="Modul utama dashboard">
				<?php foreach ($modules as $module): ?>
                    <?php $moduleUrl = $dashboardUrl($module['menu'], $module['url']); if ($moduleUrl === null) continue; ?>
					<a href="<?= html_escape($moduleUrl) ?>" class="module-card" data-accent="<?=$module['accent']?>">
						<div class="module-card-inner">
							<div class="module-top">
								<div class="module-icon"><i class="<?=$module['icon']?>"></i></div>
								<div class="module-arrow"><i class="la la-arrow-right"></i></div>
							</div>
							<h3><?=$module['title']?></h3>
							<p><?=$module['desc']?></p>
						</div>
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
					<p class="mb-3">Buka bank data untuk dokumen pendukung atau publikasi untuk memperbarui informasi website.</p>
					<?php if ($shortcut = $dashboardUrl(41, base_url('BankData'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn btn-primary btn-block mb-2"><i class="la la-database mr-1"></i> Bank Data</a><?php endif; ?>
					<?php if ($shortcut = $dashboardUrl(39, base_url('Publikasi'))): ?><a href="<?= html_escape($shortcut) ?>" class="btn btn-outline-secondary btn-block"><i class="la la-newspaper-o mr-1"></i> Publikasi</a><?php endif; ?>
				</div>
			</section>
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
