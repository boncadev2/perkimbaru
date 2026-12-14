<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>

/* Serba Serbi — bahasa desain disamakan dengan Daftar/Rekap/Master:
   hero putih garis atas oranye, kartu putih radius 12px, aksen oranye,
   paging 28px oranye (sama seperti halaman sebelumnya). */

.serba-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
.serba-page > .container-fluid { max-width: 1400px; margin: 0 auto; padding: 0; }

/* Hero — putih, garis atas oranye 4px, radius 12px, ikon + eyebrow */
.serba-page-header { display: flex; align-items: center; gap: 16px; margin-bottom: 18px; padding: 22px 24px; border: 1px solid #e7edf3; border-top: 4px solid #c2410c; border-radius: 12px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
.serba-hero-icon { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; flex: 0 0 44px; border-radius: 10px; color: #c2410c; background: #fff7ed; font-size: 22px; }
.serba-hero-text { min-width: 0; flex: 1; }
.serba-eyebrow { display: block; margin-bottom: 4px; color: #c2410c; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
.serba-page-header h1 { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
.serba-page-header p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
.serba-page-header .btn-add-serba { padding: 10px 16px; border: 0; border-radius: 8px; color: #fff; background: #c2410c; box-shadow: none; font-size: 13px; font-weight: 800; white-space: nowrap; }
.serba-page-header .btn-add-serba:hover { background: #9a3412; transform: translateY(-1px); }

/* Kartu kegiatan — putih, radius 12px, garis tipis, bayangan halus, tanpa angkat saat hover */
.serba-card { margin: 0 0 18px; border: 1px solid #e7edf3; border-radius: 12px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); overflow: hidden; }
.serba-card:hover { box-shadow: 0 16px 34px rgba(15, 23, 42, .09); }
.serba-image-card { height: auto !important; margin: 0; border: 0; border-radius: 12px 0 0 12px; box-shadow: none; }
.serba-image-card .card-body { padding: 0; }
.carousel-inner { border-radius: 12px 0 0 12px; }
.serba-img, .carousel-inner img { display: block; width: 100%; height: 330px; border-radius: 12px 0 0 12px; object-fit: cover; }
.serba-content-wrapper { display: flex; min-height: 330px; flex-direction: column; justify-content: center; padding: 28px; }
.judul-serba { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #111827; font-size: 20px; font-weight: 800; }
.btnEdit { border: 1px solid #fed7aa; border-radius: 6px; color: #c2410c; background: #fff7ed; }
.btnEdit:hover { background: #ffedd5; }
.tahun-badge { display: inline-block; align-self: flex-start; margin-bottom: 18px; padding: 6px 11px; border-radius: 999px; color: #9a3412; background: #ffedd5; font-size: 12px; font-weight: 800; }
.deskripsi-box { color: #475569; line-height: 1.75; font-size: 14px; }
.readmore-text { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 12; overflow: hidden; }
.readmore-text.expanded { display: block; }
.readmore-btn { margin-top: 20px; padding: 9px 14px; border: 0; border-radius: 6px; color: #fff; background: #c2410c; font-size: 13px; font-weight: 800; }
.readmore-btn:hover { background: #9a3412; }

/* Paging — disamakan dengan Daftar/Rekap/Master: 28px, oranye */
.serba-pagination-row { display: flex; justify-content: flex-start; width: 100%; margin: 8px 0 24px; }
.pagination { display: flex; justify-content: flex-start; margin: 0; }
.pagination a, .pagination strong { min-width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; margin: 0 3px; border: 1px solid #e2e8f0; border-radius: 6px; background: #fff; box-shadow: none; font-size: 13px; font-weight: 700; }
.pagination strong { border-color: #c2410c; background: #c2410c; color: #fff; }
.pagination a { color: #334155; }
.pagination a:hover { border-color: #c2410c; background: #c2410c; color: #fff; text-decoration: none; }

@media (max-width: 768px) {
    .serba-page { padding: 16px 10px !important; }
    .serba-page-header { align-items: flex-start; flex-direction: column; gap: 12px; padding: 20px; }
    .serba-image-card, .serba-img, .carousel-inner img, .carousel-inner { height: 250px; border-radius: 12px 12px 0 0; }
    .serba-content-wrapper { min-height: 0; padding: 20px; }
    .serba-pagination-row { margin-top: 12px; }
}

</style>

<div class="main-panel">
		<div class="content serba-page">
			<div class="container-fluid">
				 <div class="page-header serba-page-header">
                     <div class="serba-hero-icon"><i class="la la-newspaper-o"></i></div>
                     <div class="serba-hero-text">
                        <span class="serba-eyebrow">Serba Serbi &middot; Kabupaten Kampar</span>
                        <h1>Serba Serbi</h1>
                        <p>Informasi kegiatan dan publikasi perumahan Kabupaten Kampar.</p>
                     </div>
                     <div class="action-area">
                         <?php if (cekAkses(42, 'is_create')): ?><button type="button" class="btn btn-add-serba" id="btnTambah" >  <i class="la la-plus mr-1"></i> Tambah Kegiatan</button><?php endif; ?>

                     </div>
                 </div>


                    <?php 
                    $count = 0;
                    foreach($rumah as $rm): ?>
 
                        <div class="row row-card-no-pd serba-card mt-2">
							<div class="col-md-5">

								<div class="card serba-image-card mt-4"  >
									<div class="card-body " >
                                    <div id="carouselExampleControls<?=$count?>" class="carousel slide" data-ride="carousel" id="slidegambar">
                                        <?php if($rm==null) {?>
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                   
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100"  src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                                                    </div>
                                                   

                                                </div>
                                            </div>
                                            <?php } else if($rm->gambar==null) {?>
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                   
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100"  src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                                                    </div>
                                                   

                                                </div>
                                            </div>

                                             <?php }else {?>               
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                    <?php $holds = explode(',', $rm->gambar);?>
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100"  src="<?=base_url('apigis/images/').$holds[0]?>" width="500" height="350" alt="First slide">
                                                    </div>
                                                   
                                                    <?php  for($i=1;$i<count($holds);$i++): ?>
                                                        <div class="carousel-item">
                                                            <img class="d-block w-100" src="<?=base_url('apigis/images/').$holds[$i]?>" width="500" height="350" alt="Second slide">
                                                        </div>
                                                    <?php endfor?>     

                                                </div>
                                            </div>

                                            <?php }?>
                                            <a class="carousel-control-prev" href="#carouselExampleControls<?=$count?>" role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="carousel-control-next" href="#carouselExampleControls<?=$count++?>" role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>

								</div>
							</div>
						</div>


							</div>
                            
                            
							<div class="col-md-7">

                                <div class="content-wrapper serba-content-wrapper h-100">

                                    <div class="judul-serba">
                                        <?=$rm->tema_kegiatan?> <?php if (cekAkses(42, 'is_update')) : ?>
                                                                    <span
                                                                        type="button"
                                                                        class=" btnEdit small btn btn-xs btn-light ml-2"
                                                                        data-id="<?=$rm->id_serba?>">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </span>
                                                                <?php endif?>
                                    </div>

                                    <div class="tahun-badge">
                                        Tahun <?=$rm->tahun?>
                                    </div>

                                    <div class="deskripsi-box">

                                        <div class="readmore-text">
                                            <?=$rm->deskripsi?>
                                        </div>

                                        <button class="readmore-btn btn btn-sm btn-primary mt-3">
                                            Selengkapnya
                                        </button>

                                    </div>
                                </div>
                            </div>
                        </div>
                           

	                     <?php endforeach ?>

                         <div class="serba-pagination-row"> <?= $this->pagination->create_links(); ?></div>
                     
					</div>

                   
 
            </div>
       
        </div>
        
<script>


  $(document).on('click','.readmore-btn',function(){

        let text = $(this).prev('.readmore-text');

        text.toggleClass('expanded');

        $(this).text(
            text.hasClass('expanded')
            ? 'Lebih Sedikit'
            : 'Selengkapnya'
        );

    });

    $(document).on("click","#btnTambah",function(){
            window.location.href = '<?=base_url('serbaSerbi/serbaserbiadd/')?>';
           
        });
    
    $(document).on("click",".btnEdit",function(event){
        event.preventDefault();
        id = $(this).data('id');
        window.location.href = '<?=base_url('serbaSerbi/serbaserbiedit/')?>'+id;
    })





</script>
