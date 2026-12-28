<div class="col-md-6">
    <section class="modern-card" aria-labelledby="<?= $carouselId ?>-title">
        <div class="modern-card-header">
            <i class="la la-camera" aria-hidden="true"></i>
            <h2 id="<?= $carouselId ?>-title"><?= html_escape($photoTitle) ?></h2>
            <?php if (isset($photoModal)): ?>
                <button type="button" class="rumah-form-photo-action" data-toggle="modal" data-target="#<?= $photoModal ?>">Pilih Foto</button>
            <?php elseif (!empty($photoInputs)): ?>
                <button type="button" class="rumah-form-photo-action" data-change-photo="#<?= $carouselId ?>" hidden>Ganti Foto Ini</button>
            <?php endif; ?>
        </div>
        <div class="modern-card-body">
            <div id="<?= $carouselId ?>" class="carousel slide housing-photo-carousel" data-interval="false">
                <div class="carousel-inner">
                    <?php foreach ($photoIds as $index => $photoId): ?>
                        <?php
                        $file = $photoFiles[$index] ?? '';
                        $src = $file ? base_url('apigis/images/' . rawurlencode($file)) : base_url('assets/img/rumah/noimage.jpeg');
                        ?>
                        <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>">
                            <img class="d-block w-100<?= isset($photoModal) ? ' clikphoto1' : '' ?>" id="<?= $photoId ?>"
                                 src="<?= html_escape($src) ?>" alt="<?= html_escape($photoTitle) ?> <?= $index + 1 ?>">
                            <?php if (isset($photoInputs[$index])): ?>
                                <input type="file" id="<?= $photoInputs[$index] ?>" name="<?= $photoInputs[$index] ?>" hidden accept="image/jpeg,image/png" onchange="encodeImageFileAsURL(this)">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a class="carousel-control-prev" href="#<?= $carouselId ?>" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Sebelumnya</span>
                </a>
                <a class="carousel-control-next" href="#<?= $carouselId ?>" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Berikutnya</span>
                </a>
            </div>
        </div>
    </section>
</div>
