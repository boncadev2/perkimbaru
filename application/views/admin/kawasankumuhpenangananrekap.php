 

	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rincian Data Penanganan Kawasan Kumuh <?=$rumah[0]->nama_kawasan?>
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data rincian penanganan kawasan kumuh
                            </p>
                        <div class="table-responsive">
                        <table id="tabelmasterrumah" class="table table-bordered  dt-responsive"  width="100%">
                                <thead>
                                    <tr bgcolor="#4BACC6">
                                        <th style="color:white; font-size:10pt; text-align: center;" >Kecamatan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Desa/Kelurahan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Total Luas Kawasan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Jenis Kegiatan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Lokasi/Delineasi </th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Biaya Pembangunan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Sumber Dana</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Program</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Tahun</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >ID</th>
                             
                                    
                                    </tr>
                                    </thead>
                                  <?php foreach($rumah as $rm):?>
                                <tr >
                                    <td><?=$rm->nama_kecamatan?>
                                    <td><?=$rm->nama_desa?>
                                    <td><?=$rm->luas_kelurahan?>
                                    <td><?=$rm->jenis_kegiatan?>
                                    <td><?=$rm->deliniasi_kumuh?>
                                    <td><?=$rm->biaya_pembangunan==null?'0':number_format($rm->biaya_pembangunan,0, ',', '.')?>
                                    <td><?=$rm->sumber_dana?>
                                    <td><?=$rm->program?>
                                    <td><?=$rm->tahun_bangun?>
                                    <td><?=$rm->id_penanganan?>                                   
                   
                                </tr>
                                         <?php endforeach?>
                            

                            </table>
                
  
          
					</div>
				</div>
                </div>
                </div>



<script>


$(document).ready(()=>{
    

    var table = $('#tabelmasterrumah').DataTable({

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
    "columnDefs": [
                        { "width": "12%", "targets": 9 },
                        { 'visible': false, 'targets': [9] }
                    ],
    "oLanguage": {
                            "sSearch": "Cari "
                            },
});



    $('#tabelmasterrumah').on('click', 'tr', function () {
        console.log(table.row(this).data());
        var data = table.row(this).data();
        
        var id = data['9'];
 
        console.log(id)
        window.location.href = '<?=base_url('Permukiman/penanganandetail/')?>'+id;

    });

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPenangananDetailPDF/').$rumah[0]->id_kawasan.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPenangananDetail/').$rumah[0]->id_kawasan.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });




        
});


</script>

