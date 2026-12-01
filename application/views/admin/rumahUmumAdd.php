<script src="https://maps.googleapis.com/maps/api/js"></script>  

<style>
    .rumah-add-page {
        color: #18212f;
    }

    .rumah-add-hero {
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

    .rumah-add-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .rumah-add-title-icon {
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

    .rumah-add-title h5 {
        margin: 0;
        color: #111827;
        font-size: 22px;
        font-weight: 800;
    }

    .rumah-add-title p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .rumah-add-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .rumah-add-chip {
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

    .rumah-add-page .page-header {
        background: transparent;
        padding: 0;
        border-radius: 0;
        box-shadow: none;
    }

    .rumah-add-page .modern-card {
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .rumah-add-page .modern-card-header {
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

    .rumah-add-page .modern-card-body {
        padding: 18px;
    }

    .rumah-add-page .form-group {
        margin-bottom: 10px !important;
    }

    .rumah-add-page label {
        color: #475569;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 0;
    }

    .rumah-add-page .form-control,
    .rumah-add-page .select2-selection {
        min-height: 38px !important;
        height: 38px !important;
        border-radius: 8px !important;
        border: 1px solid #d7e0ea !important;
        color: #1f2937 !important;
        font-size: 13px !important;
    }

    .rumah-add-page .select2-selection__rendered {
        line-height: 36px !important;
    }

    .rumah-add-page .select2-selection__arrow {
        height: 36px !important;
    }

    .rumah-add-page .carousel-inner img {
        width: 100%;
        height: 360px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        border: 1px solid #e2e8f0;
    }

    .rumah-add-page #map {
        height: 360px !important;
        width: 100%;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .rumah-add-page .action-area {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin: 18px 0 0;
    }

    .rumah-add-page .button-edit,
    .rumah-add-page #btnUpload {
        border-radius: 8px;
        padding: 10px 15px;
        font-weight: 800;
        border: 1px solid transparent;
        box-shadow: none;
        background: #1769aa;
        color: #ffffff;
    }

    .rumah-add-modal .modal-content {
        border: 0;
        border-radius: 8px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, .22);
    }

    .rumah-add-modal .modal-header {
        background: #243447;
        color: #ffffff;
        border-bottom: 0;
        border-radius: 8px 8px 0 0;
    }

    .rumah-add-modal .modal-title {
        font-size: 16px;
        font-weight: 800;
    }

    .rumah-add-modal .close {
        color: #ffffff;
        opacity: .9;
    }

    @media(max-width: 768px) {
        .rumah-add-hero,
        .rumah-add-page .action-area {
            align-items: stretch;
            flex-direction: column;
        }

        .rumah-add-meta {
            justify-content: flex-start;
        }

        .rumah-add-page .carousel-inner img,
        .rumah-add-page #map {
            height: 260px !important;
        }
    }
</style>

<div class="main-panel">
		<div class="content rumah-add-page">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                    <section class="rumah-add-hero">
                        <div class="rumah-add-title">
                            <span class="rumah-add-title-icon"><i class="la la-home"></i></span>
                            <div>
                                <h5>Tambah Rumah Umum</h5>
                                <p>Lengkapi identitas rumah, lokasi, foto, dan parameter kelayakan.</p>
                            </div>
                        </div>
                        <div class="rumah-add-meta">
                            <span class="rumah-add-chip"><i class="la la-image"></i> 4 foto wajib</span>
                            <span class="rumah-add-chip"><i class="la la-map-marker"></i> Klik peta untuk lokasi</span>
                        </div>
                    </section>

				<div class="row">
                <div class="col-12  mt-4">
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
                                <img class="d-block w-100 clikphoto1" id="outputgambar" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                            </div>

                            <div class="carousel-item">
                            <img class="d-block w-100 clikphoto1" id="outputgambar2" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 clikphoto1" id="outputgambar3" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 clikphoto1" id="outputgambar4" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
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

        <div class="row register-form">
 <!-- LEFT -->
                    <div class="col-md-6">
                        

                            <div class="form-group row">
                                <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                <div class="col-sm-8">
                                <input type="text" class="form-control" id="idNamaPemilik" placeholder="Nama Pemilik"  name="idNamaPemilik" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                                <div class="col-sm-8">
                                <input type="number" class="form-control" id="idNik" placeholder="NIK" maxlength="10" name="idNik">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                <div class="col-sm-8">
                                <input type="text" class="form-control" id="idAlamat" placeholder="Alamat"  name="idAlamat">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                <div class="col-sm-8">
                                <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" >
                                    
                                </select>
                            
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                <div class="col-sm-8">
                                <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa"  >
                                    <!-- <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option>  -->
                                </select>
                            
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                <div class="col-sm-4">
                                    <input type="number"   class="form-control" id="idRt"  name="idRt" >
                                </div>
                                <div class="col-sm-4">
                                    <input type="number"   class="form-control" id="idRw"  name="idRw" >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="idImb" class="col-sm-4 col-form-label">No IMB/PBG</label>
                                <div class="col-sm-8">
                                <input type="number" class="form-control" id="idImb"  name="idImb">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="idSlf" class="col-sm-4 col-form-label">SLF </label>
                                <div class="col-sm-8">
                                <input type="number" class="form-control" id="idSlf"  name="idSlf">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                                <div class="col-sm-8">
                                <select data-width="92%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" >
                                    <option value="" disabled selected>- Pilih Jenis Rumah -</option> 
                                    <option value="Tapak">Tapak</option> 
                                    <option value="Panggung">Panggung</option> 
                                </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Kontruksi</label>
                                <div class="col-sm-8">
                                <select data-width="92%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi"  >
                                <option value="" disabled selected >- Pilih Jenis Kontruksi -</option> 
                                    <option value="Non">Non</option> 
                                    <option value="Semi">Semi</option> 
                                    <option value="Permanen">Permanen</option> 
                                </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idHunian" class="col-sm-4 col-form-label">Jenis Hunian</label>
                                <div class="col-sm-8">
                                <select data-width="92%" class="akses form-control form-control-sm" id="idHunian" name="idHunian"  >
                                <option value="" disabled selected >- Pilih Jenis Hunian -</option> 
                                    <option value="Tunggal">Tunggal</option> 
                                    <option value="Kopel">Kopel</option> 
                                    <option value="Deret">Deret</option> 
                                </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idLuas" class="col-sm-4 col-form-label">Perkiraan Luas (M2)</label>
                                <div class="col-sm-8">
                                <input type="number" class="form-control" id="idLuas"  name="idLuas" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idKondisi" class="col-sm-4 col-form-label">Kondisi Rumah</label>
                                <div class="col-sm-8">
                                <select data-width="92%" class="akses form-control form-control-sm" id="idKondisi" name="idKondisi"  >
                                <option value="" disabled selected >- Pilih Kondisi Rumah -</option> 
                                    <option value="Baik">Baik</option> 
                                    <option value="Rusak Ringan">Rusak Ringan</option> 
                                    <option value="Rusak">Rusak</option> 
                                </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idLahan" class="col-sm-4 col-form-label">Letak Lahan</label>
                                <div class="col-sm-8">
                                <select data-width="92%" class="akses form-control form-control-sm" id="idLahan" name="idLahan"  >
                                <option value="" disabled selected >- Pilih Letak Lahan -</option> 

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
                                <select data-width="92%" class="akses form-control form-control-sm" id="idKepemilikan" name="idKepemilikan"  >
                                <option value="" disabled selected >- Pilih Kepemilikan -</option> 
                                    <option value="Sendiri">Sendiri</option> 
                                    <option value="Sewa">Sewa</option> 
                                    <option value="Lain-lain">Lain-lain</option> 
                                </select>
                                </div>
                            </div>
                            
                    </div>  
 <!-- RIGHT -->
                    <div class="col-md-6">

                        <div class="form-group row">
                            <label for="idDeliniasi" class="col-sm-3 col-form-label">Jml KK / Jiwa</label>
                            <div class="col-sm-5">
                                <input type="number"   class="form-control" id="idJumlahKK"  name="idJumlahKK" >
                            </div>
                            <div class="col-sm-4">
                                <input type="number"  class="form-control" id="idJumlahJiwa"  name="idJumlahJiwa" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lat" class="col-sm-3 col-form-label">No KK</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" id="no_kk"  name="no_kk" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="idAirMinum" class="col-sm-3 col-form-label">DTKS</label>
                            <div class="col-sm-9">
                            <select data-width="92%" class=" form-control form-control-sm" id="dtks" name="dtks" >
                                <option value="" disabled selected>- Pilih DTKS -</option> 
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
                            <label for="lat" class="col-sm-3 col-form-label">Lat</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" id="lat"  name="lat" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lng" class="col-sm-3 col-form-label">Lng</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control"  id="lng"  name="lng" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="idAtap" class="col-sm-3 col-form-label">Atap </label>
                            <div class="col-sm-9">
                            <select data-width="92%" class=" form-control form-control-sm" id="idAtap" name="idAtap" >
                                <option value="" disabled selected>- Pilih Atap -</option>                             
                                <option value="Beton" >Beton</option> 
                                <option value="Genteng" >genteng</option> 
                                <option value="Seng">seng</option> 
                                <option value="Sirap">sirap</option> 
                                <option value="Asbes">asbes</option> 
                                <option value="Bambu">bambu</option> 
                                <option value="Ijuk">ijuk</option> 
                                <option value="rumbia">Rumbia</option> 
                            </select>
                            </div>
                        </div>
                        <div class="form-group row kondisiAtap">

                        </div>
                        <div class="form-group row">
                            <label for="idLantai" class="col-sm-3 col-form-label">Lantai</label>
                            <div class="col-sm-9">
                            <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai"  >
                            <option value="" disabled selected>- Pilih Lantai -</option>   
                                <option value="Granit" >Granit</option> 
                                <option value="Keramik">Keramik</option> 
                                <option value="Ubin">Ubin</option> 
                                <option value="Semen">Semen</option> 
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
                            <select data-width="92%" class="akses form-control form-control-sm" id="idDinding" name="idDinding" >
                            <option value="" disabled selected>- Pilih Dinding -</option>   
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
                            <select data-width="92%" class=" form-control form-control-sm" id="idPondasi" name="idPondasi" >
                                <option value="" selected>-Pilih Pondasi</option> 
                                <option value="Baik"> Baik</option> 
                                <option value="Patah">Patah</option> 
                                <option value="Amblas">Amblas</option> 
                            </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="idTiang" class="col-sm-3 col-form-label">Tiang</label>
                            <div class="col-sm-9">
                            <select data-width="92%" class=" form-control form-control-sm" id="idTiang" name="idTiang" >
                            <option value="" selected>-Pilih Tiang-</option> 
                                <option value="Baik">Baik</option> 
                                <option value="Patah">Patah</option> 
                                <option value="Keropos">Keropos</option> 
                            </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="idBalok" class="col-sm-3 col-form-label">Balok</label>
                            <div class="col-sm-9">
                            <select data-width="92%" class=" form-control form-control-sm" id="idBalok" name="idBalok" >
                                <option value="" selected>-Pilih Balok-</option> 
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
                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungLuas" name="idHitungLuas" >
                            <option value="" disabled selected>- Pilih Luas Bangunan -</option>   
                                <option value="0">&gt; 7.2 M2/Orang</option> 
                                <option value="1">&lt; 7.2 M2/Orang</option> 
                            </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="idHitungSinitasi" class="col-sm-3 col-form-label">Sanitasi</label>
                            <div class="col-sm-9">
                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungSinitasi" name="idHitungSinitasi" >
                            <option value="" disabled selected>- Pilih Sinitasi -</option>   
                                <option value="0">Memiliki Septik Tank</option> 
                                <option value="1">Tidak Memiliki Septik Tank</option> 
                            </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="idAirMinum" class="col-sm-3 col-form-label">Air Minum</label>
                            <div class="col-sm-9">
                            <select data-width="92%" class=" form-control form-control-sm" id="idAirMinum" name="idAirMinum" >
                            <option value="" disabled selected>- Pilih Air Minum -</option>   
                                <option value="0">Memiliki Sumber Air Layak Minum</option> 
                                <option value="1">Tidak Memiliki Sumber Air Layak Minum</option> 
                            </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="statas" class="col-sm-3 col-form-label">Catatan</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" id="catatan"  name="catatan">
                            </div>
                        </div>

                        
                        </div>
                    </div>
             </form> 

        
    

    </div>

    

</div>
							
        <div class="action-area">


            <button
                type="submit"
                class="button-edit btn btn-danger"
                id="btnTambah">
                <i class="fa fa-save"></i>
                Simpan
            </button>

        </div>                
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
</div>
</div>
<!-- Modal -->
 <div class="modal fade rumah-add-modal" id="modalUpdatePhoto"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header" id="layak">
					<h6 class="modal-title judulRumah"><i class="la la-upload mr-2"></i>Upload Foto Rumah</h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">

            <div class="col-md-12">
                            <form id="formUploadFoto"  enctype="multipart/form-data">
                            <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 1</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" >
                                                
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 2</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto2" name="foto2"  onchange="encodeImageFileAsURL(this)" >
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 3</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto3" name="foto3"  onchange="encodeImageFileAsURL(this)" >
                                                
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 4</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto4" name="foto4"  onchange="encodeImageFileAsURL(this)" >
                                               
                                                </div>
                                            </div>
                                        </div>
                          </div>  

            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-light" data-dismiss="modal" id="btnBatalUpload"  value=''>Batal</button> -->
                <button type="button" class="btn" data-dismiss="modal"  id="btnUpload"  value=''><i class="la la-check mr-1"></i> Selesai</button>
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->

<script>
    var marker;
    $(document).ready(()=>{
        initMap();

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
            
    });

    $(document).on("click",".clikphoto1",function(event){
        $('#modalUpdatePhoto').modal('show');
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

    function showError(text) {
        Swal.fire({
            icon: "error",
            text: text || "Lengkapi data wajib terlebih dahulu.",
            confirmButtonColor: "#1769aa"
        });
    }
   
    function initMap() {
        var myLatlng = new google.maps.LatLng(0.34175354960496535, 101.02739911929599);
        let myStyles = [
            {
                featureType: "road",
                elementType: "labels",
                stylers: [
                    { visibility: "off" }
                ]
            }
        ];

        let mapOptions = {
            center:myLatlng,
            mapTypeControl: false,
            navigationControl: true,
            scrollwheel: true,
            zoom: 13,
            streetViewControl: false,
            styles: myStyles,
            mapTypeId: "satellite"
        }
        map = new google.maps.Map(document.getElementById("map"), mapOptions);
    
        google.maps.event.addListener(map, 'click', function(event) {
        
            placeMarker(map, event.latLng);
        });

    }

    function placeMarker(map, location) {

        if( marker ){
        // pindahkan marker
        marker.setPosition(location);
        } else {
        // buat marker baru
        marker = new google.maps.Marker({
            position: location,
            map: map
        });
        }

        $('#lat').val(location.lat());
        $('#lng').val(location.lng());

    //ghaisan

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
                                       
                                                <option value="" selected disabled>-Pilih Kondisi Atap- </option> 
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
        if(status=='Keramik' || status=='Granit' || status=='Ubin' || status=='Semen' || status=='Kayu'  ) {
        
            kondisi.empty();
            kondisi.append(`
                                                <label for="idKondisiLantai" class="col-sm-3 col-form-label">Kondisi Lantai </label>
                                                <div class="col-sm-9">
                                                <select data-width="92%" class=" form-control form-control-sm" id="idKondisiLantai" name="idKondisiLantai" >
                
                                                    <option value="" selected disabled>-Pilih Kondisi Lantai </option> 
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
                                              
                                                    <option value="" selected disabled>-Pilih Kondisi Dinding- </option> 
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


    $(document).on("click","#btnTambah",function(event){
        event.preventDefault();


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


        var foto641 = $('#foto1').val().length;
        var foto642 = $('#foto2').val().length;
        var foto643 = $('#foto3').val().length;
        var foto644 = $('#foto4').val().length;

        if (idNamaPemilik == 0 ) {				
            showError("Nama pemilik masih kosong.")
            return false;
        }
        if (idNik == 0 ) {				
            showError("NIK masih kosong.")
            return false;
        }
        if (idAlamat == 0 ) {				
            showError("Alamat masih kosong.")
            return false;
        }

        if(idKec==null) {
            showError("Kecamatan belum dipilih.")
            return false;
        }

        if(idDesa==null) {
            showError("Desa belum dipilih.")
            return false;
        }

        if (idRt == 0 ) {				
            showError("RT masih kosong.")
            return false;
        }
        if (idRw == 0 ) {				
            showError("RW masih kosong.")
            return false;
        }

        if (idJenisRumah == null ) {				
            showError("Jenis rumah belum dipilih.")
            return false;
        }
        if (idKontruksi == null ) {				
            showError("Jenis konstruksi belum dipilih.")
            return false;
        }
        if (idHunian == null ) {				
            showError("Jenis hunian belum dipilih.")
            return false;
        }


        if (idLuas == 0 ) {				
            showError("Perkiraan luas masih kosong.")
            return false;
        }
        if (idKondisi == null ) {				
                showError("Kondisi rumah belum dipilih.")
                return false;
        }
        if (idLahan == null ) {				
                showError("Letak lahan belum dipilih.")
                return false;
        }
        if (idKepemilikan == null ) {				
                showError("Kepemilikan belum dipilih.")
                return false;
        }

        if (idJumlahKK == 0 ) {				
            showError("Jumlah KK masih kosong.")
            return false;
        }
        if (idJumlahJiwa == 0 ) {				
            showError("Jumlah jiwa masih kosong.")
            return false;
        }
        if (lat == 0 ) {				
            showError("Titik lokasi belum dipilih di peta.")
            return false;
        }
        if (lng == 0 ) {				
            showError("Titik lokasi belum dipilih di peta.")
            return false;
        }

        if (idAtap == null ) {				
                showError("Jenis atap belum dipilih.")
                return false;
        }
        if (idLantai == null ) {				
                showError("Jenis lantai belum dipilih.")
                return false;
        }
        if (idDinding == null ) {				
                showError("Jenis dinding belum dipilih.")
                return false;
        }

        if (idHitungLuas == null ) {				
                showError("Parameter luas bangunan belum dipilih.")
                return false;
        }
        if (idHitungSinitasi == null ) {				
                showError("Parameter sanitasi belum dipilih.")
                return false;
        }
        if (idAirMinum == null ) {				
                showError("Parameter air minum belum dipilih.")
                return false;
        }
        if (foto641 == 0 ) {				
                showError("Foto 1 wajib diunggah.")
                return false;
        }
        if (foto642 == 0 ) {				
                showError("Foto 2 wajib diunggah.")
                return false;
        }
        if (foto643 == 0 ) {				
                showError("Foto 3 wajib diunggah.")
                return false;
        }
        if (foto644 == 0 ) {				
                showError("Foto 4 wajib diunggah.")
                return false;
        }

        if(idAtap=='Beton' || idAtap=='Genteng' || idAtap=='Seng' ) {
            
            var idKondisiAtap = $('#idKondisiAtap').val().length;
            if (idKondisiAtap == 0 ) {				
                showError("isi kondisi Atap")
                return false;
            }
        }

        if(idLantai=='Keramik' || idLantai=='Granit' || idLantai=='Ubin' || idLantai=='Semen' || idLantai=='Kayu' ) {
            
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


        var data = new FormData($('#idDataRumah')[0]);

        if ($('#foto1')[0].files.length > 0) {
            data.append('foto1', $('#foto1')[0].files[0]);
        }
        if ($('#foto2')[0].files.length > 0) {
             data.append('foto2', $('#foto2')[0].files[0]);
        }
      
        if ($('#foto3')[0].files.length > 0) {
            data.append('foto3', $('#foto3')[0].files[0]);
        }
      
        if ($('#foto4')[0].files.length > 0) {
            data.append('foto4', $('#foto4')[0].files[0]);
        }
      
      
      

 
        $.ajax({
            url: '<?= base_url('rumahUmum/postRumahUmum') ?>',
            method: 'POST',
            data: data,
            processData:false,
            contentType:false,
            dataType:'json',

            beforeSend: function () {

                $("#btnTambah").prop('disabled', true);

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

                location.href = '<?=base_url('rumahUmum')?>';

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

            $("#btnTambah").prop('disabled', false);
            
            $('.button-edit')
                .removeClass('btn-danger')
                .addClass('btn-primary')
                .html('<i class="fa fa-save"></i> Simpan');

        });

        

    });
</script>
