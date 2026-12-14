<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<style>

/* Edit Serba Serbi — bahasa desain sama dengan halaman Tambah Serba Serbi &
   Serba Serbi: hero putih garis atas oranye, kartu putih radius 12px,
   aksen oranye, tombol Update oranye, input fokus oranye. */

.serba-form-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
.serba-form-page > .container-fluid { max-width: 900px; margin: 0 auto; padding: 0; }

/* Hero — putih, garis atas oranye 4px, radius 12px, ikon + eyebrow */
.serba-form-hero { display: flex; align-items: center; gap: 16px; margin-bottom: 18px; padding: 22px 24px; border: 1px solid #e7edf3; border-top: 4px solid #c2410c; border-radius: 12px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
.serba-hero-icon { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; flex: 0 0 44px; border-radius: 10px; color: #c2410c; background: #fff7ed; font-size: 22px; }
.serba-hero-text { min-width: 0; flex: 1; }
.serba-eyebrow { display: block; margin-bottom: 4px; color: #c2410c; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
.serba-form-hero h1 { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
.serba-form-hero p { margin: 4px 0 0; color: #64748b; font-size: 13px; }

/* Kartu form — putih, radius 12px, header krem */
.serba-form-card { border: 1px solid #e7edf3; border-radius: 12px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); overflow: hidden; }
.serba-form-card-header { display: flex; align-items: center; gap: 8px; padding: 16px 24px; border-bottom: 1px solid #ffedd5; background: #fff7ed; color: #111827; font-size: 15px; font-weight: 800; }
.serba-form-card-header i { color: #c2410c; font-size: 18px; }
.serba-form-card .card-body { padding: 28px 24px; }

/* Field form */
.serba-form-page .form-group { margin-bottom: 20px; }
.serba-form-page .col-form-label { padding-top: 10px; color: #334155; font-size: 14px; font-weight: 600; }
.serba-form-page .form-control { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; font-size: 14px; color: #1e293b; }
.serba-form-page .form-control:focus { border-color: #c2410c; box-shadow: 0 0 0 3px rgba(194, 65, 12, .12); }
.serba-form-page input[type="file"].form-control { padding: 8px 12px; }
.serba-form-page .text-danger, .serba-form-page .invalid-feedback { font-size: 13px; }

/* Aksi form — Hapus di kiri (garis merah), Update di kanan (oranye) */
.serba-form-actions { display: flex; align-items: center; gap: 10px; margin-top: 8px; padding-top: 20px; border-top: 1px solid #eef2f7; }
.serba-form-page #btnHapus { padding: 10px 18px; border: 1px solid #fecaca; border-radius: 8px; color: #dc2626; background: #fff; box-shadow: none; font-size: 14px; font-weight: 800; }
.serba-form-page #btnHapus:hover { background: #fef2f2; border-color: #fca5a5; }
.serba-form-page #btnSimpan { margin-left: auto; padding: 10px 20px; border: 0; border-radius: 8px; color: #fff; background: #c2410c; box-shadow: none; font-size: 14px; font-weight: 800; }
.serba-form-page #btnSimpan:hover { background: #9a3412; transform: translateY(-1px); }

@media (max-width: 768px) {
    .serba-form-page { padding: 16px 10px !important; }
    .serba-form-hero { align-items: flex-start; flex-direction: column; gap: 12px; padding: 20px; }
    .serba-form-card .card-body { padding: 20px; }
    .serba-form-actions { flex-wrap: wrap; }
    .serba-form-page #btnHapus { flex: 1; }
    .serba-form-page #btnSimpan { flex: 1; margin-left: 0; }
}

</style>

<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


	<div class="main-panel">
		<div class="content serba-form-page">
			<div class="container-fluid">
                        <div class="serba-form-hero">
                            <div class="serba-hero-icon"><i class="la la-edit"></i></div>
                            <div class="serba-hero-text">
                                <span class="serba-eyebrow">Serba Serbi &middot; Kabupaten Kampar</span>
                                <h1>Edit Serba Serbi</h1>
                                <p>Ubah detail kegiatan atau publikasi perumahan.</p>
                            </div>
                        </div>

                        <div class="card serba-form-card">
                            <div class="serba-form-card-header">
                                <i class="la la-file-text"></i> Detail Kegiatan
                            </div>
                            <div class="card-body">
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
                                        <textarea class="form-control p-1" id="deskripsi" name="deskripsi" ><?= $serba[0]->deskripsi ?></textarea>
                           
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

                                     <div class="serba-form-actions">
                                        <?php if (cekAkses(42, 'is_update')): ?><button
                                            type="button"
                                            class="button-cetak btn"
                                            id="btnHapus" value="<?=$serba[0]->id_serba?>">

                                            <i class="fa fa-trash"></i>
                                            Hapus
                                        </button><?php endif; ?>

                                        <button
                                            type="submit"
                                            class="button-edit btn"
                                            id="btnSimpan"
                                            value="0">

                                            <i class="fa fa-edit"></i>
                                            Update
                                        </button>
                                     </div>
                                <?php echo form_close(); ?>
							</div>
						</div>
                    </div>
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
confirmButtonColor: '#dc2626',
cancelButtonColor: '#64748b',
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
