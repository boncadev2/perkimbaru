
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>



<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
                        <div class="col-md-12">
							<div class="card card-round" style="border-radius: 15px; overflow: hidden;">
								<div class="card-header bg-secondary">
									<div class="card-head-row">
										<div class="card-title text-white">Tambah Data Pokja</div>
									</div>
								</div>
                                
                                <div class="col-md-12">
                                    <?php echo form_open_multipart('pokja/multiple_files');  ?>
                                    <div class="form-group row mt-2 ">
                                            <label for="tema_kegiatan" class="col-sm-4 col-form-label">Tema Kegiatan</label>
                                            <div class="col-sm-8">
                                            <input type="hidden" class="form-control" id="jenis"  value="1" name="jenis"  >
                                            <input type="text" class="form-control" id="tema_kegiatan"  value="<?php echo set_value('tema_kegiatan'); ?>" name="tema_kegiatan"  >
                                            <?= form_error('tema_kegiatan') ?> 
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                  
                                            <label for="deskripsi" class="col-sm-4 col-form-label">Deskripsi</label>
                                            <div class="col-sm-8">
                                            <textarea class="form-control p-1" style="min-width: 100%" id="deskripsi" name="deskripsi" ><?php echo set_value('deskripsi'); ?></textarea>
                               
                                            <?= form_error('deskripsi') ?> 
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                  
                                            <label for="tahun" class="col-sm-4 col-form-label">Tahun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="tahun"  name="tahun" value="<?php echo set_value('tahun'); ?>">
                                            <?= form_error('tahun') ?> 
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                    
                                            <label for="idNamaKawasan" class="col-sm-4 col-form-label">Upload Gambar</label>
                                            <div class="col-sm-8">
                                            <input type="file" multiple="multiple"  name="images[]" class="form-control " accept="image/*"/>
                                            <?= form_error('images[]') ?> 
                                            </div>
                                        </div>

                                        <hr class="mt-1 mb-3 mt-2   "/>     
                                        <input type="submit" class="button-edit btn btn-sm btn-primary btn-rounded  pull-right mr-4 mb-3" value="Simpan" id="btnSimpan"/> 
                                
							</div>
                          
						</div>
                        </div>
                        </div>


                    </div>




<script>

tinymce.init({
    selector: '#deskripsi'
});

$("#tahun").datepicker({ dateFormat: 'yy' });





</script>

