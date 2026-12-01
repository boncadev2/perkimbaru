
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>



.serba-card{
    background:#fff;
    border-radius:24px;
    overflow:hidden;
    margin-bottom:30px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
    transition:.3s;
}

.serba-card:hover{
    transform:translateY(-4px);
    box-shadow:0 20px 45px rgba(0,0,0,.12);
}

.carousel-inner{
    border-radius:24px 0 0 24px;
}

.serba-img{
    width:100%;
    height:500px;
    object-fit:cover;
}

.content-wrapper{
    padding:30px;
}

.judul-serba{
    font-size:20px;
    font-weight:600;
    color:#1e293b;
    margin-bottom:10px;
}

.tahun-badge{
    display:inline-block;
    background:#e0f2fe;
    color:#0284c7;
    padding:6px 15px;
    border-radius:30px;
    font-weight:600;
    margin-bottom:20px;
}

.btn-edit-modern{
    background:#ffc107;
    border:none;
    color:#212529;
    border-radius:12px;
    padding:10px 18px;
    font-weight:600;
    transition:.3s;
}

.btn-edit-modern:hover{
    transform:translateY(-2px);
}

.deskripsi-box{
    color:#475569;
    line-height:1.9;
    font-size:15px;
}

.readmore-text{
    display:-webkit-box;
    -webkit-box-orient:vertical;
    -webkit-line-clamp:12;
    overflow:hidden;
}

.readmore-text.expanded{
    display:block;
}

.readmore-btn{
    margin-top:20px;
    background:#4BACC6;
    color:white;
    border:none;
    border-radius:12px;
    padding:10px 20px;
    font-weight:600;
}

.pagination{
    justify-content:center;
    margin-top:40px;
}

.pagination a,
.pagination strong{
    min-width:42px;
    height:42px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border:none;
    border-radius:12px;
    background:white;
    margin:0 5px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.pagination strong{
    background:#4BACC6;
    color:white;
}

.pagination a:hover{
    background:#4BACC6;
    color:white;
    text-decoration:none;
}

@media(max-width:768px){

    .carousel-inner{
        border-radius:24px 24px 0 0;
    }

    .serba-img{
        height:250px;
    }

    .content-wrapper{
        padding:20px;
    }

    .judul-serba{
        font-size:18px;
    }
}

.serba-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
.serba-page > .container-fluid { max-width: 1400px; margin: 0 auto; padding: 0; }
.serba-page .page-header { margin-bottom: 0 !important; padding: 0; background: transparent; }
.serba-page-header { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 18px; padding: 22px 24px; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
.serba-page-header h1 { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
.serba-page-header p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
.serba-page-header .btn-add-serba { padding: 10px 14px; border: 0; border-radius: 8px; color: #fff; background: #12816f; box-shadow: none; font-weight: 800; }
.serba-page-header .btn-add-serba:hover { background: #0f6b5e; transform: translateY(-1px); }
.serba-page .serba-card { margin: 0 0 18px; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
.serba-page .serba-card:hover { transform: none; box-shadow: 0 16px 34px rgba(15, 23, 42, .09); }
.serba-page .serba-image-card { height: auto !important; margin: 0; border: 0; border-radius: 8px 0 0 8px; box-shadow: none; }
.serba-page .serba-image-card .card-body { padding: 0; }
.serba-page .serba-img, .serba-page .carousel-inner img { display: block; width: 100%; height: 330px; border-radius: 8px 0 0 8px; object-fit: cover; }
.serba-page .serba-content-wrapper { display: flex; min-height: 330px; flex-direction: column; justify-content: center; padding: 28px; }
.serba-page .judul-serba { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #111827; font-size: 20px; font-weight: 800; }
.serba-page .btnEdit { border: 1px solid #cbd5e1; border-radius: 6px; color: #1769aa; background: #eef5ff; }
.serba-page .tahun-badge { margin-bottom: 18px; padding: 6px 11px; border-radius: 999px; color: #1769aa; background: #eef5ff; font-size: 12px; font-weight: 800; }
.serba-page .deskripsi-box { color: #475569; line-height: 1.75; font-size: 14px; }
.serba-page .readmore-btn { padding: 9px 13px; border: 0; border-radius: 6px; color: #fff; background: #1769aa; font-weight: 800; }
.serba-page .readmore-btn:hover { background: #125487; }
.serba-page .pagination { justify-content: flex-start; margin: 8px 0 24px; }
.serba-page .serba-pagination-wrap { display: flex; min-height: 46px; justify-content: flex-start; width: 100%; float: none !important; margin: 56px 0 0; position: relative; z-index: 2; }
.serba-page .serba-pagination-wrap .pagination { display: flex !important; }
.serba-page .serba-pagination-row { display: flex; justify-content: flex-start; width: 100%; margin: -4px 0 24px; }
.serba-page .serba-pagination-row .pagination { display: flex !important; }
.serba-page .pagination a, .serba-page .pagination strong { min-width: 38px; height: 38px; margin: 0 3px; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: none; }
.serba-page .pagination strong { border-color: #1769aa; background: #1769aa; }
@media (max-width: 768px) {
    .serba-page { padding: 16px 10px !important; }
    .serba-page-header { align-items: flex-start; flex-direction: column; padding: 20px; }
    .serba-page .serba-image-card, .serba-page .serba-img, .serba-page .carousel-inner img { height: 250px; border-radius: 8px 8px 0 0; }
    .serba-page .serba-content-wrapper { min-height: 0; padding: 20px; }
    .serba-page .serba-pagination-wrap { margin-top: 12px; }
}

</style>

<div class="main-panel">
		<div class="content serba-page">
			<div class="container-fluid">
				 <div class="page-header serba-page-header p-4">
                     <div>
                        <h1>Serba Serbi</h1>
                        <p>Informasi kegiatan dan publikasi perumahan Kabupaten Kampar.</p>
                     </div>
                     <div class="action-area">
                         <?php if (cekAkses(42, 'is_update')) : ?>
                         <button type="button" class="btn btn-add-serba" id="btnTambah" >  <i class="la la-plus mr-1"></i> Tambah Kegiatan</button>
                         <?php endif?>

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
                           

	                     <?php endforeach ?>
                         <div class="serba-pagination-row p-4"> <?= $this->pagination->create_links(); ?></div>
                     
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
