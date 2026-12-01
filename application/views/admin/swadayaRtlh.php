
	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rumah Tidak Layak Huni
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data rekap rumah tidak layak huni
                            </p>

                              <div class="table-responsive">
                            <table id="tabelrtlh" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;">Desa</th>
									<th style="color:white; font-size:10pt;">ID</th>
                                    <th style="color:white; font-size:10pt;">Nama Pemilik</th>
                                    <th style="color:white; font-size:10pt;">NIK</th>
                                    <th style="color:white; font-size:10pt;">Alamat</th>
                                    <th style="color:white; font-size:10pt;">Aksi</th>
                                </tr>

                            </table>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->





<script>


$(document).ready(()=>{
    
    let map;
    var litlang;
    var lat;
    var long;

	//Datatable user
    const listData = $('#tabelrtlh').DataTable({

     <?php if($this->session->userdata('isLogin') == TRUE ): ?>
        dom: 'Bfrtip',
        buttons: [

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


                ],
        <?php else: ?>
        dom: 'frtip',

         <?php endif; ?>
       
        "columnDefs": [
                        { "width": "12%", "targets": 6 },
                        { 'visible': false, 'targets': [6] }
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
        'url':'<?=base_url('swadaya/getDataRTLH')?>'
        },
        'columns': [
		
        { data: 'nama_kecamatan'},
        { data: 'nama_desa' },
        { data: 'id_rumah' },
        { data: 'nama' },
        { data: 'nik' },  
        { data: 'alamat' },
        { data: 'id' }
    
    ],
    });


    $('#tabelrtlh  tbody').on( 'click', 'tr', function () {
    
        id = listData.row(this).data().id;
        <?php if($this->session->userdata('isLogin') == TRUE ) {   ?>
            window.location.href = '<?=base_url('swadaya/getrtlhid/')?>'+id;
        <?php }?>
       
    } );

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('swadaya/cetakRtlhPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('swadaya/exportExcelRTLH/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

        
});







</script>

