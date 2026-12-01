

	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rekap Data / Inventarisasi Rumah Terdampak Bencana
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data rekap rumah terdampak bencana
                            </p>
                        <div class="table-responsive"> 
                            <table id="tabelrumahterdampakbencana" class="table table-bordered  mt-4 dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Desa</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Jenis Bencana</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Tanggal Kejadian</th>
									<th style="color:white; font-size:10pt;" width="25%" colspan="3">Kondisi Kerusakan Rumah Terdampak(UNIT)</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Rencana Penanganan</th>
                                    
                                </tr>
                                <tr bgcolor="#4BACC6">
                                    <th style="color:white; font-size:10pt;" width="25%">Rusak Berat</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Rusak Sedang</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Rusak Ringan</th>
                                </tr>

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
    
    let map;
    var litlang;
    var lat;
    var long;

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
                        { "width": "12%", "targets": 7}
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
        'url':'<?=base_url('rumahTerdampakBencana/getDataRumaBencanaRekap')?>'
        },
        
        'columns': [
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'jenis_bencana'},
            { data: 'tahun_kejadian'},
            { data: 'rusak_berat' },
            { data: 'rusak_sedang' },
            { data: 'rusak_ringan' },
            { data: 'rencana_penanganan' }
            

        ],
    });



    $(document).on("click",".viewRumah",function(){
        var id = $(this).attr('id');
        
        window.location.href = '<?=base_url('rumahTerdampakBencana/getrumahterdampakbencanaid/')?>'+id;
       
    });


    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahTerdampakBencana/cetakRekapPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahTerdampakBencana/exportExcelRekap/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


    

        
});

</script>

