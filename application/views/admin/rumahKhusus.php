
	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rumah Khusus
                            </h5>
                            <p class="text-muted mb-0 small">
                                Kelola dan monitor data rumah khusus
                            </p>


                        <div class="table-responsive"> 
                            <table id="tabelrumahkhusus" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>

                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;">Desa</th>
									<th style="color:white; font-size:10pt;">ID</th>
                                    <th style="color:white; font-size:10pt;">Nama Pemilik</th>
                                    <th style="color:white; font-size:10pt;">NIK</th>
                                    <th style="color:white; font-size:10pt;">Alamat</th>
                                    <th style="color:white; font-size:10pt;">Tahun</th>
                                    <th style="color:white; font-size:10pt;">Sumber Dana</th>
                                    <th style="color:white; font-size:10pt;">id</th>
                                </tr>

                            </table>

                        </div>
                    </div>

	        </div>
	</div>


<script>


$(document).ready(()=>{
    
    let map;
    var litlang;
    var lat;
    var long;

	//Datatable user
        <?php if (cekAkses(24, 'is_create')) : ?>

        var domLayout = 'Bfrtip';

        var buttonsConfig = [
                {
                    
                    text: '<i class="fa fa-database"></i> Tambah Data',
                    className: 'button-tambah btn btn-rounded btn-danger btn-sm ',
                        action: function ( e, dt, node, config ) {

                        }
                        
                    
                },
                {
                        text:'<i class="fa fa-print"></i> Cetak',
                        className: 'button-cetak btn btn-rounded btn-light btn-sm ',
                        action: function (e, dt, node, conf) {
                            // alert('Button 3 clicked on');
                        }
                },
                {
                        text: '<i class="fa fa-file-export"></i> Export',
                        className: 'button-export btn btn-rounded btn-light btn-sm ',
                        action: function (e, dt, node, conf) {
                            // alert('Button 3 clicked on');
                        }
                }

        ];
        

        <?php elseif($this->session->userdata('isLogin') == TRUE ): ?>
        var domLayout = 'Bfrtip';

        var buttonsConfig = [
                {
                        text:'<i class="fa fa-print"></i> Cetak',
                        className: 'button-cetak btn btn-rounded btn-light btn-sm ',
                        action: function (e, dt, node, conf) {
                            // alert('Button 3 clicked on');
                        }
                },
                {
                        text: '<i class="fa fa-file-export"></i> Export',
                        className: 'button-export btn btn-rounded btn-light btn-sm ',
                        action: function (e, dt, node, conf) {
                            // alert('Button 3 clicked on');
                        }
                }

        ];

        <?php else: ?>
        
        var domLayout = 'frtip';

        var buttonsConfig = [
        ];

        <?php endif; ?>
        const listData = $('#tabelrumahkhusus').DataTable({
        dom: domLayout,
        buttons: buttonsConfig,

        "columnDefs": [
                        { "width": "12%", "targets": 8 },
                        { 'visible': false, 'targets': [8] }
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
        'url':'<?=base_url('rumahKhusus/getDataRumahkhusus')?>'
        },
        'columns': [
		
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'id_rumah' },
            { data: 'nama' },
            { data: 'nik' },
            { data: 'alamat' },
            { data: 'tahun' },
            { data: 'sumber_dana' },
            { data: 'id' }
        
        ],
    });


    $(document).on("click",".button-tambah",function(){
        
        <?php if($this->session->userdata('role') == 1 ){ ?>
            window.location.href = '<?=base_url('rumahKhusus/addrumahkhusus/')?>';

            <?php } else { ?>
            alert("Anda bukan Admin")
         <?php }?>
       
    });
    

    $('#tabelrumahkhusus  tbody').on( 'click', 'tr', function () {
   
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('rumahKhusus/getrumahkhususid/')?>'+id;
    } );



    $(document).on("click",".button-export",function(){

        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahKhusus/exportExcel/')?>';

            <?php } else { ?>
        
        <?php }?>

    });

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahKhusus/cetakKhususPDF/')?>';
            <?php } else { ?>

        <?php }?>
    });



        
});

    


</script>

