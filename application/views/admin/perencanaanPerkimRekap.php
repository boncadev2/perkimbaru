<script src="http://maps.googleapis.com/maps/api/js"></script>  


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">

                <h5 class="page-title mb-0">
             
                    Rekapitulasi Kawasan Prioritas Pembangunan
                </h5>
                <small class="text-muted">
                   Data Perencanaan dan Studi/Kajian Kabupaten Kampar
                </small>
      
 
    <div class="table-responsive"> 
      <table id="perencanaan" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">

        <thead>
           <tr bgcolor="#4BACC6">
                <th style="color:white; font-size:10pt;">NAMA SK</th>
                <th style="color:white; font-size:10pt;">LOKASI</th>
                <th style="color:white; font-size:10pt;">TAHUN</th>
                <th style="color:white; font-size:10pt;">LAMPIRAN</th>
                <th style="color:white; font-size:10pt;">id</th>
            </tr>
        </thead>
        <tbody>
           
            <?php foreach($rumah as $rh):?>
                <!-- <?=var_dump($rh->id_perencanaan)?> -->
            <tr>
                <td><?=$rh->nama_dokumen?></td>
                <td><?=$rh->nama_desa?></td>
                <td><?=$rh->tahun?></td>
                <td><?=$rh->lampiranall?></td>
                <td><?=$rh->id_perencanaan?></td>
            </tr>
            <?php endforeach?>
           
        </tbody>
</table>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->



<script>


$(document).ready(()=>{
    
    var groupColumn = 1;
    var table = $('#perencanaan').DataTable({

    dom: 'Bfrtip',
    buttons: [
            {
                text: 'export',
                className: 'button-export btn btn-rounded btn-warning btn-xs',
                action: function (e, dt, node, conf) {
                    // alert('Button 3 clicked on');
                }
            }

    ],
    "columnDefs": [
                        { "width": "12%", "targets": 4 },
                        { 'visible': false, 'targets': [4] }
                    ],

});



    $('#perencanaan').on('click', 'tr', function () {
        console.log(table.row(this).data());
        var data = table.row(this).data();
        
        var id = data['4'];
 

        console.log(id)
        window.location.href = '<?=base_url('PerencanaanPerkim/getPerencanaanDetail/')?>'+id;

    });
 
    $(document).on("click",".button-export",function(){
        window.location.href = '<?=base_url('PerencanaanPerkim/exportExcelPerencanaanPerkimRekap/'.$rumah[0]->jenis_dokumen)?>';
       
    });



        
});


</script>