
	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rekap Data e-Tek Ruhana / Rutena
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data e-Tek Ruhana yang ditangani
                            </p>
                        <div class="table-responsive"> 
                            <table id="tabelrumahterdampakbencana" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;" width="25%" >Kecamatan</th>
                                    <th style="color:white; font-size:10pt;" width="25%" >Desa</th>
                                    <th style="color:white; font-size:10pt;" width="25%" >Kode</th>
                                    <th style="color:white; font-size:10pt;" width="25%" >Nama Pemilik</th>
									<th style="color:white; font-size:10pt;" width="25%" >NIK</th>
                                    <th style="color:white; font-size:10pt;" width="25%" >Alamat</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Tahun </th>
                                    <th style="color:white; font-size:10pt;" width="25%">Dana</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Sumber Dana</th>
                                    <th style="color:white; font-size:10pt;" width="25%">id</th>
                                </tr>

                            </table>
                            </div>
                        </div>
                        </div>

                        </div>





<script>


$(document).ready(()=>{
    
	//Datatable user
    const listData = $('#tabelrumahterdampakbencana').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                   text: '<i class="fa fa-file-export"></i> Export',
                    className: 'button-export btn btn-rounded btn-light btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             },
             {
                    text:'<i class="fa fa-print"></i> Cetak',
                    className: 'button-cetak btn btn-rounded btn-light btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
            }


        ],

        "columnDefs": [
                        { "width": "12%", "targets": 9},
                        { 'visible': false, 'targets': [9] }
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
        'url':'<?=base_url('rumahTerdampakBencana/getDataRumaBencanaTangani')?>'
        },
        
        'columns': [
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'id_rumah'},
            { data: 'nama'},
            { data: 'nik' },
            { data: 'alamat' },
            { data: 'tahun_terlayani' },
            { data: 'jumlah_dana' },
            { data: 'sumber_dana' },
            { data: 'id_bencana' }


        ],
    });

    $('#tabelrumahterdampakbencana  tbody').on( 'click', 'tr', function () {
        console.log( listData.row(this).data().id_bencana );
        id = listData.row(this).data().id_bencana;
        window.location.href = '<?=base_url('rumahTerdampakBencana/getrumahterdampakbencanaid/')?>'+id;
    } );


    $(document).on("click",".viewRumah",function(){
        var id = $(this).attr('id');
        
        window.location.href = '<?=base_url('rumahTerdampakBencana/getrumahterdampakbencanaid/')?>'+id;
       
    });


    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahTerdampakBencana/cetakDitanganiPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahTerdampakBencana/exportExcelDitangani/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


    

        
});



</script>

