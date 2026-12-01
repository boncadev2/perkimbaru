<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Paket Kegiatan & DPA PSU Permukiman</title>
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
            margin-bottom: 8px;
        }
        .header-kop h3 {
            margin: 0 0 2px 0;
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header-kop h4 {
            margin: 0 0 3px 0;
            font-size: 10pt;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
        }
        .header-kop p {
            margin: 0;
            font-size: 7.5pt;
            color: #475569;
        }
        .meta-info {
            width: 100%;
            margin-bottom: 6px;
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
            font-size: 7.2pt;
            padding: 5px 3px;
            border: 1px solid #1e3a8a;
            text-align: center;
            text-transform: uppercase;
        }
        .table-data td {
            font-size: 7.2pt;
            padding: 4px 3px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
            line-height: 1.3;
        }
        .table-data tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: "Courier New", Courier, monospace; }
        .text-muted { color: #64748b; font-size: 6.8pt; }
        .badge {
            display: inline-block;
            padding: 2px 4px;
            font-size: 6.5pt;
            font-weight: bold;
            border-radius: 3px;
            text-align: center;
        }
        .badge-warning { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-primary { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    </style>
</head>
<body>

    <!-- KOP LAPORAN -->
    <div class="header-kop">
        <h3>PEMERINTAH KABUPATEN KAMPAR</h3>
        <h4>DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN</h4>
        <p><strong>REKAPITULASI PAKET KEGIATAN & DPA PRASARANA, SARANA, DAN UTILITAS (PSU)</strong></p>
    </div>

    <!-- META SUMMARY -->
    <table class="meta-info">
        <tr>
            <td width="16%"><strong>Total Data</strong></td>
            <td width="34%">: <?= count($rows) ?> Baris Data Kegiatan / Ruas</td>
            <td width="16%"><strong>Filter Tahap</strong></td>
            <td width="34%">: <?= !empty($filters['status_tahap']) ? ('Tahap ' . ucfirst($filters['status_tahap'])) : 'Keduanya (Perencanaan & Realisasi)' ?></td>
        </tr>
        <tr>
            <td><strong>Filter Tahun</strong></td>
            <td>: <?= !empty($filters['tahun']) ? $filters['tahun'] : 'Semua Tahun' ?></td>
            <td><strong>Waktu Unduh Data</strong></td>
            <td>: <?= date('d/m/Y H:i') ?> WIB</td>
        </tr>
    </table>

    <!-- TABEL DATA -->
    <table class="table-data">
        <thead>
            <tr>
                <?php foreach ($selectedColumns as $colKey): ?>
                    <th><?= htmlspecialchars($colHeaderMap[$colKey] ?? $colKey) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="<?= count($selectedColumns) ?>" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Tidak ada data paket kegiatan yang sesuai dengan filter yang dipilih.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <?php foreach ($selectedColumns as $colKey): ?>
                            <?php 
                                $val = $r[$colKey] ?? '-';
                                $alignClass = '';
                                if (in_array($colKey, ['no', 'kode_paket', 'tahun', 'tanggal_kontrak', 'nomor_kontrak', 'titik_koordinat', 'status_tahap'])) {
                                    $alignClass = 'text-center';
                                } elseif (in_array($colKey, ['pagu', 'jalan_panjang', 'jalan_lebar', 'drainase_panjang'])) {
                                    $alignClass = 'text-right';
                                }
                            ?>
                            <td class="<?= $alignClass ?>">
                                <?php if ($colKey === 'pagu'): ?>
                                    <span class="font-bold"><?= ($val > 0) ? 'Rp ' . number_format($val, 0, ',', '.') : '-' ?></span>
                                <?php elseif ($colKey === 'status_tahap'): ?>
                                    <?php if (stripos($val, 'perencanaan') !== false): ?>
                                        <span class="badge badge-warning">Perencanaan</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Realisasi</span>
                                    <?php endif; ?>
                                <?php elseif ($colKey === 'titik_koordinat'): ?>
                                    <span class="font-mono"><?= htmlspecialchars($val) ?></span>
                                <?php elseif ($colKey === 'nama_kegiatan'): ?>
                                    <span class="font-bold"><?= nl2br(htmlspecialchars($val)) ?></span>
                                <?php else: ?>
                                    <?= htmlspecialchars($val) ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
