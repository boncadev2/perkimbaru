<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css"/>

<script src="<?= base_url('assets/js/perkim-basemaps.js?v=3') ?>"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>

<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
     <form id="formKumuh" enctype="multipart/form-data">
		<div class="content rumah-form-page permukiman-ui">
			<div class="container-fluid">
				 <div class="page-header mb-4">
				<?php $this->load->view('_partials/permukiman_hero', [
				    'title' => 'Edit Lokasi Kumuh ' . $rumah[0]->nama_kawasan,
				    'icon' => 'la-map-marker',
				]); ?>

				<div class="row">
                <div class="col-12">
             
                <div class="row">

    <div class="col-lg-6">

       <div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-map-marker" aria-hidden="true"></i><h2>Lokasi Kawasan</h2>
                    </div>

            <div class="card-body p-2">
                <div id="map"
                     style="height:350px;border-radius:10px;">
                </div>
            </div>
        </div>


    </div>

    <div class="col-lg-6">

         <div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-camera" aria-hidden="true"></i><h2>Foto Lokasi</h2>
                    </div>

            <div class="card-body p-2">
          
                <!-- carousel sebelum -->
<div id="carouselExampleControls" class="carousel slide permukiman-media" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                            <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100" id="outputgambar" src="<?=$rumah[0]->foto1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto1?>" width="500" height="350" alt="First slide">
                                                        <input type="file" id="foto1" name="foto1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" id="outputgambar2" src="<?=$rumah[0]->foto2==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto2?>" width="500" height="350" alt="Second slide">
                                                        <input type="file" id="foto2" name="foto2" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" id="outputgambar3" src="<?=$rumah[0]->foto3==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto3?>" width="500" height="350" alt="Third slide">
                                                        <input type="file" id="foto3" name="foto3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" id="outputgambar4" src="<?=$rumah[0]->foto4==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto4?>" width="500" height="350" alt="Third slide">
                                                        <input type="file" id="foto4" name="foto4" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                </div>
                                            </div>
                                            <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>

									</div>
            </div>

        </div>

    </div>


</div>

                        
				<div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-clipboard" aria-hidden="true"></i><h2>Data Kawasan</h2>
                    </div>
								<div class="card-body">
                                
                                <div class="row register-form">
                                <div class="col-md-6">
                                  
                                            <input type="hidden" class="form-control form-control-sm" id="fotolama1" value="<?=$rumah[0]->foto1 ?>" name="fotolama1" >
                                            <input type="hidden" class="form-control form-control-sm" id="fotolama2" value="<?=$rumah[0]->foto2 ?>" name="fotolama2" >
                                            <input type="hidden" class="form-control form-control-sm" id="fotolama3" value="<?=$rumah[0]->foto3 ?>" name="fotolama3" >
                                            <input type="hidden" class="form-control form-control-sm" id="fotolama4" value="<?=$rumah[0]->foto4 ?>" name="fotolama4" >
                                        <div class="form-group row">
                                        <input type="hidden" name="id" value="<?=$rumah[0]->id?>" id="id" />
                                        <input type="hidden" name="vertices" value="<?=$rumah[0]->polygon?>" id="vertices" />
                                        <label for="nama_kawasan" class="col-sm-4 col-form-label">Nama Kawasan</label>
                                            <div class="col-sm-8">
                                            <input type="hidden" class="form-control" id="id_kawasan" value="<?=$rumah[0]->id_kawasan?>" readonly  name="id_kawasan" >
                                            <input type="text" class="form-control" id="nama_kawasan" value="<?=$rumah[0]->nama_kawasan?>" readonly  name="nama_kawasan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
          
                                            <label for="nama_kecamatan" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_kecamatan" value="<?=$rumah[0]->nama_kecamatan?>" readonly  name="nama_kecamatan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                   
                                            <label for="nama_desa" class="col-sm-4 col-form-label">Nama Desa</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_desa" value="<?=$rumah[0]->nama_desa?>" readonly  name="nama_desa" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="deliniasi_kumuh" class="col-sm-4 col-form-label">Deliniasi Kumuh</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->deliniasi_kumuh?>" disabled   class="form-control" id="deliniasi_kumuh"  name="deliniasi_kumuh">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">Jumlah Jiwa & KK</label>
                                            <div class="col-sm-4">
                                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jumlah_jiwa"  value="<?=$rumah[0]->jumlah_jiwa?>"   name="jumlah_jiwa"  disabled>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jumlah_kk" value="<?=$rumah[0]->jumlah_kk?>"   name="jumlah_kk"  disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jumlah_mbr" class="col-sm-4 col-form-label"> Jumlah MBR</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="jumlah_mbr"  value="<?=$rumah[0]->jumlah_mbr?>"  name="jumlah_mbr"  disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="luas" class="col-sm-4 col-form-label"> Luas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="luas" value="<?=$rumah[0]->luas?>"  name="luas"  disabled>
                                            </div>
                                        </div>
              
                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="lat" value="<?=$rumah[0]->lat?>" name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control"  id="lng" value="<?=$rumah[0]->lng?> "name="lng" readonly>
                                            </div>
                                        </div>
                                        <hr class="mt-1 mb-3"/>
                                        <div class="form-group row">
                                            <label for="jumlah_bangunan" class="col-sm-4 col-form-label">Jumlah Bangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"    value="<?=$rumah[0]->jumlah_bangunan?>" class="form-control" id="jumlah_bangunan"  name="jumlah_bangunan" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jumlah_rtlh" class="col-sm-4 col-form-label">Jumlah RLTH</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"   value="<?=$rumah[0]->jumlah_rtlh?>" class="form-control" id="jumlah_rtlh"  name="jumlah_rtlh" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="bangunan_tidak_teratur" class="col-sm-4 col-form-label">Bangunan tidak teratur</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->bangunan_tidak_teratur?>" class="form-control" id="bangunan_tidak_teratur"  name="bangunan_tidak_teratur" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="kepadatan_bangunan" class="col-sm-4 col-form-label">Kepadatan bangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->kepadatan_bangunan?>" class="form-control" id="kepadatan_bangunan"  name="kepadatan_bangunan" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="bangunan_tidak_sesuai_teknik" class="col-sm-4 col-form-label">Bangunan tidak sesuai persyaratan teknik</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->bangunan_tidak_sesuai_teknik?>" class="form-control" id="bangunan_tidak_sesuai_teknik"  name="bangunan_tidak_sesuai_teknik" disabled disabled>
                                            </div>
                                        </div>
                                        <hr class="mt-1 mb-3"/>   
                                        <div class="form-group row">
                                            <label for="panjang_jalan" class="col-sm-4 col-form-label">Panjang Jalan Eksisting</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->panjang_jalan?>" class="form-control" id="panjang_jalan"  name="panjang_jalan" disabled disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jalan_ideal" class="col-sm-4  col-form-label">Jalan Ideal</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->jalan_ideal?>" class="form-control" id="jalan_ideal"  name="jalan_ideal" disabled disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jalan_takterlayani" class="col-sm-4 col-form-label">Jalan tidak terlayani</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->jalan_takterlayani?>" class="form-control" id="jalan_takterlayani"  name="jalan_takterlayani" disabled disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jalan_rusak" class="col-sm-4 col-form-label">Jalan rusak/kondisi buruk</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->jalan_rusak?>" class="form-control" id="jalan_rusak"  name="jalan_rusak" disabled disabled>
                                            </div>
                                        </div>     

                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        
                                        <div class="form-group row">
                                            <label for="akses_aman_air_minum" class="col-sm-5 col-form-label">Akses aman air minum tidak tersedia</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->akses_aman_air_minum?>"  class="form-control" id="akses_aman_air_minum"  name="akses_aman_air_minum" disabled disabled>
                                            </div>
                                        </div>   
                                        <div class="form-group row">
                                            <label for="kebutuhan_air_minum" class="col-sm-5 col-form-label">kebutuhan air minum minimal setiap individu tidak terpenuhi</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->kebutuhan_air_minum?>" class="form-control" id="kebutuhan_air_minum"  name="kebutuhan_air_minum" disabled disabled>
                                            </div>
                                        </div>   
                                        <hr class="mt-1 mb-3"/>
                                        <div class="form-group row">
                                            <label for="panjang_drainase" class="col-sm-5  col-form-label">Panjang Drainase Eksisting</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->panjang_drainase?>"  class="form-control" id="panjang_drainase"  name="panjang_drainase" disabled disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="drainase_ideal" class="col-sm-5  col-form-label">Drainase Ideal</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->drainase_ideal?>"  class="form-control" id="drainase_ideal"  name="drainase_ideal" disabled disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="drainase_tidak_terlanyani" class="col-sm-5  col-form-label">Drainase tidak terlayani</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->drainase_tidak_terlanyani?>"  class="form-control" id="drainase_tidak_terlanyani"  name="drainase_tidak_terlanyani" disabled disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="drainase_rusak" class="col-sm-5  col-form-label">Drainase rusak/kondisi buruk</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->drainase_rusak?>"  class="form-control" id="drainase_rusak"  name="drainase_rusak" disabled disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="luas_genangan" class="col-sm-5  col-form-label">Luas Kawasan terkena Genangan</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->luas_genangan?>"  class="form-control" id="luas_genangan"  name="luas_genangan" disabled disabled>
                                            </div>
                                        </div>    
                                        <hr class="mt-1 mb-3"/>           
                                        <div class="form-group row">
                                            <label for="tidak_terakses_pengolahan_sampah" class="col-sm-5  col-form-label">Tidak terakases pengolahan sampah sesuai standar teknis</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->tidak_terakses_pengolahan_sampah?>"  class="form-control" id="tidak_terakses_pengolahan_sampah"  name="tidak_terakses_pengolahan_sampah" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sapras_pengolahan_sampah" class="col-sm-5  col-form-label">dengan Sapras pengolahan sampah tidak sesuai persyaratan teknis</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->sapras_pengolahan_sampah?>"  class="form-control" id="sapras_pengolahan_sampah"  name="sapras_pengolahan_sampah" disabled>
                                            </div>
                                        </div>                
                                        <hr class="mt-1 mb-3"/>           
                                        <div class="form-group row">
                                            <label for="air_limbah_tidak_standar" class="col-sm-5  col-form-label">Tidak terakases sistem air limbah sesuai standar teknis</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->air_limbah_tidak_standar?>"  class="form-control" id="air_limbah_tidak_standar"  name="air_limbah_tidak_standar" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sapras_air_limbah_tidak_sesai" class="col-sm-5  col-form-label">dengan Sapras Air limbah tidak sesuai dengan persyaratan teknis</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->sapras_air_limbah_tidak_sesai?>"  class="form-control" id="sapras_air_limbah_tidak_sesai"  name="sapras_air_limbah_tidak_sesai" disabled>
                                            </div>
                                        </div>         
                                        <hr class="mt-1 mb-3"/>           
                                        <div class="form-group row">
                                            <label for="sarana_proteksi_kebakaran" class="col-sm-5  col-form-label">Bangunan tidak terlayani prasarana proteksi kebakaran</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->sarana_proteksi_kebakaran?>"  class="form-control" id="sarana_proteksi_kebakaran"  name="sarana_proteksi_kebakaran" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="prasarana_proteksi_kebakaran" class="col-sm-5  col-form-label">Bangunan tidak terlayani sarana proteksi kebakaran</label>
                                            <div class="col-sm-7">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->prasarana_proteksi_kebakaran?>" class="form-control" id="prasarana_proteksi_kebakaran"  name="prasarana_proteksi_kebakaran" disabled>
                                            </div>
                                        </div>      
                                        <hr class="mt-1 mb-3"/>  
 
                                    </div>
                    
                              
                                   
                                </div>
                                
								</div>
                                
							</div>


                        <?php if (cekAkses(32, 'is_create')): ?><button type="button" class="btn-modern button-penanganan btn btn-danger btn-sm mb-2  mr-4" id="btnPenangan" ><i class="fa fa-check"></i> Penanganan</button><?php endif; ?>
                                    <?php if (cekAkses(31, 'is_update')) : ?>
                            <div class="action-area permukiman-actions">

                                    <button type="button" class="btn-modern button-hapus btn btn-secondary btn-sm  mb-2 ml-4 " id="btnHapus" data-id="<?=$rumah[0]->id?>" ><i class="fa fa-trash"></i> Hapus</button> 
                                    <button type="button" class="btn-modern button-cetak btn btn-light btn-sm mb-2" id="btnCetak" data-id="<?=$rumah[0]->id?>" ><i class="fa fa-print"></i> Cetak</button>  
                                    <button type="button" class="btn-modern button-edit btn btn-primary btn-sm mb-2  " id="btnEdit" data-id="0" ><i class="fa fa-edit"></i> Edit</button>  

                            </div>
                            <?php endif ?>
                   
						</div>
                          </form> 

                    </div>
                    
                </div> 
            </div>

        </div>

               <!-- Modal -->
<div class="modal fade housing-list-modal permukiman-modal" id="modalPenangan"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-secondary" id="layak">
					<h6 class="modal-title judulRumah text-white">Penanganan Kawasan Kumuh </h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">
                            <form id="formPenanganan">
                            
                                        <div class="form-group row">
                                            <label for="idNamaKawasan" class="col-sm-4 col-form-label">Nama Kawasan</label>
                                            <div class="col-sm-8">
                                           
                                            <input type="hidden" class="form-control" id="id" value="<?=$rumah[0]->id?>" readonly  name="id" >
                                            <input type="text" class="form-control" id="idNamaKawasan" value="<?=$rumah[0]->nama_kawasan?>" readonly  name="idNamaKawasan" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                  
                                            <label for="idNamaKawasan" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaKawasan" value="<?=$rumah[0]->nama_kecamatan?>" readonly  name="idNamaKawasan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                    
                                            <label for="idNamaKawasan" class="col-sm-4 col-form-label">Nama Desa</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaKawasan" value="<?=$rumah[0]->nama_desa?>" readonly  name="idNamaKawasan" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">Deliniasi Kumuh</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->deliniasi_kumuh?>" disabled class="form-control" id="idDeliniasi"  name="idDeliniasi" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="penguranganKumuh" class="col-sm-4 col-form-label">Luas SK</label>
                                            <div class="col-sm-8">
                                            <input type="text"   class="form-control" id="luas_sk" value="<?=$rumah[0]->luas?>" readonly  name="luas_sk">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">Alamat </label>
                                            <div class="col-sm-8">
                                            <input type="text"  class="form-control" id="alamat"  name="alamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="text"    class="form-control" id="rt"  name="rt" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text"  class="form-control" id="rw"  name="rw" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sumberDana" class="col-sm-4 col-form-label">Jenis Kegiatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="jenisKegiatan" name="jenisKegiatan" >
                                                <option value=" " disabled selected > -Pilih Jenis kegiatan</option> 
                                                <option value="Pembangunan Baru (PB)">Pembangunan Baru (PB)</option> 
                                                <option value="Peningkatan Kualitas (PK)">Peningkatan Kualitas (PK)</option> 
                                                <option value="Jalan Beton/Semenisasi">Jalan Beton/Semenisasi</option> 
                                                <option value="Jalan Paving Blok">Jalan Paving Blok</option> 
                                                <option value="Drainase Beton">Drainase Beton</option> 
                                                <option value="Biopori/Resapan">Biopori/Resapan</option> 
                                                //
                                                <option value="WC Individual">WC Individual</option>                                          </option> 
                                                <option value="Ipal Komunal">Ipal Komunal</option> 
                                                <option value="Pamsimas">Pamsimas</option> 
                                                <option value="Spam Perkotaan">Spam Perkotaan</option> 
                                                <option value="Sumur">Sumur</option> 
                                                <option value="Bak Sampah">Bak Sampah</option> 
                                                <option value="Tps 3R">Tps 3R</option> 
                                                <option value="⁠Proteksi Kebakaran Prasarana">⁠Proteksi Kebakaran Prasarana</option> 
                                                <option value="⁠Proteksi Kebakaran Sarana">⁠Proteksi Kebakaran Sarana</option> 
                                            </select>
                                            </div>
                                        </div>

                                        <div class=" rumah">
                                            
                                        </div>
                                        <div class=" rumahjumlah">
                                            
                                        </div>

                                        <div class="form-group row">
                                            <label for="penguranganKumuh" class="col-sm-4 col-form-label">Pengurangan Kumuh</label>
                                            <div class="col-sm-8">
                                            <input type="text"   class="form-control" id="penguranganKumuh"  name="penguranganKumuh" readonly> 
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tahunBangun" class="col-sm-4 col-form-label">Tahun di bangun</label>
                                            <div class="col-sm-8">
                                            <input type="text"   class="form-control" id="tahunBangun"  name="tahunBangun">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="biayaPembangunan" class="col-sm-4 col-form-label">Biaya Pembangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text"   class="form-control" id="biayaPembangunan"  name="biayaPembangunan">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sumberDana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="sumberDana" name="sumberDana" >
                                                <option value=" " disabled selected > -Pilih Sumber Dana</option> 
                                                <option value="APBD Kab">APBD Kab</option> 
                                                <option value="APBD Prov">APBD Prov</option> 
                                                <option value="APBN">APBN</option> 
                                                <option value="DAK">DAK</option> 
                                                <option value="Loan">Loan</option> 
                                                <option value="CSR">CSR</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="program" class="col-sm-4 col-form-label">Program</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="program" name="program" >
                                                <option value=" " disabled selected > -Pilih Program</option> 
                                                <option value="Kampung Bro">Kampung Bro</option> 
                                                <option value="PSU">PSU</option> 
                                                <option value="Reguler">Reguler</option> 
                                                <option value="Kotaku">Kotaku</option> 
                             
                                            </select>
                                            </div>
                                        </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-sm"  id="btnSimpanPenanganan"  value=''>Simpan</button>
            
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->


<script>
let map;
let marker;
let drawnItems;

var tanpa_rupiah = document.getElementById('biayaPembangunan');
    tanpa_rupiah.addEventListener('keyup', function(e)
    {
        tanpa_rupiah.value = formatRupiah(this.value);
    });

    function formatRupiah(angka, prefix)
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
            
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }


$('#jenisKegiatan').change(function(){
    var jenis = $(this).val();
    rumah = $('.rumah');
    rumahjumlah = $('.rumahjumlah');
    if(jenis=='Pembangunan Baru (PB)'|| jenis=='Peningkatan Kualitas (PK)') {
        $("#penguranganKumuh").val('')
        rumah.empty();
        rumahjumlah.empty();
        rumah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Target Rumah</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  value="<?=$rumah[0]->jumlah_rtlh-$rumah[0]->rumah?>"  name="target" id="target" readonly>
                    </div>
                </div>
            `
        )
        rumahjumlah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Panjang Jalan</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  name="realisasi" id="realisasi">
                    </div>
                </div>
            `
        )

        $('#realisasi').keyup(function() {
            var nilai  = $(this).val();
            var persentase = <?=$rumah[0]->luas/7?>;
            var satuan = persentase/<?=$rumah[0]->jumlah_rtlh?>;

            $("#penguranganKumuh").val(Math.round((nilai*satuan) * 100) / 100);
        });

    } else  if(jenis=='Jalan Beton/Semenisasi'|| jenis=='Jalan Paving Blok') {
        $("#penguranganKumuh").val('')
        rumah.empty();
        rumahjumlah.empty();
        rumah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Target Jalan</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  value="<?=($rumah[0]->jalan_takterlayani)-$rumah[0]->jalan?> "  name="target" id="target" readonly>
                    </div>
                </div>
            `
        )
        rumahjumlah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Jumlah Jalan</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  name="realisasi" id="realisasi">
                    </div>
                </div>
            `
        )

        $('#realisasi').keyup(function() {
            var nilai  = $(this).val();
            var persentase = <?=$rumah[0]->luas/7?>;
            var satuan = persentase/<?=($rumah[0]->jalan_takterlayani)?>;

            $("#penguranganKumuh").val(Math.round((nilai*satuan) * 100) / 100);
        });

    } else  if(jenis=='Drainase Beton'|| jenis=='Biopori/Resapan') {
        $("#penguranganKumuh").val('')
        rumah.empty();
        rumahjumlah.empty();
        rumah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Target Drainase</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  value="<?=($rumah[0]->drainase_tidak_terlanyani)-$rumah[0]->drainase?> "  name="target" id="target" readonly>
                    </div>
                </div>
            `
        )
        rumahjumlah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Jumlah Drainase</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  name="realisasi" id="realisasi">
                    </div>
                </div>
            `
        )

        $('#realisasi').keyup(function() {
            var nilai  = $(this).val();
            var persentase = <?=$rumah[0]->luas/7?>;
            var satuan = persentase/<?=($rumah[0]->drainase_tidak_terlanyani)?>;

            $("#penguranganKumuh").val(Math.round((nilai*satuan) * 100) / 100);
        });

    } else  if(jenis=='WC Individual'|| jenis=='Ipal Komunal') {
        $("#penguranganKumuh").val('')
        rumah.empty();
        rumahjumlah.empty();
        rumah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Target Air Limbah</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  value="<?=($rumah[0]->air_limbah_tidak_standar)-$rumah[0]->limbah?> "  name="target" id="target" readonly>
                    </div>
                </div>
            `
        )
        rumahjumlah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Jumlah Drainase</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  name="realisasi" id="realisasi">
                    </div>
                </div>
            `
        )

        $('#realisasi').keyup(function() {
            var nilai  = $(this).val();
            var persentase = <?=$rumah[0]->luas/7?>;
            var satuan = persentase/<?=($rumah[0]->air_limbah_tidak_standar)?>;

            $("#penguranganKumuh").val(Math.round((nilai*satuan) * 100) / 100);
        });

    } else  if(jenis=='Pamsimas'|| jenis=='Spam Perkotaan' || jenis=='Sumur') {
        $("#penguranganKumuh").val('')
        rumah.empty();
        rumahjumlah.empty();
        rumah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Target Air Minum</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  value="<?=($rumah[0]->akses_aman_air_minum)-$rumah[0]->airminum?> "  name="target" id="target" readonly>
                    </div>
                </div>
            `
        )
        rumahjumlah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Jumlah Drainase</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  name="realisasi" id="realisasi">
                    </div>
                </div>
            `
        )

        $('#realisasi').keyup(function() {
            var nilai  = $(this).val();
            var persentase = <?=$rumah[0]->luas/7?>;
            var satuan = persentase/<?=($rumah[0]->akses_aman_air_minum)?>;

            $("#penguranganKumuh").val(Math.round((nilai*satuan) * 100) / 100);
        });

    } else  if(jenis=='Bak Sampah'|| jenis=='Tps 3R' ) {
        $("#penguranganKumuh").val('')
        rumah.empty();
        rumahjumlah.empty();
        rumah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Target Persampahan</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  value="<?=($rumah[0]->tidak_terakses_pengolahan_sampah)-$rumah[0]->sampah?> "  name="target" id="target" readonly>
                    </div>
                </div>
            `
        )
        rumahjumlah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Jumlah Drainase</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  name="realisasi" id="realisasi">
                    </div>
                </div>
            `
        )

        $('#realisasi').keyup(function() {
            var nilai  = $(this).val();
            var persentase = <?=$rumah[0]->luas/7?>;
            var satuan = persentase/<?=($rumah[0]->tidak_terakses_pengolahan_sampah)?>;

            $("#penguranganKumuh").val(Math.round((nilai*satuan) * 100) / 100);
        });   

    } else  if(jenis=='⁠Proteksi Kebakaran Prasarana'|| jenis=='⁠Proteksi Kebakaran Sarana' ) {
        $("#penguranganKumuh").val('')
        rumah.empty();
        rumahjumlah.empty();
        rumah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Target Proteksi Kebakaran</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  value="<?=($rumah[0]->prasarana_proteksi_kebakaran)-$rumah[0]->kebakaran?> "  name="target" id="target" readonly>
                    </div>
                </div>
            `
        )
        rumahjumlah.append(
            `   
                <div class="form-group row">
                    <label for="penguranganKumuh" class="col-sm-4 col-form-label">Jumlah Drainase</label>
                    <div class="col-sm-8">
                    <input type="text"   class="form-control"  name="realisasi" id="realisasi">
                    </div>
                </div>
            `
        )

        $('#realisasi').keyup(function() {
            var nilai  = $(this).val();
            var persentase = <?=$rumah[0]->luas/7?>;
            var satuan = persentase/<?=($rumah[0]->prasarana_proteksi_kebakaran)?>;

            $("#penguranganKumuh").val(Math.round((nilai*satuan) * 100) / 100);
        });   

    } else {
        rumah.empty();
        rumahjumlah.empty();
        $("#penguranganKumuh").val('')
    }
})



$(document).on("click",".clikphoto1",function(event){
    
    $("input[id='foto1']").click();
})
$(document).on("click",".clikphoto2",function(event){
    
     $("input[id='foto2']").click();
})
$(document).on("click",".clikphoto3",function(event){
    
     $("input[id='foto3']").click();
})
$(document).on("click",".clikphoto4",function(event){
    
     $("input[id='foto4']").click();
})

function encodeImageFileAsURL(element) {
        var id = element.id;

        if(id=='foto1') {
            outputgambar.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto2') {
            outputgambar2.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto3') {
            outputgambar3.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto4') {
            outputgambar4.src=URL.createObjectURL(event.target.files[0]);  
        }

}

$(document).ready(()=>{
    
        setInterval(function(){
            $("*").each(function() {
                if ($(this).css("zIndex") == 100) {
                    $(this).css("zIndex", "-100");
                }
            })}
        , 10);
        
    getData();
    $('#idKec').select2({
        placeholder: "Pilih Kecamatan",

        ajax: {
            dataType: 'json',
            delay: 250,
            method:'post',
            url: '<?= base_url('kecamatan/pilihKecamatan') ?>',
            data: function(params) {
                return {
                    searchTerm: params.term,
                }
            },
            processResults: function(data) {
                return {
                    results: $.map(data, function(obj) {
                        return {
                            id: obj.id_kec,
                            text: obj.nama_kecamatan,
                            
                        };
                    })
                };

            
            }
        }
            
    });

    $(document).on('change','#idKec',function(){

            $("#idDesa").val(null).trigger("change");
            var idKec= $('#idKec').val();

            $('#idDesa').select2({
                placeholder: "Pilih Desa",
                ajax: {
                    dataType: 'json',
                    delay: 250,
                    method:'post',
                    url: '<?= base_url('kecamatan/pilihDesa/') ?>'+idKec,
                    data: function(params) {
                        return {
                            searchTerm: params.term,
                        }
                    },
                    processResults: function(data) {
                        return {
                        
                            results: $.map(data, function(obj) {
                                return {
                                    id: obj.id_desa,
                                    text: obj.nama_desa,
                                    
                                };
                            })
                        };            
                    }
                }
            });     
    });
});

$('#btnPenangan').click(function(){
    document.getElementById("formPenanganan").reset();
    $('#modalPenangan').modal('show');
})




function getData(){  
   
    $.ajax({
        url: '<?= base_url('permukiman/getWilayahid') ?>',
        method: 'POST',
        data: {'id':'<?=$rumah[0]->id_kawasan?>'},
        dataType: 'JSON',
        beforeSend: () => {
          
            // $('#btnSimpan').attr('disabled', 'disabled');
        }
    }).done(resp => {

        data = resp.data;

        if(data) {
            initMap(data);
        } else {
            // initMapKosong();
            initMapDraw();
        }
        


    });

}



function initMap(data) {

    if (map) {
        map.remove();
    }

    map = L.map('map').setView([<?=$rumah[0]->lati?>, <?=$rumah[0]->longi?>], 17);

    const esri = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Esri'
        }
    ).addTo(map);
    PerkimBasemaps.addLayerControl(map, { 'Peta Satelit (Esri)': esri });

    drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    for (let j = 0; j < data.length; j++) {

        let polygon_coords_str = data[j].polygon;

        if (polygon_coords_str) {

            polygon_coords_str = polygon_coords_str.substring(
                1,
                polygon_coords_str.length - 1
            );

            polygon_coords_str = polygon_coords_str.split('),(');

            let polygon_coords = [];

            for (let i = 0; i < polygon_coords_str.length; i++) {

                let parts = polygon_coords_str[i].split(',');

                polygon_coords.push([
                    parseFloat(parts[0]),
                    parseFloat(parts[1])
                ]);
            }

            let polygon = L.polygon(polygon_coords, {
                color: '#FF0000',
                weight: 1,
                fillOpacity: 0.35
            }).addTo(map);

            drawnItems.addLayer(polygon);
        }
    }

    
    map.on('click', function (e) {
        placeMarker(e.latlng);
    });
}


$("#tahunBangun").datepicker({ dateFormat: 'yy' });

function getData2(){  
    $.ajax({
        url: '<?= base_url('permukiman/getWilayahidDetail') ?>',
        method: 'POST',
        data: {'id':'<?=$rumah[0]->id?>'},
        dataType: 'JSON',
        beforeSend: () => {

            // $('#btnSimpan').attr('disabled', 'disabled');
        }
    }).done(resp => {

        data = resp.data;
        initMap2(data);
    });

}

//

function initMap2(data) {

    if (map) {
        map.remove();
    }

    map = L.map('map').setView([<?=$rumah[0]->lati?>, <?=$rumah[0]->longi?>], 17);

    const esri = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Esri'
        }
    ).addTo(map);
    PerkimBasemaps.addLayerControl(map, { 'Peta Satelit (Esri)': esri });

    drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    for (let j = 0; j < data.length; j++) {

        let polygon_coords_str = data[j].polygon;

        if (polygon_coords_str) {

            polygon_coords_str = polygon_coords_str.substring(
                1,
                polygon_coords_str.length - 1
            );

            polygon_coords_str = polygon_coords_str.split('),(');

            let polygon_coords = [];

            for (let i = 0; i < polygon_coords_str.length; i++) {

                let parts = polygon_coords_str[i].split(',');

                polygon_coords.push([
                    parseFloat(parts[0]),
                    parseFloat(parts[1])
                ]);
            }

            let polygon = L.polygon(polygon_coords, {
                color: '#FF0000',
                weight: 1,
                fillOpacity: 0.35
            }).addTo(map);

            drawnItems.addLayer(polygon);
        }
    }

    let drawControl = new L.Control.Draw({
        draw: {
            polygon: true,
            rectangle: false,
            circle: false,
            marker: false,
            polyline: false,
            circlemarker: false
        },
        edit: {
            featureGroup: drawnItems
        }
    });

    map.addControl(drawControl);

    map.on(L.Draw.Event.CREATED, function (e) {

        let layer = e.layer;

        drawnItems.addLayer(layer);

        savePolygon(layer);

    });

    map.on(L.Draw.Event.EDITED, function (e) {

        e.layers.eachLayer(function (layer) {
            savePolygon(layer);
        });
        
    });

    map.on('click', function (e) {
        placeMarker(e.latlng);
    });
}

function placeMarker(latlng) {

    if (marker) {
        marker.setLatLng(latlng);
    } else {
        marker = L.marker(latlng).addTo(map);
    }

    $('#lat').val(latlng.lat);
    $('#lng').val(latlng.lng);
    
}

function savePolygon(layer){

    let latlngs = layer.getLatLngs()[0];

    let polygon = latlngs
        .map(p => `(${p.lat},${p.lng})`)
        .join(',');

    $('#vertices').val(polygon);

    console.log(polygon);
}

$(document).on("click","#btnHapus",function(e){
    var id = $(this).data('id');
    if(id) {
 hapusData(id)
    }
   
})

function hapusData(id){

Swal.fire({

text: "Hapus data?",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#3085d6',
cancelButtonColor: '#d33',
confirmButtonText: 'Ya, hapus sekarang!'
}).then((result) => {
    if (result.value) {
    Swal.fire({
        title: 'Terhapus!',
        text: 'Data berhasil dihapus.',
        icon: 'success',
        showConfirmButton: false
    });
    $.ajax({
        type:"POST",
        url: "<?= base_url('permukiman/hapusDataKawasan') ?>",
        data:{
        id:id,id_kawasan:'<?=$rumah[0]->id_kawasan?>'
        },
        success:function(data){ //when success will reload page after 3 second
        window.setTimeout( function(){ 
            var datas  = JSON.parse(data)
                    console.log(datas.redirect)
                    location.href = datas.redirect;
         
     
        }, 300 );
    
        }
    });
    }
})
}

$(document).on("click","#btnCetak",function(){
        window.open('<?=base_url('permukiman/cetakPerencanaanView/'.$rumah[0]->id)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')
       
    });

$(document).on("click","#btnEdit",function(event){
    event.preventDefault();
    var form_data = new FormData($('#formKumuh')[0]);

    var gantimap = $('.gantimap')
    id = $(this).data('id');

    if(id==0) {

        $(this).data('id', 1);
        $("#formKumuh :input").prop("disabled", false);

       $('.button-edit').removeClass('btn-primary').addClass('btn-danger ').html('<i class="fas fa-save"></i> Update')

            $("#btnHapus")
            .removeClass('btn-danger')
            .addClass('btn-light')
            .html('<i class="fas fa-cancel"></i> Batal')
            .removeAttr('data-id')
            .off('click')
            .on('click',function(){
                    location.reload();
                });
                
            $("#btnCetak").hide()
            $("#btnPenangan").hide()

            gantimap.empty()
            gantimap.append(`
                    <div id="map2" style="width:100%;height:350px;"></div>
                    
            `)

        getData2()
  

        $("#outputgambar").attr("class", "clikphoto1");
        $("#outputgambar2").attr("class", "clikphoto2");
        $("#outputgambar3").attr("class", "clikphoto3");
        $("#outputgambar4").attr("class", "clikphoto4");

        return

    } 

        //validasi 

        var deliniasi_kumuh = $('#deliniasi_kumuh').val().length;
        var luas = $('#luas').val().length;
        var jumlah_jiwa = $('#jumlah_jiwa').val();
        var jumlah_kk = $('#jumlah_kk').val().length;
        var jumlah_mbr = $('#jumlah_mbr').val().length;
    

        if (deliniasi_kumuh == 0 ) {				
                showError('isi deliniasi ')
                return false;
        }
        if (jumlah_jiwa == 0 ) {				
                showError('isi jumlah jiwa')
                return false;
        }
        if (jumlah_kk == 0 ) {				
                showError('isi jumlah kk')
                return false;
        }
        if (luas == 0 ) {				
                showError('isi luas')
                return false;
        }
        
        if (jumlah_mbr == 0) {				
                showError('isi jumlah MBR')
                return false;
        }


        $(this).text('edit');
        $(this).prop('value', '0');
        $('.button-edit').removeClass('btn-primary').addClass('btn-danger');
        
      
        
         $.ajax({
            url: '<?= base_url('permukiman/updateperencanaan') ?>',
            method: 'POST',
            data: form_data,
            processData:false,
            contentType:false,
            dataType:'json',

            beforeSend: function () {

                $("#btnEdit").prop('disabled', true);

                $('.button-edit').html(`
                    <span class="spinner-border spinner-border-sm"></span>
                    Menyimpan...
                `);
            }

        })
        .done(function(resp){

            if(resp.success){

                Swal.fire({
                    title:'Success!',
                    text:resp.message,
                    icon:'success',
                    showConfirmButton:false,
                    timer:1500
                });

                location.reload();

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Gagal',
                    text:resp.message
                });
            }

        })
        .fail(function(xhr, status, error){

            console.log(xhr.responseText);

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Terjadi kesalahan server'
            });

        })
        .always(function(){

            $("#btnEdit").prop('disabled', false);

            $('.button-edit')
                .removeClass('btn-danger')
                .addClass('btn-primary')
                .html('<i class="fa fa-edit"></i> Edit');

        });
        


       


    
});

$('#btnSimpanPenanganan').click(function(){
    // validasi
    var jenisKegiatan = $('#jenisKegiatan').val().length;
    var penguranganKumuh = $('#penguranganKumuh').val().length;
    var tahunBangun = $('#tahunBangun').val();
    var biayaPembangunan = $('#biayaPembangunan').val().length;
    var sumberDana = $('#sumberDana').val();
    var program = $('#program').val(); 
    var luas_sk = $('#luas_sk').val(); 
    var alamat = $('#alamat').val(); 
    var rt = $('#rt').val(); 
    var rw = $('#rw').val(); 
    if (jenisKegiatan == 0 ) 
    {				
            showError('isi jenis kegiatan ')
            return false;
    }
    if (penguranganKumuh == 0 ) 
    {				
            showError('isi pengurangan kumuh ')
            return false;
    }
    if (biayaPembangunan == 0 ) 
    {				
            showError('isi biaya pembangunan ')
            return false;
    }
    if (sumberDana == null) 
    {				
            showError('isi sumber dana ')
            return false;
    }
    if (program == null ) 
    {				
            showError('isi program ')
            return false;
    }
    if (alamat == 0 ) 
    {				
            showError('isi alamat ')
            return false;
    }
    if (rt == 0 ) 
    {				
            showError('isi rt ')
            return false;
    }
    if (rw == 0 ) 
    {				
            showError('isi rw ')
            return false;
    }
    if (luas_sk == 0 ) 
    {				
            showError('isi luas sk ')
            return false;
    }


    var data = $('#formPenanganan').serialize();
            console.log(data)
            
            $.ajax({
                url: '<?= base_url('permukiman/simpanPenanganan') ?>',
                method: 'POST',
                data: data,
                dataType: 'JSON',
                beforeSend: () => {
                   
                    // $('#btnSimpan').attr('disabled', 'disabled');
                }
            }).done(resp => {


                if (resp.success) {
                    Swal.fire({
                            title: 'Success!',
                            text: resp.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        // $("#formPenanganan :input").prop("disabled", true);
                        $('#modalPenangan').modal('hide');
                        location.href = resp.redirect;
                } else {
                    alert("gagal")
                }


            });

    

})


</script>

