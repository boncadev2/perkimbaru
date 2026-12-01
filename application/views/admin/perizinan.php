<style>
    .perizinan-page { color: #18212f; }
    .perizinan-hero, .perizinan-gallery, .perizinan-list-panel { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .perizinan-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .perizinan-title { display: flex; align-items: center; gap: 14px; }
    .perizinan-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; color: #fff; background: #2563eb; border-radius: 8px; font-size: 23px; }
    .perizinan-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .perizinan-title p { margin: 0; color: #64748b; font-size: 13px; }
    .perizinan-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .perizinan-actions .btn { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; border-radius: 6px; font-size: 13px; }
    .perizinan-actions .button-add { color: #fff; background: #2563eb; border-color: #2563eb; }
    .perizinan-actions .button-poster { color: #1d4ed8; background: #eff6ff; border-color: #bfdbfe; }
    .perizinan-layout { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(330px, .85fr); gap: 18px; align-items: start; }
    .perizinan-panel-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 17px 20px; border-bottom: 1px solid #e7edf3; }
    .perizinan-panel-header strong { color: #243447; font-size: 14px; font-weight: 600; }
    .perizinan-panel-header span { color: #64748b; font-size: 12px; }
    .perizinan-gallery .carousel-inner { overflow: hidden; border-radius: 0 0 8px 8px; background: #f1f5f9; }
    .perizinan-gallery .carousel-item img { display: block; width: 100%; height: min(54vw, 520px); min-height: 310px; object-fit: cover; }
    .perizinan-gallery .carousel-control-prev, .perizinan-gallery .carousel-control-next { width: 48px; opacity: 1; }
    .perizinan-gallery .carousel-control-prev-icon, .perizinan-gallery .carousel-control-next-icon { width: 30px; height: 30px; padding: 8px; border-radius: 50%; background-color: rgba(15, 23, 42, .62); background-size: 45%; }
    .perizinan-list { padding: 12px; }
    .perizinan-item { display: block; padding: 15px; margin-bottom: 9px; color: inherit !important; border: 1px solid #e7edf3; border-radius: 7px; text-decoration: none !important; transition: background .18s ease, border-color .18s ease, transform .18s ease; }
    .perizinan-item:hover { background: #f8fbff; border-color: #bfdbfe; transform: translateY(-1px); }
    .perizinan-item-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
    .perizinan-item-title { color: #1e293b; font-size: 14px; font-weight: 600; line-height: 1.45; }
    .perizinan-item-year { flex: 0 0 auto; padding: 3px 8px; color: #1d4ed8; background: #eff6ff; border-radius: 5px; font-size: 11px; font-weight: 600; }
    .perizinan-item-author { margin-top: 6px; color: #64748b; font-size: 12px; }
    .perizinan-item-description { display: -webkit-box; margin: 10px 0 0; overflow: hidden; color: #475569; font-size: 13px; line-height: 1.6; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
    .perizinan-empty { padding: 28px 20px; color: #64748b; text-align: center; font-size: 13px; }
    .perizinan-pagination { display: flex; justify-content: flex-start; padding: 0 12px 12px; }
    .perizinan-pagination .pagination { display: flex; flex-wrap: wrap; gap: 0; margin: 0; }
    .perizinan-pagination .pagination a, .perizinan-pagination .pagination strong { min-width: 28px; margin: 0 1px; padding: 4px 7px; color: #334155; border: 1px solid #e2e8f0; border-radius: 5px; font-size: 12px; line-height: 17px; text-align: center; }
    .perizinan-pagination .pagination strong { color: #fff; background: #2563eb; border-color: #2563eb; }
    .perizinan-page .modal-content { overflow: hidden; border: 0; border-radius: 8px; }
    .perizinan-page .modal-header { color: #fff; background: #243447; border: 0; }
    .perizinan-page .modal-header .close { color: #fff; opacity: .8; }
    @media (max-width: 991px) { .perizinan-layout { grid-template-columns: 1fr; } .perizinan-gallery .carousel-item img { height: min(62vw, 500px); } }
    @media (max-width: 767px) { .perizinan-hero { align-items: flex-start; flex-direction: column; padding: 18px; } .perizinan-gallery .carousel-item img { height: 300px; min-height: 0; } }
</style>

<div class="main-panel">
    <div class="content perizinan-page">
        <div class="container-fluid">
            <section class="perizinan-hero">
                <div class="perizinan-title">
                    <span class="perizinan-title-icon"><i class="la la-balance-scale"></i></span>
                    <div><h5>Perizinan Perumahan</h5><p>Informasi regulasi, dokumen, dan kegiatan perizinan.</p></div>
                </div>
                <?php if (cekAkses(40, 'is_create')): ?>
                    <div class="perizinan-actions">
                        <button type="button" class="button-poster btn" id="btnTambahInformasi"><i class="la la-image"></i> Upload Poster</button>
                        <button type="button" class="button-add btn" id="btnTambah"><i class="la la-plus-circle"></i> Tambah Data</button>
                    </div>
                <?php endif; ?>
            </section>

            <div class="perizinan-layout">
                <section class="perizinan-gallery">
                    <div class="perizinan-panel-header"><strong>Poster dan Informasi</strong><span>Dokumentasi perizinan</span></div>
                    <div id="carouselPerizinan" class="carousel slide" data-ride="carousel pd-4">
                        <div class="carousel-inner">
                            <?php if (empty($informasi) || empty($informasi[0]->gambar)): ?>
                                <div class="carousel-item active"><img src="<?= base_url('assets/img/rumah/noimage.jpeg') ?>" alt="Belum ada poster perizinan"></div>
                            <?php else: ?>
                                <?php foreach ($informasi as $index => $info): ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>"><img src="<?= base_url('apigis/images/') . rawurlencode($info->gambar) ?>" alt="Poster perizinan <?= $index + 1 ?>"></div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <a class="carousel-control-prev" href="#carouselPerizinan" role="button" data-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Sebelumnya</span></a>
                        <a class="carousel-control-next" href="#carouselPerizinan" role="button" data-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Berikutnya</span></a>
                    </div>
                </section>

                <section class="perizinan-list-panel">
                    <div class="perizinan-panel-header"><strong>Informasi Terkini</strong><span><?= count($rumah) ?> data</span></div>
                    <div class="perizinan-list">
                        <?php if (empty($rumah)): ?>
                            <div class="perizinan-empty">Belum ada informasi perizinan.</div>
                        <?php else: ?>
                            <?php foreach ($rumah as $rmh): ?>
                                <a class="perizinan-item tampil" href="<?= base_url('perizinan/getperizinanaid/') . $rmh->id_perizinan ?>">
                                    <div class="perizinan-item-top"><span class="perizinan-item-title"><?= html_escape($rmh->tema_kegiatan) ?></span><span class="perizinan-item-year"><?= html_escape($rmh->tahun) ?></span></div>
                                    <div class="perizinan-item-author"><i class="la la-user"></i> <?= html_escape($rmh->penulis) ?></div>
                                    <p class="perizinan-item-description"><?= html_escape(strip_tags($rmh->deskripsi)) ?></p>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="perizinan-pagination"><?= $this->pagination->create_links(); ?></div>
                </section>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUpload" role="dialog" aria-labelledby="modalUploadTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
            <div class="modal-header"><h6 class="modal-title" id="modalUploadTitle">Upload Gambar / Poster</h6><button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button></div>
            <?= form_open_multipart('perizinan/uploadGambarIzin') ?>
                <div class="modal-body"><input type="file" multiple name="images[]" class="form-control" accept="image/*" required></div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"><i class="la la-upload"></i> Upload</button></div>
            </form>
        </div></div>
    </div>
</div>

<script>
$('#btnTambah').on('click', function () { window.location.href = '<?= base_url('perizinan/perizinanAdd') ?>'; });
$('#btnTambahInformasi').on('click', function () { $('#modalUpload').modal('show'); });
</script>
