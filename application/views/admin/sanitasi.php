<script src="http://maps.googleapis.com/maps/api/js"></script>  


<!-- <?php 
    if($this->session->userdata('isLogin') != TRUE ) {  
    redirect('web');
    }
?>  -->


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
                    <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                                Rekap Data Penerima Manfaat Program Air Limbah
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data penerima manfaat program sanitasi dan air limbah.
                            </p>

                        <div class="table-responsive"> 
                            <table id="tablepisew" class="table table-bordered  mt-4 dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;" width="25%">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Desa</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Program </th>
                                    <th style="color:white; font-size:10pt;" width="25%">Jenis Kegiatan</th>
									<th style="color:white; font-size:10pt;" width="25%">Kode</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Nama Pemlilik</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Nik</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Alamat</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Tahun</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Dana</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Sumber Dana</th>
                        
                                    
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

    <?php if (cekAkses(34, 'is_create')) : ?>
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
    var buttonsConfig = [];

    <?php endif; ?>


    const listData = $('#tablepisew').DataTable({
        dom: 'Bfrtip',
        buttons: buttonsConfig,

        "columnDefs": [
                        { "width": "12%", "targets":10},
                        // { 'visible': false, 'targets': [6] }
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
        'url':'<?=base_url('permukiman/getDataSanitasiManfaat')?>'
        },
        
        'columns': [


            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'program'},
            { data: 'jenis_kegiatan'},
            { data: 'id' },
            { data: 'nama' },
            { data: 'nik' },
            { data: 'alamat' },
            { data: 'tahun_bangun' },
            { data: 'biaya' },
            { data: 'sumber_dana' },

            

        ],
    });



    $('#tablepisew  tbody').on( 'click', 'tr', function () {
        console.log( listData.row(this).data().id);
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('permukiman/getsanitasimanfaatid/')?>'+id;
    } );

    $(document).on("click",".button-tambah",function(){
        window.location.href = '<?=base_url('permukiman/sanitasimanfaatadd/')?>';

       
    });


    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakSanitasiPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelSanitasi/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    

        
});

</script>

