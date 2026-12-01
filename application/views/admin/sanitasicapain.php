<script src="http://maps.googleapis.com/maps/api/js"></script>  
<style>
    

    .summary-box{
    background:white;
    border-radius:15px;
    padding:20px;
    margin-top:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}
</style>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
			<div class="page-header mb-4">
                       <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                                Rekap Data Capaian Akses Air Limbah Layak
                            </h5>
                            <p class="text-muted mb-0 small">
                                Data penerima manfaat program sanitasi dan air limbah.
                            </p>

                     <div class="card-body">

     
                        <div class="card-body xl">

                        <?php 
                        $no=1;
                        foreach($tahun as $th) {?>
                           
                        <div class="row mb-4">

                            <div class="col-md-4">
                                <div class="summary-box">
                                    <div class="summary-title">Total Data</div>
                                    <div class="summary-value">
                                        <?=count($th["data"])?>
                                    </div>
                                </div>
                            </div>

                                <div class="col-md-4">
                                    <div class="summary-box">
                                        <div class="summary-title">Tahun Data</div>
                                        <div class="summary-value">
                                            <?=$th["tahun"]?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="summary-box">
                                        <div class="summary-title">Kabupaten</div>
                                        <div class="summary-value">
                                            Kampar
                                        </div>
                                    </div>
                                </div>

                            </div>

                        <table id="tabelmasterrumah" class="table table-bordered    dt-responsive"  cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;" rowspan="2" >Kecamatan</th>
                                    <th style="color:white; font-size:10pt;" rowspan="2"> Desa</th>
                                    <th style="color:white; font-size:10pt;" rowspan="2"  width="100%" >Jenis Pekerjaan</th>
                                    <th style="color:white; font-size:10pt;" colspan="25" class="text-center">Tahun <?=$th["tahun"]?></th>
                                    
                                    </tr>
                                    <tr bgcolor="#4BACC6">
                                    <th style="color:white; font-size:10pt;">Volum (Unit)</th>
                                    <th style="color:white; font-size:10pt;">Jumlah Pengguna</th>
                                    <th style="color:white; font-size:10pt;">Tahun Pelaksanaan</th>
                                    <th style="color:white; font-size:10pt;">Sumber Dana</th>
                                    <th style="color:white; font-size:10pt;">Biaya Pembangunan</th>
                        
                                    
                                </tr>

                                    <?php foreach($th["data"] as $dt) {?>
                                <tr>
                                    <td><?=$dt->nama_kecamatan?></td>
                                    <td><?=$dt->nama_desa?></td>
                                    <td><?=$dt->jenis_kegiatan?></td>
                                    <td><?=$dt->volume?></td>
                                    <td><?=$dt->jumlah_pengguna?></td>
                                    <td><?=$dt->tahun_bangun?></td>
                                    <td><?=$dt->sumber_dana?></td>
                                    <td><?=number_format($dt->biaya,0, ',', '.')?></td>

                   
                                </tr>
                                <?php }?>               
                                </thead>

                            </table>
                    <?php }?>
                            <!--  -->
                                                  </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
          
        </div>

