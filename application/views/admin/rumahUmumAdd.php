<?php $this->load->view('_partials/map_assets'); ?>

<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css') ?>">

<div class="main-panel">
    <div class="content rumah-form-page">
        <div class="container-fluid">
            <section class="rumah-form-hero">
                <div class="rumah-form-title">
                    <span class="rumah-form-title-icon"><i class="la la-home" aria-hidden="true"></i></span>
                    <div>
                        <span class="rumah-form-eyebrow">Rumah Umum &middot; Kabupaten Kampar</span>
                        <h1>Tambah Rumah Umum</h1>
                        <p>Lengkapi identitas rumah dan data kelayakan.</p>
                    </div>
                </div>
                <div class="rumah-form-meta">
                    <span class="rumah-form-chip"><i class="la la-image" aria-hidden="true"></i> 4 foto wajib</span>
                    <span class="rumah-form-chip"><i class="la la-map-marker" aria-hidden="true"></i> Klik peta untuk menentukan lokasi</span>
                </div>
            </section>

            <form id="idDataRumah" enctype="multipart/form-data">
<div class="row rumah-form-media">

    <div class="col-md-6">
        <div class="modern-card">
            
            <div class="modern-card-header">
                <i class="la la-camera" aria-hidden="true"></i> <h2>Foto Rumah</h2>
                <button type="button" class="rumah-form-photo-action" data-toggle="modal" data-target="#modalUpdatePhoto">Pilih Foto</button>
            </div>

            <div class="modern-card-body">

                <!-- carousel lama -->
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                    <div id="slidenya">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <img class="d-block w-100 clikphoto1" id="outputgambar" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Foto rumah 1">
                            </div>

                            <div class="carousel-item">
                            <img class="d-block w-100 clikphoto1" id="outputgambar2" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Foto rumah 2">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 clikphoto1" id="outputgambar3" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Foto rumah 3">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 clikphoto1" id="outputgambar4" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Foto rumah 4">
                            </div>

                        </div>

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
        </div>
    </div>

    <div class="col-md-6">
        <div class="modern-card">
            <div class="modern-card-header">
                <i class="la la-map-marker" aria-hidden="true"></i> <h2>Lokasi Rumah</h2>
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
        <i class="la la-home" aria-hidden="true"></i> <h2>Data Rumah</h2>
    </div>

    <div class="modern-card-body">

        <div class="row register-form mx-2">
 <!-- LEFT -->
                    <div class="col-md-6">
                        

                            <h3 class="rumah-form-subheading">Identitas &amp; Alamat</h3>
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
                                <select data-width="100%" class="akses form-control form-control-sm" id="idKec" name="idKec">
                                    
                                </select>
                            
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                <div class="col-sm-8">
                                <select data-width="100%" class="akses form-control form-control-sm" id="idDesa" name="idDesa">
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
                            <h3 class="rumah-form-subheading">Bangunan</h3>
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

                        <h3 class="rumah-form-subheading">Penghuni &amp; Koordinat</h3>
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
                        <h3 class="rumah-form-subheading">Material &amp; Penilaian</h3>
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
    </div>
</div>
</form>

            <section class="modern-card rumah-form-actions" aria-label="Aksi tambah rumah">
                <button type="button" class="button-edit btn rumah-form-button" id="btnTambah">
                    <i class="fa fa-save" aria-hidden="true"></i> Simpan
                </button>
            </section>
        </div>
    </div>
</div>

<div class="modal fade rumah-form-photo-modal" id="modalUpdatePhoto" tabindex="-1" role="dialog" aria-labelledby="rumah-photo-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <form id="formUploadFoto" class="modal-content" enctype="multipart/form-data">
            <div class="modal-header" id="layak">
                <h2 class="modal-title judulRumah" id="rumah-photo-title"><i class="la la-upload mr-2" aria-hidden="true"></i> Unggah Foto Rumah</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php for ($number = 1; $number <= 4; $number++): ?>
                    <div class="form-group row">
                        <label for="foto<?= $number ?>" class="col-sm-3 col-form-label">Foto <?= $number ?></label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control-file" id="foto<?= $number ?>" name="foto<?= $number ?>" accept="image/*" onchange="encodeImageFileAsURL(this)">
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-dismiss="modal" id="btnUpload">
                    <i class="la la-check mr-1" aria-hidden="true"></i> Selesai
                </button>
            </div>
        </form>
    </div>
</div>

<script>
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
            confirmButtonColor: "#c2410c"
        });
    }
   
    function initMap() {
        const map = PerkimMap.satellite('map');
        PerkimMap.bindLocation(map, null, { editable: true });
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
