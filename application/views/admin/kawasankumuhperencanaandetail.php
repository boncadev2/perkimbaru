<script src="http://maps.googleapis.com/maps/api/js"></script>  



	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">Detail  <?=$rumah[0]->nama_kawasan?></h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body xl">

                            <table id="tabelkawasankumuhperencanaan" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
									<th style="color:white; font-size:10pt;">Deliniasi kumuh</th>
                                    <th style="color:white; font-size:10pt;">Luas Deliniasi</th>
                                    <th style="color:white; font-size:10pt;">Jumlah Penduduk</th>
                                    <th style="color:white; font-size:10pt;">Jumlah KK</th>
                                    <th style="color:white; font-size:10pt;">Jumlah MBR</th>
    
                                    <th>id</th>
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
    const listData = $('#tabelkawasankumuhperencanaan').DataTable({
    
        dom: 'Bfrtip',
        buttons: [
			{
                text: 'Tambah',
                className: 'button-tambah btn btn-rounded btn-danger btn-xs',

                
            },
            {
                    text: 'Cetak',
                    className: 'button-cetak btn btn-rounded btn-info btn-xs',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
            },
            {
                    text: 'export',
                    className: 'button-export btn btn-rounded btn-warning btn-xs',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             }


        ],

        "columnDefs": [
                        { "width": "12%", 
                          "targets":3 },
                          { 'visible': false, 'targets': [5] }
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
            'data': {'id':'<?=$rumah[0]->id_kawasan?>'},
            'url':'<?=base_url('permukiman/getperencanaandetail/')?>'
        },
        'columns': [
		
            { data: 'deliniasi_kumuh'},
            { data: 'luas'},
            { data: 'jumlah_jiwa' },
            { data: 'jumlah_kk' },
            { data: 'jumlah_mbr' },
            { data: 'id' }
        
        ],
    });

    $('#tabelkawasankumuhperencanaan  tbody').on( 'click', 'tr', function () {
        console.log( listData.row(this).data().id);
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('permukiman/viewPerencanaan/')?>'+id;
    } );

    $(document).on("click",".button-tambah",function(){

        <?php if($this->session->userdata('role') == 1 || $this->session->userdata('role') == 6 || $this->session->userdata('role') == 0){ ?>
            window.location.href = '<?=base_url('permukiman/addPerencanaan/').$id?>';
            <?php } else { ?>
            alert('anda tidak memiliki akses');
         <?php }?>

       
       
    });

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPerencanaanDetailPDF/').$id.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPerencanaanDetail/').$id.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });
    

        
});





</script>

