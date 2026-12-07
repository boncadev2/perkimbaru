
<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                              Rumah Pabung 5
                            </h5>
                            <p class="text-muted mb-0 small">
                                Kelola dan monitor data rumaah pabung 5.
                            </p>
                            <div class="table-responsive">
                            <table id="tabelrumahpabung" class="table table-bordered  mt-4 dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
									 <th style="color:white; font-size:10pt;">Gambar</th>
                                    <th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;">Desa</th>
									<th style="color:white; font-size:10pt;">ID</th>
                                    <th style="color:white; font-size:10pt;">Nama Pemilik</th>
                                    <th style="color:white; font-size:10pt;">Tahun Bangun</th>
                                   
                                    <th style="color:white; font-size:10pt;">RLH/RTL</th>
                                    <th style="color:white; font-size:10pt;">id</th>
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
    const listData = $('#tabelrumahpabung').DataTable({
        dom: 'Bfrtip',
        buttons: [
			<?php if (cekAkses([12, 16], 'is_create')) : ?>
			{
                text: '<i class="fa fa-database"></i> Tambah Data',
            className: 'button-tambah btn  btn-sm ',
                action: function ( e, dt, node, config ) {
                    // $("#btnSimpan").html('Simpan');
                    // $('#formUser').trigger("reset");
                    // $('#modalTambahRumah').modal('show');
                    // $('#outputgambar').attr('src','<?=base_url('assets/img/noimage.jpeg')?>');
                    // $("#btnSimpan").attr('value', 'save'); 
                }

                
            },
               <?php endif; ?>
                <?php if($this->session->userdata('isLogin') == TRUE ): ?>
            {
                     text:'<i class="fa fa-print"></i> Cetak',
                    className: 'button-cetak btn btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             },
            {
                   text: '<i class="fa fa-file-export"></i> Export',
                    className: 'button-export btn-sm ',
                    action: function (e, dt, node, conf) {
                      
                    }
             }
             <?php endif; ?>


        ],

        "columnDefs": [
            // Kolom 0 (Gambar) selalu tampil di semua ukuran layar (tidak disembunyikan ke bawah)
            { "className": "all", "targets": 0 }, 
            
            // Konfigurasi asli Anda
            { "width": "12%", "targets": 7 },
            { "visible": false, "targets": [7] }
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
        'url':'<?=base_url('rumahTradisional/getDataRumahPabung')?>'
        },
        'columns': [
		  { data: 'foto1' },
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'id_rumah' },
            { data: 'nama' },
             { data: 'tahun' },
      
            { data: 'status' },
            { data: 'id' }
        
        ],
    });


    $('#tabelrumahpabung  tbody').on( 'click', 'tr', function () {

        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            console.log( listData.row(this).data().id);
            id = listData.row(this).data().id;
            window.location.href = '<?=base_url('rumahTradisional/getRumahPabungId/')?>'+id;
            <?php } else { ?>
            
         <?php }?>
        
    } );



    $(document).on("click",".button-tambah",function(){
            window.location.href = '<?=base_url('rumahTradisional/addRumahTradisional/')?>';
       
    });

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE){ ?>
            window.location.href = '<?=base_url('rumahTradisional/cetakTradisionalPDF/pabung')?>';
            <?php } else { ?>
            
         <?php }?>
       
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahTradisional/exportExcelPabung/')?>';
            <?php } else { ?>
            
         <?php }?>
       
    });


    

        
});



</script>

