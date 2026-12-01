
<script type="text/javascript"  src="http://maps.google.com/maps/api/js?sensor=false&libraries=drawing"></script>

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
var iw = new google.maps.InfoWindow(); // Global declaration of the infowindow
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
        $('#btnSimpanPolygon').removeAttr("disabled");
    });

    // var map = new google.maps.Map(document.getElementById('map'), {
    // center: {
    //   lat: 46.435812,
    //   lng: 27.639917
    // },
    // zoom: 17,
    // mapTypeId: 'hybrid'
    // });

    // var drawingManager = new google.maps.drawing.DrawingManager({
    //     drawingMode: google.maps.drawing.OverlayType.POLYGON,
    //     drawingControl: true,
    //     drawingControlOptions: {
    //     position: google.maps.ControlPosition.TOP_CENTER,
    //     drawingModes: ['polygon']
    //     },
    // });
    // google.maps.event.addListener(drawingManager, 'polygoncomplete', function(polygon) {
    //     var coordStr = "";
    //     for (var i = 0; i < polygon.getPath().getLength(); i++) {
    //     coordStr += "["+polygon.getPath().getAt(i).toUrlValue(6) + "]";
    //     }
    //     document.getElementById('vertices').value = coordStr;
    //     $('#btnSimpanPolygon').removeAttr("disabled");
    // });
    // drawingManager.setMap(map);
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
        $('#btnSimpanPolygon').removeAttr("disabled");
    });

// var map = new google.maps.Map(document.getElementById('map'), {
// center: {
//   lat: 46.435812,
//   lng: 27.639917
// },
// zoom: 17,
// mapTypeId: 'hybrid'
// });

// var drawingManager = new google.maps.drawing.DrawingManager({
//     drawingMode: google.maps.drawing.OverlayType.POLYGON,
//     drawingControl: true,
//     drawingControlOptions: {
//     position: google.maps.ControlPosition.TOP_CENTER,
//     drawingModes: ['polygon']
//     },
// });
// google.maps.event.addListener(drawingManager, 'polygoncomplete', function(polygon) {
//     var coordStr = "";
//     for (var i = 0; i < polygon.getPath().getLength(); i++) {
//     coordStr += "["+polygon.getPath().getAt(i).toUrlValue(6) + "]";
//     }
//     document.getElementById('vertices').value = coordStr;
//     $('#btnSimpanPolygon').removeAttr("disabled");
// });
// drawingManager.setMap(map);
}

function overlayClickListener(overlay) {
    google.maps.event.addListener(overlay, "mouseup", function(event) {
        $('#vertices').val(overlay.getPath().getArray());
    
    
    });
 
}

function initMapKosong() {
    var myLatlng = new google.maps.LatLng(0.34175354960496535, 101.02739911929599);
    var myOptions = {
        zoom: 13,
        center: myLatlng,
        mapTypeId: google.maps.MapTypeId.satellite
    }
    map = new google.maps.Map(document.getElementById("mapall"), myOptions);

}

function initMapAll(data) {

    console.log(data[0].polygon);
    var koordinat = data[0].polygon;
    const map = new google.maps.Map(document.getElementById("mapall"), {
        zoom: 5,
        center: {
        lat: 0.34175354960496535,
        lng: 101.02739911929599
        },
        mapTypeId: "terrain",
    });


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
    console.log("warna=" +  data[j].warna);
    console.log("polygon_coords.length=" + polygon_coords.length);
    for (var i = 0; i < polygon_coords.length; i++) {
        console.log(polygon_coords[i]);
    }
    var coords = new google.maps.Polygon({
        paths: polygon_coords,
        strokeColor: data[j].warna,
        strokeOpacity: 0.8,
        strokeWeight: 1,
        // fillColor: "#FF0000",
        fillOpacity: 0.15,
        editable: false
    });
    var bounds = new google.maps.LatLngBounds();
    for (var i = 0; i < coords.getPath().getLength(); i++)
        bounds.extend(coords.getPath().getAt(i));
    map.fitBounds(bounds);
    coords.setMap(map);

    }
        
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

