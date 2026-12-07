
	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                              Peningkatan Kualitas
  
                            </h5>
                                <p class="text-muted mb-0 small">
                                Data pembangunan rumah layak huni berdasarkan wilayah
                                </p>

                            <div class="table-responsive">
                            <table id="tabelrtlh" class="table table-bordered  mt-4 dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;">Desa</th>
                                    <th style="color:white; font-size:10pt;">Nama Pemilik</th>
                                    <th style="color:white; font-size:10pt;">nik</th>
                                    <th style="color:white; font-size:10pt;">alamat</th>
                                    <th style="color:white; font-size:10pt;">Tahun</th>
                                    <th style="color:white; font-size:10pt;">Dana</th>
                                    <th style="color:white; font-size:10pt;">Sumber Dana</th>
                                    <th style="color:white; font-size:10pt;">Status</th>
                                    <th style="color:white; font-size:10pt;">id</th>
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
     <?php if (cekAkses(21, 'is_create')) : ?>
  
    var buttonsConfig = [
        {
             
           text: '<i class="fa fa-database"></i> Tambah ',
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
    <?php else: ?>
        <?php if($this->session->userdata('isLogin') == TRUE ): ?>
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
    <?php endif; ?>
    const listData = $('#tabelrtlh').DataTable({
        dom: 'Bfrtip',
        buttons:buttonsConfig,
        "columnDefs": [
                        { "width": "12%", "targets": 9 },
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
        'url':'<?=base_url('swadaya/getdatapeningkatankualitas')?>'
        },
        'columns': [
		
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'nama' },
            { data: 'nik' },
            { data: 'alamat' },
            { data: 'tahun' },
            { data: 'jumlah_dana' },
            { data: 'sumber_dana' },
            { data: 'status_swadaya' },
            { data: 'id' }
    
         ],
    });


    $(document).on("click",".button-tambah",function(){

            window.location.href = '<?=base_url('swadaya/addPeningkatanKualitas/')?>';
       
    });

    $('#tabelrtlh  tbody').on( 'click', 'tr', function () {
      
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('swadaya/getpeningkatankualitasid/')?>'+id;
    } );

  

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('swadaya/cetakPeningkatanPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('swadaya/exportExcelPeningkatan/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


        
});


$(function() {
        //rumahumum
        const collapseExample = $("#rumahumum");
        
        collapseExample.on("shown.bs.collapse", function() {
            localStorage.setItem("collapseExample", "show");
            });

        collapseExample.on("hidden.bs.collapse", function() {
            localStorage.setItem("collapseExample", "hide");
        });

        const showExampleCollapse = localStorage.getItem("collapseExample");

        if (showExampleCollapse === "show") {
            collapseExample.collapse("show");
        } else {
            collapseExample.collapse("hide");
        }


 });

 $(function() {
        //rumahumum
        const collapseExample = $("#rumahswadaya");
        
        collapseExample.on("shown.bs.collapse", function() {
            localStorage.setItem("collapseExample", "show");
            });

        collapseExample.on("hidden.bs.collapse", function() {
            localStorage.setItem("collapseExample", "hide");
        });

        const showExampleCollapse = localStorage.getItem("collapseExample");

        if (showExampleCollapse === "show") {
            collapseExample.collapse("show");
        } else {
            collapseExample.collapse("hide");
        }


 });

 $(function() {
        //rumahumum
        const collapseExample = $("#rlh");
        
        collapseExample.on("shown.bs.collapse", function() {
            localStorage.setItem("collapseExample", "show");
            });

        collapseExample.on("hidden.bs.collapse", function() {
            localStorage.setItem("collapseExample", "hide");
        });

        const showExampleCollapse = localStorage.getItem("collapseExample");

        if (showExampleCollapse === "show") {
            collapseExample.collapse("show");
        } else {
            collapseExample.collapse("hide");
        }


 });

</script>

