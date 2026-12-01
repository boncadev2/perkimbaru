<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventarisasi Sarana PSU Desa <?= htmlspecialchars($desa->nama_desa) ?></title>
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
            color: #1e3a8a;
            text-transform: uppercase;
        }
        .header-kop p {
            margin: 0;
            font-size: 8pt;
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
            background-color: #1e40af;
            color: #ffffff;
            font-weight: bold;
            font-size: 7.5pt;
            padding: 6px 4px;
            border: 1px solid #1e3a8a;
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
        <p><strong>DAFTAR INVENTARISASI SEMUA JENIS PSU DESA <?= strtoupper(htmlspecialchars($desa->nama_desa)) ?></strong></p>
        <p>Kecamatan: <strong><?= strtoupper(htmlspecialchars($desa->nama_kecamatan)) ?></strong> &bull; Luas Delineasi: <strong><?= number_format($desa->luas_m2, 0, ',', '.') ?> m² (<?= number_format($desa->luas_m2 / 10000, 2) ?> Ha)</strong></p>
    </div>

    <!-- META SUMMARY -->
    <table class="meta-info">
        <tr>
            <td width="16%"><strong>Total Sarana Terdata</strong></td>
            <td width="34%">: <?= count($sarana_list) ?> Sarana</td>
            <td width="16%"><strong>Filter Kategori</strong></td>
            <td width="34%">: <?= !empty($filter_jenis) ? ($filter_jenis === 'JALAN' ? 'Hanya Jalan Permukiman' : 'Hanya Saluran Drainase') : 'Semua Jenis' ?></td>
        </tr>
        <tr>
            <td><strong>Filter Status Aset</strong></td>
            <td>: <?= !empty($filter_status_asset) ? htmlspecialchars($filter_status_asset) : 'Semua Status' ?></td>
            <td><strong>Waktu Unduh Data</strong></td>
            <td>: <?= date('d F Y, H:i') ?> WIB</td>
        </tr>
    </table>

    <!-- TABEL DATA (PERSIS FORMAT DATATABLES) -->
    <table class="table-data">
        <thead>
            <tr>
                <?php foreach ($selectedColumns as $colKey): ?>
                    <th><?= htmlspecialchars($colHeaderMap[$colKey] ?? strtoupper($colKey)) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sarana_list)): ?>
                <tr>
                    <td colspan="<?= count($selectedColumns) ?>" class="text-center" style="padding: 15px; color: #64748b;">
                        Tidak ada data sarana PSU yang sesuai dengan kriteria filter yang dipilih.
                    </td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($sarana_list as $s): 
                    $isJalan = ($s->jenis_sarana == 'JALAN');

                    // Koordinat
                    $coordAwalText = '-';
                    $coordAkhirText = '-';
                    if (!empty($s->koordinat_polyline)) {
                        $cList = json_decode($s->koordinat_polyline, true);
                        if (is_array($cList) && count($cList) > 0) {
                            $isMulti = (is_array($cList[0]) && count($cList[0]) > 0 && is_array($cList[0][0]));
                            $ptAwal = $isMulti ? $cList[0][0] : $cList[0];
                            $lastSeg = $isMulti ? end($cList) : $cList;
                            $ptAkhir = is_array($lastSeg) ? end($lastSeg) : null;
                            if (isset($ptAwal[0]) && isset($ptAwal[1])) {
                                $coordAwalText = number_format((float)$ptAwal[1], 3, '.', '') . ', ' . number_format((float)$ptAwal[0], 3, '.', '');
                            }
                            if (isset($ptAkhir[0]) && isset($ptAkhir[1])) {
                                $coordAkhirText = number_format((float)$ptAkhir[1], 3, '.', '') . ', ' . number_format((float)$ptAkhir[0], 3, '.', '');
                            }
                        }
                    }

                    // Konstruksi text
                    $konstruksiText = $isJalan 
                        ? ($s->kondisi_eksisting ?: ($s->jenis_jalan ?: '-'))
                        : ($s->kondisi_eksisting ?: '-');

                    // Sub detail kondisi eksisting
                    $extraEksisting = '';
                    if ($isJalan && !empty($s->jenis_jalan) && $s->jenis_jalan != $s->kondisi_eksisting) {
                        $extraEksisting = $s->jenis_jalan;
                    } elseif (!$isJalan && (!empty($s->jenis_saluran) || !empty($s->tipe_saluran))) {
                        $jnsS = trim($s->jenis_saluran ?? '');
                        $tipS = trim($s->tipe_saluran ?? '');
                        $extraEksisting = ($jnsS && $tipS && strcasecmp($jnsS, $tipS) !== 0) ? ($jnsS . ' (' . $tipS . ')') : ($jnsS ?: $tipS);
                    }
                    $tebalText = ($isJalan && !empty($s->ketebalan)) ? 'Tebal: ' . $s->ketebalan : '';

                    // Status Aset
                    $stAsset = !empty($s->status_asset) ? $s->status_asset : Psu::determineStatusAsset($s->sumber_dana);
                    $stBadgeClass = 'badge-secondary';
                    if ($stAsset === 'Aset Pemda') {
                        $stBadgeClass = 'badge-primary';
                    } elseif ($stAsset === 'Perencanaan') {
                        $stBadgeClass = 'badge-warning';
                    }

                    // Kondisi class
                    $kondisiClass = 'badge-success';
                    if (stripos($s->kondisi, 'sedang') !== false) $kondisiClass = 'badge-warning';
                    elseif (stripos($s->kondisi, 'berat') !== false) $kondisiClass = 'badge-danger';
                    elseif (stripos($s->kondisi, 'ringan') !== false) $kondisiClass = 'badge-info';
                    elseif (stripos($s->kondisi, 'sedimen') !== false) $kondisiClass = 'badge-warning';
                    elseif (stripos($s->kondisi, 'belum') !== false) $kondisiClass = 'badge-secondary';

                    $rtRwText = (!empty($s->rt) || !empty($s->rw)) ? 'RT ' . ($s->rt ?: '-') . ' / RW ' . ($s->rw ?: '-') : 'RT/RW -';
                ?>
                    <tr>
                        <?php foreach ($selectedColumns as $colKey): ?>
                            <?php switch ($colKey): 
                                case 'no': ?>
                                    <td class="text-center" style="width: 25px;"><?= $no ?></td>
                                    <?php break; ?>

                                <?php case 'jenis_sarana': ?>
                                    <td class="text-center">
                                        <?php if ($isJalan): ?>
                                            <span class="badge badge-warning">Jalan</span>
                                        <?php else: ?>
                                            <span class="badge badge-info">Drainase</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php break; ?>

                                <?php case 'alamat': ?>
                                    <td>
                                        <div class="font-bold"><?= htmlspecialchars($s->nama_sarana ?: '-') ?></div>
                                        <div class="text-muted"><?= htmlspecialchars($rtRwText) ?></div>
                                    </td>
                                    <?php break; ?>

                                <?php case 'dimensi_fisik': ?>
                                    <td>
                                        <div><strong>P:</strong> <?= number_format((float)$s->panjang_meter, 1) ?> m</div>
                                        <?php if ($isJalan): ?>
                                            <div><strong>L:</strong> <?= $s->lebar_meter > 0 ? number_format((float)$s->lebar_meter, 1) . ' m' : '-' ?></div>
                                            <div><strong>Luas:</strong> <?= $s->luas_m2 > 0 ? number_format((float)$s->luas_m2, 1) . ' m²' : '-' ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <?php break; ?>

                                <?php case 'koordinat': ?>
                                    <td>
                                        <?php if ($coordAwalText !== '-' || $coordAkhirText !== '-'): ?>
                                            <div><span class="badge badge-light" style="color: #2563eb;">Awal:</span> <?= $coordAwalText ?></div>
                                            <div style="margin-top: 2px;"><span class="badge badge-light" style="color: #dc2626;">Akhir:</span> <?= $coordAkhirText ?></div>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php break; ?>

                                <?php case 'kondisi_eksisting': ?>
                                    <td>
                                        <div class="font-bold"><?= htmlspecialchars($konstruksiText) ?></div>
                                        <?php if (!empty($extraEksisting)): ?>
                                            <div class="text-muted"><?= htmlspecialchars($extraEksisting) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($tebalText)): ?>
                                            <div class="text-muted" style="color: #0284c7;"><?= htmlspecialchars($tebalText) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <?php break; ?>

                                <?php case 'kondisi': ?>
                                    <td class="text-center">
                                        <span class="badge <?= $kondisiClass ?>"><?= htmlspecialchars($s->kondisi ?: 'Baik') ?></span>
                                        <div style="margin-top: 2px;">
                                            <?php if ((int)$s->validasi === 1): ?>
                                                <span class="badge badge-primary">Valid</span>
                                            <?php else: ?>
                                                <span class="badge badge-light">Pending</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <?php break; ?>

                                <?php case 'sumber_dana': ?>
                                    <td>
                                        <div><?= htmlspecialchars($s->sumber_dana ?: '-') ?></div>
                                        <div class="text-muted">
                                            <?= $s->tahun_bangun ? 'Th. ' . $s->tahun_bangun : '' ?>
                                            <?= !empty($s->jumlah_dana) && (float)$s->jumlah_dana > 0 ? '(Rp ' . number_format((float)$s->jumlah_dana, 0, ',', '.') . ')' : '' ?>
                                        </div>
                                    </td>
                                    <?php break; ?>

                                <?php case 'status': ?>
                                    <td class="text-center">
                                        <span class="badge <?= $stBadgeClass ?>">
                                            <?= htmlspecialchars($stAsset) ?>
                                        </span>
                                    </td>
                                    <?php break; ?>

                                <?php default: ?>
                                    <td>-</td>
                            <?php endswitch; ?>
                        <?php endforeach; ?>
                    </tr>
                <?php $no++; endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer-note">
        <em>Dokumen ini diexport secara otomatis dari Sistem Informasi PSU Permukiman Kabupaten Kampar pada <?= date('d/m/Y H:i:s') ?>.</em>
    </div>

</body>
</html>
