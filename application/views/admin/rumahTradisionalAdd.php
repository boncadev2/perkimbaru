<?php
if (!$this->session->userdata('isLogin')) {
    redirect('web');
}

$this->load->view('_partials/map_assets');
?>

<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css') ?>">

<div class="main-panel">
    <div class="content rumah-form-page">
        <div class="container-fluid">
            <section class="rumah-form-hero">
                <div class="rumah-form-title">
                    <span class="rumah-form-title-icon"><i class="la la-home" aria-hidden="true"></i></span>
                    <div>
                        <span class="rumah-form-eyebrow">Rumah Tradisional &middot; Kabupaten Kampar</span>
                        <h1>Tambah Rumah Tradisional</h1>
                        <p>Lengkapi identitas, jenis rumah, dan penilaian kelayakan.</p>
                    </div>
                </div>
                <div class="rumah-form-meta">
                    <span class="rumah-form-chip"><i class="la la-image" aria-hidden="true"></i> 4 foto wajib</span>
                    <span class="rumah-form-chip"><i class="la la-map-marker" aria-hidden="true"></i> Klik peta untuk menentukan lokasi</span>
                </div>
            </section>

            <form id="idDataRumah" enctype="multipart/form-data">
                <?php $this->load->view('admin/_rumahTradisionalMedia', ['traditionalHouse' => null]); ?>

                <section class="modern-card">
                    <header class="modern-card-header">
                        <i class="la la-home" aria-hidden="true"></i> <h2>Data Rumah</h2>
                    </header>
                    <div class="modern-card-body">
                        <div class="row register-form mx-2">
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
                                            <input type="number" class="form-control" id="idNik" placeholder="Nik"  name="idNik">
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
                                            <select data-width="100%" class="akses form-control form-control-sm" id="idKec" name="idKec" >

                                            </select>

                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="100%" class="akses form-control form-control-sm " id="idDesa" name="idDesa"  >
                                            </select>

                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idRt" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"    class="form-control" id="idRt"  name="idRt" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRw"  name="idRw" >
                                            </div>
                                        </div>

                                        <h3 class="rumah-form-subheading">Bangunan &amp; Cagar Budaya</h3>
                                        <div class="form-group row">
                                            <label for="idCagar" class="col-sm-4 col-form-label">No Cagar Budaya</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idCagar"  name="idCagar">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idTahun" class="col-sm-4 col-form-label">Tahun </label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idTahun"  name="idTahun">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" >
                                                <option value="" disabled selected >- Pilih Jenis Rumah -</option>
                                                <?php if (cekAkses(11, 'is_create')): ?><option value="Lontiok">Lontiok</option><?php endif; ?>
                                                <?php if (cekAkses([12, 16], 'is_create')): ?><option value="Pabung 5">Pabung 5</option><?php endif; ?>
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Kontruksi</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi"  >
                                            <option value="" disabled selected >- Pilih Jenis Kontruksi -</option>
                                            <option value="Papan">Papan</option>
                                            <option value="Campuran">Campuran</option>
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKeaslian" class="col-sm-4 col-form-label">Keaslian</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKeaslian" name="idKeaslian"  >
                                                <option value="" disabled selected >- Pilih Keaslian -</option>
                                                <option value="Asli">Asli</option>
                                                <option value="Renovasi">Renovasi</option>
                                                <option value="Revitalisasi">Revitalisasi</option>
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-4 col-form-label">Perkiraan Luas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLuas"  name="idLuas" >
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
                                        <h3 class="rumah-form-subheading">Penghuni</h3>
                                        <div class="form-group row">
                                            <label for="idJumlahKK" class="col-sm-4 col-form-label">Jml KK / Jiwa</label>
                                            <div class="col-sm-4">
                                                <input type="number"  class="form-control" id="idJumlahKK"  name="idJumlahKK" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"  class="form-control" id="idJumlahJiwa"  name="idJumlahJiwa" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="dtks" class="col-sm-4 col-form-label">DTKS</label>
                                            <div class="col-sm-8">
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

                                </div>

                                <div class="col-md-6">

                                        <h3 class="rumah-form-subheading">Koordinat</h3>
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
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai"  >
                                            <option value="" disabled selected>- Pilih Lantai -</option>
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
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idDinding" name="idDinding" >
                                            <option value="" disabled selected>- Pilih Dinding -</option>
                                                <option value="Tembok Bata">Tembok Bata</option>
                                                <option value="Cor">Cor</option>
                                                <option value="Sasak">Sasak</option>
                                                <option value="Papan">Papan</option>
                                                <option value="Anyaman Bambu">Anyaman Bambu</option>
                                                <option value="riplek/Sejenisnya">riplek/Sejenisnya</option>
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
                                                <option value="" selected>-pilih pondasi-</option>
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
                                            <option value="" selected>-pilih tiang-</option>
                                                <option value="Baik"> Baik</option>
                                                <option value="Patah">Patah</option>
                                                <option value="Keropos">Keropos</option>
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idBalok" class="col-sm-3 col-form-label">Balok</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idBalok" name="idBalok" >
                                                <option value="" selected>-pilih balok-</option>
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


                                        <!-- // -->
                                        </div>
                                        <div class="form-group row">
                                            <label for="catatan" class="col-sm-3 col-form-label">Catatan</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="catatan"  name="catatan" >
                                            </div>
                                        </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="modern-card rumah-form-actions" aria-label="Aksi tambah rumah">
                    <button type="submit" class="btn rumah-form-button" id="btnTambah">
                        <i class="fa fa-save" aria-hidden="true"></i> Simpan
                    </button>
                </section>
            </form>
        </div>
    </div>
</div>

<div class="modal fade rumah-form-photo-modal" id="modalUpdatePhoto" tabindex="-1" role="dialog" aria-labelledby="rumah-photo-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="rumah-photo-title"><i class="la la-upload mr-2" aria-hidden="true"></i> Unggah Foto Rumah</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <?php for ($number = 1; $number <= 4; $number++): ?>
                    <div class="form-group row">
                        <label for="foto<?= $number ?>" class="col-sm-3 col-form-label">Foto <?= $number ?></label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control-file" id="foto<?= $number ?>" name="foto<?= $number ?>"
                                form="idDataRumah" accept="image/*" data-preview="outputgambar<?= $number === 1 ? '' : $number ?>">
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-dismiss="modal" id="btnUpload"><i class="la la-check mr-1" aria-hidden="true"></i> Selesai</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('#modalUpdatePhoto').on('change', 'input[type=file]', function () {
        const photo = document.getElementById(this.dataset.preview);
        if (photo.src.startsWith('blob:')) URL.revokeObjectURL(photo.src);
        photo.src = this.files[0] ? URL.createObjectURL(this.files[0]) : photo.dataset.fallback;
    });


    function initMap() {
        const map = PerkimMap.satellite('map');
        PerkimMap.bindLocation(map, null, { editable: true, longitude: 'lng' });
    }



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


    $(document).on("submit","#idDataRumah",function(event){
        event.preventDefault();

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
        const idKeaslian = $('#idKeaslian').val();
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
        var idKeamanan = $('#idKeamanan').val();

        var foto641 = $('#foto1').val().length;
        var foto642 = $('#foto2').val().length;
        var foto643 = $('#foto3').val().length;
        var foto644 = $('#foto4').val().length;

        
        if (idKeaslian == null ) {				
            showError("keaslian masih kosong")
            return false;
        }


        if (idLuas == 0 ) {				
            showError("luas masih kosong")
            return false;
        }
        if (idKondisi == null ) {				
                showError("konsisi masih kosong")
                return false;
        }
        if (idLahan == null ) {				
                showError()
                return false;
        }
        if (idKepemilikan == null ) {				
                showError("lahan masih kosong")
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
            showError("lng masih kosong")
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
        if (foto641 == 0 ) {				
                showError("foto 1 masih kosong")
                return false;
        }
        if (foto642 == 0 ) {				
                showError("foto 2 masih kosong")
                return false;
        }
        if (foto643 == 0 ) {				
                showError("foto 3 masih kosong")
                return false;
        }
        if (foto644 == 0 ) {				
                showError("foto 4 masih kosong")
                return false;
        }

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



        // });
        $.ajax({
                url: '<?= base_url('rumahTradisional/postRumahTradisional') ?>',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',

                beforeSend: function () {

                    $('#btnTambah')
                        .prop('disabled', true)
                        .html(`
                            <i class="fa fa-spinner fa-spin"></i>
                            Menyimpan...
                        `);

                }

            })
            .done(function(resp){

                if(resp.success){

                    Swal.fire({
                        title: 'Berhasil',
                        text: resp.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    setTimeout(function(){
                        location.href = '<?=base_url('rumahTradisional')?>';
                    },1500);

                }else{

                    Swal.fire({
                        icon:'warning',
                        title:'Peringatan',
                        text:resp.message
                    });
                }

            })
            .fail(function(xhr, status, error){

                console.log(xhr.responseText);

                Swal.fire({
                    icon:'error',
                    title:'Terjadi Kesalahan',
                    text:'Gagal menyimpan data. Silakan coba lagi.'
                });

            })
            .always(function(){

                $('#btnTambah')
                    .prop('disabled', false)
                    .html(`
                        <i class="fa fa-save"></i>
                        Simpan
                    `);

            });


    });

    
</script>

