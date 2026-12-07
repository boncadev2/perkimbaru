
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
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title">Edit Data serba</div>
									</div>
								</div>
                                
                                <div class="col-md-12">
                                    <?php echo form_open_multipart('serbaSerbi/multiple_files');  ?>
                                    <div class="form-group row mt-2 ">
                                    <input type="hidden" class="form-control" id="jenis"  value="2" name="jenis"  >
                                    <input type="hidden" class="form-control" id="id_serba"  value="<?=$serba[0]->id_serba?>" name="id_serba"  >
                                            <label for="tema_kegiatan" class="col-sm-4 col-form-label">Tema Kegiatan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="tema_kegiatan"  value="<?= $serba[0]->tema_kegiatan ?>" name="tema_kegiatan"  >
                                            <?= form_error('tema_kegiatan') ?> 
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                  
                                            <label for="deskripsi" class="col-sm-4 col-form-label">Deskripsi</label>
                                            <div class="col-sm-8">
                                            <textarea class="form-control p-1" style="min-width: 100%" id="deskripsi" name="deskripsi" ><?= $serba[0]->deskripsi ?></textarea>
                               
                                            <?= form_error('deskripsi') ?> 
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                  
                                            <label for="tahun" class="col-sm-4 col-form-label">Tahun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="tahun"  name="tahun" value="<?= $serba[0]->tahun ?>">
                                            <?= form_error('tahun') ?> 
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                    
                                            <label for="idNamaKawasan" class="col-sm-4 col-form-label">Upload Gambar</label>
                                            <div class="col-sm-8">
                                            <input type="file" multiple="multiple"  name="images[]" class="form-control "/>
                                            <?= form_error('images[]') ?> 
                                            </div>
                                        </div>



                                        <hr class="mt-1 mb-3 mt-2   "/>   
                                        
                                                        <div class="action-area mb-4">

                                                    <?php if (cekAkses(42, 'is_update')): ?><button
                                                        type="button"
                                                        class="button-cetak btn btn-light"
                                                        id="btnHapus" value="<?=$serba[0]->id_serba?>">

                                                        <i class="fa fa-trash"></i>
                                                        hapus
                                                    </button><?php endif; ?>

                                                    <button
                                                        type="submit"
                                                        class="button-edit btn btn-danger"
                                                        id="btnSimpan"
                                                        value="0">

                                                        <i class="fa fa-edit"></i>
                                                        Update
                                                    </button>

                                                </div>
                                                

                                        
							</div> 

                </div> <!-- end col -->
            </div> <!-- end row -->
            </div>
        </div>


<script>

$(document).ready(()=>{
     tiny();


});


$(document).on("click","#btnHapus",function(e){
    var id = this.value;
    console.log(id)
    hapusData(id)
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
        url: "<?= base_url('serbaSerbi/hapusData') ?>",
        data:{
        id:id //id get from button delete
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



$("#tahun").datepicker({ dateFormat: 'yy' });

function tiny() {
          tinymce.init({
            selector: "textarea",
             plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            }
        });  
    
    
}



</script>

