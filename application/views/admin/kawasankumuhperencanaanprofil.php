<script type="text/javascript"  src="http://maps.google.com/maps/api/js?sensor=false&libraries=drawing"></script>

<style>

    .form-control {
    margin:0 5px; // for left and right margin
    margin:5px 0; // form top and bottom margin
    }
    div.dt-buttons {

    margin-bottom: -45px;
    float: right;
    }

    .select2 {
    width:100%!important;
    }


    .dataTable thead tr {
    background-color: silver;
    }
    .datepicker{ z-index:1600 !important; }

</style>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title"> Lokasi Kawasan Kumuh </h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
             
                        <div class="row">
                        <div class="col-md-12">
							<div class="card card-round">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title">Lokasi</div>

									</div>
								</div>
								<div class="card-body">
									<div class="chart-container" style="min-height: 375px">
                                        <div id="map" style="width:100%;height:380px;"></div>
										
									</div>
									<div id="myChartLegend"></div>
								</div>
							</div>
						</div>
                        <div class="col-md-12">
							<div class="card card-round">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title">Data Kawasan</div>

									</div>
								</div>
								<div class="card-body">
                                <form id="formKumuh">
                                <div class="row register-form">
                                <div class="col-md-6">
                                  

                                        <div class="form-group row">
                                        <input type="hidden" name="vertices" value="" id="vertices" />
                                            <label for="idNamaKawasan" class="col-sm-4 col-form-label">Nama Kawasan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaKawasan" placeholder="Nama Kawasan" value="<?=$rumah[0]->nama_kawasan?>" name="idNamaKawasan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" >
                                            <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa"  >
                                                <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">Deliniasi Kumuh</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->deliniasi_kumuh?>" class="form-control" id="idDeliniasi"  name="idDeliniasi">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-4 col-form-label"> Luas</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="idLuas"  value="<?=$rumah[0]->luas?>"  name="idLuas">
                                            </div>
                                        </div>
                                        
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        <div class="form-group row">
                                            <label for="idTingkatKumuh" class="col-sm-4 col-form-label">Tingkat Kekumuhan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idTingkatKumuh" name="idTingkatKumuh"  >
                                                <option value="<?=$rumah[0]->tingkat_kumuh?>" selected ><?=$rumah[0]->tingkat_kumuh?></option>     
                                                <option value="Kumuh">Kumuh</option> 
                                                <option value="Kumuh Sedan">Kumuh Sedang </option> 
                                                <option value="Tidak Kumuh">Tidak Kumuh</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="lat"  name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control"  id="lng"  name="lng" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idgaris" class="col-sm-4 col-form-label"> Garis</label>
                                            <div class="col-sm-8">
                                            <input type="color" class="form-control" id="idgaris" name="idgaris">
                                            </div>
                                        </div>
                                        <button type="button" class="button-edit btn btn-sm btn-primary  pull-right mr-2 " id="btnSimpan"  disabled >Simpan</button>  
                                    </div>
                    
                            </form> 
                                   
                                </div>
								</div>
							</div>
						</div>


                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
            </div>
        </div>



<script>

function showError(text) {
        Swal.fire({
        icon: "error",
        text: text,
        });
}

$(document).ready(()=>{
    getData();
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

$('#btnSimpan').click(function(){
        
        //validasi 
      var idNamaKawasan = $('#idNamaKawasan').val().length;
      var idLuas = $('#idLuas').val().length;
      var idDeliniasi = $('#idDeliniasi').val().length;
      var idTingkatKumuh = $('#idTingkatKumuh').val();

      const idKec = $('#idKec').val();	
      const idDesa = $('#idDesa').val();	

      if (idNamaKawasan == 0 ) {				
              alert('isi nama kawasan')
              return false;
      }
      if (idLuas == 0 ) {				
              alert('isi luas')
              return false;
      }
      if (idDeliniasi == 0 ) {				
              alert('isi deliniasi')
              return false;
      }
      if (idTingkatKumuh == null ) {				
              alert('pilih tingkat kumuh')
              return false;
      }
      if (idKec == null ) {				
              alert('pilih kecamatanb')
              return false;
      }
      if (idDesa == null ) {				
              alert('pilih desa')
              return false;
      }

      var data = $('#formKumuh').serialize();
      console.log(data);
      $.ajax({
                url: '<?= base_url('permukiman/simpanPerencanaan') ?>',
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


                        location.reload();

                }


            });
  });


function getData(){  
    $.ajax({
        url: '<?= base_url('permukiman/getWilayahid/').$rumah[0]->id ?>',
        method: 'POST',
        // data: data,
        dataType: 'JSON',
        beforeSend: () => {
    
            // $('#btnSimpan').attr('disabled', 'disabled');
        }
    }).done(resp => {

        data = resp.data;

        if(data) {
            initMap(data);
        } else {
            // initMapKosong();
            initMapDraw();
        }
        


    });

}

function initMapDraw() {

    var myLatlng = new google.maps.LatLng(0.34175354960496535, 101.02739911929599);
    var myOptions = {
        zoom: 13,
        center: myLatlng,
        mapTypeId: google.maps.MapTypeId.satellite
    }
    map = new google.maps.Map(document.getElementById("map"), myOptions);

    //drawing
    drawingManager = new google.maps.drawing.DrawingManager({
        drawingMode: google.maps.drawing.OverlayType.POLYGON,
        drawingControl: true,
        drawingControlOptions: {
        position: google.maps.ControlPosition.TOP_CENTER,
        drawingModes: [google.maps.drawing.OverlayType.POLYGON]
        },
        polygonOptions: {
        editable: true
        }
    });
    drawingManager.setMap(map);

    google.maps.event.addListener(drawingManager, "overlaycomplete", function(event) {
        var newShape = event.overlay;
        newShape.type = event.type;
    });

    google.maps.event.addListener(drawingManager, "overlaycomplete", function(event) {
        overlayClickListener(event.overlay);
        $('#vertices').val(event.overlay.getPath().getArray());
        $('#btnSimpan').removeAttr("disabled");
    });

    }

    function overlayClickListener(overlay) {
    google.maps.event.addListener(overlay, "mouseup", function(event) {
        $('#vertices').val(overlay.getPath().getArray());


    });

}

function initMap(data) {

    console.log(data[0].polygon);
    var koordinat = data[0].polygon;
    var myLatlng = new google.maps.LatLng(0.34175354960496535, 101.02739911929599);
    var myOptions = {
        zoom: 13,
        center: myLatlng,
        mapTypeId: google.maps.MapTypeId.satellite
    }
    map = new google.maps.Map(document.getElementById("map"), myOptions);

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

    //drawing
    drawingManager = new google.maps.drawing.DrawingManager({
        drawingMode: google.maps.drawing.OverlayType.POLYGON,
        drawingControl: true,
        drawingControlOptions: {
        position: google.maps.ControlPosition.TOP_CENTER,
        drawingModes: [google.maps.drawing.OverlayType.POLYGON]
        },
        polygonOptions: {
        editable: true
        }
    });
    drawingManager.setMap(map);

    google.maps.event.addListener(drawingManager, "overlaycomplete", function(event) {
        var newShape = event.overlay;
        newShape.type = event.type;
    });

    google.maps.event.addListener(drawingManager, "overlaycomplete", function(event) {
        overlayClickListener(event.overlay);
        $('#vertices').val(event.overlay.getPath().getArray());
        $('#btnSimpan').removeAttr("disabled");
    });


}

function overlayClickListener(overlay) {
    google.maps.event.addListener(overlay, "mouseup", function(event) {
        $('#vertices').val(overlay.getPath().getArray());


    });

}


$(function() {
        //rumahumum
        const collapseExample = $("#pemukiman");
        
        collapseExample.on("shown.bs.collapse", function() {
            localStorage.setItem("collapseExample", "show");
            });

        collapseExample.on("hidden.bs.collapse", function() {
            localStorage.setItem("collapseExample", "hide");
        });

        const showExampleCollapse = localStorage.getItem("collapseExample");

        if (showExampleCollapse === "show") {
            collapseExample.collapse("show");
        } else {
            collapseExample.collapse("hide");
        }

    });

    $(function() {
        //rumahumum
        const collapseExample = $("#kumuh");
        
        collapseExample.on("shown.bs.collapse", function() {
            localStorage.setItem("collapseExample", "show");
            });

        collapseExample.on("hidden.bs.collapse", function() {
            localStorage.setItem("collapseExample", "hide");
        });

        const showExampleCollapse = localStorage.getItem("collapseExample");

        if (showExampleCollapse === "show") {
            collapseExample.collapse("show");
        } else {
            collapseExample.collapse("hide");
        }

    });

</script>

