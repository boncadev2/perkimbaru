
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<style>

    
    input[type="text"]{
        background-color:transparent;
        /* border: 0; */
        font-size: 1em;
    }
    input[type="number"]{
        background-color:transparent;
        /* border: 0; */
        font-size: 1em;
    }  



    .borderless tr, .borderless td, .borderless th {
    border: none !important;
    }
    

</style>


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
										<h6 class="card-title text-white">Tambah Perizinan</h6>
									</div>
									<div class="card-body">
                                    <form id="fromPerizinan">
										<!--  -->
                                        <table  class="table borderless" style="width:100%" >
                                        <tr>
                                            <td  style="width: 20%;">Tema Kegiatan </td>
                                            <td><input type="text"  class="form-control p-1 "     name="tema_kegiatan"  id="tema_kegiatan"  ></td>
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
                                            <td  style="width: 20%;vertical-align:top">Deskripsi </td>
                                            <td><textarea class="form-control" style="min-width: 100%" id="deskripsi" name="deskripsi"></textarea></td>
                                        </tr>
                                        <tr>
                                                    <td   style="width: 20%; text-align:top">Lampiran</td>
                                                    <td>
                                                     <input type="file"  name="file" id="file" class="form-control "accept="application/pdf"/>
                                                    </td>
                                        </tr>
                                        <tr>
                                           
                                        </tr>
                                        
                                     </table>
                                     <hr class="mt-1 mb-3"/> 
                                     <input type="submit" class="button-edit btn btn-sm btn-primary btn-rounded  pull-right mr-4 mb-3" value="Simpan" id="btnSimpan"/> 
                                        <!--  -->
									</div>
									</form>
								</div>
							</div>
                     <!--  -->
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




$('#fromPerizinan').submit(function(e){
e.preventDefault(); 

    // validasi
    var tema_kegiatan = $('#tema_kegiatan').val().length;
    var penulis = $('#penulis').val();
    var tahun = $('#tahun').val().length;
    var deskripsi = $('#deskripsi').val().length; 
    var pdf = $('#file').val().length; 


    if (tema_kegiatan == 0 ) 
    {				
            showError('isi tema kegiatan ')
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
    
            
            $.ajax({
                url: '<?= base_url('perizinan/simpanPerizinan')?>',
                method: 'POST',
                data: new FormData(this),
                 processData:false,
                 contentType:false,
                 cache:false,
                 async:false,
                beforeSend: () => {
                   
                    // $('#btnSimpan').attr('disabled', 'disabled');
                    
                    var btn = $("#btnSimpan");
                    btn.prop("disabled", true);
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






