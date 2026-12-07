<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            <h4 class="page-title"><?= html_escape($title) ?></h4>
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Kecamatan</th><th>Desa / Kelurahan</th><th class="text-right">Jumlah Rumah</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= html_escape($row->nama_kecamatan) ?></td>
                                <td><?= html_escape($row->nama_desa) ?></td>
                                <td class="text-right"><?= number_format($row->jumlah, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="3">Belum ada data terverifikasi.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
