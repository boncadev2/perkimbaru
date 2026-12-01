<script src="http://maps.googleapis.com/maps/api/js"></script>  
<style>

div.dt-buttons {

margin-bottom: -45px;
float: right;
}

.dataTables_filter {
/* float: right !important; */
margin-right: 105px;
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
				<h4 class="page-title">Rumah <?=$kat=='pabung'?'Pabung 5':'Lontiok'?> </h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body xl">

                            <table id="tabelrumahumum" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr>
									<!-- <th>No</th> -->
                                    <th>Kecamatan</th>
                                    <th>Desa</th>
									<th>ID Rumah</th>
                                    <th>Nama Pemilik</th>
                                    <th>Alamat</th>
                                    <th>RLH/RTL</th>
                                    <th>Aksi</th>
                                </tr>

                            </table>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
					</div>
				</div>
                </div>
                </div>




<script>


$(document).ready(()=>{

	//Datatable user
    const listData = $('#tabelrumahumum').DataTable({
        dom: 'Bfrtip',
        buttons: [
			{
                text: 'Export Excel',
                className: 'button-tambah btn btn-rounded btn-danger btn-xs',
                action: function ( e, dt, node, config ) {
                    // $("#btnSimpan").html('Simpan');
                    // $('#formUser').trigger("reset");
                    // $('#modalTambahRumah').modal('show');
                    // $('#outputgambar').attr('src','<?=base_url('assets/img/noimage.jpeg')?>');
                    // $("#btnSimpan").attr('value', 'save'); 
                }
                
            },


        ],

        "columnDefs": [
                        { "width": "12%", "targets": 6 }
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
            'data': {'desa':'<?=$desa?>','kec':'<?=$kec?>'},
            'url':'<?=base_url('masterData/getDetailMasterRumahTradisional')?>'
        },
        'columns': [
		
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'id_rumah' },
            { data: 'nama' },
            { data: 'alamat' },
            { data: 'status' },
            { data: 'aksi' }
        
        ],
    });



    $(document).on("click",".viewRumah",function(){
        var id = $(this).attr('id');
        
        window.location.href = '<?=base_url('rumahTradisional/getrumahpabungid/')?>'+id;
       
    });

    $(document).on("click",".button-tambah",function(){
        window.location.href = '<?=base_url('masterdata/exportExcelRLHRTLH/')?>';
       
    });
    

        
});


</script>

