
<link rel="stylesheet" href="http://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="http://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>

.borderless tr, .borderless td, .borderless th {
    border: none !important;
    }

.woy {
    margin-bottom: 0px!important;
    border-radius: 4px;
        /* box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset; */
        padding: 6px 6px;
        width: 100%;  
        /* background-color: #fff;
        background-image: none; */
        
}
</style>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">GALERI POKJA PKP KAB. KAMPAR - MAMBOLO NAGOGHI</h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
                <form id="formrencana">
                        <div class="row">
                        <table class="table table-bordered   mt-0">
                                <input type="hidden" id="vertices" name="vertices">
                                <tr>
                                    <td bgcolor="#FFFFFF" >
                                    <table  class="table borderless" >
                                        <tr  bgcolor="#FFFFFF">
                                        
                                            <td style="width: 15%;" >Tema Kegiatan </td>
                                            <td style="width: 30%;" ><b><input type="text"  class="woy"     name="nama_dokumen"  id="nama_dokumen" style="width: 100%;"  ></b></td>
                                            <td style="text-align:right;width: 30%;"  >Tahun SK</td>
                                            <td style="text-align:right;width: 10%;" ><b><input type="text"  class="woy"     name="nama_dokumen"  id="tahun"  style="width: 70%"  ></b></td>
                                        </tr>
                                        <tr>
                                            <td bgcolor="#D3D3D3" colspan="4"  >Deskripsi</td>
                                        </tr>
                                        <tr>
                                            <td bgcolor="#FFFFFF" colspan="4" style="width: 100%;" ><textarea class="form-control" style="min-width: 100%" id="deskripsi" name="deskripsi" rows="4" ></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" bgcolor="#D3D3D3" style="width: 50%;" >Foto Kegiatan</td>
                                         
                                        </tr>
                                    </table>
                                    </td>
                                </tr>
                                <tr>

                                    <th bgcolor="#FFFFFF" colspan="4" >
                                 
                                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                                <div id="slidenya">
                                                    <div class="carousel-inner" >
                                                        <div class="carousel-item active">
                                                            <img class="d-block w-100"  src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                                                        </div>
                                                        <!-- <div class="carousel-item">
                                                            <img class="d-block w-100" src="base_url('assets/img/rumah/noimage.jpeg')" width="500" height="350" alt="Second slide">
                                                        </div>
                                                        <div class="carousel-item">
                                                            <img class="d-block w-100" src="base_url('assets/img/rumah/noimage.jpeg')" width="500" height="350" alt="Third slide">
                                                        </div>
                                                        <div class="carousel-item">
                                                            <img class="d-block w-100" src="base_url('assets/img/rumah/noimage.jpeg')" width="500" height="350" alt="Third slide">
                                                        </div> -->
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

		
                                </tr>                          
                                <tr bgcolor="#FFFFFF">
                                    <td colspan="2"><button type="button" class="button-edit btn btn-sm btn-danger pull-right mr-2"   id="btnTambah"  >Tambah</button>  </td>
                                </tr>

                        </table>
                    

                                    </th>
                                </tr>
                                <form>
           
            <!-- end row -->
            </div>
        </div>
        </div>
        </div>
        </div>


<script>
$(document).ready(()=>{
  
    getData();

});

function showError(text) {
        Swal.fire({
        icon: "error",
        text: text,
        });
}


$('#btnSimpan').click(function(){
    // validasi
    // var jenisKegiatan = $('#jenisKegiatan').val().length;
    // var penguranganKumuh = $('#penguranganKumuh').val().length;
    // var tahunBangun = $('#tahunBangun').val();
    // var biayaPembangunan = $('#biayaPembangunan').val().length;
    // var sumberDana = $('#sumberDana').val();
    // var program = $('#program').val(); 

    // if (jenisKegiatan == 0 ) 
    // {				
    //         showError('isi jenis kegiatan ')
    //         return false;
    // }
    // if (penguranganKumuh == 0 ) 
    // {				
    //         showError('isi pengurangan kumuh ')
    //         return false;
    // }
    // if (biayaPembangunan == 0 ) 
    // {				
    //         showError('isi biaya pembangunan ')
    //         return false;
    // }
    // if (sumberDana == null) 
    // {				
    //         showError('isi sumber dana ')
    //         return false;
    // }
    // if (program == null ) 
    // {				
    //         showError('isi program ')
    //         return false;
    // }


    var data = $('#formrencana').serialize();
           console.log(data)
            
            $.ajax({
                url: '<?= base_url('perencanaanPerkim/simpanPerencanaan') ?>',
                method: 'POST',
                data: data,
                dataType: 'JSON',
                beforeSend: () => {
                   
                    // $('#btnSimpan').attr('disabled', 'disabled');
                }
            }).done(resp => {


                if (resp.success) {
                    Swal.fire({
                            title: 'Success!',
                            text: resp.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        // $("#formPenanganan :input").prop("disabled", true);
                        $('#modalPenangan').modal('hide');
                } else {
                    alert("gagal")
                }


            });

    

})






function getData(){  
 
   $.ajax({
       url: '<?= base_url('PerencanaanPerkim/getPolygon') ?>',
       method: 'POST',
       data: {'id':'<?=$rumah[0]->id_perencanaan?>'},
       dataType: 'JSON',
       beforeSend: () => {
         
           // $('#btnSimpan').attr('disabled', 'disabled');
       }
   }).done(resp => {

       data = resp.data;
       console.log(data)
       if(data) {

       } else {
           // initMapKosong();
           initMapDraw();
       }
       


   });

}






$("#tahun").datepicker({ dateFormat: 'yy' });



</script>






