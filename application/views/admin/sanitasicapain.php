<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
    <div class="content housing-list permukiman-ui">
        <div class="container-fluid">
            <?php $this->load->view('_partials/permukiman_hero', [
                'title' => 'Rekap Capaian Akses Air Limbah Layak',
                'icon' => 'la-tint',
                'description' => 'Data penerima manfaat program sanitasi dan air limbah.',
            ]); ?>

            <?php if (!$tahun): ?>
                <div class="housing-list-panel"><p class="permukiman-empty">Belum ada data capaian akses air limbah.</p></div>
            <?php endif; ?>

            <?php foreach ($tahun as $th): ?>
                <div class="row permukiman-summary">
                    <div class="col-md-4">
                        <div class="permukiman-summary-item">
                            Total Data
                            <div class="permukiman-summary-value"><?= count($th['data']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="permukiman-summary-item">
                            Tahun Data
                            <div class="permukiman-summary-value"><?= $th['tahun'] ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="permukiman-summary-item">
                            Kabupaten
                            <div class="permukiman-summary-value">Kampar</div>
                        </div>
                    </div>
                </div>
                <section class="housing-list-panel">
                    <header class="housing-list-panel-header">
                        <h2>Capaian Akses Air Limbah</h2>
                    </header>
                    <div class="housing-list-table-scroll" tabindex="0" role="region" aria-label="Capaian Akses Air Limbah">
                    <table id="tabelmasterrumah" class="table housing-list-table permukiman-static-table permukiman-wide-table"  cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <!-- <th>No</th> -->
                                <th rowspan="2" >Kecamatan</th>
                                <th rowspan="2"> Desa</th>
                                <th rowspan="2" >Jenis Pekerjaan</th>
                                <th colspan="5" class="text-center">Tahun <?=$th["tahun"]?></th>
                            </tr>
                            <tr>
                                <th>Volum (Unit)</th>
                                <th>Jumlah Pengguna</th>
                                <th>Tahun Pelaksanaan</th>
                                <th>Sumber Dana</th>
                                <th>Biaya Pembangunan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($th["data"] as $dt) {?>
                                <tr>
                                    <td><?=$dt->nama_kecamatan?></td>
                                    <td><?=$dt->nama_desa?></td>
                                    <td><?=$dt->jenis_kegiatan?></td>
                                    <td><?=$dt->volume?></td>
                                    <td><?=$dt->jumlah_pengguna?></td>
                                    <td><?=$dt->tahun_bangun?></td>
                                    <td><?=$dt->sumber_dana?></td>
                                    <td><?=number_format($dt->biaya,0, ',', '.')?></td>
                                </tr>
                            <?php }?>
                        </tbody>
                    </table>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </div>

