<script type="text/javascript"  src="http://maps.google.com/maps/api/js?sensor=false&libraries=drawing"></script>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="http://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>

    input[type="text"]{
        background-color:transparent;
        color: black;
        font-size: 1em;
    }
    input[type="number"]{
        background-color:transparent;
        border: 0;
        font-size: 1em;
    }  

    input[readonly] {
        background-color: white;
    }
    /* .borderless tr, .borderless td, .borderless th {
    border: none !important;
    } */

    

</style>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
                <form id="formrencana">
                        <div class="row">
                        <h6 class="page-title">Histori User</h4>
                        <table class="table table-bordered   mt-0">
                                <tr   bgcolor="#FFFFFF">
                                    <td >
                                    <table  class="table borderless" style="width:100%" >
                                        <tr >
                                            <td >Nama</td>
                                            <td><?=$rumah[0]->nama_user?></td>
                                        </tr>

                                        <tr>
                                            <td  style="width: 20%;">Username </td>
                                            <td><?=$rumah[0]->username?></td>
                                        </tr>
                                        <tr>
                                            <td  style="width: 20%;">jabatan </td>
                                            <td>
                                            <?php 
                                            if($rumah[0]->role=='1') {
                                                echo 'Admin';
                                            }else if($rumah[0]->role=='2') {
                                                echo 'Verifikator';
                                            }else if($rumah[0]->role=='3') {
                                                echo 'Surveyor';
                                            }else {
                                                echo 'Superior';
                                            }
                                            
                                            ?>
                                        </tr>

                                    <tr>
                                        <td colspan="2"  style="vertical-align: top"> 
<!--  -->

<table id="perencanaan" class="table table-bordered table-hover dt-responsive" cellspacing="0" width="100%">

        <thead>
            <tr bgcolor="#4BACC6">
                <th style="color:white; font-size:3pt;">No</th>
                <th style="color:white; font-size:10pt;">Kategori Rumah</th>
                <th style="color:white; font-size:10pt;">Kecamatan</th>
                <th style="color:white; font-size:10pt;">Desa</th>
                <th style="color:white; font-size:10pt;">Alamat</th>
                <th style="color:white; font-size:10pt;">Nama Pemilik</th>
                <th style="color:white; font-size:10pt;">Tanggal</th>
                <th style="color:white; font-size:10pt;">Status</th>
            </tr>
        </thead>
        <tbody>
           
            <?php 
            $no = 1; 
            foreach($rumah as $rh):?>
            
 
            <tr>
                <td><?=$no++?></td>
                <td><?=$rh->kategori?></td>
                <td><?=$rh->nama_kecamatan?></td>
                <td><?=$rh->nama_desa?></td>
                <td><?=$rh->alamat?></td>
                <td><?=$rh->nama?></td>
                <td><?=$rh->date_create?></td>
                <td>
                    
                    <?php if ($rh->verif == 1): ?>
                        <a > <i class="la la-check text-success"></i></a>
                    <?php else: ?>
                        <a href="<?=base_url('verifikasi/getVerifikasiId/').str_replace(' ', '', $rh->kategori).'/'.$rh->id?>" title="Belum Verifikasi" class="text-decoration-none" target="_blank">
                            <i class="la la-remove"></i>
                        </a>
                    <?php endif; ?>

                </td>

            </tr>
            <?php endforeach?>
           
</tbody>
</table>
<!--  -->
                                            


 </td>
                                       
                                    
                                            

                                    
                            </table>
                            <button type="button" class="button-cetak btn btn-sm btn-danger  pull-right mr-4 " id="btnEdit" value="0" >Cetak</button>  
                            </tr>  
                         </table> 
                
                     <form>
           
            <!-- end row -->
            </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>


<script>


$(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('user/cetakUserPDF/'.$rumah[0]->user_id)?>';
            <?php } else { ?>

        <?php }?>
    });



    $(function() {
        //rumahumum
        const collapseExample = $("#maindata");
        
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

