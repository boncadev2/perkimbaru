<?php $this->load->view('_partials/map_assets'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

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
    initMap([]);
}



function initMap(data) {
    const map = PerkimMap.satellite('map');
    PerkimMap.showBoundaries(map, data);
    PerkimMap.drawBoundary(map, points => {
        $('#vertices').val(points.map(point => `(${point.lat},${point.lng})`).join(','));
        $('#btnSimpan').prop('disabled', points.length < 3);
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

