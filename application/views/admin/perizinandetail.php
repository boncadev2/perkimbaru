<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<style>
:root{
    --primary:#4BACC6;
    --primary-dark:#31879d;
    --border:#e9ecef;
    --bg:#f8fafc;
}

/* Background */
.content{
    background:#f8fafc;
}

/* Card */
.card{
    border:none;
    border-radius:20px !important;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

/* Header */
.page-title{
    font-size:26px;
    font-weight:700;
    margin-bottom:20px;
    color:#2d3748;
}

/* Form */
.info-row{
    display:flex;
    align-items:flex-start;
    margin-bottom:15px;
    border-bottom:1px solid #f1f3f5;
    padding-bottom:12px;
}

.info-label{
    width:180px;
    min-width:180px;
    font-weight:600;
    color:#495057;
}

.info-content{
    flex:1;
}

.form-control{
    border-radius:12px;
    border:1px solid var(--border);
    min-height:45px;
}

.form-control:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px rgba(75,172,198,.15);
}

/* TinyMCE */
.tox-tinymce{
    border-radius:12px !important;
}

/* File Viewer */
.document-viewer{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    border:1px solid #edf2f7;
    margin-top:20px;
}

.document-viewer iframe{
    border:none;
}

/* Buttons */
.action-bar{
    margin-top:25px;
    display:flex;
    justify-content:flex-end;
    gap:10px;
}

.btn-modern{
    border:none;
    border-radius:12px;
    min-width:130px;
    height:45px;
    font-weight:600;
    color:#fff !important;
}

.btn-edit-modern{
    background:linear-gradient(135deg,#4BACC6,#31879d);
}

.btn-delete-modern{
    background: grey
}

.btn-modern:hover{
    color:#fff !important;
    transform:translateY(-2px);
}

/* Read Mode */
input[disabled],
input[readonly]{
    background:#f8fafc !important;
    border:1px solid #edf2f7 !important;
}

@media(max-width:768px){

.info-row{
    display:block;
}

.info-label{
    width:100%;
    margin-bottom:5px;
}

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
				
				<div class="container-fluid">
				<h4 class="page-title"><span>Informasi Perizinan</span></h4>
          
				<div class="row">
                <div class="col-12">
                <div class="card" style="border-radius: 15px; overflow: hidden;">
         
                            
                <form id="formizin" enctype="multipart/form-data">
           
                        <div class="p-4">
                                <input type="hidden"  value="<?=$izin[0]->id_perizinan?>"    name="id_perizinan"  id="id_perizinan"   >
                       
                            <div class="info-row">
                                <div class="info-label">Tema Kegiatan</div>
                                <div class="info-content">
                                    <input type="text"
                                        class="form-control"
                                        value="<?=$izin[0]->tema_kegiatan?>"
                                        name="tema_kegiatan"
                                        id="tema_kegiatan"
                                        disabled>
                                         
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Deskripsi</div>

                                <div class="info-content">

                                    <div id="des"
                                        style="background:#f8fafc;
                                                padding:15px;
                                                border-radius:12px;
                                                border:1px solid #edf2f7;">
                                        <?=$izin[0]->deskripsi?>
                                    </div>

                                    <textarea id="deskripsi"
                                            name="deskripsi"
                                            class="form-control"
                                            style="display:none;">
                                       <?=$izin[0]->deskripsi?>
                                    </textarea>

                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Penulis</div>
                                <div class="info-content">
                                    <input type="text"
                                        class="form-control"
                                        value="<?=$izin[0]->penulis?>"
                                        name="penulis"
                                        id="penulis"
                                        disabled>
                                </div>
                            </div>                                       
                            
                            
                            <div class="info-row">
                                <div class="info-label">Tahun</div>
                                <div class="info-content">
                                    <input type="text"
                                        class="form-control"
                                        value="<?=$izin[0]->tahun?>"
                                        name="tahun"
                                        id="tahun"
                                        disabled>
                                       
                                </div>
                            </div>    
                            
                            <div class="info-row"  id="collampiran" style="display:none;">
                                <div class="info-label">Lampiran</div>
                                <div class="info-content">
                                    <input type="file" name="lampiran"  id="lampiran" style="width: 100%;" class="form-control"  >
                                </div>
                            </div>    
                                       

                                        

                 
                                <div class="document-viewer">
                                   <iframe class="embed-responsive-item" src="<?=base_url('apigis/images/').$izin[0]->file?>" width="100%" height="650" allowfullscreen></iframe>
                                </div>                       
                            
                            
          
                          
                            <?php if (cekAkses(40, 'is_update')) : ?>
                           <div class="action-bar">

                                <button
                                class="button-cetak btn-modern btn-danger"
                                id="btnHapus"
                                value="<?=$izin[0]->id_perizinan?>">
                                <i class="fa fa-trash"></i>
                                Hapus
                                </button>

                                    <button
                                    type="button"
                                    class="btn-modern"
                                    id="btnBatal"
                                    style="display:none;background:#6c757d;">
                                    <i class="fa fa-times"></i>
                                    Batal
                                </button>


                                <button
                                class="button-edit btn-modern btn-edit-modern"
                                id="btnEdit"
                                value="0">
                                <i class="fa fa-edit"></i>
                                Edit Data
                                </button>

                                

                            </div>
                            <?php endif ?>
                           
                            </div> 
                                                
                     </form>
                                            
           
            <!-- end row -->
            </div>
            </div>
        </div>
        </div>
    </div>
</div>



<script>

$(document).ready(function(){

    $('#deskripsi').hide();

});

$(document).on("click","#btnEdit",function(e){

    e.preventDefault();

    let mode = $(this).val();

    if(mode == 0){

        // MODE EDIT


        $('#btnHapus').hide();
        $('#btnBatal').show();


        $(this).text('Simpan');
        $(this).val('1');

        tiny();

        $('#des').hide();
        $('#deskripsi').show();

        $("#formizin :input").prop("disabled", false);

        $('.button-edit')
            .removeClass('btn-edit-modern')
            .addClass('btn-primary');

        $('#collampiran').show();

        return;
    }

    // MODE SIMPAN

    tinymce.triggerSave();

    let tema_kegiatan = $('#tema_kegiatan').val().trim();
    let deskripsi     = $('#deskripsi').val().trim();
    let penulis       = $('#penulis').val().trim();
    let tahun         = $('#tahun').val().trim();

    if(tema_kegiatan.length == 0){
        showError('Isi tema kegiatan');
        return false;
    }

    if(deskripsi.length == 0){
        showError('Isi deskripsi');
        return false;
    }

    if(penulis.length == 0){
        showError('Isi penulis');
        return false;
    }

    if(tahun.length == 0){
        showError('Isi tahun');
        return false;
    }

    let formData = new FormData(
        document.getElementById('formizin')
    );

    $.ajax({

        url : '<?= base_url('perizinan/updateperizinan') ?>',
        type : 'POST',
        data : formData,

        processData : false,
        contentType : false,
        cache : false,

        dataType : 'JSON',

        beforeSend : function(){

            $('#btnEdit')
                .prop('disabled', true)
                .html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        },

        success : function(resp){

            if(resp.success){

                $('#btnBatal').hide();
                $('#btnHapus').show();

                $('#btnEdit')
                    .html('<i class="fa fa-edit"></i> Edit Data')
                    .val('0');

                Swal.fire({
                    icon:'success',
                    title:'Berhasil',
                    text:resp.message,
                    timer:1500,
                    showConfirmButton:false
                });

                setTimeout(function(){
                    location.reload();
                },1500);

            }else{

                Swal.fire({
                    icon:'error',
                    text:resp.message
                });

                $('#btnEdit')
                    .prop('disabled', false)
                    .text('Simpan');
            }

        },

        error : function(xhr){

            console.log(xhr.responseText);

            Swal.fire({
                icon:'error',
                text:'Terjadi kesalahan server'
            });

            $('#btnEdit')
                .prop('disabled', false)
                .text('Simpan');
        }

    });

});

$(document).on('click','#btnBatal',function(){

    if(typeof tinymce !== 'undefined'){
        tinymce.remove();
    }

    $('#deskripsi').hide();
    $('#des').show();

    $("#formizin :input").prop("disabled", true);

    $('#btnHapus').show();
    $('#btnBatal').hide();

    $('#btnEdit')
        .html('<i class="fa fa-edit"></i> Edit Data')
        .val('0');

    $('.button-edit')
        .removeClass('btn-success')
        .addClass('btn-edit-modern');

});

function showError(text) {
        Swal.fire({
        icon: "error",
        text: text,
        });
}
$("#tahun").datepicker({ dateFormat: 'yy' });

$('#btnHapus').click(function(e){
    e.preventDefault()
    var id = this.value;
    del(id);

});

function del(id){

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
                url: "<?= base_url('perizinan/hapuspeizinandata') ?>",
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

