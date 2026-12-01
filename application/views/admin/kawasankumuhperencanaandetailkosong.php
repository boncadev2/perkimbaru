<script src="http://maps.googleapis.com/maps/api/js"></script>  
<style>

    div.dt-buttons {

    margin-bottom: -45px;
    float: right;
    }

    /* .dataTables_filter {
    float: right !important;
    margin-right: 75px;
    } */


    div.dt-buttons {

    margin-bottom: -45px;
    float: right;
    }

    .dataTables_filter {
    /* float: right !important; */
    margin-right: 75px;
    }



</style>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">Detail Kawasan <?=$rumah[0]->nama_kawasan?></h4>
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
                action: function ( e, dt, node, config ) {
                    // $("#btnSimpan").html('Simpan');
                    // $('#formUser').trigger("reset");
                    // $('#modalTambahRumah').modal('show');
                    // $('#outputgambar').attr('src','<?=base_url('assets/img/noimage.jpeg')?>');
                    // $("#btnSimpan").attr('value', 'save'); 
                }
                
            },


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
            'data': {'id':'0'},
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
        window.location.href = '<?=base_url('permukiman/addPerencanaan/').$id?>';
       
    });

    
    

        
});

$(function() {
        //rumahumum
        const collapseExample = $("#pemukiman");
        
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
        const collapseExample = $("#kumuh");
        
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

