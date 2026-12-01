<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>

body{
    background:#f4f6f9;
}

.page-title{
    font-size:28px;
    font-weight:700;
    color:#343a40;
    margin-bottom:25px;
}

.main-card{
    background:#fff;
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.card-header-modern{
    background:linear-gradient(
        135deg,
        #495057,
        #6c757d
    );
    color:#fff;
    padding:10px 20px;
    font-size:16px;
    font-weight:600;
}

.card-body{
    padding:20px;
}


/* form */
.form-control,
.select2-selection{
    border-radius:10px !important;
    min-height:42px;
}

.form-control:focus{
    box-shadow:0 0 0 3px rgba(108,117,125,.15);
}

label{
    font-weight:600;
    color:#495057;
}

.form-group{
    margin-bottom:15px !important;
}

.form-group{
    margin-bottom:6px !important;
    padding:2px 0;
}

.form-group.row{
    margin-bottom:6px !important;
}

label.col-form-label{
    padding-top:6px;
    padding-bottom:6px;
    font-size:13px;
    font-weight:600;
}

.form-control{
    height:36px;
    min-height:36px;
    margin:0 !important;
}

.select2-selection{
    min-height:36px !important;
    height:36px !important;
}

.select2-selection__rendered{
    line-height:34px !important;
}

.select2-selection__arrow{
    height:34px !important;
}



.btn-modern{
    border-radius:10px;
    padding:10px 25px;
    font-weight:600;
}

.btn-save{
    background:linear-gradient(
        135deg,
        #198754,
        #28a745
    );
    border:none;
    color:white;
}

.btn-save:hover{
    transform:translateY(-2px);
    transition:.3s;
}

.info-box{
    background:white;
    border-radius:15px;
    padding:20px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    text-align:center;
}

.info-box h6{
    color:#6c757d;
}

.info-box h3{
    color:#343a40;
    font-weight:700;
}

.modal-content{
    border:none;
    border-radius:15px;
}

.modal-header{
    background:linear-gradient(
        135deg,
        #495057,
        #6c757d
    );
    color:white;
}


</style>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>

<div class="main-panel">
    <form id="idDataRumah" enctype="multipart/form-data">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">Peningkatan Kualitas </h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
<div class="row mb-4">

    <div class="col-md-6">

        <div class="main-card">

            <div class="card-header-modern">
                📷 Foto Sebelum
            </div>

            <div class="card-body">

                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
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

        <div class="main-card">

            <div class="card-header-modern">
                ✅ Foto Sesudah
            </div>

            <div class="card-body">

                <div id="sesudah" class="carousel slide" data-ride="carousel" id="slidegambar">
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

    <div class="main-card">
        <div class="card-header-modern">
            <p>Data Rumah</p>
            </div>
             <div class="card-body">  
                                <div class="row register-form">
                                <div class="col-md-6">
                                  
                                        <div class="form-group row">
                                        <input type="hidden" class="form-control form-control-sm" id="idData" value="<?=$rumah[0]->id_detail ?>" name="idData" >
                                            <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRumah" value="<?=$rumah[0]->id_rumah ?>" readonly name="idRumah">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaPemilik" value="<?=$rumah[0]->nama ?>" readonly name="idNamaPemilik" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNik" class="col-sm-4 col-form-label">NIP</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNik" value="<?=$rumah[0]->nik ?>" readonly name="idNik">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idAlamat" value="<?=$rumah[0]->alamat ?>" readonly name="idAlamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" readonly>
                                                <option value="<?=$rumah[0]->id_kec ?>" disable selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" readonly >
                                                <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idRt" class="col-sm-4 col-form-label">RT</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRt" value="<?=$rumah[0]->rt ?>" readonly name="idRt">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idRw" class="col-sm-4 col-form-label">RW</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRw" value="<?=$rumah[0]->rw ?>" readonly name="idRw">
                                            </div>
                                        </div>


                                       

                                        
                                </div>  
                                                                            
                                <div class="col-md-6">


                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-3 col-form-label">Lat</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="lat" value="<?=$rumah[0]->lat ?>" readonly name="lat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Lng</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control"  id="lng" value="<?=$rumah[0]->longi ?>" readonly name="lng">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idSumberDana" class="col-sm-3 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana" disabled >
                                            <option value="<?=$rumah[0]->sumber_dana ?>" selected ><?=$rumah[0]->sumber_dana?></option> 
                                                <option value="APBD Kab">APBD Kab</option> 
                                                <option value="APBD Prov">APBD Prov</option> 
                                                <option value="APBN">APBN</option> 
                                                <option value="DAK">DAK</option> 
                                                <option value="Loan">Loan</option> 
                                                <option value="CSR">CSR</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idProgram" class="col-sm-3 col-form-label">Program</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idProgram" name="idProgram" disabled >
                                            <option value="<?=$rumah[0]->program ?>" selected ><?=$rumah[0]->program?></option> 
                                                <option value="Bedah Rumah">Bedah Rumah</option> 
                                                <option value="Bankeu">Bankeu</option> 
                                                <option value="BSPS">BSPS</option> 
                                                <option value="BPPS">BPPS</option> 
                                                <option value="PK">PK</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idTahunDibangun" class="col-sm-3 col-form-label">Tahun di Bangun</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idTahunDibangun" value="<?=$rumah[0]->tahun ?>" disabled name="idTahunDibangun">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idjumlahDana" class="col-sm-3 col-form-label">Total Dana</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idjumlahDana" value="<?=number_format($rumah[0]->jumlah_dana,0, ',', '.')?>" disabled name="idjumlahDana">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Status</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="status form-control form-control-sm" id="idStatus" name="idStatus" disabled>
                                                <option value="<?=$rumah[0]->status_swadaya ?>" selected ><?=$rumah[0]->status_swadaya==0?'Proses':'Selesai' ?></option> 
                                                <option value="1">Selesai</option> 
                                                <option value="0">Proses</option> 
                                            </select>
                                            </div>
                                        </div>

                    
                            </form> 
                                <?php if (cekAkses(17, 'is_update')) : ?>
                                         <div class="action-area">

                                            <button type="button" class="btn-modern button-edit btn btn-primary btn-sm  " id="btnEdit" value="0" ><i class="fa fa-edit"></i> Edit</button>  
                                        </div>
                                    <?php endif?>
                                    </div>
                                         
                                         </div>
                                         </div>
                                     </div>
                                 </div>
                            </div>
                        </div>
                </div>





<script>



    var tanpa_rupiah = document.getElementById('idjumlahDana');
    tanpa_rupiah.addEventListener('keyup', function(e)
    {
        tanpa_rupiah.value = formatRupiah(this.value);
    });

    function formatRupiah(angka, prefix)
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
            
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }

    $('#idSumberDana').change(function() {
        var sumberdana = $(this).val();
        var program = $('#idProgram');
        var jenisswadaya = $('#idJenisSwadaya');
        jenisswadaya.empty();
        program.empty();

        if(sumberdana=='APBD Kab') {
            program.append('<option value="" disabled selected> -Pilih Program- </option>');
            $.each(['-'], function(index, value) {
                program.append('<option value="' + value + '">' + value + '</option>');
            });
        } else if (sumberdana=='APBD Prov') {
            program.append('<option value="" disabled selected> -Pilih Program- </option>');
            $.each(['Reguler','Bankeu'], function(index, value) {
                program.append('<option value="' + value + '">' + value + '</option>');
            });
        } else {
            program.append('<option value="" disabled selected> -Pilih Program- </option>');
            $.each(['Reguler','DAK','Loan BSPS','Loan BPPS'], function(index, value) {
                program.append('<option value="' + value + '">' + value + '</option>');
            });
        }
    });

    $('#idProgram').change(function(){
        var jenisswadaya = $('#idJenisSwadaya');
        jenisswadaya.empty();
        jenisswadaya.append('<option value="" disabled selected> -Pilih Swadaya- </option>');
        jenisswadaya.append('<option value="Peningkatan Kualitas"  > Peningkatan Kualitas </option>');
        jenisswadaya.append('<option value=" Baru"  > Pembangaunan Baru </option>');
    })

    $(document).ready(()=>{
        $("#idTahunDibangun").datepicker({ dateFormat: 'yy' });
    });



$(document).on("click",".clikphoto1",function(event){

$("input[id='fotobaru1']").click();
})
$(document).on("click",".clikphoto2",function(event){
    
    $("input[id='fotobaru2']").click();
})
$(document).on("click",".clikphoto3",function(event){
    
    $("input[id='fotobaru3']").click();
})
$(document).on("click",".clikphoto4",function(event){
    
    $("input[id='foto4baru']").click();
})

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


 $(document).on("click","#btnEdit",function(event){
        event.preventDefault();


        id = $(this).attr('value');

        if(id==0) {

        
           
            $(this).prop('value', '1');

          // buka semua input
            $("#idDataRumah")
                        .find("input,select")
                        .prop("disabled",false);
            $('.button-edit').removeClass('btn-primary').addClass('btn-danger ').html('<i class="fas fa-save"></i> Simpan')


            

            $("#outputgambarbaru").attr("class", "clikphoto1");
            $("#outputgambarbaru2").attr("class", "clikphoto2");
            $("#outputgambarbaru3").attr("class", "clikphoto3");
            $("#outputgambarbaru4").attr("class", "clikphoto4");

            return                        
   
        } 

            //validasi
                        //validasi 
            var idSumberDana = $('#idSumberDana').val().length;
            var idProgram = $('#idProgram').val().length;
            var idTahunDibangun = $('#idTahunDibangun').val().length;
            var idjumlahDana = $('#idjumlahDana').val().length;
            var idStatus = $('#idStatus').val();
      
            if (idSumberDana == 0 ) {				
				showError()
				return false;
			}
            if (idProgram == 0 ) {				
				showError("program tidak boleh kosong")
				return false;
			}
            if (idTahunDibangun == 0 ) {				
				showError("Tahun tidak boleh kosong")
				return false;
			}
            if (idjumlahDana == 0 ) {				
				showError("jumlah dana tidak boleh kosong")
				return false;
			}






            $(this).prop('value', '0');

            $('.button-edit').removeClass('btn-danger').addClass('btn-primary ').html('<i class="fas fa-pencil"></i> Edit')

            $(".button-edit").prop("disabled", false);

            let data = new FormData(document.getElementById('idDataRumah')) ;


            // for (let [key, value] of data.entries()) {
            //     console.log(key, value);
            // }

            //  return                       
            
            $.ajax({
                url: '<?= base_url('swadaya/updateRumahPembangunanBaru') ?>',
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

