

	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rekap Data Kawasan Kumuh
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data rekap kawasan kumuh Kabupaten kampar
                            </p>


                            <div class="table-responsive"> 
                            <table id="tabelkawasankumuhperencanaan" class="table table-bordered mt-4 dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;">Nama Kawasan</th>
                                    <th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;">Desa</th>
									<th style="color:white; font-size:10pt;">Deliniasi Kumuh</th>
                                    <th style="color:white; font-size:10pt;">Total Luas Wilayah</th>
                                    <th style="color:white; font-size:10pt;">Total Luas Kawasan kumuh</th>
                                    <th style="color:white; font-size:10pt;">Tingkat Kumuh</th>
                                    <th style="color:white; font-size:10pt;">Detail</th>
                                    <th style="color:white; font-size:10pt;">id</th>
                                </tr>

                            </table>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->

<script>


$(document).ready(()=>{

	//Datatable user
    <?php if (cekAkses(31, 'is_create')) : ?>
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
    <?php elseif ($this->session->userdata('isLogin') == TRUE): ?>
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
    const listData = $('#tabelkawasankumuhperencanaan').DataTable({
        
        dom: domLayout,
        buttons: buttonsConfig,
        "columnDefs": [
                        { "width": "12%", 
                          "targets":3 },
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
        'url':'<?=base_url('permukiman/getperencanaan')?>'
        },
        'columns': [
		
            { data: 'nama_kawasan'},
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'jumlahrt' },
            { data: 'luas_kelurahan' },
            { data: 'total_luas' },
            { data: 'kategori_kumuh' },
            { data: 'aksi' },
            { data: 'id' }
        
        ],
    });

    $('#tabelkawasankumuhperencanaan  tbody').on( 'click', 'td', function () {
        
        let cellIndex = listData.cell(this).index().column;
        
        if (cellIndex === 0) {

            let data = listData.row(this).data();
            let id = data.id;
            console.log(id);
             window.location.href = '<?=base_url('permukiman/addPerencanaan/')?>'+id;
            // window.location.href = '<?=base_url('permukiman/getkawasankumuhdetail/')?>'+id;
        } else if ( cellIndex ===7){
            
            let data = listData.row(this).data();
            let id = data.id;
            console.log(id);
           
               window.location.href = '<?=base_url('permukiman/getkawasankumuhdetailprofil/')?>'+id;
            
        }
    
        
    } );

    $(document).on("click",".button-tambah",function(){
       
            window.location.href = '<?=base_url('permukiman/addperencanaanprofil/')?>';
    });
    
    $(document).on("click",".viewRumah",function(){
        window.location.href = '<?=base_url('permukiman/getkawasankumuhdetail/')?>'+id;
       
    });


    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPerencanaanPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPerencanaan/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


    
        
});



</script>

