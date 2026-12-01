<style>
    .pokja-page { color: #18212f; }
    .pokja-hero, .pokja-item { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .pokja-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .pokja-title { display: flex; align-items: center; gap: 14px; }
    .pokja-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; color: #fff; background: #2563eb; border-radius: 8px; font-size: 23px; }
    .pokja-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .pokja-title p { margin: 0; color: #64748b; font-size: 13px; }
    .pokja-add { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; padding: 0 13px; color: #fff !important; background: #2563eb; border-color: #2563eb; border-radius: 6px; font-size: 13px; }
    .pokja-list { display: grid; gap: 16px; }
    .pokja-item { display: grid; grid-template-columns: minmax(290px, .9fr) minmax(0, 1.1fr); overflow: hidden; }
    .pokja-media { min-height: 300px; background: #f1f5f9; }
    .pokja-media .carousel, .pokja-media .carousel-inner, .pokja-media .carousel-item { height: 100%; }
    .pokja-media img { display: block; width: 100%; height: 300px; object-fit: cover; }
    .pokja-media .carousel-control-prev, .pokja-media .carousel-control-next { width: 48px; opacity: 1; }
    .pokja-media .carousel-control-prev-icon, .pokja-media .carousel-control-next-icon { width: 30px; height: 30px; padding: 8px; border-radius: 50%; background-color: rgba(15, 23, 42, .62); background-size: 45%; }
    .pokja-content { display: flex; flex-direction: column; min-width: 0; padding: 24px; }
    .pokja-content-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
    .pokja-year { display: inline-flex; align-items: center; min-height: 26px; padding: 3px 9px; color: #1d4ed8; background: #eff6ff; border-radius: 5px; font-size: 12px; font-weight: 600; }
    .pokja-edit { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; color: #2563eb !important; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; }
    .pokja-edit:hover { color: #fff !important; background: #2563eb; border-color: #2563eb; }
    .pokja-content h6 { margin: 20px 0 10px; color: #1e293b; font-size: 18px; font-weight: 600; line-height: 1.45; }
    .pokja-description { display: -webkit-box; margin: 0; overflow: hidden; color: #475569; font-size: 14px; line-height: 1.7; overflow-wrap: anywhere; -webkit-box-orient: vertical; -webkit-line-clamp: 5; }
    .pokja-pagination { display: flex; justify-content: flex-end; padding: 14px 4px 20px; }
    .pokja-pagination .pagination { display: flex; flex-wrap: wrap; gap: 0; margin: 0; }
    .pokja-pagination .pagination a, .pokja-pagination .pagination strong { min-width: 28px; margin: 0 1px; padding: 4px 7px; color: #334155; border: 1px solid #e2e8f0; border-radius: 5px; background: #fff; font-size: 12px; line-height: 17px; text-align: center; }
    .pokja-pagination .pagination strong { color: #fff; background: #2563eb; border-color: #2563eb; }
    .pokja-empty { padding: 32px; color: #64748b; background: #fff; border: 1px solid #e7edf3; border-radius: 8px; text-align: center; font-size: 13px; }
    @media (max-width: 767px) { .pokja-hero { align-items: flex-start; flex-direction: column; padding: 18px; } .pokja-item { grid-template-columns: 1fr; } .pokja-media, .pokja-media img { min-height: 0; height: 240px; } .pokja-content { padding: 20px; } }
</style>

<div class="main-panel">
    <div class="content pokja-page">
        <div class="container-fluid">
            <section class="pokja-hero">
                <div class="pokja-title"><span class="pokja-title-icon"><i class="la la-users"></i></span><div><h5>Galeri POKJA PKP</h5><p>Dokumentasi kegiatan Kelompok Kerja Perumahan dan Kawasan Permukiman Kabupaten Kampar.</p></div></div>
                <?php if (cekAkses(38, 'is_create')): ?><button type="button" class="pokja-add btn" id="btnTambah"><i class="la la-plus-circle"></i> Tambah Kegiatan</button><?php endif; ?>
            </section>

            <section class="pokja-list">
                <?php if (empty($rumah)): ?>
                    <div class="pokja-empty">Belum ada dokumentasi kegiatan POKJA PKP.</div>
                <?php else: ?>
                    <?php foreach ($rumah as $index => $rm): ?>
                        <?php $images = !empty($rm->gambar) ? array_filter(array_map('trim', explode(',', $rm->gambar))) : array(); $carouselId = 'pokjaCarousel' . $index; ?>
                        <article class="pokja-item">
                            <div class="pokja-media">
                                <div id="<?= $carouselId ?>" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php if (empty($images)): ?>
                                            <div class="carousel-item active"><img src="<?= base_url('assets/img/rumah/noimage.jpeg') ?>" alt="Belum ada dokumentasi kegiatan"></div>
                                        <?php else: ?>
                                            <?php foreach ($images as $imageIndex => $image): ?><div class="carousel-item <?= $imageIndex === 0 ? 'active' : '' ?>"><img src="<?= base_url('apigis/images/') . rawurlencode($image) ?>" alt="Dokumentasi kegiatan <?= $imageIndex + 1 ?>"></div><?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (count($images) > 1): ?><a class="carousel-control-prev" href="#<?= $carouselId ?>" role="button" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Sebelumnya</span></a><a class="carousel-control-next" href="#<?= $carouselId ?>" role="button" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Berikutnya</span></a><?php endif; ?>
                                </div>
                            </div>
                            <div class="pokja-content">
                                <div class="pokja-content-top"><span class="pokja-year">Tahun <?= html_escape($rm->tahun) ?></span><?php if (cekAkses(38, 'is_create')): ?><a class="pokja-edit" href="<?= base_url('pokja/pokjaedit/') . $rm->id_pokja ?>" title="Edit kegiatan" aria-label="Edit kegiatan"><i class="la la-pencil"></i></a><?php endif; ?></div>
                                <h6><?= html_escape($rm->tema_kegiatan) ?></h6>
                                <p class="pokja-description"><?= html_escape(strip_tags($rm->deskripsi)) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
            <div class="pokja-pagination"><?= $this->pagination->create_links(); ?></div>
        </div>
    </div>

<script>
$('#btnTambah').on('click', function () { window.location.href = '<?= base_url('pokja/pokjaadd/') ?>'; });
</script>
