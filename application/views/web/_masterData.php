
<style>

    div.dt-buttons {

    margin-bottom: -45px;
    float: right;
    }

    .dataTables_filter {
    /* float: right !important; */
    margin-right: 105px;
    }


</style>



	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">Master Rumah</h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
                <div class="card">
                        <div class="card-body xl">
                        <div class="panel panel-primary">
                        <div class="panel-body">
                        <div class="table-responsive"> 
                            <table id="tabelmasterrumah" class="table table-bordered dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr>
                                    <td rowspan="2"  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">Kecamatan</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center"  style="color:white; font-size:10pt;" >Desa</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center"  style="color:white; font-size:10pt;" >Total Rumah Seluruhnya</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center"  style="color:white; font-size:10pt;">Jumlah Rumah Ber IMB/PBG</th>
                                    <td colspan="3"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;" >Rumah Umum</th>
                                    <td colspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Rumah Tradisional</th>
                                    <td colspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Jumlah Rumah Subsidi & Komersil</th>
                                    <td colspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;" >Jumlah Rumah Swadaya yang ditangani</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Rumah Susun</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Rumah Khusus</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;" >Rumah Terdampak Bencana</th>
                                </tr>

                                <tr>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Jumlah</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >RLH</th>
                                    <td  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">RTLH</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Uma Lontiok</th>
                                    <td  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">Uma Pabung 5</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Jumlah Komplek Perumahan</th>
                                    <td  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">Jumlah Rumah Subsidi & Komersil </th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >RLH</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Bedah Rumah </th>
                                </tr>

                                </thead>

                            </table>
                            </div>
                        </div>
                        </div>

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
     $('#tabelmasterrumah').DataTable({
        
        dom: 'Bfrtip',
        buttons: [
			{
                text: 'Export Excel',
                className: 'button-tambah btn btn-rounded btn-warning btn-xs',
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
                        { "width": "12%", "targets": 15 }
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
         'url':'<?=base_url('masterData/getDataMaster')?>'
        },
        'columns': [
		
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'total_rumah' },
            { data: 'total_imb' },
            { data: 'jumlah_rumah_umum' },
            { data: 'rumah_rlh' },
            { data: 'rumah_rtlh' },
            { data: 'rumah_lontiok' },
            { data: 'rumah_pabung' },
            { data: 'jumlah_komplek_komersil' },
            { data: 'rumah_rumah_komersil' },
            { data: 'swadaya_rlh' },
            { data: 'swadaya_bedah' },
            { data: 'rumah_susun' },
            { data: 'rumah_khusus' },
            { data: 'rumah_bencana' }
        
        ],
    });

    

        
});


</script>

