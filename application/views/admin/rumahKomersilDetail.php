<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script> 
<style>

  .komersil-detail-page {
    min-height: calc(100vh - var(--header-height));
    padding: 28px !important;
    background: #f8fafc !important;
    color: #18212f;
  }
  .komersil-detail-page > .card {
    max-width: 1500px;
    margin: 0 auto;
    overflow: hidden;
    border: 1px solid #e7edf3;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
  }
  .komersil-detail-page > .card > .card-body { padding: 0 !important; }
  .komersil-detail-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 24px 28px;
    border-bottom: 1px solid #edf2f7;
    background: #fbfcfe;
  }
  .komersil-detail-heading h5 { margin: 0 0 5px; color: #111827; font-size: 22px; font-weight: 800; }
  .komersil-detail-heading p { margin: 0; color: #64748b; font-size: 13px; }
  .komersil-detail-heading .la { color: #c2410c; }
  .komersil-detail-form-body { padding: 22px 28px 28px !important; }
  .komersil-detail-table-wrap { overflow-x: auto; border: 1px solid #e7edf3; border-radius: 8px; }
  .komersil-detail-page .komersil-detail-table { min-width: 1060px; margin: 0; border: 0; border-collapse: separate; border-spacing: 0; font-size: 13px; }
  .komersil-detail-page .komersil-detail-table td,
  .komersil-detail-page .komersil-detail-table th { padding: 12px 14px; border-color: #edf2f7; vertical-align: middle; }
  .komersil-detail-page .komersil-detail-table thead th { color: #fff; background: #243447; font-size: 11px; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; }
  .komersil-detail-page .komersil-detail-table tbody td:first-child { color: #334155; font-weight: 700; }
  .komersil-detail-page .komersil-detail-table tbody tr:hover { background: #fffaf5; }
  .komersil-detail-page .komersil-detail-table td[bgcolor="Gold"] { color: #9a3412; background: #fff7ed !important; border-top: 1px solid #fed7aa; border-bottom: 1px solid #fed7aa; font-weight: 800; }
  .komersil-detail-page .woy,
  .komersil-detail-page .form-control { min-height: 38px; border: 1px solid #cbd5e1; border-radius: 6px; color: #172033; background: #fff; font-size: 13px; }
  .komersil-detail-page .woy { padding: 8px 11px; }
  .komersil-detail-page input:disabled,
  .komersil-detail-page select:disabled { color: #475569; background: #f1f5f9 !important; }
  .komersil-detail-page #map { width: 100% !important; height: 620px !important; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: none; }
  .komersil-detail-page td .input-group { display: block; }
  .komersil-detail-page td .input-group label { display: block; margin: 0; }
  .komersil-detail-page td .input-group img { width: 100%; height: 180px; border: 1px solid #e2e8f0; border-radius: 6px; box-shadow: none; object-fit: cover; }
  .komersil-detail-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 18px; }
  .komersil-detail-actions .button-cetak,
  .komersil-detail-actions .button-edit { min-width: 110px; padding: 10px 18px; border: 0; border-radius: 6px; box-shadow: none; font-weight: 800; }
  .komersil-detail-actions .button-cetak { color: #334155; background: #f1f5f9; }
  .komersil-detail-actions .button-edit { color: #fff; background: #c2410c; }
  .komersil-detail-actions button:hover { transform: translateY(-1px); }
  @media (max-width: 768px) {
    .komersil-detail-page { padding: 16px 10px !important; }
    .komersil-detail-heading { align-items: flex-start; flex-direction: column; padding: 20px; }
    .komersil-detail-form-body { padding: 16px 12px 20px !important; }
    .komersil-detail-page #map { height: 420px !important; }
    .komersil-detail-actions { justify-content: stretch; }
    .komersil-detail-actions button { flex: 1; }
  }

  /* Background halaman */
.content{
    background: #f5f7fb;
    padding: 20px;
}

/* Card */
.card{
    border: none;
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 10px 35px rgba(0,0,0,.08);
}

/* Judul */
.page-title{
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 25px;
}

/* Tabel */
.table{
     border-radius: 10px;
    overflow: hidden;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 0;
    font-size: 14px;
}

.table td,
.table th{
    padding: 12px 15px;
    vertical-align: middle;
    border: 0.5px solid #edf2f7;
}

/* Header biru modern */
.table thead th{
    background: linear-gradient(135deg, #7dd3fc, #38bdf8);
    color: #fff;
    border: none;
    font-weight: 600;
    text-align: center;
    font-size: 14px;
}

/* Warna gold menjadi lebih soft */
.table td[bgcolor="Gold"],
.table th[bgcolor="Gold"]{
    background: #fff8e7 !important;
    color: #92400e;
    font-weight: 600;
}

/* Hover */
.table tbody tr:hover{
    background: #f8fafc;
    transition: .3s;
}

/* Input */
.woy,
.form-control{
    width: 100%;
    border: 1px solid #dbe2ea;
    border-radius: 10px;
    padding: 8px 12px;
    background: #fff;
    transition: .3s;
}

.woy:focus,
.form-control:focus{
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37,99,235,.15);
    outline: none;
}

/* Input disabled */
input:disabled,
select:disabled{
    background: #f8fafc !important;
    color: #475569;
}

/* Foto */
#outputgambar,
#outputgambar2,
#outputgambar3,
#outputgambar4,
#outputgambar5,
#outputgambar6,
#outputgambar7,
#outputgambar8{
    border-radius: 15px;
    object-fit: cover;
    border: 3px solid #fff;
    box-shadow: 0 5px 20px rgba(0,0,0,.15);
}

/* Map */
#map{
    border-radius: 20px;
    overflow: hidden;
    box-shadow: inset 0 0 20px rgba(0,0,0,.08);
}

/* Tombol */
.button-edit,
.button-cetak{
    border: none;
    border-radius: 12px;
    padding: 10px 22px;
    font-weight: 600;
    transition: .3s;
    box-shadow: 0 5px 15px rgba(0,0,0,.1);
}

.button-edit:hover,
.button-cetak:hover{
    transform: translateY(-3px);
}

.button-edit{
    background: linear-gradient(135deg,#ef4444,#dc2626);
    color: #fff;
}

/* .button-cetak{
    background: linear-gradient(135deg,#0ea5e9,#0284c7);
    color: #fff;
} */

/* Scroll table */
.table-responsive{
    border-radius: 20px;
    overflow: hidden;
}

/* Scrollbar */
::-webkit-scrollbar{
    width: 10px;
    height: 10px;
}

::-webkit-scrollbar-thumb{
    background: #cbd5e1;
    border-radius: 10px;
}

td .input-group{
    width: 100%;
    height: 100%;
}

td .input-group label{
    width: 100%;
    margin: 0;
}

td .input-group img{
    width: 100%;
    height: 300px;
    object-fit: cover;
}
</style>

<!-- // -->

	<div class="main-panel" >
		<div class="content komersil-detail-page">
			<div class="card">
                <div class="card-body p-4">

                    <div class="komersil-detail-heading">
                        <div>
                            <h5 class="mb-1 font-weight-bold">
                                <i class="la la-building mr-2"></i>Detail Rumah Komersil
                            </h5>
                            <p class="text-muted mb-0">
                                Data rumah komersil kab. kampar
                            </p>
                       </div>

                </div>
            </div>

            <div class="card-body komersil-detail-form-body">
                      
            <form id="formkomersil" enctype="multipart/form-data">
                    <div class="komersil-detail-table-wrap">
                        <table class="table komersil-detail-table">
									<div class="card-body">
    
                           
                                        <input type="hidden"  id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori" >
                                        <input type="hidden"  id="idData" value="<?=$rumah[0]->id ?>" name="idData" >
                                  
                                
                                            <thead>
												<tr>
													<th scope="col"  style="width: 15%;">Kode</th>
													<th scope="col" style="width: 25%;" colspan="4"><input type="text" class="woy"   value="<?=$rumah[0]->dusun ?>"  name="dusun"  id="dusun"  disabled> </th>
													<th scope="col" style="width: 25%;" colspan="3">Lokasi</th>
													<th scope="col" style="width: 25%;" >Foto Kondisi Eksisting</th>
												</tr>
											</thead>
											<tbody>
												<tr >
													<td bgcolor="Gold">
                                                        Nama Perumahan
                                                    </td>
													<td bgcolor="Gold" colspan="4">
                                                        <input type="text" class="woy"  value="<?=$rumah[0]->nama_perumahan ?>"    name="idNamaPerumahan"  id="idNamaPerumahan" disabled > 
                                                    </td>
													<td rowspan="20" colspan="3" class="align-top" >
                                                        <div id="map" style="width:100%;height:800px;"></div>
                                                     
                                                    </td>
                                                    <td rowspan="6">
                                                    <div class="input-group">
                                                        <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto1;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto1)) {
                                                                        $imgSrc = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?>
                                                                <label for="foto1" > <img class="w-100" id="outputgambar" width="100" height="300" src="<?=$imgSrc?>"/></label>
                                                                <input type="file" style="display:none" class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" disabled >
                                                        </div>
                                                    
                                                     
                                                    </td>
												</tr>
												<tr>
													<td >Nama Developer</td>
													    <td colspan="4"><input type="text" class="woy" value="<?=$rumah[0]->nama_develover ?>"     name="idDeveloper"  id="idDeveloper" disabled >
                                                    </td>
												</tr>
                                                <tr>
													<td >Tahun di Bangun</td>
													<td colspan="4"><input type="number" class="woy" value="<?=$rumah[0]->tahun_dibangaun ?>"     name="idTahun"  id="idTahun" disabled ></td>
													
												
												</tr>
												<tr>
													<td>Alamat</td>
													<td  colspan="4"><input type="text" class="woy" value="<?=$rumah[0]->alamat ?>"    name="idAlamat"  id="idAlamat" disabled ></td>
													
												</tr>
                                                <tr>
                                                    <td rowspan="2">Desa/Kecamatan</td>
													<td colspan="4">
                                                        <select  class="akses form-control form-control-sm woy" id="idKec" name="idKec" disabled  >
                                                        <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                                        </select>
                                                    </td>
													
												</tr>

                                                <tr>
												
                                                <td colspan="4">
                                                        <select class="akses form-control form-control-sm woy" id="idDesa" name="idDesa"  disabled  >
                                                        <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                                        </select>
                                                    </td>
												</tr>
                                                <tr>
                                                    <td rowspan="2">Koordinat</td>
													<td colspan="4">
                                                        <input type="text" class="woy"  value="<?=$rumah[0]->lat ?>"     name="lat"  id="lat" disabled></td>
                                                    </td>
                                                    <td rowspan="6">
                                                        <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto2;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto2)) {
                                                                        $imgSrc2 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc2 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?>                     
                                                        <div class="input-group">
                                                                <label for="foto2" > <img class="w-100" id="outputgambar2" width="100" height="300" src="<?=$imgSrc2?>"/></label>
                                                                <input type="file" style="display:none" class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)" disabled >
                                                        </div>
                                                    
                                                                                     
                                                    </td>

												</tr>
                                                <tr>
                                                    <td colspan="4">
                                                    <input type="text" class="woy"  value="<?=$rumah[0]->longi ?>"     name="lng"  id="lng" disabled >
                                                    </td>
                                                    
                                                </tr>
                                                <tr>
													<td>Serah Terima</td>
													<td  colspan="4"><input type="text" class="woy"  value="<?=$rumah[0]->status_serah_terima ?>"      name="idSerahTerima"  id="idSerahTerima" disabled ></td>
													
												</tr>
                                                <tr >
													<td colspan="5" bgcolor="Gold">Rumah</td>
                                                    
												</tr>
                                                <tr >
                                                    <td>Luas Lahan (M2/ha) </td>
                                                    <td colspan="2" ><input type="number" size="10" class="woy"  value="<?=$rumah[0]->luas_lahan ?>"   name="idLuasLahan"  id="idLuasLahan" disabled > </td>
                                                    <td colspan="2"  ><input type="number" size="10" class="woy"  value="<?=$rumah[0]->luas_lahan /10000 ?> Ha"   readonly ></td>
                                                   
												</tr>
                                                <tr >
                                                    <td>Jumlah Kavling Keseluruhan</td>
                                                    <td colspan="2" ><input type="number" class="woy"  value="<?=$rumah[0]->jumlah_kavling_keseluruhan ?>"    name="idJumlahKavling"  id="idJumlahKavling" disabled > </td>
                                                    <td colspan="2" > Unit</td>
												
                                                </tr>
                                                <tr >
                                                    <td>Luas Rumah Keseluruhan</td>
                                                    <td colspan="2" ><input type="number" class="woy" value="<?=$rumah[0]->jumlah_rumah_keseluruhan ?>"     name="idJumlahRumah"  id="idJumlahRumah"  disabled></td>
                                                    <td colspan="2" > Unit</td>
                                                    <td rowspan="6">
                                                    <div class="input-group">

                                                        <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto3;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto3)) {
                                                                        $imgSrc3 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc3 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?> 
                                                                    <label for="foto3" > <img class="w-100" id="outputgambar3" width="100" height="300" src="<?=$imgSrc3?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto3" name="foto3" onchange="encodeImageFileAsURL(this)" disabled >
                                                            </div>
                                                        
                                                           
                                                    </td>
												</tr>
                                                <tr >
                                                    <td>Rincian Topologi (Unit)</td>
                                                    <td colspan="2" >Type 36</td>
                                                    <td colspan="2"  ><input type="number" class="woy"  value="<?=$rumah[0]->type36 ?>"    name="type36"  id="type36"  size="4" disabled> </td>
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td colspan="2" >Type 45 </td>
                                                    <td colspan="2"  ><input type="number" class="woy"  value="<?=$rumah[0]->type45 ?>"   name="type45"  id="type45"  size="4" disabled> </td>
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td colspan="2" >Type 54 </td>
                                                    <td colspan="2"  ><input type="number" class="woy" value="<?=$rumah[0]->type54 ?>"   name="type54"  id="type54"  size="4" disabled> </td>
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td colspan="2" >Type 48 </td>
                                                    <td colspan="2"  ><input type="number" class="woy"  value="<?=$rumah[0]->type48 ?>"    name="type48"  id="type48"  size="4" disabled> </td>
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td colspan="2" >Type 38 </td>
                                                    <td colspan="2"  ><input type="number" class="woy"  value="<?=$rumah[0]->type38 ?>"    name="type38"  id="type38"  size="4" disabled> </td>
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td colspan="2" >Type Lainya </td>
                                                    <td colspan="2"  ><input type="number" class="woy"  value="<?=$rumah[0]->type_lain ?>"    name="typelain"  id="typelain" size="4" disabled > </td>
                                                    <td rowspan="6">
                                                    <div class="input-group">

                                                     <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto4;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto4)) {
                                                                        $imgSrc4 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc4 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?> 
                                                                    <label for="foto4" > <img class="w-100" id="outputgambar4" width="100" height="300" src="<?=$imgSrc4?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto4" name="foto4"   onchange="encodeImageFileAsURL(this)" disabled>
                                                            </div>
                                                        
                                                           
                                                    </td>
												</tr>
                                                <tr >
                                                    <td>Jumlah Jiwa (KK)</td>
                                                    <td colspan="4" ><input type="number" class="woy" value="<?=$rumah[0]->jumlah_jiwa ?>"     name="idJumlahJiwa"  id="idJumlahJiwa" disabled > </td>
												</tr>
                                                <tr >
                                                   
                                                    <td colspan="5" bgcolor="Gold" >Fasilitas Sosial (FASOS)</td>
                                                    <td bgcolor="Gold"  >Fasilitas Umum (FASUM)</td>
                                                    <td bgcolor="Gold"  >Jumlah(Unit)</td>
                                                    <td bgcolor="Gold" >Keterangan</td>
                                                    
                                                    
												</tr>
                                                <tr >
                                          
                                                    <td colspan="5" bgcolor="Gold">Fasilitas Ibadah</td>
                                                    <td >Taman</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->taman ?>"     name="taman"  id="taman"    size="3" disabled> </td>
                                                    <td ><input type="text" class="woy"  value="<?=$rumah[0]->taman_kondisi ?>"    name="tamanket"  id="tamanket"    size="3" disabled></td>
                                                    
												</tr>
                                                <tr >
                                                    <td>Nama Fasilitas Ibadah(Unit)</td>
                                                    <td colspan="2" >1. masjid</td>
                                                    <td colspan="2" > <input type="number" class="woy"  value="<?=$rumah[0]->masjid ?>"      name="masjid"  id="masjid"   size="3"  disabled>  </td>
                                                    <td >Sanggar</td>
                                                    <td ><input type="number" class="woy"   value="<?=$rumah[0]->sanggar ?>"     name="sanggar"  id="sanggar"   size="3" disabled > </td>
                                                    <td ><input type="text" class="woy"    value="<?=$rumah[0]->sanggar_ket ?>"    name="sanggarket"  id="sanggarket"    size="3" disabled></td>
                                                  
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td colspan="2" >2. Mushollah</td>
                                                    <td colspan="2" ><input type="number" class="woy" value="<?=$rumah[0]->mushalla ?>"     name="musholla"  id="musholla"   size="3" disabled >  </td>
                                                    <td >Balai/Gedung Pertemuan</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->balai_gedung ?>"    name="balai"  id="balai"   size="3" disabled > </td>
                                                    <td ><input type="text" class="woy"  value="<?=$rumah[0]->balai_gedung_ket ?>"    name="balaiket"  id="balaiket"    size="3" disabled></td>
                                                  
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td colspan="2" >3. Gareja</td>
                                                    <td colspan="2" > <input type="number" class="woy" value="<?=$rumah[0]->gareja ?>"     name="gareja"  id="gareja"   size="3"  disabled> </td> 
                                                    <td >Lapangan Olahraga</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->lap_olah_raga ?>"     name="lapangan"  id="lapangan"   size="3" disabled > </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->lap_olah_raga_ket ?>"     name="lapanganket"  id="lapanganket"    size="3" disabled></td>
                                                    <td rowspan="6">
                                                    <div class="input-group">
                                                        <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto5;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto5)) {
                                                                        $imgSrc5 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc5 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?> 
                                                                    <label for="foto5" > <img class="w-100" id="outputgambar5" width="100" height="300" src="<?=$imgSrc5?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto5" name="foto5"  onchange="encodeImageFileAsURL(this)" disabled >
                                                            </div>
                                                        
                                                           
                                                    </td>
												</tr>
                                                <tr >
                                                    <td rowspan="2"></td>
                                                    <td colspan="4" rowspan="2"></td>
                                                    <td >Ruko</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->ruko ?>"   name="ruko"  id="ruko"  size="3" disabled > </td>
                                                    <td ><input type="text" class="woy"  value="<?=$rumah[0]->ruko_ket ?>"    name="rukoket"  id="rukoket"    size="3" disabled></td>
                                               
                                               
												</tr>
                                                <tr >
                                                <td >Toko</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->toko ?>"   name="toko"  id="toko"  size="3" disabled > </td>
                                                    <td ><input type="text" class="woy"  value="<?=$rumah[0]->toko_ket ?>"    name="tokoket"  id="tokoket"    size="3" disabled></td>
                                               
                                               
												</tr>
                                                <tr >
                                                    <td>Sekolah(Unit)</td>
                                                    <td style="width:8%">1. Paud</td>
                                                    <td style="width:10%"><input type="number" class="woy" value="<?=$rumah[0]->paud ?>"     name="paud"  id="paud"  size="3" disabled> </td>
                                                    <td style="width:10%">5. TPA</td>
                                                    <td ><input type="number" class="woy"   value="<?=$rumah[0]->tpa ?>"   name="tpa"  id="tpa"  size="3" disabled> </td>
                                                    <td >Pos Kamling</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->pos_kamling ?>"    name="poskamling"  id="poskamling" size="3" disabled > </td>
                                                    <td ><input type="text" class="woy"  value="<?=$rumah[0]->pos_kamling_ket ?>"     name="poskamlingket"  id="poskamlingket"    size="3" disabled></td>
                                                   
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td >2. TK</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->tk ?>"  name="tk"  id="tk" size="3"  disabled > </td>
                                                    <td >6. MDA</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->mda ?>"  name="mda"  id="mda" size="3" disabled > </td>
                                                    <td >Posyandu</td>
                                                    <td > <input type="number" class="woy" value="<?=$rumah[0]->posyandu ?>"    name="posyandu"  id="posyandu" size="3" disabled> 
                                                        </td>
                                                    <td >
                                                        <input type="text" class="woy"  value="<?=$rumah[0]->posyandu_ket ?>"    name="posyanduket"  id="posyanduket"  disabled   size="3"></td>
                                                    
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td >3. SD</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->sd ?>"      name="sd"  id="sd"  size="3" disabled > </td>
                                                    <td >7. SMP</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->smp ?>"      name="smp"  id="smp"  size="3" disabled > </td>
                                                    <td >Lainnya</td>
                                                    <td > <input type="number" class="woy" value="<?=$rumah[0]->fasum_lain ?>"     name="fasumlain"  id="fasumlain"  size="3" disabled  > </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->fasum_lain_ket ?>"      name="fasumlainket"  id="fasumlainket"    size="3" disabled ></td>
                                                  
												</tr>
                                                <tr >
                                                    <td></td>
                                                    <td >4. SMU/K</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->smu ?>"       name="smu"  id="smu"  size="3" disabled > </td>
                                                    <td >8. Lainnya</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->sekolah_lain ?>"      name="sekolah_lain"  id="sekolah_lain"  size="3" disabled> </td>
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                            
                                                    <td rowspan="6">
                                                    <div class="input-group">

                                                    <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto6;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto6)) {
                                                                        $imgSrc6 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc6 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?> 
                                                                    <label for="foto6" > <img class="w-100" id="outputgambar6" width="100" height="300" src="<?=$imgSrc6?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto6" name="foto6"  onchange="encodeImageFileAsURL(this)" disabled >
                                                            </div>
                                                        
                                                           
                                                    </td>
												</tr>
                                                <tr >
                                                   
                                                   <td colspan="8" bgcolor="Gold" >Infrastruktur / Sarana Prasarana(PSU)</td>
                                    
                                                   
                                               </tr>
                                               <tr >
                                                    <td colspan="3" bgcolor="Gold">Air Minum</td>
                                                   
                                                    <td bgcolor="Gold" >Jumlah</td>
                                                    <td bgcolor="Gold" >Satuan</td>
                                                    
                                                    <td bgcolor="Gold" >Jalan Lingkungan</td>
                                                    <td bgcolor="Gold" >Panjang / satuan (M)</td>
                                                    <td bgcolor="Gold" >Kondisi</td>
                                                   
												</tr>
                                                <tr >
                                                    <td colspan="2">Air Bersih Layak</td>
                                                    <td >Sumur Gali</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->sumur_gali ?>"    name="sumur_gali"  id="sumur_gali" size="3" disabled > </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Aspal</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->aspal ?>"   name="aspal"  id="aspal" size="3" disabled >  </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->aspal_kondisi ?>"   name="aspalkondisi"  id="aspalkondisi" size="3" disabled ></td>
                                                    
												</tr>
                                                <tr >
                                                    <td colspan="2"></td>
                                                    <td >Sumur Bor</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->sumur_bor ?>"   name="sumur_bor"  id="sumur_bor" size="3"disabled  > </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Beton</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->beton ?>"   name="beton"  id="beton" size="3" disabled >  </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->beton_kondisi ?>"   name="betonkondisi"  id="betonkondisi" size="3" disabled ></td>
                                                    
												</tr>
                                                <tr >
                                                    <td colspan="2"></td>
                                                    <td >PDAM</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->pdam ?>"   name="pdam"  id="pdam" size="3"  disabled> </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Paving Block</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->paving_blok ?>"    name="paving_blok"  id="paving_blok" size="3" disabled >  </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->paving_blok_kondisi ?>"   name="paving_blok_kondisi"  id="paving_blok_kondisi" size="3"  disabled></td>
                                                    
												</tr>
                                                <tr >
                                                    <td colspan="2"></td>
                                                    <td >Air bersih Lainnya</td>
                                                    <td > <input type="number" class="woy" value="<?=$rumah[0]->airlainya ?>"    name="airlainya"  id="airlainya" size="3" disabled >  </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Tanah</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->tanah ?>"   name="tanah"  id="tanah" size="3" disabled > </td>
                                                    <td ><input type="text" class="woy"  value="<?=$rumah[0]->tanah_kondisi ?>"  name="tanahkondisi"  id="tanahkondisi" size="3" disabled ></td>
                                                    <td rowspan="6">
                                                    <div class="input-group">

                                                     <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto7;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto7)) {
                                                                        $imgSrc7 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc7 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?> 
                                                                    <label for="foto7" > <img class="w-100" id="outputgambar7" width="100" height="300" src="<?=$imgSrc7?>" /></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto7" name="foto7"  onchange="encodeImageFileAsURL(this)" disabled>
                                                            </div>
                                                        
                                                            
                                                    </td>
                                                   
												</tr>
                                                <tr >
                                                    <td colspan="2">Air Bersih Tidak Layak</td>
                                                    <td >Sungai</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->sungai ?>"    name="sungai"  id="sungai" size="3" disabled ></td>
                                                    <td >Unit</td>
                                                    
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                   
												</tr>
                                                <tr >
                                                    <td colspan="2"></td>
                                                    <td >Danau</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->danau ?>"     name="danau"  id="danau" size="3"  disabled></td>
                                                    <td >Unit</td>
                                                    
                                                    <td ></td>
                                                    <td ></td>
                                                    <td ></td>
                                                 
												</tr>
                                                <tr >
                                                    <td bgcolor="Gold"colspan="3">Air Limbah</td>
                                                   
                                                    <td bgcolor="Gold">Jumlah</td>
                                                    <td bgcolor="Gold">Satuan</td>
                                                    
                                                    <td bgcolor="Gold">Drainase Lingkungan</td>
                                                    <td bgcolor="Gold">Panjang / satuan (M)</td>
                                                    <td bgcolor="Gold">Kondisi</td>
                                                   
												</tr>
                                                <tr >
                                                    <td colspan="2">Sanitasi Layak</td>
                                                    <td >Septik Tank Pribadi</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->limbah_septiktenk ?>"    name="limbah_septiktenk"  id="limbah_septiktenk" size="3" disabled > </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Drainase Beton</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->drainase_beton ?>"    name="drainase_beton"  id="drainase_beton" size="3"  disabled> </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->drainase_beton_kondisi ?>"   name="drainase_beton_kondisi"  id="drainase_beton_kondisi" size="3" disabled ></td>
                                                    
												</tr>
                                                <tr >
                                                    <td colspan="2"></td>
                                                    <td > Ipal Komunal</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->limbah_ipal ?>"   name="limbah_ipal"  id="limbah_ipal" size="3" disabled > </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Drainase Alami</td>
                                                    <td ><input type="number" class="woy"   value="<?=$rumah[0]->drainase_alami ?>"   name="drainase_alami"  id="drainase_alami" size="3"  disabled>  </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->drainase_alami_kondisi ?>"   name="drainase_alami_kondisi"  id="drainase_alami_kondisi" size="3" disabled ></td>
                                        
												</tr>
                                                <tr >
                                                    <td colspan="2"></td>
                                                    <td >Lainnya</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->limbah_lainnya ?>"   name="limbah_lainnya"  id="limbah_lainnya" size="3" disabled > </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Wilayah Tergenang</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->wilayah_tergenang ?>"    name="wilayah_tergenang"  id="wilayah_tergenang" size="3" disabled >  </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->wilayah_tergenang_kondisi ?>"  name="wilayah_tergenang_kondisi"  id="wilayah_tergenang_kondisi" size="3" disabled ></td>
                                                    <td rowspan="5">
                                                    <div class="input-group">

                                                         <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto8;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto8)) {
                                                                        $imgSrc8 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc8 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                        ?> 
                                                                    <label for="foto8" > <img class="w-100" id="outputgambar8" width="100" height="300" src="<?=$imgSrc8?>" /></label>
                                                                    <input type="file"  style="display:none" class="form-control form-control-sm" id="foto8" name="foto8"  onchange="encodeImageFileAsURL(this)" disabled>
                                                            </div>
                                                        
                                                           
                                                    </td>
												</tr>
                                                <tr >
                                                    <td bgcolor="Gold" colspan="2">Persamapahan</td>
                                                    <td bgcolor="Gold" ></td>
                                                    <td bgcolor="Gold" >Jumlah</td>
                                                    <td bgcolor="Gold" >Satuan</td>
                                                    
                                                    <td bgcolor="Gold" >Proteksi Kebakaran</td>
                                                    <td bgcolor="Gold" >Jumlah/Unit</td>
                                                    <td bgcolor="Gold" >Kondisi</td>
                                                
												</tr>
                                                <tr >
                                                    <td colspan="2">Bak Sampah Umum</td>
                                                    <td ></td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->bak_sampah ?>"      name="bak_sampah"  id="bak_sampah" size="3" disabled > </td>
                                                    <td >Unit</td>
                                                    
                                                    <td >Hydrant/APAR</td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->hidrant_apar ?>"     name="hidrant_apar"  id="hidrant_apar" size="3" disabled > </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->hidrant_apar_kondisi ?>"  name="hidrant_apar_kondisi"  id="hidrant_apar_kondisi" size="3" disabled ></td>
                                                
												</tr>
                                                <tr >
                                                    <td colspan="2">TPS3R</td>
                                                    <td ></td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->tps3 ?>"    name="tps3"  id="tps3" size="3" disabled > </td>
                                                    <td >Unit</td>
                                                    
                                                    <td bgcolor="Gold" >PENERANGAN JALAN UMUM</td>
                                                    <td bgcolor="Gold" >Jumlah/Unit</td>
                                                    <td bgcolor="Gold" >Kondisi</td>
                                                
												</tr>
                                                <tr >
                                                    <td colspan="2">Lainnya</td>
                                                    <td ></td>
                                                    <td ><input type="number" class="woy" value="<?=$rumah[0]->sampah_lain ?>"    name="sampah_lain"  id="sampah_lain" size="3" disabled >  </td>
                                                    <td >Unit1</td>
                                                    
                                                    <td >Lampu jalan</td>
                                                    <td ><input type="number" class="woy"  value="<?=$rumah[0]->lampu_jalan ?>"   name="lampu_jalan"  id="lampu_jalan" size="3" disabled >  </td>
                                                    <td ><input type="text" class="woy" value="<?=$rumah[0]->lampu_jalan_kondisi ?>"  name="lampu_jalan_kondisi"  id="lampu_jalan_kondisi" size="3" disabled ></td>
                                                
												</tr>
											</tbody>
										</table>
                                 

                                     <?php if (cekAkses(13, 'is_update')) : ?>    
                                   <div class="text-right mt-4 komersil-detail-actions mb-4 mr-4">
                                       <button type="button"
                                           class="button-cetak btn"
                                           id="btnCetak">
                                           <i class="fas fa-print"></i> Cetak</button>
                                        <button type="button"
                                            class="button-edit btn"
                                            data-id="0"
                                            id="btnEdit"> <i class="fas fa-pencil"></i> Edit</button>

                                    </div>
									<?php endif?>
                                </div>
                                    
                     </form>
                                    
			
                </div>
                </div> 
            </div>








<!-- // -->

<script>

$(document).ready(()=>{
   
        setInterval(function(){
            $("*").each(function() {
                if ($(this).css("zIndex") == 100) {
                    $(this).css("zIndex", "-100");
                }
            })}
        , 10);
        

        $('#idKec').select2({
            placeholder: "Pilih Kecamatan",

            ajax: {
                dataType: 'json',
                delay: 250,
                method:'post',
                url: '<?= base_url('kecamatan/pilihKecamatan') ?>',
                data: function(params) {
                    return {
                        searchTerm: params.term,
                    }
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(obj) {
                            return {
                                id: obj.id_kec,
                                text: obj.nama_kecamatan,
                                
                            };
                        })
                    };

                
                }
            }
        
        });

        $(document).on('change','#idKec',function(){
            $("#idDesa").val(null).trigger("change");
            var idKec= $('#idKec').val();
    
            $('#idDesa').select2({
                        placeholder: "Pilih Desa",
                        ajax: {
                            dataType: 'json',
                            delay: 250,
                            method:'post',
                            url: '<?= base_url('kecamatan/pilihDesa/') ?>'+idKec,
                            data: function(params) {
                                return {
                                    searchTerm: params.term,
                                }
                            },
                            processResults: function(data) {
                                return {
                                
                                    results: $.map(data, function(obj) {
                                        return {
                                            id: obj.id_desa,
                                            text: obj.nama_desa,
                                            
                                        };
                                    })
                                };            
                            }
                        }
                    });     
        });


            var kategori = document.getElementById("idKategori").value;
            var alamat = document.getElementById("idAlamat").value;
            var foto = document.getElementById("foto1").value;
            var desa = $("#idDesa option:selected").text();
            var kec = $("#idKec option:selected").text();
            var lat = document.getElementById("lat").value;
            var lng = document.getElementById("lng").value;
                                        

        loadMap(lat,lng,kategori,alamat,foto,desa,kec,"0");

    });



$(document).on("click","#btnEdit",function(event){
        event.preventDefault();
        
        var kategori = document.getElementById("idKategori").value;
        var alamat = document.getElementById("idAlamat").value;
        var foto = document.getElementById("foto1").value;
        var desa = $("#idDesa option:selected").text();
        var kec = $("#idKec option:selected").text();
        var lat = document.getElementById("lat").value;
        var lng = document.getElementById("lng").value;
      

        id = $(this).data('id');
                           
        if(id==0) {

                $(this)
                    .data('id',1)
                    .removeClass('btn-warning')
                    .addClass('btn-primary')
                    .html('<i class="fas fa-save"></i> Simpan');

                    
                    $("#btnCetak")
                        .removeClass('btn-danger')
                        .addClass('btn-light')
                        .html('<i class="fas fa-cancel"></i> Batal')
                        .off('click')
                        .on('click',function(){
                                location.reload();
                            });



                    // buka semua input
                    $("#formkomersil")
                        .find("input,select")
                        .prop("disabled",false);

                    

            loadMap(lat,lng,kategori,alamat,foto,desa,kec,"1");

          return;
        }
          
            

        $(this)
            .data('id',0)
            .removeClass('btn-primary')
            .addClass('btn-danger')
            .html('<i class="fas fa-pencil"></i> edit');       
                

            let formData = new FormData($("#formkomersil")[0]);

            var url = '<?= base_url('rumahKomersil/updateRumahKomersil') ?>';    
                                    
            // formData.forEach((value, key) => {
            //     console.log(key, value);
            // });              
            
        
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData:false,
                contentType:false,
                dataType:'json',
                beforeSend:function(){
                    $("#btnEdit")
                        .prop('disabled',true)
                        .html(`
                            <span class="spinner-border spinner-border-sm"></span>
                            Menyimpan...
                        `);
                }
            })
            .done(function(resp){

                if(resp.success){

                    Swal.fire({
                        icon:'success',
                        title:'Berhasil',
                        text:resp.message,
                        timer:1500,
                        showConfirmButton:false
                    });


                    $("#formkomersil")
                        .find("input,select")
                        .prop("disabled",true);

                     location.reload();

                }else{

                    Swal.fire({
                        icon:'error',
                        title:'Gagal',
                        text:resp.message
                    });

                    $("#btnEdit").prop('disabled', false);
                    
                    // buka semua input
                    $("#formkomersil")
                        .find("input,select")
                        .prop("disabled",false);

                    }

            })
            .fail(function(xhr){

                Swal.fire({
                    icon:'error',
                    title:'Server Error',
                    text: xhr.responseText
                });

                $("#btnEdit").prop('disabled', false);
            })
            .always(function(){
                $(".button-cetak").prop("disabled", false);
            });


        

    });


$("#btnCetak").click(function () {

        window.open('<?=base_url('RumahKomersil/cetak/'.$rumah[0]->id)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')

    });


function encodeImageFileAsURL(element) {
        var id = element.id;

        if(id=='foto1') {
            outputgambar.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto2') {
            outputgambar2.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto3') {
            outputgambar3.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto4') {
            outputgambar4.src=URL.createObjectURL(event.target.files[0]);  
        
        } else if (id=='foto5') {
            outputgambar5.src=URL.createObjectURL(event.target.files[0]);  
        
        } else if (id=='foto6') {
            outputgambar6.src=URL.createObjectURL(event.target.files[0]);  
        
        } else if (id=='foto7') {
            outputgambar7.src=URL.createObjectURL(event.target.files[0]);  
        
        } else if (id=='foto8') {
            outputgambar8.src=URL.createObjectURL(event.target.files[0]);  
        }


}

function loadMap(lat,lng,kategori,alamat,foto,desa,kec,editmap) {

    let myStyles = [
        {
            featureType: "road",
            elementType: "labels",
            stylers: [
                { visibility: "off" }
            ]
        }
    ];
    let mapOptions = {
        center:new google.maps.LatLng(lat, lng),
        mapTypeControl: false,
        navigationControl: true,
        scrollwheel: true,
        zoom: 21,
        streetViewControl: false,
        styles: myStyles,
        mapTypeId: "satellite"
    }


    var infowindow = new google.maps.InfoWindow();


    let map = new google.maps.Map(document.getElementById("map"),mapOptions);
        marker = new google.maps.Marker({
        position: new google.maps.LatLng(lat, lng),
        icon: new google.maps.MarkerImage("https://maps.google.com/mapfiles/ms/icons/orange-dot.png"),
        map: map,
    });

    marker.addListener('click', function() {
        infowindow.setContent("<div style='float:left'><img src='http://localhost/apigis/images/"+foto+"'  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>"+kategori+"</b><br/>"+alamat+"<br/>"+desa+","+kec+"</div>");
        infowindow.open(map, marker);
    });

    if(editmap==1) {
        google.maps.event.addListener(map, 'click', function(event) {
            placeMarker(map, event.latLng);

        });

    }
}

function placeMarker(map, location) {

    if( marker ){
    // pindahkan marker
    marker.setPosition(location);
    } else {
    // buat marker baru
    marker = new google.maps.Marker({
        position: location,
        map: map
    });
    }

    $('#lat').val(location.lat());
    $('#lng').val(location.lng());

    //ghaisan

}  

</script>
