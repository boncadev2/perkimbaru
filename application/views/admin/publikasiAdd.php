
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
                <div class="row">
                    <!-- // -->

                    <div class="col-md-12">
								<div class="card " style="border-radius: 15px; overflow: hidden;">
									<div class="card-header bg-secondary">
										<h6 class="card-title text-white ">Tambah Publikasi</h6>
									</div>
									<div class="card-body">
                                         <form id="submit">
										<!--  -->
                                        <table  class="table borderless" style="width:100%" >
                                        <tr>
                                            <td  style="width: 20%;">Judul Publikasi </td>
                                            <td><input type="text"  class="form-control p-1 "     name="judul"  id="judul"  ></td>
                                        </tr>
                                        <tr>
                                            <td  style="width: 20%;">Nama Penulis </td>
                                            <td><input type="text"  class="form-control p-1"     name="penulis" id="penulis"  ></b></td>
                                        </tr>
                                        <tr>
                                            <td  style="width: 20%;">Tahun </td>
                                            <td><input type="text"  class="form-control p-1"     name="tahun" id="tahun" ></b></td>
                                        </tr>
                                        <tr>
                                            <td  style="width: 20%;">Deskripsi </td>
                                            <td><textarea class="form-control" style="min-width: 100%" id="deskripsi" name="deskripsi"></textarea></td>
                                        </tr>
                                        <tr>
                                                    <td   style="width: 20%; text-align:top">Lampiran</td>
                                                    <td>
                                                    <input type="file"  name="file" id="file" class="form-control "accept="*"/>
                                                  
                                                    </td>
                                        </tr>
                                        
                                        <tr>
                                            
                                            
                                        </tr>
                                        </form>
                                     </table>
                                        <!--  -->
                                        <hr class="mt-1 mb-3"/> 
                                                                                    
                                            <div class="action-area">

                                                <button type="submit" class="btn-modern btn btn-danger  " id="btnSimpan"  ><i class="fas fa-save"></i> Simpan</button>  
                                            </div>
									</div>
                                    
                                    
								</div>
							</div>

			            </div>
			            </div>
				</div>
<script>





$(document).ready(()=>{
  

});

function showError(text) {
        Swal.fire({
        icon: "error",
        text: text,
        });
}




$('#submit').submit(function(e){
e.preventDefault(); 

    // validasi
    var judul = $('#judul').val().length;
    var penulis = $('#penulis').val();
    var tahun = $('#tahun').val().length;
    var deskripsi = $('#deskripsi').val().length; 
    var pdf = $('#file').val().length; 


    if (judul == 0 ) 
    {				
            showError('isi judul ')
            return false;
    }
    if (penulis == 0 ) 
    {				
            showError('isi nama penulis ')
            return false;
    }
    if (tahun == 0 ) 
    {				
            showError('isi tahun ')
            return false;
    }
    if (deskripsi == 0 ) 
    {				
            showError('isi deskripsi ')
            return false;
    }
    if (pdf == 0 ) 
    {				
            showError('upload file pdf ')
            return false;
    }
    

        //   console.log(data)
            
            $.ajax({
                url: '<?= base_url('publikasi/simpanPublikasi') ?>',
                method: 'POST',
                data: new FormData(this),
                 processData:false,
                 contentType:false,
                 cache:false,
                 async:false,
                             
                             
                beforeSend: () => {
                    
                   
                    $('#btnSimpan').attr('disabled', 'disabled');
                }
            }).done(resp => {
                    console.log(resp)
                    var o=JSON.parse(resp)
                     console.log(o)

                if (o.success) {
                    Swal.fire({
                            title: 'Success!',
                            text: resp.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        location.href = o.redirect;
                } else {
                    alert("gagal")
                }


            });

    

})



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






