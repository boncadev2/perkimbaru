


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rumah Terdampak Bencana Kab. Kampar
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data rumah terdampak bencana
                            </p>
                        <div class="table-responsive"> 
                            <table id="tabelrumahterdampakbencana" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr  bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Jenis Bencana</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Tahun Kejadian</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Desa</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">RW</th>
									<th style="color:white; font-size:10pt;" width="25%" rowspan="2">RT</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Alamat</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Nama Kepala Keluarga</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">NIK</th>
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2">Jumlah Anggota Keluarga</th>
                                    <th style="color:white; font-size:10pt;" width="25%" colspan="2">Kondisi Ekonomi</th>
                                    <th style="color:white; font-size:10pt;" width="25%" colspan="3">Tingkat Kerusakan</th>    
                                    <th style="color:white; font-size:10pt;" width="25%" colspan="3">Status Kepemilikan</th>  
                                    <th style="color:white; font-size:10pt;" width="25%" rowspan="2" >Aksi</th>
                                </tr>
                                <tr  bgcolor="#4BACC6">
                                    <th style="color:white; font-size:10pt;" width="25%">MBR</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Non MBR</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Rusak Ringan</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Rusak Sedang</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Rusak Berat</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Milik</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Sewa</th>
                                    <th style="color:white; font-size:10pt;" width="25%">Lainnya</th>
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
                        { "width": "12%", "targets": 18},
                        { 'visible': false, 'targets': [18] }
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
        'url':'<?=base_url('rumahTerdampakBencana/getDataRumaBencana')?>'
        },
        'columns': [
            { data: 'jenis_bencana'},
            { data: 'tahun_kejadian'},
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'rw' },
            { data: 'rt' },
            { data: 'alamat' },
            { data: 'nama' },
            { data: 'nik' },
            { data: 'jumlahKK' },
            { data: 'mbr' },
            { data: 'non_mbr' },
            { data: 'rusak_ringan' },
            { data: 'rusak_sedang' },
            { data: 'rusak_berat' },
            { data: 'milik' },
            { data: 'sewa' },
            { data: 'lain' },
            { data: 'aksi' }
        
        ],
    });

    
    $('#tabelrumahterdampakbencana  tbody').on( 'click', 'tr', function () {
        console.log( listData.row(this).data().aksi );
        id = listData.row(this).data().aksi;
        <?php if($this->session->userdata('isLogin') == TRUE) {?>
            window.location.href = '<?=base_url('rumahTerdampakBencana/getrumahterdampakbencanaid/')?>'+id;
            <?php } else { ?>
           
         <?php }?>


        
    } );

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahTerdampakBencana/cetakRincianPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahTerdampakBencana/exportExcelRincian/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


        
});




</script>

