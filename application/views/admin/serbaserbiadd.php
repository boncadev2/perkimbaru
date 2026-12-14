<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<style>

/* Tambah Serba Serbi — bahasa desain sama dengan halaman Serba Serbi & Daftar/Rekap/Master:
   hero putih garis atas oranye, kartu putih radius 12px, aksen oranye,
   tombol Simpan oranye, input fokus oranye. */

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

/* Tombol Simpan — oranye (sebelumnya merah) */
.serba-form-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; padding-top: 20px; border-top: 1px solid #eef2f7; }
.serba-form-page #btnSimpan { padding: 10px 20px; border: 0; border-radius: 8px; color: #fff; background: #c2410c; box-shadow: none; font-size: 14px; font-weight: 800; }
.serba-form-page #btnSimpan:hover { background: #9a3412; transform: translateY(-1px); }

@media (max-width: 768px) {
    .serba-form-page { padding: 16px 10px !important; }
    .serba-form-hero { align-items: flex-start; flex-direction: column; gap: 12px; padding: 20px; }
    .serba-form-card .card-body { padding: 20px; }
    .serba-form-actions { justify-content: stretch; }
    .serba-form-page #btnSimpan { width: 100%; }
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
                            <div class="serba-hero-icon"><i class="la la-plus"></i></div>
                            <div class="serba-hero-text">
                                <span class="serba-eyebrow">Serba Serbi &middot; Kabupaten Kampar</span>
                                <h1>Tambah Serba Serbi</h1>
                                <p>Tambah kegiatan atau publikasi perumahan baru.</p>
                            </div>
                        </div>

                        <div class="card serba-form-card">
                            <div class="serba-form-card-header">
                                <i class="la la-file-text"></i> Detail Kegiatan
                            </div>
                            <div class="card-body">
                                <?php echo form_open_multipart('serbaSerbi/multiple_files');  ?>
                                <div class="form-group row mt-2 ">
                                        <label for="tema_kegiatan" class="col-sm-4 col-form-label">Judul</label>
                                        <div class="col-sm-8">
                                        <input type="hidden" class="form-control" id="jenis"  value="1" name="jenis"  >
                                        <input type="text" class="form-control" id="tema_kegiatan"  value="<?php echo set_value('tema_kegiatan'); ?>" name="tema_kegiatan"  >
                                        <?= form_error('tema_kegiatan') ?> 
                                        </div>
                                    </div>

                                    <div class="form-group row">
                              
                                        <label for="deskripsi" class="col-sm-4 col-form-label">Deskripsi</label>
                                        <div class="col-sm-8">
                                        <textarea class="form-control p-1" id="deskripsi" name="deskripsi" ><?php echo set_value('deskripsi'); ?></textarea>
                           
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
                                        <input type="file" multiple="multiple"  name="images[]" class="form-control " accept="image/*" />
                                        <?= form_error('images[]') ?> 
                                        </div>
                                    </div>

                                     <div class="serba-form-actions">
                                        <button
                                            type="submit"
                                            class="button-edit btn"
                                            id="btnSimpan">
                                            <i class="fa fa-save"></i>
                                            Simpan
                                        </button>
                                     </div>
                                <?php echo form_close(); ?>
							</div>
						</div>
                    </div>
        </div>
    </div>




<script>

// document.getElementById("loader").style.display='none';

$(document).ready(()=>{
     tiny();


});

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
