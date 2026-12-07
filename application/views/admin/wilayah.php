
<?php $this->load->view('_partials/map_assets'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

<div class="main-panel">
		<div class="content">
			<div class="container-fluid">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Peta Pemukiman</h4>
            
                            </div>
                            <div class="card-body">
                                <div class="mapcontainer">
                                <div id="mapall" style="width:100%;height:400px;"></div>
                                </div>
                            </div>
                            <div class="card-footer">
                            <form method="post" accept-charset="utf-8" id="map_form">
                                <input type="hidden" name="vertices" value="" id="vertices" />
                            </form>
                            
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title">Data Pemukiman</                    </div>
                            <div class="card-body">
                                <table id="tablewilayah"  class="table table-hover " cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <!-- <th>No</th> -->
                                        <th >Nama</th>
                                        <th>Aksi</th>
                                    </tr>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">   
                            <button type="button" class="btn btn-sm btn-primary pull-right " id="btnTambahPolygon" >Tambah</button>                                       
                            </div>
                        </div>
                    </div>

                </div>            </div>
        </div>

<!-- Modal -->


<div class="modal fade" id="modalTambahWilayah"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
			<div class="modal-header bg-primary">
				<h6 class="modal-title"><i class="la la-frown-o"></i>Simpan Nama Wilayah</h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
           
			<div id="map" style="width:100%;height:400px;"></div>
			<div class="modal-footer">
            <button type="button" class="btn btn-sm btn-primary pull-right " id="btnSimpanPolygon" disabled >Tambah</button>
			</div>
      
		</div>
	</div>
</div>
<!-- end modal -->

<!-- Modal -->
<div class="modal fade" id="modalSimpan" tabindex="-1" role="dialog" aria-labelledby="modalUpdatePro" aria-hidden="true">
	<div class="modal-dialog modal-sm modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header bg-primary">
				<h6 class="modal-title"></i>Simpan Nama Wilayah</h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
            <form id="formpolygon">
			<div class="modal-body text-center">									
                <div class="row mb-2">
                    <div class="col-sm-12">
                    <input type="hidden" class="form-control form-control-sm" id="polygon" name="polygon" >
                    <input type="text" class="form-control form-control-sm" id="namawilayah" name="namawilayah" placeholder="nama wilayah" required>
                    <input type="color" class="form-control form-control-sm" id="warna" name="warna" placeholder="warna" required>
                    </div>
                </div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary btn-xs" id="buttonOkPolygon" data-dismiss="modal" >Simpan</button>
			</div>
            </form>
		</div>
	</div>
</div>
<!-- end modal -->

<script>

var map; // Global declaration of the map
var lat_longs = new Array();
var markers = new Array();
var drawingManager;


$(document).ready(()=>{

    var data;
    BindTable();
    // initMap();


    $('#btnTambahPolygon').click(function(){

        $('#modalTambahWilayah').modal('show');
    });


    $('#btnSimpanPolygon').click(function(){
        var data = $("#vertices").val();
        $("#polygon").val(data);
        $('#modalSimpan').modal('show');
    });



    $('#buttonOkPolygon').click(function(){
        
          //validasi 
        var namawilayah = $('#namawilayah').val().length;
        if (namawilayah == 0 ) {				
				alert('isi nama wilayah')
				return false;
		}


        var data = $('#formpolygon').serialize();

        $.ajax({
                url: '<?= base_url('wilayah/simpanPolygon') ?>',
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
                        $('#modalSimpan').modal('hide');
                        $('#formpolygon')[0].reset();

                        location.reload();

                }


            });
    });

        
 });

 //function

function initMapDraw() {
    initMap([]);
}



function initMap(data) {
    const map = PerkimMap.satellite('map');
    PerkimMap.showBoundaries(map, data);
    PerkimMap.drawBoundary(map, points => {
        $('#vertices').val(points.map(point => `(${point.lat},${point.lng})`).join(','));
        $('#btnSimpanPolygon').prop('disabled', points.length < 3);
    });
}



function initMapKosong() {
    PerkimMap.satellite('mapall');
}

function initMapAll(data) {
    const map = PerkimMap.satellite('mapall');
    PerkimMap.showBoundaries(map, data);
}

 function BindTable()

    {  
        $.ajax({
            url: '<?= base_url('wilayah/getWilayah') ?>',
            method: 'POST',
            // data: data,
            dataType: 'JSON',
            beforeSend: () => {
        
                // $('#btnSimpan').attr('disabled', 'disabled');
            }
        }).done(resp => {

           data = resp.data;
            
            $.each(data, function (index, datas) { 
                var row = `<tr>
                                <td>  ${datas.nama}</td>
                                <td> <a class="btn btn-outline-secondary btn-xs editWilayah" title="Edit" id="${datas.id}">
                                <i class="la la-pencil-square-o"></i></a>
                                <a class="btn btn-outline-secondary btn-xs deletWilayah" id="${datas.id}" title="delete">
                                <i class="la la-remove"></i></a>
                                </td>
                           </tr>`;
                $("#tablewilayah tbody").append(row);
              

            });

            
            deleteWilayah();
            editWilayah();
            

            if(data) {
                initMapAll(data);
                initMap(data);
            } else {
                console.log("hoii")
                initMapKosong();
                initMapDraw();
            }
           
            // if (resp.success) {
            //     Swal.fire({
            //             title: 'Success!',
            //             text: resp.message,
            //             icon: 'success',
            //             showConfirmButton: false,
            //             timer: 1500
            //         });
            //         $('#modalSimpan').modal('hide');
            //         $('#formpolygon')[0].reset();

            // }


        });

    }

    function deleteWilayah()
    {
        $(".deletWilayah").on('click', function(){
            var id = $(this).attr("id");       
         
         Swal.fire({
             title: 'Hapus',
             text: "Apakah anda ingin menghapus wilayah ini?",
             icon: 'warning',
             width: '450px',
             showDenyButton: true,
             denyButtonText: 'Tidak',
             confirmButtonColor: '#3085d6',
             cancelButtonColor: '#d33',
             confirmButtonText: 'Ya'
             }).then((result) => {
                 if (result.isConfirmed) {
                     $.ajax({
                     type : 'POST',
                     data : {id:id},
                     url  : "<?=base_url('wilayah/delWilayahId')?>",
                     success : function(response) {
                        location.reload();
                             
                     }
                 })
 
             }
         });
        });

    }

    function editWilayah()
    {
        
        $(".editWilayah").on('click', function(){
                alert("edit")
        });
    }





</script>

