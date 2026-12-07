
	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rekap Pelaksanaan PISEW Kabupaten Kampar
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data rekap peleksanaan
                            </p>


                        <div class="table-responsive"> 
                            <table id="tablepisew" class="table table-bordered  mt-4 dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th th style="color:white; font-size:10pt;">Desa</th>
                                    <th th style="color:white; font-size:10pt;">Jenis Pekerjaan</th>
                                    <th th style="color:white; font-size:10pt;">Rincian Lokasi / Alamat</th>
									<th th style="color:white; font-size:10pt;">Biaya Pembangunan</th>
                                    <th th style="color:white; font-size:10pt;">Serah Terima</th>
                                    <th th style="color:white; font-size:10pt;">Tahun Pembangunan</th>
                                    <th th style="color:white; font-size:10pt;">Id</th>
                                    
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
    <?php if (cekAkses(33, 'is_create')) : ?>
    var domLayout = 'Bfrtip';
    var buttonsConfig = [
        {
             
           text: '<i class="fa fa-database"></i> Tambah Data',
            className: 'button-tambah btn btn-rounded btn-danger btn-sm ',
                action: function ( e, dt, node, config ) {
                    // $("#btnSimpan").html('Simpan');
                    // $('#formUser').trigger("reset");
                    // $('#modalTambahRumah').modal('show');
                    // $('#outputgambar').attr('src','<?=base_url('assets/img/noimage.jpeg')?>');
                    // $("#btnSimpan").attr('value', 'save'); 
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
    <?php else: ?>
    var domLayout = 'frtip';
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

    <?php endif; ?>

    const listData = $('#tablepisew').DataTable({
        dom: 'Bfrtip',
        buttons: buttonsConfig,

        "columnDefs": [
                        { "width": "12%", "targets":7},
                        { 'visible': false, 'targets': [7] }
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
        'url':'<?=base_url('permukiman/getDataRekap')?>'
        },
        
        'columns': [

            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'jenis_kegiatan'},
            { data: 'alamat'},
            { data: 'biaya_pembangunan' },
            { data: 'serah_terima' },
            { data: 'tahun_bangun' },
            { data: 'id' },

            

        ],
    });



    <?php if (cekAkses(33, 'is_view')): ?>
    $('#tablepisew  tbody').on( 'click', 'tr', function () {
        console.log( listData.row(this).data().id);
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('permukiman/getpisewid/')?>'+id;
    } );
    <?php endif; ?>

    $(document).on("click",".button-tambah",function(){
            window.location.href = '<?=base_url('permukiman/pisewadd/')?>';
       
    });


    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPisewPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPisew/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

        
});


</script>

