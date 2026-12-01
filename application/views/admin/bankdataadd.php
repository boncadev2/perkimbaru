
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
										<div class="card-title">
                                            <i class="fa fa-cloud-upload-alt mr-2"></i>
                                            Upload Bank Data
                                        </div>
									</div>
								</div>
								<div class="card-body " >
                                   <form id="submit">
                                    <div class="row register-form">
                                    <div class="col-md-12">
                                    
                                        <div class="form-group row">
                                      
                                            <label class="col-sm-3 col-form-label">Nama Data</label>
                                            <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control"
                                                id="nama_data"
                                                name="nama_data"
                                                placeholder="Masukkan nama data">
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-3 col-form-label">Deskripsi </label>
                                            <div class="col-sm-9">
                                        
                                            <textarea  style="min-width: 100%" id="deskripsi" name="deskripsi" ></textarea></td>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="luas_kelurahan" class="col-sm-3 col-form-label">Sumber</label>
                                            <div class="col-sm-9">
                                          <input type="text"
                                                class="form-control"
                                                id="sumber"
                                                name="sumber"
                                                placeholder="Masukkan sumber data">
                                                </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jumlah_penduduk" class="col-sm-3 col-form-label">Tahun</label>
                                            <div class="col-sm-9">
                                            <input type="number"
                                                    class="form-control"
                                                    id="tahun"
                                                    name="tahun"
                                                    min="1900"
                                                    max="2100"
                                                    placeholder="Contoh: 2025">
                                            </div>
                                        </div>
                                       
                                        <div class="form-group row">
                                            <label for="tipologi_kumuh" class="col-sm-3 col-form-label">File</label>
                                            <div class="col-sm-9">
                                            <input type="file"  name="file" id="file" class="form-control "accept="*"/>
                                            </div>
                                        </div>

                                        <hr class="mt-1 mb-3"/>     
                                        <div class="text-right">
                                            <button type="submit" id="btnSimpan" class="button-edit btn btn-danger">
                                                <i class="fa fa-save mr-2"></i>
                                                Simpan Data
                                            </button>
                                        </div>
                                        
                            </form> 
                                   
                                </div>
								</div>
							</div>
						</div>
                        </div>
                        </div>


                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
            </div>
        </div>



<script>

function showError(text) {
        Swal.fire({
        icon: "error",
        text: text,
        });
}

$(document).ready(()=>{


});

$('#submit').submit(function(e){
e.preventDefault(); 
        
    // validasi 

    nama = $('#nama_data').val().length;
    deskripsi = $('#deskripsi').val().length;
    sumber = $('#sumber').val().length;
    tahun = $('#tahun').val().length;
    filelampiran = $('#file').val().length;

   
   

      if (nama == 0 ) {				
        showError('isi nama data ')
              return false;
      }
      if (deskripsi == 0 ) {				
        showError('isi deskripsi')
              return false;
      }
      if (sumber == 0 ) {				
        showError('isi sumber')
              return false;
      }
      if (tahun == 0 ) {				
        showError('pilih tahun')
              return false;
      }
      if (filelampiran == 0 ) {				
        showError('pilih lampiran')
              return false;
      }


      var data = $('#formbank').serialize();
      console.log(data);
      $.ajax({
                url: '<?= base_url('bankData/simpanBankData') ?>',
                method: 'POST',
                data: new FormData(this),
                processData:false,
                contentType:false,
                beforeSend: () => {
            
                    $('#btnSimpan').attr('disabled', 'disabled');
                }
            }).done(resp => {
                var o=JSON.parse(resp)
                
                if (o.success) {
                    location.href = o.redirect;
                    
                    Swal.fire({
                            title: 'Success!',
                            text: o.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        });

                     

                }


            });
  });




$("#tahun").datepicker({ dateFormat: 'yy' });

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
    




</script>

