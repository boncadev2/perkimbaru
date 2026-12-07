<?php $item = $izin[0]; ?>
<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            <a href="<?= base_url('perizinan') ?>">Kembali ke Perizinan</a>
            <h4 class="page-title mt-3"><?= html_escape($item->tema_kegiatan) ?></h4>
            <div class="card">
                <div class="card-body">
                    <p class="text-muted"><?= html_escape($item->penulis) ?> <?= html_escape($item->tahun) ?></p>
                    <p><?= nl2br(html_escape(strip_tags($item->deskripsi))) ?></p>
                    <?php if ($item->file): ?>
                        <a href="<?= base_url('apigis/images/') . rawurlencode($item->file) ?>" target="_blank" rel="noopener">
                            Buka Lampiran
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
