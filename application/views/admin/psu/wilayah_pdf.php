<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($titleReport) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header-kop {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }
        .header-kop h3 {
            margin: 0 0 2px 0;
            font-size: 12pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header-kop h4 {
            margin: 0 0 3px 0;
            font-size: 10.5pt;
            font-weight: bold;
            color: <?= $tipe === 'kecamatan' ? '#1e3a8a' : '#065f46' ?>;
            text-transform: uppercase;
        }
        .header-kop p {
            margin: 0;
            font-size: 8.5pt;
            color: #475569;
        }
        .meta-info {
            width: 100%;
            margin-bottom: 8px;
            border-collapse: collapse;
        }
        .meta-info td {
            font-size: 7.5pt;
            padding: 2px 4px;
            vertical-align: top;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .table-data th {
            background-color: <?= $tipe === 'kecamatan' ? '#1e40af' : '#059669' ?>;
            color: #ffffff;
            font-weight: bold;
            font-size: 7.5pt;
            padding: 6px 4px;
            border: 1px solid <?= $tipe === 'kecamatan' ? '#1e3a8a' : '#047857' ?>;
            text-align: center;
            text-transform: uppercase;
        }
        .table-data td {
            font-size: 7.5pt;
            padding: 5px 4px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
            line-height: 1.35;
        }
        .table-data tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-muted { color: #64748b; font-size: 7pt; }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            font-size: 6.8pt;
            font-weight: bold;
            border-radius: 3px;
            text-align: center;
        }
        .badge-warning { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-info { background-color: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
        .badge-success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-primary { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .badge-secondary { background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .badge-light { background-color: #ffffff; color: #334155; border: 1px solid #cbd5e1; }
        .footer-note {
            margin-top: 12px;
            font-size: 7pt;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- KOP LAPORAN -->
    <div class="header-kop">
        <h3>PEMERINTAH KABUPATEN KAMPAR</h3>
        <h4>DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN</h4>
        <p><strong><?= htmlspecialchars($titleReport) ?></strong></p>
        <p>Sistem Informasi Prasarana, Sarana, dan Utilitas (PSU) Permukiman</p>
    </div>

    <!-- META SUMMARY -->
    <table class="meta-info">
        <?php if ($tipe === 'kecamatan'): ?>
            <tr>
                <td width="16%"><strong>Kategori Laporan</strong></td>
                <td width="34%">: Data Wilayah Kecamatan</td>
                <td width="16%"><strong>Total Luas Wilayah</strong></td>
                <td width="34%">: <?= number_format($stats['total_luas_m2'] ?? 0, 0, ',', '.') ?> m² (<?= number_format(($stats['total_luas_m2'] ?? 0) / 10000, 2) ?> Ha)</td>
            </tr>
            <tr>
                <td><strong>Total Kecamatan</strong></td>
                <td>: <?= count($rows) ?> Kecamatan (<?= $stats['total_terpetakan'] ?? 0 ?> Terpetakan)</td>
                <td><strong>Total Sarana PSU</strong></td>
                <td>: <?= number_format($stats['total_sarana'] ?? 0, 0, ',', '.') ?> Lokasi Terdata</td>
            </tr>
            <tr>
                <td><strong>Total Desa / Kel.</strong></td>
                <td>: <?= number_format($stats['total_desa'] ?? 0, 0, ',', '.') ?> Desa</td>
                <td><strong>Waktu Unduh Data</strong></td>
                <td>: <?= date('d F Y, H:i') ?> WIB</td>
            </tr>
        <?php else: ?>
            <tr>
                <td width="16%"><strong>Kategori Laporan</strong></td>
                <td width="34%">: Data Wilayah Desa / Kelurahan</td>
                <td width="16%"><strong>Filter Kecamatan</strong></td>
                <td width="34%">: <?= !empty($filter_kec_nama) ? 'Kecamatan ' . htmlspecialchars($filter_kec_nama) : 'Semua Kecamatan' ?></td>
            </tr>
            <tr>
                <td><strong>Total Desa Terdata</strong></td>
                <td>: <?= count($rows) ?> Desa (<?= $stats['total_terpetakan'] ?? 0 ?> Terpetakan)</td>
                <td><strong>Total Luas Delineasi</strong></td>
                <td>: <?= number_format($stats['total_luas_m2'] ?? 0, 0, ',', '.') ?> m² (<?= number_format(($stats['total_luas_m2'] ?? 0) / 10000, 2) ?> Ha)</td>
            </tr>
            <tr>
                <td><strong>Rincian Sarana</strong></td>
                <td>: <?= number_format($stats['total_jalan'] ?? 0, 0, ',', '.') ?> Ruas Jalan &bull; <?= number_format($stats['total_drainase'] ?? 0, 0, ',', '.') ?> Drainase (Total: <?= number_format($stats['total_sarana'] ?? 0, 0, ',', '.') ?>)</td>
                <td><strong>Waktu Unduh Data</strong></td>
                <td>: <?= date('d F Y, H:i') ?> WIB</td>
            </tr>
        <?php endif; ?>
    </table>

    <!-- TABEL DATA SESUAI FORMAT DATATABLES -->
    <table class="table-data">
        <thead>
            <tr>
                <?php foreach ($selectedColumns as $colKey): ?>
                    <th><?= htmlspecialchars($colHeaderMap[$colKey] ?? strtoupper($colKey)) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="<?= count($selectedColumns) ?>" class="text-center" style="padding: 15px; color: #64748b;">
                        Tidak ada data wilayah yang tersedia untuk ditampilkan.
                    </td>
                </tr>
            <?php else: ?>
                <?php 
                $no = 1;
                foreach ($rows as $r): 
                    $hasPoly = !empty($r->polygon_coordinates) && strlen($r->polygon_coordinates) > 10;
                    $luasM2 = (float)($r->luas_m2 ?? 0);
                    $luasHaStr = $luasM2 > 0 ? number_format($luasM2 / 10000, 2, ',', '.') . ' Ha' : '-';
                ?>
                    <tr>
                        <?php foreach ($selectedColumns as $colKey): ?>
                            <?php if ($colKey === 'no'): ?>
                                <td class="text-center font-bold" style="width: 4%;"><?= $no ?></td>

                            <?php elseif ($colKey === 'nama_kecamatan'): ?>
                                <td class="font-bold text-dark"><?= htmlspecialchars($r->nama_kecamatan ?? '-') ?></td>

                            <?php elseif ($colKey === 'nama_desa'): ?>
                                <td class="font-bold text-dark"><?= htmlspecialchars($r->nama_desa ?? '-') ?></td>

                            <?php elseif ($colKey === 'luas_wilayah'): ?>
                                <td>
                                    <div><?= number_format($luasM2, 0, ',', '.') ?> m²</div>
                                    <div class="text-muted font-bold">(<?= $luasHaStr ?>)</div>
                                </td>

                            <?php elseif ($colKey === 'luas_delineasi'): ?>
                                <td>
                                    <?php if ($hasPoly): ?>
                                        <div><?= number_format($luasM2, 0, ',', '.') ?> m²</div>
                                        <div class="text-muted font-bold">(<?= $luasHaStr ?>)</div>
                                        <div style="margin-top: 2px;">
                                            <span class="badge badge-success">Terpetakan</span>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Belum Terpetakan</span>
                                    <?php endif; ?>
                                </td>

                            <?php elseif ($colKey === 'luas_m2'): ?>
                                <td class="text-right"><?= number_format($luasM2, 0, ',', '.') ?> m²</td>

                            <?php elseif ($colKey === 'luas_ha'): ?>
                                <td class="text-right"><?= $luasHaStr ?></td>

                            <?php elseif ($colKey === 'total_desa'): ?>
                                <td class="text-center">
                                    <span class="badge badge-info"><?= (int)($r->total_desa ?? 0) ?> Desa</span>
                                </td>

                            <?php elseif ($colKey === 'total_jalan'): ?>
                                <td class="text-center">
                                    <span class="badge badge-light"><?= (int)($r->total_jalan ?? 0) ?></span>
                                </td>

                            <?php elseif ($colKey === 'total_drainase'): ?>
                                <td class="text-center">
                                    <span class="badge badge-light"><?= (int)($r->total_drainase ?? 0) ?></span>
                                </td>

                            <?php elseif ($colKey === 'total_sarana'): ?>
                                <td class="text-center">
                                    <?php if ($tipe === 'kecamatan'): ?>
                                        <span class="badge badge-warning"><?= (int)($r->total_sarana ?? 0) ?> Lokasi</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning font-bold"><?= (int)($r->total_sarana ?? 0) ?></span>
                                    <?php endif; ?>
                                </td>

                            <?php elseif ($colKey === 'status_delineasi'): ?>
                                <td class="text-center">
                                    <?php if ($hasPoly): ?>
                                        <span class="badge badge-success">Terpetakan</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Belum Terpetakan</span>
                                    <?php endif; ?>
                                </td>

                            <?php elseif ($colKey === 'deskripsi'): ?>
                                <td style="font-size: 7pt; color: #475569;"><?= htmlspecialchars($r->deskripsi ?? '-') ?></td>

                            <?php else: ?>
                                <td>-</td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                <?php 
                    $no++;
                endforeach; 
                ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- CATATAN FOOTER -->
    <div class="footer-note">
        <em>Dokumen ini dicetak secara otomatis dari Sistem Informasi PSU Permukiman Kabupaten Kampar pada <?= date('d/m/Y H:i:s') ?> WIB.</em>
    </div>

</body>
</html>
