<?php $this->load->view('_partials/map_assets'); ?>
<style>

    div.dt-buttons {

    margin-bottom: -45px;
    float: right;
    }

    /* .dataTables_filter {
    float: right !important;
    margin-right: 75px;
    } */


    .dataTable thead tr {
    background-color: blue;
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
				<h4 class="page-title">Data Rumah</h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body xl">

                            <table id="tabelrumah" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr>
									<!-- <th>No</th> -->
                                    <th>Nama</th>
                                    <th>Alamat</th>
									<th>Kelurahan</th>
                                    <th>Kecamatan</th>
                                    <th>Aksi</th>
                                </tr>

                            </table>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
					</div>
				</div>

<!-- Modal -->
<div class="modal fade" id="modalDetailRumah"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-primary" id="layak">
					<h6 class="modal-title judulRumah"></h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">
              

                <table class="table table-head-bg-primary" id="judulData">
                    <thead>
                        <tr>
                            <th >Data Pemilik</th>
                            <th ></th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td width="25%">
                            <p>Nama Pemilik</p>
                        </td>
                        <td width="75%"><p class="text-primary namapemilik"></p></span></td>
                    </tr>
                    <tr>
                        <td width="25%">
                            <p>Alamat</p>
                        </td>
                        <td width="75%"><p class="text-primary alamat"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Desa/Kelurahan</p>
                        </td>
                        <td><p class="text-primary desa"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Kecamatan</p>
                        </td>
                        <td><p class="text-primary kecamatan"></p></span></td>
                    </tr>
                    </tbody>
				</table>
                <table class="table table-head-bg-primary" id="judulLokasi">
                    <thead>
                        <tr>
                        <th >Data Lokasi</th>
                            <th ></th>
                        </tr>
                        <tr>
                    </thead>

				</table>
                <!-- lokasi -->
                <table class="table">
                    <tr>
                    <div id="map" style="width:100%;height:480px;"></div>
                    </tr>
				</table>

                <table class="table table-head-bg-primary" id="judulLokasi">
                    <thead>
                        <tr>
                        <th >Gambar Rumah</th>
                            <th ></th>
                        </tr>
                        <tr>
                    </thead>

				</table>
                <!-- lokasi -->
                <table class="table">
                    <tr>
                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                        <div id="slidenya">
                        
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
				</table>


                <table class="table table-head-bg-primary" id="judulPenilaian">
                    <thead>
                        <tr>
                            <th >Data Penilaian</th>
                            <th ></th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td width="25%">
                            <p>Aspek Keselamatan    </p>
                        </td>
                        <td width="75%"><p class="text-primary namapemilik"></p></span></td>
                    </tr>
                    <tr>
                        <td width="25%">
                            <p>Aspek Kesehatan</p>
                        </td>
                        <td width="75%"><p class="text-primary alamat"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Aspek Komponen dan Bahan Bangunan</p>
                        </td>
                        <td><p class="text-primary desa"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Kecamatan</p>
                        </td>
                        <td><p class="text-primary kecamatan"></p></span></td>
                    </tr>
                    </tbody>
				</table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">keluar</button>
                <button type="button" class="btn btn-primary" id="btnSimpan"  value=''>Cetak</button>
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->



<script>

function loadMap(lat, lng) {
    const point = PerkimMap.coordinates(lat, lng);
    const map = PerkimMap.satellite('map', point, point ? 21 : 13);
    PerkimMap.bindLocation(map, point);
}

$(document).ready(()=>{
    
    let map;
    var litlang;
    var lat;
    var long;

	//Datatable user
    const listData = $('#tabelrumah').DataTable({
        dom: 'frtip',
        "columnDefs": [
                        { "width": "12%", "targets": 4 }
                    ],
        "info":     false,
        "responsive": true,
        "lengthChange": true,
        "oLanguage": {
                        "sSearch": "Cari "
                        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
        'url':'<?=base_url('rumah/getDataRumah')?>'
        },
        'columns': [
		
            { data: 'nama'},
            { data: 'alamat' },
            { data: 'kelurahan' },
            { data: 'kecamatan' },
            { data: 'aksi' }
        
        ],
    });



    $(document).on("click",".viewRumah",function(){
        var id = $(this).attr('id');
        $.ajax({
            url: '<?= base_url('rumah/getRumahId') ?>',
            method: 'POST',
            data: {id:id},
            dataType: 'JSON',
            beforeSend: () => {
                // $('#loading').prepend(loading);
            }
        }).done(resp => {
            
            var data = resp.data;
            

            if (resp.success) {
                litlang = data.litlang
                lat = data.lat;
                long = data.long;
                loadMap(lat, long);
                
                $('#modalDetailRumah').modal('show');
                
                $(".namapemilik").html(data.nama);
                $(".alamat").html(data.alamat);
                $(".desa").html(data.kelurahan);
                $(".kecamatan").html(data.kecamatan);
                //slide gambar

                var row =`<div class="carousel-inner" >
                            <div class="carousel-item active">
                                <img class="d-block w-100"  src="<?=base_url('assets/img/rumah/${data.foto1} ')?>"alt="First slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="<?=base_url('assets/img/rumah/${data.foto2} ')?>" alt="Second slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100" src="<?=base_url('assets/img/rumah/${data.foto3} ')?>" alt="Third slide">
                            </div>
                        </div>`;

                $("#slidenya").html(row);


                //ganti warna heder
                if(data.status==1) {
                    $('#layak').removeClass('modal-header  bg-primary').addClass('modal-header bg-primary');
                    $('#layak').removeClass('modal-header  bg-danger').addClass('modal-header bg-primary');
                    $(".judulRumah").html('<i class="la la-heart-o"></i> Rumah Layak Huni'); 
                    $('#judulData').removeClass('table table-head-bg-primary').addClass('table table-head-bg-primary');
                    $('#judulData').removeClass('table table-head-bg-danger').addClass('table table-head-bg-primary');
                    $('#judulPenilaian').removeClass('table table-head-bg-primary').addClass('table table-head-bg-primary');
                    $('#judulPenilaian').removeClass('table table-head-bg-danger').addClass('table table-head-bg-primary');
                    $('#judulLokasi').removeClass('table table-head-bg-primary').addClass('table table-head-bg-primary');
                    $('#judulLokasi').removeClass('table table-head-bg-danger').addClass('table table-head-bg-primary');
                    
                } else {
                    $('#layak').removeClass('modal-header  bg-primary').addClass('modal-header bg-danger');
                    $('#layak').removeClass('modal-header  bg-danger').addClass('modal-header bg-danger');
                    $(".judulRumah").html('<i class="la la-meh-o"></i> Rumah Tidak Layak Huni');
                    $('#judulData').removeClass('table table-head-bg-primary').addClass('table table-head-bg-danger');
                    $('#judulData').removeClass('table table-head-bg-danger').addClass('table table-head-bg-danger');
                    $('#judulPenilaian').removeClass('table table-head-bg-primary').addClass('table table-head-bg-danger');
                    $('#judulPenilaian').removeClass('table table-head-bg-danger').addClass('table table-head-bg-danger');
                    $('#judulLokasi').removeClass('table table-head-bg-primary').addClass('table table-head-bg-danger');
                    $('#judulLokasi').removeClass('table table-head-bg-danger').addClass('table table-head-bg-danger');
                   
                }
              
                
            } else {
                $('#loading').empty();
            }
        });
       
    });

        
});


</script>

