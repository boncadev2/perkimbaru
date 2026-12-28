<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$profile = $user[0];
$roles = roleAkun($profile->user_id);
$canViewVerification = cekAkses(6, 'is_view');
$total = count($rumah);
$verified = 0;
foreach ($rumah as $record) {
    $verified += (int) ((int) $record->verif === 1);
}

$this->load->view('_partials/dashboard_detail_styles');
?>

<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">

<style>
    .main-panel.detail-dashboard.user-profile-page { background: #fff !important; }
    .profile-overview { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.5fr); gap: 16px; margin-bottom: 18px; }
    .profile-identity, .profile-activity { padding: 18px 20px; }
    .profile-identity-head { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .profile-identity-head h2 { overflow-wrap: anywhere; }
    .profile-avatar {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        padding: 3px;
        border-radius: 12px;
        background: #ffedd5;
        object-fit: cover;
    }
    .profile-identity .detail-breakdown dd { min-width: 0; max-width: 72%; overflow-wrap: anywhere; text-align: right; }
    .profile-identity .detail-breakdown > div:first-child { border-top: 1px solid var(--detail-line); }
    .profile-roles { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 5px; }
    .profile-roles span { padding: 3px 8px; border-radius: 6px; color: #9a3412; background: #fff7ed; font-size: 12px; font-weight: 700; }
    .profile-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin: 14px 0 0; }
    .profile-stat { min-width: 0; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; }
    .profile-stat dt { color: var(--detail-muted); font-size: 12px; font-weight: 700; }
    .profile-stat dd { margin: 4px 0 0; color: var(--detail-ink); font-size: 25px; font-weight: 800; font-variant-numeric: tabular-nums; }
    .profile-stat--verified { border-color: #bbf7d0; background: #f0fdf4; }
    .profile-stat--verified dd { color: #166534; }
    .profile-stat--pending { border-color: #fed7aa; background: #fff7ed; }
    .profile-stat--pending dd { color: #9a3412; }

    .profile-history-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 20px; border-bottom: 1px solid var(--detail-line); }
    .profile-history-head .detail-back { cursor: pointer; }
    .profile-table-wrap { overflow-x: auto; }
    .profile-table { min-width: 900px; margin-bottom: 0; color: var(--detail-ink); font-size: 13px; }
    .profile-table thead th { padding: 11px 12px; border: 1px solid rgba(255, 255, 255, .45); font-weight: 700; }
    .profile-table tbody td { padding: 11px 12px; vertical-align: middle; overflow-wrap: anywhere; }
    .profile-table tbody tr:last-child td { border-bottom: 0; }
    .profile-table .profile-date { white-space: nowrap; }
    .profile-table-pagination:empty { display: none; }
    .profile-table-pagination .dataTables_info { padding: 0; color: var(--detail-muted); font-size: 12px; }
    .profile-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }
    .profile-status--verified { color: #166534; background: #dcfce7; }
    .profile-status--pending { color: #9a3412; background: #ffedd5; }
    a.profile-status--pending:hover { color: #7c2d12; background: #fed7aa; }
    .profile-empty { padding: 32px 20px; color: var(--detail-muted); text-align: center; }
    .profile-empty p { margin: 6px 0 0; }

    @media (max-width: 1023px) {
        .profile-overview { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 640px) {
        .profile-identity, .profile-activity, .profile-history-head { padding: 14px; }
        .profile-stats { gap: 6px; }
        .profile-stat { padding: 8px; }
        .profile-stat dd { font-size: 21px; }
        .profile-table-pagination .dataTables_info { order: 1; width: 100%; }
    }
    @media print {
        .main-header, .sidebar, .app-footer, .profile-print, .profile-table-pagination { display: none !important; }
        .main-panel.user-profile-page {
            float: none;
            width: 100%;
            min-height: 0;
            padding: 0;
            transform: none !important;
            background: #fff !important;
        }
        .user-profile-page > .content { padding: 0; }
        .profile-table-wrap { overflow: visible; }
        .profile-table { min-width: 0; font-size: 10pt; }
        .profile-table thead { display: table-header-group; }
        .profile-table tr { break-inside: avoid; }
        .profile-table tbody td, .profile-table thead th { padding: 5px; }
        .profile-table .profile-date, .profile-table .profile-status { white-space: normal; }
        .profile-table thead th { color: #111827 !important; background: #e2e8f0 !important; }
        .profile-overview { break-inside: avoid; }
    }
</style>

<div class="main-panel detail-dashboard user-profile-page">
    <div class="content">
        <div class="detail-shell">
            <header class="detail-panel detail-hero">
                <div>
                    <h1>Profil Saya</h1>
                    <p class="detail-hero-description">Informasi akun dan riwayat pendataan perumahan.</p>
                </div>
            </header>

            <div class="profile-overview">
                <section class="detail-panel profile-identity" aria-label="Informasi akun">
                    <div class="profile-identity-head">
                        <img class="profile-avatar" src="<?= base_url('assets/img/defaultuser.png') ?>" alt="" width="48" height="48">
                        <h2><?= html_escape($profile->nama ?: $profile->username) ?></h2>
                    </div>
                    <dl class="detail-breakdown">
                        <div><dt>Username</dt><dd><?= html_escape($profile->username) ?></dd></div>
                        <div><dt>Email</dt><dd><?= html_escape($profile->email ?: '–') ?></dd></div>
                        <div>
                            <dt>Hak akses</dt>
                            <dd class="profile-roles">
                                <?php if (!$roles): ?>–<?php endif; ?>
                                <?php foreach ($roles as $role): ?>
                                    <span><?= html_escape($role->role_name) ?></span>
                                <?php endforeach; ?>
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="detail-panel profile-activity" aria-labelledby="profile-activity-title">
                    <h2 id="profile-activity-title">Ringkasan Pendataan</h2>
                    <dl class="profile-stats">
                        <div class="profile-stat"><dt>Total data</dt><dd><?= number_format($total, 0, ',', '.') ?></dd></div>
                        <div class="profile-stat profile-stat--verified"><dt>Terverifikasi</dt><dd><?= number_format($verified, 0, ',', '.') ?></dd></div>
                        <div class="profile-stat profile-stat--pending"><dt>Belum diverifikasi</dt><dd><?= number_format($total - $verified, 0, ',', '.') ?></dd></div>
                    </dl>
                </section>
            </div>

            <section class="detail-panel" aria-labelledby="profile-history-title">
                <div class="profile-history-head">
                    <h2 id="profile-history-title">Riwayat Pendataan</h2>
                    <?php if ($rumah): ?>
                        <button class="detail-back profile-print" type="button" id="profile-print">
                            <i class="la la-print" aria-hidden="true"></i> Cetak Riwayat
                        </button>
                    <?php endif; ?>
                </div>

                <?php if (!$rumah): ?>
                    <div class="profile-empty"><p>Belum ada data perumahan yang Anda masukkan.</p></div>
                <?php else: ?>
                    <div class="profile-table-wrap" tabindex="0" role="region" aria-labelledby="profile-history-title">
                        <table id="profile-history-table" class="table table-hover profile-table">
                            <thead>
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">Kategori Rumah</th>
                                    <th scope="col">Kecamatan</th>
                                    <th scope="col">Desa</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Nama Pemilik</th>
                                    <th scope="col">Tanggal Input</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rumah as $index => $record): ?>
                                    <?php
                                    $isVerified = (int) $record->verif === 1;
                                    $timestamp = $record->date_create && substr($record->date_create, 0, 10) !== '0000-00-00'
                                        ? strtotime($record->date_create) : false;
                                    ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= html_escape($record->kategori ?: '–') ?></td>
                                        <td><?= html_escape($record->nama_kecamatan ?: '–') ?></td>
                                        <td><?= html_escape($record->nama_desa ?: '–') ?></td>
                                        <td><?= html_escape($record->alamat ?: '–') ?></td>
                                        <td><?= html_escape($record->nama ?: '–') ?></td>
                                        <td class="profile-date"><?= $timestamp !== false ? date('d/m/Y H:i', $timestamp) : '–' ?></td>
                                        <td>
                                            <?php if ($isVerified): ?>
                                                <span class="profile-status profile-status--verified"><i class="la la-check-circle" aria-hidden="true"></i> Terverifikasi</span>
                                            <?php elseif ($canViewVerification && $record->id): ?>
                                                <a class="profile-status profile-status--pending" href="<?= base_url('verifikasi/getVerifikasiId/' . $record->jenis_verifikasi . '/' . (int) $record->id) ?>" target="_blank" rel="noopener">Belum diverifikasi <i class="la la-external-link" aria-hidden="true"></i></a>
                                            <?php else: ?>
                                                <span class="profile-status profile-status--pending">Belum diverifikasi</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="profile-table-pagination table-pagination"></div>
                <?php endif; ?>
            </section>
        </div>
    </div>

<script>
$(function () {
    const historyTable = $('#profile-history-table');
    if (!historyTable.length) return;

    document.getElementById('profile-print').addEventListener('click', function () {
        window.print();
    });

    const table = historyTable.DataTable({
        dom: 'tlip',
        autoWidth: false,
        ordering: false,
        searching: false,
        pagingType: 'simple_numbers',
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        },
        initComplete: function () {
            const wrapper = $(this.api().table().container());
            wrapper.find('.dataTables_length select').attr('aria-label', 'Jumlah data per halaman');
            wrapper.find('.dataTables_length, .dataTables_info, .dataTables_paginate')
                .appendTo('.profile-table-pagination');
        }
    });

    let printPage;
    window.addEventListener('beforeprint', function () {
        if (printPage) return;
        printPage = table.page.info();
        table.page.len(-1).draw(false);
    });
    window.addEventListener('afterprint', function () {
        if (!printPage) return;
        table.page.len(printPage.length).page(printPage.page).draw('page');
        printPage = null;
    });
});
</script>
