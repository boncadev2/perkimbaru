<?php
$placeholder = base_url('assets/img/rumah/noimage.jpeg');
$isAdd = $traditionalHouse === null;
?>

<div class="row rumah-form-media">
    <div class="col-md-6">
        <section class="modern-card">
            <header class="modern-card-header">
                <i class="la la-camera" aria-hidden="true"></i> <h2>Foto Rumah</h2>
                <?php if ($isAdd): ?>
                    <button type="button" class="rumah-form-photo-action" data-toggle="modal" data-target="#modalUpdatePhoto">Pilih Foto</button>
                <?php endif; ?>
            </header>
            <div class="modern-card-body">
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" data-interval="false">
                    <div class="carousel-inner">
                        <?php for ($number = 1; $number <= 4; $number++): ?>
                            <?php
                            $field = 'foto' . $number;
                            $imageId = 'outputgambar' . ($number === 1 ? '' : $number);
                            $file = $isAdd ? '' : basename((string) ($traditionalHouse->$field ?? ''));
                            $src = $file !== '' ? base_url('apigis/images/' . rawurlencode($file)) : $placeholder;
                            ?>
                            <div class="carousel-item<?= $number === 1 ? ' active' : '' ?>">
                                <img id="<?= $imageId ?>" class="d-block w-100<?= $isAdd ? ' clikphoto1' : '' ?>"
                                    src="<?= html_escape($src) ?>" alt="Foto rumah <?= $number ?>"
                                    data-fallback="<?= html_escape($placeholder) ?>"
                                    onerror="if (this.src !== this.dataset.fallback) this.src = this.dataset.fallback"
                                    <?= $isAdd ? 'data-toggle="modal" data-target="#modalUpdatePhoto"' : '' ?>>
                                <?php if (!$isAdd): ?>
                                    <input type="file" id="<?= $field ?>" name="<?= $field ?>" accept="image/*" hidden onchange="encodeImageFileAsURL(this)">
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Sebelumnya</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Berikutnya</span>
                    </a>
                </div>
            </div>
        </section>
    </div>

    <div class="col-md-6">
        <section class="modern-card">
            <header class="modern-card-header">
                <i class="la la-map-marker" aria-hidden="true"></i> <h2>Lokasi Rumah</h2>
            </header>
            <div class="modern-card-body">
                <div id="map"></div>
            </div>
        </section>
    </div>
</div>
