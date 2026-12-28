
<link rel="stylesheet" href="http://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="http://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>

<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
     <form id="formpenanganan" enctype="multipart/form-data">
     <form id="formKumuh" enctype="multipart/form-data">
		<div class="content rumah-form-page permukiman-ui">
			<div class="container-fluid">
				 <div class="page-header mb-4">

				<?php $this->load->view('_partials/permukiman_hero', [

				    'title' => 'Realisasi Penanganan Kawasan Kumuh Kabupaten Kampar',

				    'icon' => 'la-wrench',

				]); ?>

				<div class="row">
                <div class="col-12 mt-4">

<div class="row mb-4">

    <div class="col-md-6">

<div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-camera" aria-hidden="true"></i><h2>Foto Sebelum</h2>
                    </div>

            <div class="card-body p-2">

<div id="carouselExampleControls" class="carousel slide permukiman-media" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                            <div class="carousel-inner" >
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

                                                    <img class="d-block w-100 " id="outputgambar"  src="<?=$imgSrc?>" width="500" height="350" alt="First slide">
                                                    <input type="file" id="foto1" name="foto1" nam="foto1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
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
                                                    <img class="d-block w-100 "  id="outputgambar2" src="<?=$imgSrc2?>" width="500" height="350" alt="Second slide">
                                                    <input type="file" id="foto2" name="foto2" nam="foto2" style="display: none;" onchange="encodeImageFileAsURL(this)" />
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
                                                    <img class="d-block w-100 "  id="outputgambar3" src="<?=$imgSrc3?>" width="500" height="350" alt="Third slide">
                                                    <input type="file" id="foto3" name="foto3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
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
                                                    <img class="d-block w-100 "  id="outputgambar4" src="<?=$imgSrc4?>" width="500" height="350" alt="Third slide">
                                                    <input type="file" id="foto4" nam="foto4" style="display: none;" onchange="encodeImageFileAsURL(this)" />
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
                        <i class="la la-camera" aria-hidden="true"></i><h2>Foto Sesudah</h2>
                    </div>

            <div class="card-body p-2">
                
          

<div id="sesudah" class="carousel slide permukiman-media" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                        <?php
                                                        $fotoPath = 'apigis/images/' . $rumah[0]->fotobaru1;
                                                        $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                        
                                                        if (file_exists($fullPath) && !empty($rumah[0]->fotobaru1)) {
                                                            $imgSrc5 = base_url($fotoPath);
                                                        } else {
                                                            $imgSrc5 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                        }
                                                    ?>
                                                        <img class="d-block w-100" id="outputgambarbaru" src="<?=$imgSrc5?>" width="500" height="350" alt="First slide">
                                                        <input type="file" id="fotobaru1" name="fotobaru1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                    <?php
                                                        $fotoPath = 'apigis/images/' . $rumah[0]->fotobaru2;
                                                        $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                        
                                                        if (file_exists($fullPath) && !empty($rumah[0]->fotobaru2)) {
                                                            $imgSrc6 = base_url($fotoPath);
                                                        } else {
                                                            $imgSrc6 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                        }
                                                    ?>
                                                        <img class="d-block w-100" id="outputgambarbaru2" src="<?=$imgSrc6?>"  width="500" height="350" alt="Second slide">
                                                        <input type="file" id="fotobaru2" name="fotobaru2" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                        <?php
                                                        $fotoPath = 'apigis/images/' . $rumah[0]->fotobaru3;
                                                        $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                        
                                                        if (file_exists($fullPath) && !empty($rumah[0]->fotobaru3)) {
                                                            $imgSrc7 = base_url($fotoPath);
                                                        } else {
                                                            $imgSrc7 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                        }
                                                    ?>
                                                        <img class="d-block w-100" id="outputgambarbaru3" src="<?=$imgSrc7?>"  width="500" height="350" alt="Third slide">
                                                        <input type="file" id="fotobaru3" name="fotobaru3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">

                                                     <?php
                                                        $fotoPath = 'apigis/images/' . $rumah[0]->fotobaru4;
                                                        $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                        
                                                        if (file_exists($fullPath) && !empty($rumah[0]->fotobaru4)) {
                                                            $imgSrc8 = base_url($fotoPath);
                                                        } else {
                                                            $imgSrc8 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                        }
                                                    ?>
   
                                                        <img class="d-block w-100" id="outputgambarbaru4" src="<?=$imgSrc8?>"  width="500" height="350" alt="Third slide">
                                                        <input type="file" id="fotobaru4" name="fotobaru4" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                </div>
                                            </div>
                                            <a class="carousel-control-prev" href="#sesudah" role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="carousel-control-next" href="#sesudah" role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                        </div>

									</div>

            </div>

        </div>

    </div>

</div> 

<!-- lama --></div> <!-- end row -->

   <div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-clipboard" aria-hidden="true"></i><h2>Data Kawasan</h2>
                    </div>
								<div class="card-body">

						
                            
                                <div class="row register-form">
                                <div class="col-md-6">
                                        <div class="form-group row">
                                        <input type="hidden" class="form-control" id="id_penanganan" value="<?=$rumah[0]->id_penanganan ?>"  name="id_penanganan">
                                            <label for="id_kawasan" class="col-sm-4 col-form-label">ID Kawasan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="id_kawasan" value="<?=$rumah[0]->id_kawasan ?>" readonly name="id_kawasan">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nama_kawasan" class="col-sm-4 col-form-label">Nama Kawasan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_kawasan" value="<?=$rumah[0]->nama_kawasan ?>" readonly name="nama_kawasan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select  data-width="100%" class="akses form-control-sm" id="idKec" name="idKec" disabled>
                                                <option value="<?=$rumah[0]->id_kec ?>"  selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="100%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" readonly >
                                                <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="alamat" value="<?=$rumah[0]->alamat ?>" disabled name="alamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"  value="<?=$rumah[0]->rt ?>"  class="form-control" id="rw"  name="rw" disabled>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" value="<?=$rumah[0]->rw ?>"  class="form-control" id="rt"  name="rt" disabled>
                                            </div>
                                        </div>
                                       

                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="lat" value="<?=round($rumah[0]->lat,3) ?>" readonly name="lat" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="longi" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control"  id="longi" value="<?=round($rumah[0]->longi,3) ?>" readonly name="longi" >
                                            </div>
                                        </div>
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                <div class="form-group row">
                                            <label for="tahun_bangun" class="col-sm-4 col-form-label">Tahun di Bangun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="tahun_bangun" value="<?=$rumah[0]->tahun_bangun ?> " disabled  name="tahun_bangun" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="biaya_pembangunan" class="col-sm-4 col-form-label">Biaya Pembangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="biaya_pembangunan" value="<?=number_format($rumah[0]->biaya_pembangunan,0, ',', '.') ?> " disabled  name="biaya_pembangunan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sumber_dana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="sumber_dana" name="sumber_dana"  disabled>
                                                <option value="<?=$rumah[0]->sumber_dana ?>" selected><?=$rumah[0]->sumber_dana ?></option> 
                                                <option value="APDB Kab">APDB Kab</option> 
                                                <option value="APBD Prov">APBD Prov</option> 
                                                <option value="APBN">APBN</option> 
                                                <option value="DAK">DAK</option> 
                                                <option value="Laon">Laon</option> 
                                                <option value="CSR">CSR</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="program" class="col-sm-4 col-form-label">Program </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="program" name="program" disabled >
                                                <option value="<?=$rumah[0]->program ?>" selected><?=$rumah[0]->program ?></option> 
                                                <option value="Kampung Bro">Kampung Bro</option> 
                                                <option value="PSU">PSU</option> 
                                                <option value="Reguler">Reguler</option> 
                                                <option value="Kotaku">Kotaku</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jenis_kegiatan" class="col-sm-4 col-form-label">Jenis Kegiatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="jenis_kegiatan" name="jenis_kegiatan" disabled >
                                    
                                                <option value="<?=$rumah[0]->jenis_kegiatan ?>" selected><?=$rumah[0]->jenis_kegiatan ?></option> 
                                                <option value="Pembangunan Baru (PB)">Pembangunan Baru (PB)</option> 
                                                <option value="Peningkatan Kualitas (PK)">Peningkatan Kualitas (PK)</option> 
                                                <option value="Jalan Beton/Semenisasi">Jalan Beton/Semenisasi</option> 
                                                <option value="Jalan Paving Blok">Jalan Paving Blok</option> 
                                                <option value="Drainase Beton">Drainase Beton</option> 
                                                <option value="Biopori/Resapan">Biopori/Resapan</option> 
                                                //
                                                <option value="WC Individual">WC Individual</option> 
                                                <option value="Ipal Komunal">Ipal Komunal</option> 
                                                <option value="Pamsimas">Pamsimas</option> 
                                                <option value="Spam Perkotaan">Spam Perkotaan</option> 
                                                <option value="Sumur">Sumur</option> 
                                                <option value="Bak Sampah">Bak Sampah</option> 
                                                <option value="Tps 3R">Tps 3R</option> 
                                                <option value="⁠Proteksi Kebakaran Prasarana">⁠Proteksi Kebakaran Prasarana</option> 
                                                <option value="⁠Proteksi Kebakaran Sarana">⁠Proteksi Kebakaran Sarana</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="output" class="col-sm-4 col-form-label">Luas SK(Ha)</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="luas_sk" value="<?=$rumah[0]->luas_sk ?> " disabled  name="luas_sk" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="outcome" class="col-sm-4 col-form-label">Pengurangan Kumuh</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="pengurangan_kumuh" value="<?=$rumah[0]->pengurangan_kumuh ?> " disabled  name="pengurangan_kumuh" >
                                            </div>
                                        </div>

                    
                            </form> 
                                </div>
                                         
                                </div>
								</div>
                                
							</div>
                                 <div class="action-area permukiman-actions">
                                    <?php if (cekAkses(32, 'is_update')) : ?>
                                        <button type="button" class="btn-modern button-hapus btn btn-danger btn-sm  " id="btnHapus" value="<?=$rumah[0]->id_penanganan?>" ><i class="fa fa-trash"></i> Hapus</button> 
                                        <button type="button" class="btn-modern button-edit btn btn-primary btn-sm  " id="btnEdit" value="0" ><i class="fa fa-edit"></i> Edit</button>  
                                    <?php endif?>

                                </div>
						</div>
                        
						</div>

  
            </div> <!-- end row -->




<script>

$(document).ready(()=>{
    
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


function encodeImageFileAsURL(element) {
        var id = element.id;

        if(id=='fotobaru1') {
            outputgambarbaru.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotobaru2') {
            outputgambarbaru2.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotobaru3') {
            outputgambarbaru3.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotobaru4') {
            outputgambarbaru4.src=URL.createObjectURL(event.target.files[0]);  
        }

        

}

$(document).on("click",".clikphotobaru1",function(event){

$("input[id='fotobaru1']").click();
})
$(document).on("click",".clikphotobaru2",function(event){
    
    $("input[id='fotobaru2']").click();
})
$(document).on("click",".clikphotobaru3",function(event){
    
    $("input[id='fotobaru3']").click();
})
$(document).on("click",".clikphotobaru4",function(event){
    
    $("input[id='fotobaru4']").click();
})

$("#tahun_bangun").datepicker({ dateFormat: 'yy' });

$(document).on("click","#btnHapus",function(e){
    var id = this.value;
    var desa = <?=$rumah[0]->id_desa?>;
    var tahun = <?=$rumah[0]->tahun_bangun?>;

    hapusData(id,desa,tahun)
})

function hapusData(id,desa,tahun){

    Swal.fire({

    text: "Hapus data?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ya, hapus sekarang!'
    }).then((result) => {
        if (result.value) {
        Swal.fire({
            title: 'Terhapus!',
            text: 'Data berhasil dihapus.',
            icon: 'success',
            showConfirmButton: false
        });
        $.ajax({
            type:"POST",
            url: "<?= base_url('permukiman/hapusDataPenanganan') ?>",
            data:{
            'id':id,'desa':desa,'tahun':tahun //id get from button delete
            },
            success:function(data){ //when success will reload page after 3 second
            window.setTimeout( function(){ 
                var datas  = JSON.parse(data)
                        console.log(datas.redirect)
                        location.href = datas.redirect;
            
        
            }, 300 );
        
            }
        });
        }
    })
}

$(document).on("click","#btnEdit",function(event){
        event.preventDefault();
            id = $(this).attr('value');

        if(id==0) {

         
            $(this).prop('value', '1');
           

            // buka semua input
            $("#formpenanganan")
                        .find("input,select")
                        .prop("disabled",false);

   
            $("#idKec").prop("disabled", true);                       

            $('.button-edit').removeClass('btn-primary').addClass('btn-danger ').html('<i class="fas fa-save"></i> Simpan')

            $("#btnHapus")
            .removeClass('btn-danger')
            .addClass('btn-light')
            .html('<i class="fas fa-cancel"></i> Batal')
            .off('click')
            .on('click',function(){
                    location.reload();
                });


     
  
           
            $("#outputgambarbaru").attr("class", "clikphotobaru1");
            $("#outputgambarbaru2").attr("class", "clikphotobaru2");
            $("#outputgambarbaru3").attr("class", "clikphotobaru3");
            $("#outputgambarbaru4").attr("class", "clikphotobaru4");
            
            return

        } 

            var nama_kawasan = $('#nama_kawasan').val().length;
            var alamat = $('#alamat').val().length;
            var rt = $('#rt').val().length;
            var rw = $('#rw').val().length;

            var lat = $('#lat').val().length;
            var longi = $('#longi').val().length;
            
            var tahun_bangun = $('#tahun_bangun').val().length;
            var biaya_pembangunan = $('#biaya_pembangunan').val().length;
            var jenis_kegiatan = $('#jenis_kegiatan').val().length;


            const sumber_dana = $('#sumber_dana').val().length;
            const program = $('#program').val().length;
            const luas_sk = $('#luas_sk').val().length;
            const pengurangan_kumuh = $('#pengurangan_kumuh').val().length;
     
            
            if (nama_kawasan == 0 ) {				
				showError("Nama kawasan masih kosong")
				return false;
			}
            if (alamat == 0 ) {				
				showError("Alamat masih kosong")
				return false;
			}

            if (lat == 0 ) {				
				showError("lat masih kosong")
				return false;
			}
            if (longi == 0 ) {				
				showError("long masih kosong")
				return false;
			}

            if (tahun_bangun == 0 ) {				
				showError("tahun bangun masihkosong")
				return false;
			}
            if (biaya_pembangunan == 0 ) {				
				showError("biaya pembangunan masih kosong")
				return false;
			}
            if (jenis_kegiatan == 0 ) {				
				showError("jenis kegiatan masih kosong")
				return false;
			}

            if (sumber_dana == 0 ) {				
				showError("sumber dana masih kosong")
				return false;
			}
            if (program == 0 ) {				
				showError("program masih kosong")
				return false;
			}
            if (pengurangan_kumuh == 0 ) {				
				showError("pengurangan kumuh masih kosong")
				return false;
			}
            if (luas_sk == 0 ) {				
				showError("luas sk masih kosong")
				return false;
			}
            if (rw == 0 ) {				
				showError("rw masih kosong")
				return false;
			}
            if (rt == 0 ) {				
				showError("rt masih kosong")
				return false;
			}



            $(this).prop('value', '0');
            $('.button-edit').removeClass('btn-primary').addClass('btn-danger');


            var data = new FormData($('#formpenanganan')[0]);      
            
            $.ajax({
                url: '<?= base_url('permukiman/updatePenanganan') ?>',
                method: 'POST',
                data: data,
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


  

</script>

