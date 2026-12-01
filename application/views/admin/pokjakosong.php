<script type="text/javascript"  src="http://maps.google.com/maps/api/js?sensor=false&libraries=drawing"></script>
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
           initMap(data);
       } else {
           // initMapKosong();
           initMapDraw();
       }
       


   });

}


function initMap(data) {

   console.log(data[0].polygon);
   var koordinat = data[0].polygon;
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

   //getData
   for (j = 0; j < data.length; j++) {  
   var polygon_coords_str = data[j].polygon;
   polygon_coords_str = polygon_coords_str.substring(1, polygon_coords_str.length - 1);
   polygon_coords_str = polygon_coords_str.split("),(");
   // console.log(polygon_coords_str);
   var polygon_coords = [];
   for (var i = 0; i < polygon_coords_str.length; i++) {
       polygon_coords.push({
       lat: parseFloat(polygon_coords_str[i].split(',')[0]),
       lng: parseFloat(polygon_coords_str[i].split(',')[1])
       })
   }
   console.log("polygon_coords.length=" + polygon_coords.length);
   for (var i = 0; i < polygon_coords.length; i++) {
       console.log(polygon_coords[i]);
   }
   var coords = new google.maps.Polygon({
       paths: polygon_coords,
       strokeColor: "#FF0000",
       strokeOpacity: 0.8,
       strokeWeight: 1,
       // fillColor: "#FF0000",
       fillOpacity: 0.35,
       editable: false
   });
   var bounds = new google.maps.LatLngBounds();
   for (var i = 0; i < coords.getPath().getLength(); i++)
       bounds.extend(coords.getPath().getAt(i));
   map.fitBounds(bounds);
   coords.setMap(map);

   }



}

function overlayClickListener(overlay) {
   google.maps.event.addListener(overlay, "mouseup", function(event) {
       $('#vertices').val(overlay.getPath().getArray());


   });

}

$("#tahun").datepicker({ dateFormat: 'yy' });



</script>






