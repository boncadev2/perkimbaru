<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="<?= base_url('assets/js/perkim-basemaps.js') ?>"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-providers@2.0.0/leaflet-providers.js"></script>

<?php
$detailRumah = $rumah[0];
$statusLabel = $detailRumah->status == '1' ? 'RLH' : 'RTLH';
$statusClass = $detailRumah->status == '1' ? 'is-rlh' : 'is-rtlh';
$formatEmpty = function($value) {
    return $value !== null && $value !== '' ? $value : '-';
};
?>

<style>
    .rumah-detail-page {
        color: #18212f;
    }

    .rumah-detail-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 22px 24px;
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
    }

    .rumah-detail-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .rumah-detail-title-icon {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef5ff;
        color: #1769aa;
        font-size: 24px;
    }

    .rumah-detail-title h5 {
        margin: 0;
        color: #111827;
        font-size: 22px;
        font-weight: 800;
    }

    .rumah-detail-title p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .rumah-detail-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .rumah-detail-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 12px;
        font-weight: 800;
    }

    .rumah-detail-chip.is-rlh {
        background: #e8f7ef;
        border-color: #bfe8d0;
        color: #167044;
    }

    .rumah-detail-chip.is-rtlh {
        background: #fff3e5;
        border-color: #ffd9aa;
        color: #a55305;
    }

    .rumah-detail-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .rumah-detail-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 86px;
        padding: 15px;
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .05);
    }

    .rumah-detail-stat i {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef7f4;
        color: #12816f;
        font-size: 21px;
        flex: 0 0 40px;
    }

    .rumah-detail-stat strong {
        display: block;
        color: #111827;
        font-size: 16px;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .rumah-detail-stat span {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        margin-top: 4px;
    }

    .rumah-detail-page .page-header {
        background: transparent;
        padding: 0;
        border-radius: 0;
        box-shadow: none;
    }

    .rumah-detail-page .modern-card {
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .rumah-detail-page .modern-card-header {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 15px 18px;
        background: #243447;
        border-bottom: 0;
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
    }

    .rumah-detail-page .modern-card-body {
        padding: 18px;
    }

    .rumah-detail-page .form-group {
        margin-bottom: 10px !important;
    }

    .rumah-detail-page label {
        color: #475569;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 0;
    }

    .rumah-detail-page .form-control,
    .rumah-detail-page .select2-selection {
        min-height: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
        border: 1px solid #d7e0ea !important;
        color: #1f2937 !important;
        font-size: 13px !important;
    }

    .rumah-detail-page .form-control:disabled,
    .rumah-detail-page .form-control[readonly],
    .rumah-detail-page select:disabled {
        background: #f8fafc !important;
        color: #475569 !important;
        opacity: 1;
    }

    .rumah-detail-page .carousel-inner img {
        width: 100%;
        height: 360px;
        object-fit: cover;
        border-radius: 8px;
    }

    .rumah-detail-page .carousel-control-prev,
    .rumah-detail-page .carousel-control-next {
        width: 44px;
        opacity: .9;
    }

    .rumah-detail-page .action-area {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin: 18px 0 0;
    }

    .rumah-detail-page .button-cetak,
    .rumah-detail-page .button-edit {
        border-radius: 8px;
        padding: 10px 15px;
        font-weight: 800;
        border: 1px solid transparent;
        box-shadow: none;
    }

    .rumah-detail-page .button-cetak {
        background: #f8fafc;
        color: #334155;
        border-color: #cbd5e1;
    }

    .rumah-detail-page .button-edit {
        background: #1769aa;
        color: #ffffff;
    }

    #map{
        width:100%;
        height:350px;
        object-fit:cover;
        border-radius:8px;
        border: 1px solid #e2e8f0;
    }

    @media(max-width:768px){
        .rumah-detail-hero,
        .rumah-detail-page .action-area {
            align-items: stretch;
            flex-direction: column;
        }

        .rumah-detail-meta {
            justify-content: flex-start;
        }

        .rumah-detail-summary {
            grid-template-columns: 1fr;
        }

        .carousel-inner img,
        #map{
            height:260px !important;
        }
    }

</style>

<div class="main-panel">
		<div class="content rumah-detail-page">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                    <section class="rumah-detail-hero">
                        <div class="rumah-detail-title">
                            <span class="rumah-detail-title-icon"><i class="la la-home"></i></span>
                            <div>
                                <h5>Detail Rumah Umum</h5>
                                <p><?= $formatEmpty($detailRumah->nama) ?> - <?= $formatEmpty($detailRumah->nama_desa) ?>, <?= $formatEmpty($detailRumah->nama_kecamatan) ?></p>
                            </div>
                        </div>
                        <div class="rumah-detail-meta">
                            <span class="rumah-detail-chip <?= $statusClass ?>"><i class="la la-check-circle"></i><?= $statusLabel ?></span>
                            <span class="rumah-detail-chip"><i class="la la-fingerprint"></i><?= $formatEmpty($detailRumah->id_rumah) ?></span>
                        </div>
                    </section>

                    <section class="rumah-detail-summary">
                        <article class="rumah-detail-stat">
                            <i class="la la-user"></i>
                            <div>
                                <strong><?= $formatEmpty($detailRumah->nama) ?></strong>
                                <span>Pemilik</span>
                            </div>
                        </article>
                        <article class="rumah-detail-stat">
                            <i class="la la-map-marker"></i>
                            <div>
                                <strong><?= $formatEmpty($detailRumah->rt) ?>/<?= $formatEmpty($detailRumah->rw) ?></strong>
                                <span>RT / RW</span>
                            </div>
                        </article>
                        <article class="rumah-detail-stat">
                            <i class="la la-ruler-combined"></i>
                            <div>
                                <strong><?= $formatEmpty($detailRumah->luas) ?> M</strong>
                                <span>Perkiraan Luas</span>
                            </div>
                        </article>
                        <article class="rumah-detail-stat">
                            <i class="la la-clipboard-check"></i>
                            <div>
                                <strong><?= $formatEmpty($detailRumah->total_nilai) ?></strong>
                                <span>Total Nilai</span>
                            </div>
                        </article>
                    </section>
      
				<div class="row">
                <div class="col-12 mt-4">
                <form id="idDataRumah" enctype="multipart/form-data">
<div class="row">

    <div class="col-md-6">
        <div class="modern-card">
            <div class="modern-card-header">
                <i class="la la-image"></i> Foto Rumah
            </div>

          
<div class="modern-card-body">
         <!-- carousel lama -->
            <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                <div id="slidenya">

                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <?php
                                $fotoPath = 'apigis/images/' . $rumah[0]->foto1;
                                $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                
                                if (file_exists($fullPath) && !empty($rumah[0]->foto1)) {
                                    $imgSrc = base_url($fotoPath);
                                } else {
                                    $imgSrc = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                }
                            ?>
                            <img id="outputgambar" class="d-block w-100" src="<?= $imgSrc ?>">
                            <input type="file" id="foto1" name="foto1" hidden onchange="encodeImageFileAsURL(this)">
                        </div>

                        <div class="carousel-item">
                            <?php
                                $fotoPath = 'apigis/images/' . $rumah[0]->foto2;
                                $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                
                                if (file_exists($fullPath) && !empty($rumah[0]->foto2)) {
                                    $imgSrc2 = base_url($fotoPath);
                                } else {
                                    $imgSrc2 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                }
                            ?>
                            <img id="outputgambar2" class="d-block w-100" src="<?= $imgSrc2 ?>">
                            <input type="file" id="foto2" name="foto2" hidden onchange="encodeImageFileAsURL(this)">
                        </div>

                        <div class="carousel-item">
                            <?php
                                $fotoPath = 'apigis/images/' . $rumah[0]->foto3;
                                $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                
                                if (file_exists($fullPath) && !empty($rumah[0]->foto3)) {
                                    $imgSrc3 = base_url($fotoPath);
                                } else {
                                    $imgSrc3 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                }
                            ?>
                            <img id="outputgambar3" class="d-block w-100" src="<?= $imgSrc3 ?>">
                            <input type="file" id="foto3" name="foto3" hidden onchange="encodeImageFileAsURL(this)">
                        </div>

                        <div class="carousel-item">
                            <?php
                                $fotoPath = 'apigis/images/' . $rumah[0]->foto4;
                                $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                
                                if (file_exists($fullPath) && !empty($rumah[0]->foto4)) {
                                    $imgSrc4 = base_url($fotoPath);
                                } else {
                                    $imgSrc4 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                }
                            ?>
                            <img id="outputgambar4" class="d-block w-100" src="<?= $imgSrc4 ?>">
                            <input type="file" id="foto4" name="foto4" hidden onchange="encodeImageFileAsURL(this)">
                        </div>

                    </div>
                        
                </div>
                        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
            </div>
</div>
       

        </div>
    </div>

    <div class="col-md-6">
        <div class="modern-card">
            <div class="modern-card-header">
                <i class="la la-map-marked"></i> Lokasi Rumah
            </div>

            <div class="modern-card-body">

                <div id="map">
                </div>

            </div>
        </div>
    </div>

</div>

<div class="modern-card">

    <div class="modern-card-header">
        <i class="la la-clipboard-list"></i> Data Rumah 
    </div>

    <div class="modern-card-body">

        <div class="row register-form mx-2">
 <!-- LEFT -->
            <div class="col-md-6">

                <div class="form-group row">
                    <label class="col-sm-4">ID Rumah</label>
                    <div class="col-sm-8">
                        <input type="text" id="idRumah" class="form-control" value="<?=$rumah[0]->id_rumah?>" readonly>
        
                       <input type="hidden" class="form-control form-control-sm" id="photo" value="<?=$rumah[0]->foto1 ?>" name="photo" >
                       <input type="hidden" class="form-control form-control-sm" id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori" >
                       <input type="hidden" class="form-control form-control-sm" id="idData" value="<?=$rumah[0]->id ?>" name="idData" >
                           
                    </div>
                </div>

                <div class="form-group row ">
                    <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="idNamaPemilik" value="<?=$rumah[0]->nama ?>" disabled name="idNamaPemilik" >
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="idNik" value="<?=$rumah[0]->nik ?>" disabled name="idNik">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="idAlamat" value="<?=$rumah[0]->alamat ?>" disabled name="idAlamat">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                    <div class="col-sm-8">
                    <select  class="akses form-control form-control-sm" id="idKec" name="idKec" disabled>
                        <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option> 
                    </select>
                
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                    <div class="col-sm-8">
                    <select class="akses form-control form-control-sm " id="idDesa" name="idDesa" disabled >
                        <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                    </select>
                
                    </div>
                </div>

                <div class="form-group row">
                    <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                    <div class="col-sm-4">
                        <input type="number"  value="<?=$rumah[0]->rt?>"  class="form-control" id="idRt"  name="idRt" disabled>
                    </div>
                    <div class="col-sm-4">
                        <input type="number" value="<?=$rumah[0]->rw?>"  class="form-control" id="idRw"  name="idRw" disabled>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="idImb" class="col-sm-4 col-form-label">No IMB/PBG</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="idImb" value="<?=$rumah[0]->imb ?>" disabled name="idImb">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="idSlf" class="col-sm-4 col-form-label">SLF </label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="idSlf" value="<?=$rumah[0]->slf ?>" disabled name="idSlf">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                    <div class="col-sm-8">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" disabled>
                        <option value="<?=$rumah[0]->jenis ?>" selected ><?=$rumah[0]->jenis ?></option> 
                        <option value="Tapak">Tapak</option> 
                        <option value="Panggung">Panggung</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Kontruksi</label>
                    <div class="col-sm-8">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi" disabled >
                        <option value="<?=$rumah[0]->kontruksi ?>" selected><?=$rumah[0]->kontruksi ?></option> 
                        <option value="Non">Non</option> 
                        <option value="Semi">Semi</option> 
                        <option value="Permanen">Permanen</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idHunian" class="col-sm-4 col-form-label">Jenis Hunian</label>
                    <div class="col-sm-8">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idHunian" name="idHunian" disabled >
                        <option value="<?=$rumah[0]->hunian ?>" selected><?=$rumah[0]->hunian ?></option> 
                        <option value="Tunggal">Tunggal</option> 
                        <option value="Kopel">Kopel</option> 
                        <option value="Deret">Deret</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idLuas" class="col-sm-4 col-form-label">Perkiraan Luas</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="idLuas" value="<?=$rumah[0]->luas ?> M" disabled  name="idLuas" >
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idKondisi" class="col-sm-4 col-form-label">Kondisi Rumah</label>
                    <div class="col-sm-8">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idKondisi" name="idKondisi"  disabled>
                        <option value="<?=$rumah[0]->kondisi ?>" selected><?=$rumah[0]->kondisi ?></option> 
                        <option value="Baik">Baik</option> 
                        <option value="Rusak Ringan">Rusak Ringan</option> 
                        <option value="Rusak">Rusak</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idLahan" class="col-sm-4 col-form-label">Letak Lahan</label>
                    <div class="col-sm-8">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idLahan" name="idLahan"  disabled>
                        <option value="<?=$rumah[0]->letak_lahan ?>" selected><?=$rumah[0]->letak_lahan ?></option> 
                        <option value="Perumahan">Perumahan</option> 
                        <option value="Permukiman">Permukiman</option> 
                        <option value="Pertanian/Perkebunan">Pertanian/Perkebunan</option>
                        <option value="Kawasan Hutan">Kawasan Hutan</option> 
                        <option value="Kawasan Kumuh">Kawasan Kumuh</option> 
                        <option value="Rawan Bencana">Rawan Bencana</option> 

                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idKepemilikan" class="col-sm-4 col-form-label">Kepemilikan </label>
                    <div class="col-sm-8">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idKepemilikan" name="idKepemilikan" disabled >
                        <option value="<?=$rumah[0]->kepemilikan ?>" selected><?=$rumah[0]->kepemilikan ?></option> 
                        <option value="Sendiri">Sendiri</option> 
                        <option value="Sewa">Sewa</option> 
                        <option value="Lain-lain">Lain-lain</option> 
                    </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="idDeliniasi" class="col-sm-4 col-form-label">Jml KK / Jiwa</label>
                    <div class="col-sm-4">
                        <input type="number"  value="<?=$rumah[0]->jumlah_kk?>"  class="form-control" id="idJumlahKK"  name="idJumlahKK" disabled>
                    </div>
                    <div class="col-sm-4">
                        <input type="number" value="<?=$rumah[0]->jumlah_jiwa?>"  class="form-control" id="idJumlahJiwa"  name="idJumlahJiwa" disabled>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idLuas" class="col-sm-4 col-form-label">No KK</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="no_kk" value="<?=$rumah[0]->no_kk ?>" disabled  name="no_kk" >
                    </div>
                </div>
                <div class="form-group row">
                    <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control" id="lat" value="<?=$rumah[0]->lat ?>" disabled name="lat">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                    <div class="col-sm-8">
                    <input type="text" class="form-control"  id="lng" value="<?=$rumah[0]->longi ?>" disabled name="lng">
                    </div>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="col-md-6">

               <div class="form-group row">
                    <label for="idAtap" class="col-sm-3 col-form-label">Atap </label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idAtap" name="idAtap" disabled>
                        <!-- <option value="" disabled selected>Pilih Atap</option> -->
                        <option value="<?=$rumah[0]->hitung_atap ?>" selected><?=$rumah[0]->hitung_atap ?></option> 
                        <option value="Beton" >Beton</option> 
                        <option value="Genteng" >Genteng</option> 
                        <option value="Seng">Seng</option> 
                        <option value="Sirap">Sirap</option> 
                        <option value="Asbes">Asbes</option> 
                        <option value="Bambu">Bambu</option> 
                        <option value="Ijuk">Ijuk</option> 
                        <option value="Rumbia">Rumbia</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row kondisiAtap">

                </div>
                <div class="form-group row">
                    <label for="idLantai" class="col-sm-3 col-form-label">Lantai</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai" disabled >
                        <option value="<?=$rumah[0]->hitung_lantai ?>" selected><?=$rumah[0]->hitung_lantai ?></option> 
                        <option value="Granit" >Granit</option> 
                        <option value="Keramik">Keramik</option> 
                        <option value="Ubin">Ubin</option> 
                        <option value="Beton">Beton</option> 
                        <option value="Kayu">Kayu</option> 
                        <option value="Bambu">Bambu</option> 
                        <option value="Tanah">Tanah</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row kondisiLantai">

                </div>
                <div class="form-group row">
                    <label for="idDinding" class="col-sm-3 col-form-label">Dinding</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class="akses form-control form-control-sm" id="idDinding" name="idDinding" disabled>
                        <option value="<?=$rumah[0]->hitung_dinding ?>" selected><?=$rumah[0]->hitung_dinding ?></option> 
                        <option value="Tembok Bata">Tembok Bata</option> 
                        <option value="Cor">Cor</option> 
                        <option value="Sasak">Sasak</option> 
                        <option value="Papan">Papan</option> 
                        <option value="Anyaman Bambu">Anyaman Bambu</option> 
                        <option value="Triplek/Sejenisnya">Triplek/Sejenisnya</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row kondisiDinding">

                </div>

                <!-- // -->
                <div class="form-group row">
                    <label for="idPondasi" class="col-sm-3 col-form-label">Pondasi</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idPondasi" name="idPondasi" disabled>
                        <option value="<?=$rumah[0]->pondasi ?>" selected><?=$rumah[0]->pondasi ?></option> 
                        <option value="Baik"> Baik</option> 
                        <option value="Patah">Patah</option> 
                        <option value="Amblas">Amblas</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idTiang" class="col-sm-3 col-form-label">Tiang</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idTiang" name="idTiang" disabled>
                    <option value="<?=$rumah[0]->tiang ?>" selected><?=$rumah[0]->tiang ?></option> 
                        <option value="Baik"> Baik</option> 
                        <option value="Patah">Patah</option> 
                        <option value="Keropos">Keropos</option> 
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idBalok" class="col-sm-3 col-form-label">Balok</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idBalok" name="idBalok" disabled>
                        <option value="<?=$rumah[0]->balok ?>" selected><?=$rumah[0]->balok ?></option> 
                        <option value="Baik"> Baik</option> 
                        <option value="Patah">Patah</option> 
                        <option value="Keropos">Keropos</option> 
                    </select>
                    </div>
                </div>
                <!-- // -->
                <div class="form-group row">
                    <label for="idHitungLuas" class="col-sm-3 col-form-label">Luas Bangunan</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idHitungLuas" name="idHitungLuas" disabled>
                        <?php
                            $hitung_luas = $rumah[0]->hitung_luas;

                            if ($hitung_luas === 'NULL' || $hitung_luas === '') {
                                $hitung_luas = null;
                            }
                            ?>

                            <option value="" <?= $hitung_luas === null ? 'selected' : '' ?> disabled>-Pilih-</option>
                            <option value="0" <?= (string)$hitung_luas === '0' ? 'selected' : '' ?>>> 7.2 M2/Orang</option>
                            <option value="1" <?= (string)$hitung_luas === '1' ? 'selected' : '' ?>>&lt; 7.2 M2/Orang</option>

                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idHitungSinitasi" class="col-sm-3 col-form-label">Sanitasi</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idHitungSinitasi" name="idHitungSinitasi" disabled>
                        <?php
                            $hitung_sanitasi = $rumah[0]->hitung_sanitasi;

                            if ($hitung_sanitasi === 'NULL' || $hitung_sanitasi === '') {
                                $hitung_sanitasi = null;
                            }
                         ?>

                            <option value="" <?= $hitung_sanitasi === null ? 'selected' : '' ?> disabled>-Pilih-</option>
                            <option value="0" <?= (string)$hitung_sanitasi === '0' ? 'selected' : '' ?>> Memiliki Septik Tank</option>
                            <option value="1" <?= (string)$hitung_sanitasi === '1' ? 'selected' : '' ?>> Tidak Memiliki Septik Tank</option>
               
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idAirMinum" class="col-sm-3 col-form-label">Air Minum</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idAirMinum" name="idAirMinum" disabled>
                    <?php
                            $hitung_airminun = $rumah[0]->hitung_airminun;

                            if ($hitung_airminun === 'NULL' || $hitung_airminun === '') {
                                $hitung_airminun = null;
                            }
                         ?>
                    
                            <option value="" <?= $hitung_airminun === null ? 'selected' : '' ?> disabled>-Pilih-</option>
                            <option value="0" <?= (string)$hitung_airminun === '0' ? 'selected' : '' ?>>Memiliki Sumber Air Layak Minum</option>
                            <option value="1" <?= (string)$hitung_airminun === '1' ? 'selected' : '' ?>>Tidak Memiliki Sumber Air Layak Minum</option>
               

                    </select>
                </div>
                </div>
                <div class="form-group row">
                    <label for="nilai" class="col-sm-3 col-form-label">Total Nilai</label>
                    <div class="col-sm-9">
                    <input type="text" class="form-control" id="nilai" value="<?=$rumah[0]->total_nilai?>" readonly name="nilai">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="statas" class="col-sm-3 col-form-label">Kelayakan</label>
                    <div class="col-sm-9">
                    <input type="text" class="form-control" id="status" value="<?=$rumah[0]->status =='1'?'RLH':'RTLH' ?>" readonly name="status">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="idAirMinum" class="col-sm-3 col-form-label">DTKS</label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="dtks" name="dtks" disabled>
                        <option value="<?=$rumah[0]->dtks ?>" selected><?=$rumah[0]->dtks?></option> 
                        <option value="BPNT">BPNT</option> 
                        <option value="BST">BST</option> 
                        <option value="PKH">PKH</option> 
                        <option value="PBI-JK/KIS">PBI-JK/KIS</option> 
                        <option value="BLT">BLT</option> 
                        <option value="YATIM-PIATU">YATIM-PIATU</option> 
                        <option value="RST">RST</option> 
                        <option value="SEMBAKO">SEMBAKO</option> 
                        <option value="PERMAKANAN">PERMAKANAN</option> 
                        <option value="TIDAK ADA">TIDAK ADA</option> 
                        
                    </select>
                </div>
                </div>
                <div class="form-group row">
                    <label for="statas" class="col-sm-3 col-form-label">Catatan</label>
                    <div class="col-sm-9">
                    <input type="text" class="form-control" id="catatan" value="<?=$rumah[0]->catatan ?>" disabled name="catatan">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="statas" class="col-sm-3 col-form-label">Surveyor</label>
                    <div class="col-sm-9">
                    <input type="text" class="form-control" id="surveyor" value="<?=$rumah[0]->surveyor ?>" readonly name="surveyor">
                    </div>
                </div>
                <div class="form-group row">
                    <label for="statas" class="col-sm-3 col-form-label">Verifikator</label>
                    <div class="col-sm-9">
                    <input type="text" class="form-control" id="verifikator" value="<?=$rumah[0]->verifikator ?>" readonly name="verifikator">
                    </div>
                </div>
                    
        </form> 


                            
                </div>

        </div>

    </div>

</div>

<?php if (cekAkses(8, 'is_update')) : ?>
    
                                <div class="action-area">

                                    <button
                                        type="button"
                                        class="button-cetak btn btn-light"
                                        id="btnCetak">

                                        <i class="fa fa-print"></i>
                                        Cetak
                                    </button>

                                    <button
                                        type="submit"
                                        class="button-edit btn btn-danger"
                                        id="btnEdit"
                                        value="0">

                                        <i class="fa fa-edit"></i>
                                        Edit
                                    </button>

                                </div>
                            <?php endif ?>
	</div>						
                        
        </div> <!-- end col -->
    </div> <!-- end row -->
    </div>
</div>

<div id="zoomOverlay" class="zoom-overlay">

    <span class="zoom-close" onclick="closeZoom()">&times;</span>

    <img id="zoomedImg" class="zoom-image">

</div>

<script>

let map;
let marker;

function loadMap(lat, lng, kategori, alamat, foto, desa, kec, editmap) {
    lat = parseFloat(lat);
    lng = parseFloat(lng);

    if (Number.isNaN(lat) || Number.isNaN(lng)) {
        lat = 0.3357;
        lng = 101.0256;
    }

    // hapus map lama jika ada
    if (map) {
        map.remove();
    }


    map = L.map('map', {
        attributionControl: true,
        maxZoom: 19
    }).setView([lat, lng], 19);
  
   
    const imagery = L.tileLayer.provider('Esri.WorldImagery', {
        maxNativeZoom: 18,
        maxZoom: 22
    });
    const labels = L.tileLayer.provider('CartoDB.VoyagerOnlyLabels', {
        maxNativeZoom: 20,
        maxZoom: 22,
        pane: 'overlayPane'
    });
    const esri = L.layerGroup([imagery, labels]).addTo(map);
    L.control.layers(PerkimBasemaps.withGoogle({ 'Peta Satelit (Esri)': esri })).addTo(map);

    // Marker
    marker = L.marker([lat, lng]).addTo(map);

    // Popup
    let content =
        "<div style='display:flex'>" +
        "<img src='<?= $imgSrc ?>' width='54' height='54' style='object-fit:cover;border-radius:8px'>" +
        "<div style='padding-left:10px;color:#334155'>" +
        "<b>" + kategori + "</b><br>" +
        alamat + "<br>" +
        desa + ", " + kec +
        "</div>" +
        "</div>";

    marker.bindPopup(content);

    // Klik peta untuk pindah marker
    if (editmap == 1) {
        map.on('click', function (e) {
            placeMarker(e.latlng);
        });
    }

    setTimeout(function() {
        map.invalidateSize();
    }, 250);
}

function placeMarker(location) {

    if (marker) {
        marker.setLatLng(location);
    } else {
        marker = L.marker(location).addTo(map);
    }

    $('#lat').val(location.lat);
    $('#lng').val(location.lng);
}   
    function showError(txt) {
            Swal.fire({
            icon: "error",
            text: txt,
            });
    }

    $(document).ready(()=>{
        var idAtap = document.getElementById("idAtap").value;
        var idDinding = document.getElementById("idDinding").value;
        var idLantai = document.getElementById("idLantai").value;

        
        var lat = document.getElementById("lat").value;
        var lng = document.getElementById("lng").value;

        var kategori = document.getElementById("idKategori").value;
        var alamat = document.getElementById("idAlamat").value;
        var foto = document.getElementById("photo").value;
        var desa = $("#idDesa option:selected").text();
        var kec = $("#idKec option:selected").text();
    
        loadMap(lat,lng,kategori,alamat,foto,desa,kec,0);

        kondisi(idAtap,idLantai,idDinding);                        

        $('#idKec').select2({
            placeholder: "Pilih Kecamatan",

            ajax: {
                dataType: 'json',
                delay: 250,
                method:'post',
                url: '<?= base_url('kecamatan/pilihKecamatan') ?>',
                data: function(params) {
                    return {
                        searchTerm: params.term,
                    }
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(obj) {
                            return {
                                id: obj.id_kec,
                                text: obj.nama_kecamatan,
                                
                            };
                        })
                    };

                
                }
            }
                
        });

        $(document).on('change','#idKec',function(){

            $("#idDesa").val(null).trigger("change");
            var idKec= $('#idKec').val();
    
            $('#idDesa').select2({
                placeholder: "Pilih Desa",
                ajax: {
                    dataType: 'json',
                    delay: 250,
                    method:'post',
                    url: '<?= base_url('kecamatan/pilihDesa/') ?>'+idKec,
                    data: function(params) {
                        return {
                            searchTerm: params.term,
                        }
                    },
                    processResults: function(data) {
                        return {
                        
                            results: $.map(data, function(obj) {
                                return {
                                    id: obj.id_desa,
                                    text: obj.nama_desa,
                                    
                                };
                            })
                        };            
                    }
                }
            });     
        });

        const carouselImages = document.querySelectorAll('.carousel-inner img');
            carouselImages.forEach(img => {
                img.style.cursor = 'zoom-in';
                img.addEventListener('click', function () {
                    openZoom(this.src);
                });
            });
    });

    $("#btnCetak").click(function () {
            window.open('<?=base_url('rumahUmum/cetak/'.$rumah[0]->id)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')

    });


    $(document).on("click","#btnEdit",function(event){

            event.preventDefault();    

            var lat = document.getElementById("lat").value;
            var lng = document.getElementById("lng").value;

            
            var kategori = document.getElementById("idKategori").value;
            var alamat = document.getElementById("idAlamat").value;
            var foto = document.getElementById("photo").value;
            var desa = $("#idDesa option:selected").text();
            var kec = $("#idKec option:selected").text();
            
            id = $(this).attr('value');

            
            if(id==0) {
                
              
                $(this).prop('value', '1');
                $("#idDataRumah :input").prop("disabled", false);
                
                $('.button-edit').removeClass('btn-primary').addClass('btn-danger ').html('<i class="fas fa-save"></i> Simpan')
                

                $("#btnCetak")
                .removeClass('btn-light')
                .addClass('btn-light')
                .html('<i class="fas fa-times"></i> Batal')
                .off('click')
                .on('click',function(){
                        location.reload();
                });
                    
               
                loadMap(lat,lng,kategori,alamat,foto,desa,kec,1);


                $("#outputgambar").attr("class", "clikphoto1");
                $("#outputgambar2").attr("class", "clikphoto2");
                $("#outputgambar3").attr("class", "clikphoto3");
                $("#outputgambar4").attr("class", "clikphoto4");
                
                $('#btnCetak').html('<i class="fas fa-times"></i> Batal')
                $('#zoomOverlay').removeClass('active');
        

                return                   
            } 

                loadMap(lat,lng,kategori,alamat,foto,desa,kec,0);

                //validasi 
                var idNamaPemilik = $('#idNamaPemilik').val().length;
                var idNik = $('#idNik').val().length;
                var idAlamat = $('#idAlamat').val().length;
                const idKec = $('#idKec').val();	
                const idDesa = $('#idDesa').val();	
                var idRt = $('#idRt').val().length;
                var idRw = $('#idRw').val().length;
                const idJenisRumah = $('#idJenisRumah').val();
                const idKontruksi = $('#idKontruksi').val();
                const idHunian = $('#idHunian').val();
                var idLuas = $('#idLuas').val().length;
                const idKondisi = $('#idKondisi').val();
                const idLahan = $('#idLahan').val();
                const idKepemilikan = $('#idKepemilikan').val();
                var idJumlahKK = $('#idJumlahKK').val().length;
                var idJumlahJiwa = $('#idJumlahJiwa').val().length;
                var lat = $('#lat').val().length;
                var lng = $('#lng').val().length;


                const idAtap = $('#idAtap').val();	
                const idLantai = $('#idLantai').val();
                const idDinding = $('#idDinding').val();

                var idHitungLuas = $('#idHitungLuas').val();
                var idHitungSinitasi = $('#idHitungSinitasi').val()

                var idAirMinum = $('#idAirMinum').val();
        

                if(idAtap=='Beton' || idAtap=='Genteng' || idAtap=='Seng' ) {
                    
                    var idKondisiAtap = $('#idKondisiAtap').val().length;
                    if (idKondisiAtap == 0 ) {				
                        showError("isi kondisi Atap")
                        return false;
                    }
                }
                if(idLantai=='Keramik' || idLantai=='Granit' || idLantai=='Ubin' || idLantai=='Beton' || idLantai=='Kayu/Papan' ) {
                    
                    var idKondisiLantai = $('#idKondisiLantai').val().length;
                    if (idKondisiLantai == 0 ) {				
                        showError("isi kondisi Lantai")
                        return false;
                    }
                }

                if(idDinding=='Tembok Bata' || idDinding=='Cor' || idDinding=='Papan' ) {
                    
                    var idKondisiDinding = $('#idKondisiDinding').val().length;
                    if (idKondisiDinding == 0 ) {				
                        showError("isi kondisi Dinding")
                        return false;
                    }
                }

                if (idNamaPemilik == 0 ) {				
                    showError("nama masih kosong")
                    return false;
                }
                if (idNik == 0 ) {				
                    showError("nik masih kosong")
                    return false;
                }
                if (idAlamat == 0 ) {				
                    showError("alamat masih kosong")
                    return false;
                }

                if(idKec==null) {
                showError("kecamatan masih kosong")
                    return false;
                }

                if(idDesa==null) {
                    showError("desa masih kosong")
                    return false;
                }

                if (idRt == 0 ) {				
                    showError("rt masih kosong")
                    return false;
                }
                if (idRw == 0 ) {				
                    showError("rw masih kosong")
                    return false;
                }

                if (idJenisRumah == null ) {				
                    showError("jenis rumh masih kosong")
                    return false;
                }
                if (idKontruksi == null ) {				
                    showError(" kontruksi masih kosong")
                    return false;
                }
                if (idHunian == null ) {				
                    showError("jenis hunian masih kosong")
                    return false;
                }


                if (idLuas == 0 ) {				
                    showError("luas masih kosong")
                    return false;
                }
                if (idKondisi == null ) {				
                        showError("kondisi masih kosong")
                        return false;
                }
                if (idLahan == null ) {				
                        showError("lahan masih kosong")
                        return false;
                }
                if (idKepemilikan == null ) {				
                        showError("kepemilikan masih kosong")
                        return false;
                }

                if (idJumlahKK == 0 ) {				
                    showError("jumlah kk masih kosong")
                    return false;
                }
                if (idJumlahJiwa == 0 ) {				
                    showError("jumlah jiwa masih kosong")
                    return false;
                }
                if (lat == 0 ) {				
                    showError("lat masih kosong")
                    return false;
                }
                if (lng == 0 ) {				
                    showError("long masih kosong")
                    return false;
                }

                if (idAtap == null ) {				
                        showError("atap masih kosong")
                        return false;
                }
                if (idLantai == null ) {				
                        showError("lantai masih kosong")
                        return false;
                }
                if (idDinding == null ) {				
                        showError("dinding masih kosong")
                        return false;
                }

                if (idHitungLuas == null ) {				
                        showError("luas masih kosong")
                        return false;
                }
                if (idAirMinum == null ) {				
                        showError("air minum masih kosong")
                        return false;
                }


                
                $(this).text('edit');
                $(this).prop('value', '0');
             
                $('.button-edit').removeClass('btn-primary').addClass('btn-danger');

                let form_data = new FormData($('#idDataRumah')[0]);                

// form_data.forEach((value, key) => {
//     console.log(key, value);
// });    
//                 return      
                $.ajax({
                    url: '<?= base_url('rumahUmum/updateRumahUmum') ?>',
                    method: 'POST',
                    data: form_data,
                    processData:false,
                    contentType:false,
                    dataType:'json',

                    beforeSend: function () {

                        $("#btnEdit").prop('disabled', true);

                        $('.button-edit').html(`
                            <span class="spinner-border spinner-border-sm"></span>
                            Menyimpan...
                        `);
                    }

                })
                .done(function(resp){

                    if(resp.success){

                        Swal.fire({
                            title:'Success!',
                            text:resp.message,
                            icon:'success',
                            showConfirmButton:false,
                            timer:1500
                        });

                        location.reload();

                    }else{

                        Swal.fire({
                            icon:'error',
                            title:'Gagal',
                            text:resp.message
                        });
                    }

                })
                .fail(function(xhr, status, error){

                    console.log(xhr.responseText);

                    Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:'Terjadi kesalahan server'
                    });

                })
                .always(function(){

                    $("#btnEdit").prop('disabled', false);

                    $('.button-edit')
                        .removeClass('btn-danger')
                        .addClass('btn-primary')
                        .html('<i class="fa fa-edit"></i> Edit');

                });
            

        });

    function kondisi(idAtap,idLantai,idDinding){
    

        if(idAtap=='Beton' || idAtap=='Genteng' || idAtap=='Seng' ) {
            kondisi = $('.kondisiAtap');
            kondisi.empty();
            kondisi.append(`
                    <label for="idKondisiAtap" class="col-sm-3 col-form-label">Kondisi Atap </label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idKondisiAtap" name="idKondisiAtap" disabled>
                        <!-- <option value="" disabled selected>Pilih Atap</option> -->
                        <option value="<?=$rumah[0]->kondisi_atap ?>" selected><?=$rumah[0]->kondisi_atap ?></option> 
                        <option value="Baik" >Baik</option> 
                        <option value="Rusak Ringan" >Rusak Ringan</option> 
                        <option value="Rusak Sedang">Rusak Sedang</option> 
                        <option value="Rusak Berat">Rusak Berat</option> 
                    </select>
                    </div>
                `)
        }

        if(idLantai=='Keramik' || idLantai=='Granit' || idLantai=='Ubin' || idLantai=='Beton' || idLantai=='Kayu/Papan' ) {
            kondisi = $('.kondisiLantai');
            kondisi.empty();
            kondisi.append(`
                    <label for="idKondisiLantai" class="col-sm-3 col-form-label">Kondisi Lantai </label>
                    <div class="col-sm-9">
                    <select data-width="92%" class=" form-control form-control-sm" id="idKondisiLantai" name="idKondisiLantai" disabled>
                        <!-- <option value="" disabled selected>Pilih Lantai</option> -->
                        <option value="<?=$rumah[0]->kondisi_lantai ?>" selected><?=$rumah[0]->kondisi_lantai ?></option> 
                        <option value="Baik" >Baik</option> 
                        <option value="Rusak Ringan" >Rusak Ringan</option> 
                        <option value="Rusak Sedang">Rusak Sedang</option> 
                        <option value="Rusak Berat">Rusak Berat</option> 
                    </select>
                    </div>
                `)
        }
        if(idDinding=='Tembok Bata' || idDinding=='Cor' || idDinding=='Papan' ) {
            kondisi = $('.kondisiDinding');
            kondisi.empty();
    kondisi.append(`
                <label for="idKondisiDinding" class="col-sm-3 col-form-label">Kondisi Dinding </label>
                <div class="col-sm-9">
                <select data-width="92%" class=" form-control form-control-sm" id="idKondisiDinding" name="idKondisiDinding" disabled>
                    <!-- <option value="" disabled selected>Pilih Atap</option> -->
                    <option value="<?=$rumah[0]->kondisi_dinding ?>" selected><?=$rumah[0]->kondisi_dinding ?></option> 
                    <option value="Baik" >Baik</option> 
                    <option value="Rusak Ringan" >Rusak Ringan</option> 
                    <option value="Rusak Sedang">Rusak Sedang</option> 
                    <option value="Rusak Berat">Rusak Berat</option> 
                </select>
                </div>
            `)
        }

    }

    $('#idAtap').change(function(){
        kondisi = $('.kondisiAtap');
        var status = $(this).val();
        if(status=='Beton' || status=='Genteng' || status=='Seng' ) {
        
            kondisi.empty();
            kondisi.append(`
                <label for="idKondisiAtap" class="col-sm-3 col-form-label">Kondisi Atap </label>
                <div class="col-sm-9">
                <select data-width="92%" class=" form-control form-control-sm" id="idKondisiAtap" name="idKondisiAtap" >
                    <option value="" selected>-Pilih Kondisi Atap- </option> 
                    <option value="Baik" >Baik</option> 
                    <option value="Rusak Ringan" >Rusak Ringan</option> 
                    <option value="Rusak Sedang">Rusak Sedang</option> 
                    <option value="Rusak Berat">Rusak Berat</option> 
                </select>
                </div>
            `)
        } else {
            kondisi.empty();
        }
    });

    $('#idLantai').change(function(){
        kondisi = $('.kondisiLantai');
        var status = $(this).val();
        if(status=='Keramik' || status=='Granit' || status=='Ubin' || status=='Beton' || status=='Kayu/Papan'  ) {
        
            kondisi.empty();
            kondisi.append(`
                        <label for="idKondisiLantai" class="col-sm-3 col-form-label">Kondisi Lantai </label>
                        <div class="col-sm-9">
                        <select data-width="92%" class=" form-control form-control-sm" id="idKondisiLantai" name="idKondisiLantai" >
        
                            <option value="" selected>-Pilih Kondisi Lantai- </option> 
                            <option value="Baik" >Baik</option> 
                            <option value="Rusak Ringan" >Rusak Ringan</option> 
                            <option value="Rusak Sedang">Rusak Sedang</option> 
                            <option value="Rusak Berat">Rusak Berat</option> 
                        </select>
                        </div>
                                            `)
        } else {
            kondisi.empty();
        }
    });

    $('#idDinding').change(function(){
        kondisi = $('.kondisiDinding');
        var status = $(this).val();
        if(status=='Tembok Bata' || status=='Cor' || status=='Papan' ) {
    
            kondisi.empty();
            kondisi.append(`
                                                <label for="idKondisiDinding" class="col-sm-3 col-form-label">Kondisi Dinding </label>
                                                <div class="col-sm-9">
                                                <select data-width="92%" class=" form-control form-control-sm" id="idKondisiDinding" name="idKondisiDinding" >
                                                    <option value="" selected>-Pilih Kondisi Dinding- </option> 
                                                    <option value="Baik" >Baik</option> 
                                                    <option value="Rusak Ringan" >Rusak Ringan</option> 
                                                    <option value="Rusak Sedang">Rusak Sedang</option> 
                                                    <option value="Rusak Berat">Rusak Berat</option> 
                                                </select>
                                                </div>
                                            `)
        } else {
            kondisi.empty();
        }
    });

    $(document).on("click",".clikphoto1",function(event){

    $("input[id='foto1']").click();
    })

    $(document).on("click",".clikphoto2",function(event){
        
        $("input[id='foto2']").click();
    })
    $(document).on("click",".clikphoto3",function(event){
        
        $("input[id='foto3']").click();
    })
    $(document).on("click",".clikphoto4",function(event){
        
        $("input[id='foto4']").click();
    })

    function encodeImageFileAsURL(element) {
            var id = element.id;
            if (!element.files || !element.files[0]) {
                return;
            }

            var previewUrl = URL.createObjectURL(element.files[0]);
            if(id=='foto1') {
                outputgambar.src=previewUrl;  
            } else if (id=='foto2') {
                outputgambar2.src=previewUrl;  
            } else if (id=='foto3') {
                outputgambar3.src=previewUrl;  
            } else if (id=='foto4') {
                outputgambar4.src=previewUrl;  
            } 

            

    }

    
    function openZoom(src) {

        const img = document.getElementById('zoomedImg');
        const overlay = document.getElementById('zoomOverlay');

        if(!img || !overlay){
            console.error('zoomedImg atau zoomOverlay tidak ditemukan');
            return;
        }

        img.src = src;
        overlay.classList.add('active');
    }


    function closeZoom() {
        document.getElementById('zoomOverlay').classList.remove('active');
    }

  
  
</script>
