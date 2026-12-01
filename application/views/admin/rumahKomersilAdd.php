<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script> 
<style>

  .komersil-add-page {
    min-height: calc(100vh - var(--header-height));
    padding: 28px !important;
    background: #f8fafc !important;
    color: #18212f;
  }

  .komersil-add-page > .card {
    max-width: 1500px;
    margin: 0 auto;
    border: 1px solid #e7edf3;
    border-radius: 8px;
    background: #ffffff;
    box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
  }

  .komersil-add-page > .card > .card-body { padding: 0 !important; }
  .komersil-add-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 24px 28px;
    border-bottom: 1px solid #edf2f7;
    background: #fbfcfe;
  }
  .komersil-add-heading h5 { margin: 0 0 5px; color: #111827; font-size: 22px; font-weight: 800; }
  .komersil-add-heading p { margin: 0; color: #64748b; font-size: 13px; }
  .komersil-add-heading .la { color: #c2410c; }
  .komersil-add-form { padding: 22px 28px 28px; }
  .komersil-add-table-wrap { overflow-x: auto; border: 1px solid #e7edf3; border-radius: 8px; }
  .komersil-add-page .komersil-add-form-table { min-width: 1060px; margin: 0; border: 0; border-collapse: separate; border-spacing: 0; font-size: 13px; }
  .komersil-add-page .komersil-add-form-table td,
  .komersil-add-page .komersil-add-form-table th { padding: 12px 14px; border-color: #edf2f7; vertical-align: middle; }
  .komersil-add-page .komersil-add-form-table thead th { color: #ffffff; background: #243447; font-size: 11px; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; }
  .komersil-add-page .komersil-add-form-table tbody td:first-child { color: #334155; font-weight: 700; }
  .komersil-add-page .komersil-add-form-table tbody tr:hover { background: #fffaf5; }
  .komersil-add-page .komersil-add-form-table td[bgcolor="Gold"] { color: #9a3412; background: #fff7ed !important; border-top: 1px solid #fed7aa; border-bottom: 1px solid #fed7aa; font-weight: 800; }
  .komersil-add-page .woy,
  .komersil-add-page .form-control { min-height: 38px; border: 1px solid #cbd5e1; border-radius: 6px; color: #172033; background: #ffffff; font-size: 13px; }
  .komersil-add-page .woy { padding: 8px 11px; }
  .komersil-add-page .woy:focus,
  .komersil-add-page .form-control:focus { border-color: #fb923c; box-shadow: 0 0 0 3px rgba(249, 115, 22, .12); outline: 0; }
  .komersil-add-page input:disabled { color: #64748b; background: #f1f5f9 !important; }
  .komersil-add-page #map { width: 100% !important; height: 620px !important; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: none; }
  .komersil-add-page td .input-group { display: block; }
  .komersil-add-page td .input-group label { display: block; margin: 0; cursor: pointer; }
  .komersil-add-page td .input-group img { width: 100%; height: 180px; border: 1px solid #e2e8f0; border-radius: 6px; box-shadow: none; object-fit: cover; }
  .komersil-add-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 18px; }
  .komersil-add-actions .button-tambah { min-width: 130px; padding: 10px 18px; border: 0; border-radius: 6px; color: #ffffff; background: #c2410c; box-shadow: none; font-weight: 800; }
  .komersil-add-actions .button-tambah:hover { background: #9a3412; transform: translateY(-1px); }
  @media (max-width: 768px) {
    .komersil-add-page { padding: 16px 10px; }
    .komersil-add-heading { align-items: flex-start; flex-direction: column; padding: 20px; }
    .komersil-add-form { padding: 16px 12px 20px; }
    .komersil-add-page #map { height: 420px !important; }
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

.button-cetak{
    background: linear-gradient(135deg,#0ea5e9,#0284c7);
    color: #fff;
}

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


	<div class="main-panel" >
		<div class="content komersil-add-page">
			<div class="card">
                <div class="card-body p-4">

                    <div class="komersil-add-heading">
                        <div>
                            <h5 class="mb-1 font-weight-bold">
                                <i class="la la-building mr-2"></i>Tambah Rumah Komersil
                            </h5>
                            <p class="text-muted mb-0">
                                Data rumah komersil kab. kampar
                            </p>
                        </div>
                    </div>
            <form id="idDataRumah" class="komersil-add-form" enctype="multipart/form-data">
                    <div class="komersil-add-table-wrap">
                        <table class="table komersil-add-form-table">
                            <div class="card-body">
                                            <colgroup>
                                            <!-- <col span="1" style="width: 15%;">
                                            <col span="4" style="width: 20%;">
                                            <col span="3" style="width: 35%;">
                                            <col span="1" style="width: 30%;"> -->
                                            </colgroup>		
                                            <thead>
												<tr>
													<th scope="col"  style="width: 15%;">Kode/Dusun</th>
													<th scope="col" style="width: 25%;" colspan="4"><input type="text" class="woy"  style="color: black;"   name="dusun"  id="dusun" > </th>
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
                                                        <input type="text" class="woy"     name="idNamaPerumahan" style="color: black;"   id="idNamaPerumahan" size="35"> 
                                                    </td>
													<td rowspan="19" colspan="3" class="align-top" >
                                                        <div id="map" style="width:100%;height:800px;"></div>
                                                     
                                                    </td>
                                                   <td class="align-top" rowspan="6">
                                                        <div class="input-group">
                                                                <label for="foto1" > <img class="w-100" id="outputgambar" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                <input type="file" style="display:none" class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" >
                                                        </div>
                                                    
    
                                                    
                                                    </td>
												</tr>
												<tr>
													<td >Nama Developer</td>
													   <td class="align-top" colspan="4"><input type="text" class="woy"     name="idDeveloper"  id="idDeveloper" >
                                                    </td>
												</tr>
                                                <tr>
													<td >Tahun di Bangun</td>
													<td colspan="4"><input type="number" class="woy"     name="idTahun"  id="idTahun" ></td>
													
												
												</tr>
												<tr>
													<td>Alamat</td>
													<td  colspan="4"><input type="text" class="woy"    name="idAlamat"  id="idAlamat" ></td>
													
												</tr>
                                                <tr>
                                                   <td class="align-top" >Kecamatan</td>
													<td colspan="4" class="align-top">
                                                        <select class=" form-control form-control-sm woy" id="idKec" name="idKec"  ></select>
                                                    </td>
													
												</tr>

                                                <tr>
												    <td class="align-top" >Desa</td>
                                                    <td colspan="4" class="align-top">
                                                        <select  class=" form-control form-control-sm woy" id="idDesa" name="idDesa"   ></select>
                                                    </td>
												</tr>
                                                <tr>
                                                   <td class="align-top" rowspan="2">Koordinat</td>
													<td colspan="4">
                                                        <input type="text" class="woy"   name="lat"  id="lat" ></td>
                                                        <td class="align-top" rowspan="6">
                                                        <div class="input-group">
                                                                <label for="foto2" > <img class="w-100" id="outputgambar2" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                <input type="file" style="display:none" class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)" >
                                                        </div>
                                                    
                                                    </td>      

												</tr>
                                                <tr>
                                                   <td class="align-top" colspan="4">
                                                    <input type="text" class="woy"   name="lng"  id="lng" >
                                                    </td>
                                                    </td>

                                                    
                                                </tr>
                                                <tr>
													<td>Serah Terima</td>
													<td  colspan="4">
													    
													    <select data-width="92%" class="akses form-control form-control-sm" id="idSerahTerima" name="idSerahTerima"  >
                                                            <option value="" selected>-Pilih-</option> 
                                                            <option value="Belum">Belum</option> 
                                                            <option value="Sudah">Sudah</option> 
                                                        </select>
                                            </td>
													
												</tr>
                                                <tr >
													<td colspan="5" bgcolor="Gold">Rumah</td>
                                                    
												</tr>
                                                <tr >
                                                   <td class="align-top">Luas Lahan</td>
                                                   <td class="align-top" colspan="2" ><input type="number" size="10" class="woy"    name="idLuasLahan"  id="idLuasLahan" > </td>
                                                   <td class="align-top" colspan="2"  > Unit </td>
                                                   
												</tr>
                                                <tr >
                                                   <td class="align-top">Jumlah Kavling Keseluruhan</td>
                                                   <td class="align-top" colspan="2" ><input type="number" class="woy"     name="idJumlahKavling"  id="idJumlahKavling" > </td>
                                                   <td class="align-top" colspan="2" > Unit</td>

												
                                                </tr>
                                                <tr >
                                                   <td class="align-top">Jumlah Rumah Keseluruhan</td>
                                                   <td class="align-top" colspan="2" ><input type="number" class="woy" placeholder=" Otomatis" value="otomatis" disabled name="idJumlahRumah"  id="idJumlahRumah" ></td>
                                                   <td class="align-top" colspan="2" > Unit</td>
                                                   <td class="align-top" rowspan="6">
                                                    <div class="input-group">
                                                                <label for="foto3" > <img class="w-100" id="outputgambar3" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                <input type="file" style="display:none" class="form-control form-control-sm" id="foto3"  name="foto3" onchange="encodeImageFileAsURL(this)" >
                                                        </div>
                                                    
                                                        
                                                </td>
												</tr>
                                                <tr >
                                                   <td class="align-top" rowspan="6">Rincian Topologi (Unit)    </td>
                                                   <td class="align-top" colspan="2" >Type 36</td>
                                                   <td class="align-top" colspan="2"  ><input type="number" class="woy"     name="type36"  id="type36"  size="4"> </td>
												</tr>
                                                <tr >
                                                   
                                                   <td class="align-top" colspan="2" >Type 45 </td>
                                                   <td class="align-top" colspan="2"  ><input type="number" class="woy"    name="type45"  id="type45"  size="4"> </td>
												</tr>
                                                <tr >
                                                  
                                                   <td class="align-top" colspan="2" >Type 54 </td>
                                                   <td class="align-top" colspan="2"  ><input type="number" class="woy"   name="type54"  id="type54"  size="4"> </td>
												</tr>
                                                <tr >
                                                  
                                                   <td class="align-top" colspan="2" >Type 48 </td>
                                                   <td class="align-top" colspan="2"  ><input type="number" class="woy"     name="type48"  id="type48"  size="4"> </td>
												</tr>
                                                <tr >
                                                   
                                                   <td class="align-top" colspan="2" >Type 38 </td>
                                                   <td class="align-top" colspan="2"  ><input type="number" class="woy"     name="type38"  id="type38"  size="4"> </td>
												</tr>
                                                <tr >
                                                   
                                                   <td class="align-top" colspan="2" >Type Lainya </td>
                                                   <td class="align-top" colspan="2"  ><input type="number" class="woy"     name="typelain"  id="typelain" size="4" > </td>
                                                   <td class="align-top" rowspan="6">
                                                    <div class="input-group">
                                                                    <label for="foto4" > <img class="w-100" id="outputgambar4" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto4" name="foto4" accept="" onchange="encodeImageFileAsURL(this)" >
                                                            </div>
                                                        
                                                           
                                                    </td>
												</tr>
                                                <tr >
                                                   <td class="align-top">Jumlah Jiwa (KK)</td>
                                                   <td class="align-top" colspan="4" ><input type="number" class="woy"    name="idJumlahJiwa"  id="idJumlahJiwa" >  </td>
												</tr>
                                                <tr >
                                                   
                                                   <td class="align-top" colspan="5" bgcolor="Gold" >Fasilitas Sosial (FASOS)</td>
                                                   <td class="align-top" bgcolor="Gold"  >Fasilitas Umum (FASUM)</td>
                                                   <td class="align-top" bgcolor="Gold"  >Jumlah (Unit)</td>
                                                   <td class="align-top" bgcolor="Gold" >Keterangan</td>
                                                    
                                                    
												</tr>
                                                <tr >
                                          
                                                   <td class="align-top" colspan="5" bgcolor="Gold">Fasilitas Ibadah</td>
                                                   <td class="align-top" >Taman</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="taman"  id="taman"    size="5"> </td>
                                                   <td class="align-top" class="align-top" ><input type="text" class="woy"     name="tamanket"  id="tamanket"    size="5"></td>
                                                    
												</tr>
                                                <tr >
                                                   <td class="align-top" rowspan="3">Nama Fasilitas Ibadah (Unit)</td>
                                                   <td class="align-top" colspan="2" >1. masjid</td>
                                                   <td class="align-top" colspan="2" > <input type="number" class="woy"     name="masjid"  id="masjid"   size="5" >  </td>
                                                   <td class="align-top" >Sanggar</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="sanggar"  id="sanggar"   size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"     name="sanggarket"  id="sanggarket"    size="5"></td>
                                                  
												</tr>
                                                <tr >
                                                 
                                                   <td class="align-top" colspan="2" >2. Mushollah</td>
                                                   <td class="align-top" colspan="2" ><input type="number" class="woy"     name="musholla"  id="musholla"   size="5" >  </td>
                                                   <td class="align-top" >Balai/Gedung Pertemuan</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="balai"  id="balai"   size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"     name="balaiket"  id="balaiket"    size="5"></td>
                                                  
												</tr>
                                                <tr >
                                                  
                                                   <td class="align-top" colspan="2" >3. Gareja</td>
                                                   <td class="align-top" colspan="2" > <input type="number" class="woy"     name="gareja"  id="gareja"   size="5" > </td>
                                                   <td class="align-top" >Lapangan Olahraga</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="lapangan"  id="lapangan"   size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"     name="lapanganket"  id="lapanganket"    size="5"></td>
                                                   <td class="align-top" rowspan="6">
                                                    <div class="input-group">
                                                                    <label for="foto5" > <img class="w-100" id="outputgambar5" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto5" name="foto5" onchange="encodeImageFileAsURL(this)" >
                                                            </div>
                                                        
                                                          
                                                    </td>
												</tr>
                                                <tr >
                                                   <td class="align-top" rowspan="2"></td>
                                                   <td class="align-top" colspan="4" rowspan="2"></td>
                                                   <td class="align-top" >Ruko</td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="ruko"  id="ruko"  size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"     name="rukoket"  id="rukoket"    size="5"></td>
                                               
                                               
												</tr>
                                               <td class="align-top" >Toko</td>
                                                   <td class="align-top" ><input type="number" class="woy"   name="toko"  id="toko"  size="5"  > </td>
                                                   <td class="align-top" ><input type="text" class="woy"     name="tokoket"  id="tokoket"    size="5" ></td>
                                               
                                               
												</tr>
                                                <tr >
                                                   <td class="align-top" rowspan="4">Sekolah (Unit)</td>
                                                   <td class="align-top" style="width:8%">1. Paud</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="paud"  id="paud"  size="5"> </td>
                                                   <td class="align-top" style="width:10%">5. TPA</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="tpa"  id="tpa"  size="5"> </td>
                                                   <td class="align-top" >Pos Kamling</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="poskamling"  id="poskamling" size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"     name="poskamlingket"  id="poskamlingket"    size="5"></td>
                                                   
												</tr>
                                                <tr >
                                                  
                                                   <td class="align-top" >2. TK</td>
                                                   <td class="align-top" ><input type="number" class="woy" name="tk"  id="tk" size="5"  > </td>
                                                   <td class="align-top" >6. MDA</td>
                                                   <td class="align-top" ><input type="number" class="woy"   name="mda"  id="mda" size="5" > </td>
                                                   <td class="align-top" >Posyandu</td>
                                                   <td class="align-top" > <input type="number" class="woy"    name="posyandu"  id="posyandu" size="5" > 
                                                        </td>
                                                   <td class="align-top" >
                                                        <input type="text" class="woy"     name="posyanduket"  id="posyanduket"    size="5"></td>
                                                    
												</tr>
                                                <tr >
                                                 
                                                   <td class="align-top" >3. SD</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="sd"  id="sd"  size="5"> </td>
                                                   <td class="align-top" >7. SMP</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="smp"  id="smp"  size="5"> </td>
                                                   <td class="align-top" >Lainnya</td>
                                                   <td class="align-top" > <input type="number" class="woy"     name="fasumlain"  id="fasumlain"  size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"     name="fasumlainket"  id="fasumlainket"    size="5"></td>
                                                  
												</tr>
                                                <tr >
                                                  
                                                   <td class="align-top" >4. SMU/K</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="smu"  id="smu"  size="5" > </td>
                                                   <td class="align-top" >8. Lainnya</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="sekolah_lain"  id="sekolah_lain"  size="5"> </td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" rowspan="6">
                                                    <div class="input-group">
                                                                    <label for="foto6" > <img class="w-100" id="outputgambar6" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto6" name="foto6"  onchange="encodeImageFileAsURL(this)" >
                                                            </div>
                                                        
                                                           
                                                    </td>
                                                    </td>
                                                  
												</tr>
                                                <tr >
                                                   
                                                  <td class="align-top" colspan="8" bgcolor="Gold" >Infrastruktur / Sarana Prasarana(PSU)</td>
                                            
                                                   
                                               </tr>
                                               <tr >
                                                   <td class="align-top" colspan="3" bgcolor="Gold">Air Minum</td>
                                                   
                                                   <td class="align-top" bgcolor="Gold" >Jumlah</td>
                                                   <td class="align-top" bgcolor="Gold" >Satuan</td>
                                                    
                                                   <td class="align-top" bgcolor="Gold" >Jalan Lingkungan</td>
                                                   <td class="align-top" bgcolor="Gold" >Panjang / satuan (M)</td>
                                                   <td class="align-top" bgcolor="Gold" >Kondisi</td>
                                                   
												</tr>
                                                <tr >
                                                   <td class="align-top" colspan="2" rowspan="4">Air Bersih Layak</td>
                                                   <td class="align-top" >Sumur Gali</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="sumur_gali"  id="sumur_gali" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Aspal</td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="aspal"  id="aspal" size="5" >  </td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="aspalkondisi"  id="aspalkondisi" size="5" ></td>
                                                    
												</tr>
                                                <tr >
                                                  
                                                   <td class="align-top" >Sumur Bor</td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="sumur_bor"  id="sumur_bor" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Beton</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="beton"  id="beton" size="5" >  </td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="betonkondisi"  id="betonkondisi" size="5" ></td>
                                                    
												</tr>
                                                <tr >
                                                 
                                                   <td class="align-top" >PDAM</td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="pdam"  id="pdam" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Paving Block</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="paving_blok"  id="paving_blok" size="5" >  </td>
                                                   <td class="align-top" ><input type="text" class="woy"    name="paving_blok_kondisi"  id="paving_blok_kondisi" size="5" ></td>
                                                    
												</tr>
                                                <tr >
                                             
                                                   <td class="align-top"  >Air bersih Lainnya</td>
                                                   <td class="align-top" > <input type="number" class="woy"     name="airlainya"  id="airlainya" size="5" >  </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Tanah</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="tanah"  id="tanah" size="5" > </td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="tanahkondisi"  id="tanahkondisi" size="5" ></td>
                                                   <td class="align-top" rowspan="6">
                                                    <div class="input-group">
                                                                    <label for="foto7" > <img class="w-100" id="outputgambar7" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto7" name="foto7" onchange="encodeImageFileAsURL(this)" >
                                                            </div>
                                                        
                                                          
                                                    </td>
                                                   
												</tr>
                                                <tr >
                                                   <td class="align-top" colspan="2" rowspan="2" >Air Bersih Tidak Layak</td>
                                                   <td class="align-top" >Sungai</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="sungai"  id="sungai" size="5" ></td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ></td>
                                                   
												</tr>
                                                <tr >
                                                  
                                                   <td class="align-top" >Danau</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="danau"  id="danau" size="5" ></td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ></td>
                                                 
												</tr>
                                                <tr >
                                                   <td class="align-top" bgcolor="Gold"colspan="3">Air Limbah</td>
                                                   
                                                   <td class="align-top" bgcolor="Gold">Jumlah</td>
                                                   <td class="align-top" bgcolor="Gold">Satuan</td>
                                                    
                                                   <td class="align-top" bgcolor="Gold">Drainase Lingkungan</td>
                                                   <td class="align-top" bgcolor="Gold">Panjang / satuan (M)</td>
                                                   <td class="align-top" bgcolor="Gold">Kondisi</td>
                                                   
												</tr>
                                                <tr >
                                                   <td class="align-top" colspan="2" rowspan="3">Sanitasi Layak</td>
                                                   <td class="align-top" >Septik Tank Pribadi</td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="limbah_septiktenk"  id="limbah_septiktenk" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Drainase Beton</td>
                                                   <td class="align-top" ><input type="number" class="woy"    name="drainase_beton"  id="drainase_beton" size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"   name="drainase_beton_kondisi"  id="drainase_beton_kondisi" size="5" ></td>
                                                    
												</tr>
                                                <tr >
                                                   
                                                   <td class="align-top" > Ipal Komunal</td>
                                                   <td class="align-top" ><input type="number" class="woy"   name="limbah_ipal"  id="limbah_ipal" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Drainase Alami</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="drainase_alami"  id="drainase_alami" size="5" >  </td>
                                                   <td class="align-top" ><input type="text" class="woy"   name="drainase_alami_kondisi"  id="drainase_alami_kondisi" size="5" ></td>
                                        
												</tr>
                                                <tr >
                                                
                                                   <td class="align-top" >Lainnya</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="limbah_lainnya"  id="limbah_lainnya" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Wilayah Tergenang</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="wilayah_tergenang"  id="wilayah_tergenang" size="5" >  </td>
                                                   <td class="align-top" ><input type="text" class="woy"   name="wilayah_tergenang_kondisi"  id="wilayah_tergenang_kondisi" size="5" ></td>
                                                   <td class="align-top" rowspan="5">
                                                    <div class="input-group">
                                                                    <label for="foto8" > <img class="w-100" id="outputgambar8" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                                                                    <input type="file" style="display:none" class="form-control form-control-sm" id="foto8" name="foto8" onchange="encodeImageFileAsURL(this)" >
                                                            </div>
                                                        
                                                            
                                                    </td>
												</tr>
                                                <tr >
                                                   <td class="align-top" bgcolor="Gold" colspan="2">Persamapahan</td>
                                                   <td class="align-top" bgcolor="Gold" ></td>
                                                   <td class="align-top" bgcolor="Gold" >Jumlah</td>
                                                   <td class="align-top" bgcolor="Gold" >Satuan</td>
                                                    
                                                   <td class="align-top" bgcolor="Gold" >Proteksi Kebakaran</td>
                                                   <td class="align-top" bgcolor="Gold" >Jumlah/Unit</td>
                                                   <td class="align-top" bgcolor="Gold" >Kondisi</td>
                                                
												</tr>
                                                <tr >
                                                   <td class="align-top" colspan="2">Bak Sampah Umum</td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="bak_sampah"  id="bak_sampah" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Hydrant/APAR</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="hidrant_apar"  id="hidrant_apar" size="5" > </td>
                                                   <td class="align-top" ><input type="text" class="woy"   name="hidrant_apar_kondisi"  id="hidrant_apar_kondisi" size="5" ></td>
                                                
												</tr>
                                                <tr >
                                                   <td class="align-top" colspan="2">TPS3R</td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="tps3"  id="tps3" size="5" > </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" bgcolor="Gold" >PENERANGAN JALAN UMUM</td>
                                                   <td class="align-top" bgcolor="Gold" >Jumlah/Unit</td>
                                                   <td class="align-top" bgcolor="Gold" >Kondisi</td>
                                                
												</tr>
                                                <tr >
                                                   <td class="align-top" colspan="2">Lainnya</td>
                                                   <td class="align-top" ></td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="sampah_lain"  id="sampah_lain" size="5" >  </td>
                                                   <td class="align-top" >Unit</td>
                                                    
                                                   <td class="align-top" >Lampu jalan</td>
                                                   <td class="align-top" ><input type="number" class="woy"     name="lampu_jalan"  id="lampu_jalan" size="5" >  </td>
                                                   <td class="align-top" ><input type="text" class="woy"   name="lampu_jalan_kondisi"  id="lampu_jalan_kondisi" size="5" ></td>
                                                
												</tr>
											</tbody>
										</table>
                                    </form>
                                     <div class="action-area komersil-add-actions">
                                        
                                         <button type="button" class="button-tambah btn btn-sm btn-danger  button-edit btn pull-right mr-4 mt-2 mb-4 " id="btnTambah" value="0" > <i class="fas fa-save"></i>  Simpan</button>  
                                     </div>
									</div>


                    </div>
                </div> <!-- end col -->

        </div>


<script>
    var marker;

  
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

         
        initMap();
    }); 
   
   
    function initMap() {
        var myLatlng = new google.maps.LatLng(0.34175354960496535, 101.02739911929599);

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
            center:myLatlng,
            mapTypeControl: false,
            navigationControl: true,
            scrollwheel: true,
            zoom: 13,
            streetViewControl: false,
            styles: myStyles,
            mapTypeId: "satellite"
        }


        map = new google.maps.Map(document.getElementById("map"), mapOptions);
    
        google.maps.event.addListener(map, 'click', function(event) {
        
            placeMarker(map, event.latLng);
        });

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

    function showError(text) {
        Swal.fire({
        icon: "error",
        text: text,
        });
    }

           
    $("#idTahun").datepicker({ 
            changeMonth: false,
            changeYear: true,
            showButtonPanel: false,
            dateFormat: 'yy'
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

    $(document).on("click","#btnTambah",function(event){
            event.preventDefault();

            var dusun= $('#dusun').val().length;
            var idNamaPerumahan= $('#idNamaPerumahan').val().length;
            var idDeveloper= $('#idDeveloper').val().length;
            var idTahun= $('#idTahun').val().length;
            var idAlamat= $('#idAlamat').val().length;
            var idKec= $('#idKec').val();
            var idDesa= $('#idDesa').val();
            var lat= $('#lat').val().length;
            var lng= $('#lng').val().length;
            var idSerahTerima= $('#idSerahTerima').val().length;
            var idLuasLahan= $('#idLuasLahan').val().length;
            var idJumlahKavling= $('#idJumlahKavling').val().length;
            var idJumlahRumah= $('#idJumlahRumah').val().length;
            var type36= $('#type36').val().length;
            var type45= $('#type45').val().length;
            var type54= $('#type54').val().length;
            var type48= $('#type48').val().length;
            var type38= $('#type38').val().length; 
            var typelain= $('#typelain').val().length;
            var idJumlahJiwa= $('#idJumlahJiwa').val().length;
            var taman= $('#taman').val().length;
            var tamanket= $('#tamanket').val().length;
            var masjid=  $('#masjid').val().length;
            var sanggar= $('#sanggar').val().length;
            var sanggarket= $('#sanggarket').val().length;
            var musholla= $('#musholla').val().length;
            var balai= $('#balai').val().length;
            var balaiket= $('#balaiket').val().length;
            var gareja= $('#gareja').val().length;
            var lapangan= $('#lapangan').val().length;
            var lapanganket= $('#lapanganket').val().length;
            var ruko= $('#ruko').val().length;
            var rukoket= $('#rukoket').val().length;
            var toko= $('#toko').val().length;
            var tokoket= $('#tokoket').val().length;
            var paud= $('#paud').val().length;
            var tpa= $('#tpa').val().length;
            var poskamling= $('#poskamling').val().length;
            var poskamlingket= $('#poskamlingket').val().length;
            var tk= $('#tk').val().length;
            var mda= $('#mda').val().length;
            var posyandu= $('#posyandu').val().length;
            var posyanduket= $('#posyanduket').val().length;
            var sd= $('#sd').val().length;
           var  smp= $('#smp').val().length;
           var  fasumlain= $('#fasumlain').val().length;
           var  fasumlainket= $('#fasumlainket').val().length;
           var  smu= $('#smu').val().length;
           var  sekolah_lain= $('#sekolah_lain').val().length;
           var  sumur_gali= $('#sumur_gali').val().length;
           var  aspal= $('#aspal').val().length;
            var aspalkondisi= $('#aspalkondisi').val().length;
           var  sumur_bor= $('#sumur_bor').val().length;
          var   beton= $('#beton').val().length;
          var   betonkondisi= $('#betonkondisi').val().length;
           var  pdam= $('#pdam').val().length;
           var  paving_blok= $('#paving_blok').val().length;
            var paving_blok_kondisi= $('#paving_blok_kondisi').val().length;
            var airlainya= $('#airlainya').val().length;
            var tanah= $('#tanah').val().length;
           var  tanahkondisi=  $('#tanahkondisi').val().length;
           var  sungai= $('#sungai').val().length;
            var danau= $('#danau').val().length;
            var limbah_septiktenk= $('#limbah_septiktenk').val().length;
          var   drainase_beton= $('#drainase_beton').val().length;
           var  drainase_beton_kondisi= $('#drainase_beton_kondisi').val().length;
           var  limbah_ipal= $('#limbah_ipal').val().length;
          var   drainase_alami= $('#drainase_alami').val().length;
           var  drainase_alami_kondisi= $('#drainase_alami_kondisi').val().length;
           var  limbah_lainnya= $('#limbah_lainnya').val().length;
           var  wilayah_tergenang= $('#wilayah_tergenang').val().length;
           var  wilayah_tergenang_kondisi= $('#wilayah_tergenang_kondisi').val().length;
           var  bak_sampah= $('#bak_sampah').val().length;
           var  hidrant_apar= $('#hidrant_apar').val().length;
           var  hidrant_apar_kondisi= $('#hidrant_apar_kondisi').val().length;
           var  tps3= $('#tps3').val().length;
           var  sampah_lain= $('#sampah_lain').val().length;
           var  lampu_jalan= $('#lampu_jalan').val().length;
           var  lampu_jalan_kondisi= $('#lampu_jalan_kondisi').val().length;


            
            if ( dusun == 0 ) {				
                showError("isi Nama Dusun")
				return false;
			}
            if ( idNamaPerumahan == 0 ) {				
                showError("isi Nama Perumahan")
				return false;
			}
            if ( idDeveloper == 0 ) {				
                showError("Isi Nama Develover")
                return false;
            }
            if ( idTahun== 0 ) {				
                showError("Isi Tahun")
                return false;
            }
            if ( idAlamat== 0 ) {				
                            showError("Isi Alamat")
                            return false;
                        }
            if ( idKec== null ) {				
                            showError("Kecamatan masih kosong")
                            return false;
                        }
            
            if ( idDesa== null ) {				
                            showError(" desa masih kosong")
                            return false;
                        }
            if ( lat== 0 ) {				
                            showError("isi lat")
                            return false;
                        }
            if ( lng== 0 ) {				
                            showError("long masih kosong")
                            return false;
                        }
            if ( idSerahTerima== 0 ) {				
                            showError("serah terima masih kosong ")
                            return false;
                        }
            if ( idLuasLahan== 0 ) {				
                            showError("luas Lahan masih kosong")
                            return false;
                        }
            if ( idJumlahKavling== 0 ) {				
                            showError("jumlah kavling masih kosong")
                            return false;
                        }

            if ( type36== 0 ) {				
                            showError("type 36 masih kosong")
                            return false;
                        }
            if ( type45== 0 ) {				
                            showError("type 45 masih kosong")
                            return false;
                        }
            if ( type54== 0 ) {				
                            showError("type54 masih kosong")
                            return false;
                        }
            if ( type48== 0 ) {				
                            showError("type48  masih kosong")
                            return false;
                        }
            if ( type38== 0 ) {				
                            showError("type38 masih kosong")
                            return false;
                        }
            if ( typelain== 0 ) {				
                            showError("type lain masih kosong")
                            return false;
                        }
            if ( idJumlahJiwa== 0 ) {				
                            showError("jumlah jiwa masih kosong")
                            return false;
                        }
            if ( taman== 0 ) {				
                            showError("taman masih kosong")
                            return false;
                        }
           
            if ( masjid== 0 ) {				
                            showError("jumlah Masjid masih kosong")
                            return false;
                        }
            if ( sanggar== 0 ) {				
                            showError("jumlah Sanggar masih kosong")
                            return false;
                        }
            if ( musholla== 0 ) {				
                showError("jumlah mushalla masih kosong")
                return false;
            }
            if ( balai=== 0 ) {				
                showError("jumlah balai masih kosong")
                return false;
            }

            if ( gareja== 0 ) {				
                showError("jumlah gareja masih kosong")
                return false;
            }
            if ( lapangan== 0 ) {				
                showError("jumlah lapangan masih kosong")
                return false;
            }

            if ( ruko== 0 ) {				
                showError("ruko masih kosong")
                return false;
            }

            if ( toko== 0 ) {				
                showError("toko masih kosong")
                return false;
            }

            if ( paud== 0 ) {				
                showError("paud masih kosong")
                return false;
            }
            if ( tpa== 0 ) {				
                showError("tpa masih kosong")
                return false;
            }
            if ( poskamling== 0 ) {				
                showError(" poskamling masih kosong")
                return false;
            }

            if ( tk== 0 ) {				
                showError(" tk masih kosong")
                return false;
            }
            
            if ( mda== 0 ) {				
                showError(" mda masih kosong")
                return false;
            }
            if ( posyandu== 0 ) {				
                showError(" posyandu masih kosong")
                return false;
            }

            if ( sd== 0 ) {				
                showError(" sd masih kosong")
                return false;
            }
            
            if (  smp== 0 ) {				
                showError(" smp masih kosong")
                return false;
            }
            if (  fasumlain== 0 ) {				
                showError(" fasum lain masih kosong")
                return false;
            }

            if (  smu== 0 ) {				
                showError("smu masih kosong")
                return false;
            }
            if (  sekolah_lain== 0 ) {				
                showError(" sekolah lain masih kosong")
                return false;
            }
            if (  sumur_gali== 0 ) {				
                showError("sumur gali masih kosong")
                return false;
            }
            if (  aspal== 0 ) {				
                showError("jalan aspal masih kosong")
                return false;
            }

            if (  sumur_bor== 0 ) {				
                showError(" sumur bor masih kosong")
                return false;
            }
            if (   beton== 0 ) {				
                showError(" jalan beton masih kosong")
                return false;
            }

            if (  pdam== 0 ) {				
                showError(" pdm masih kosong")
                return false;
            }
            if (  paving_blok== 0 ) {				
                showError(" paving blok masih kosong")
                return false;
            }

            if ( airlainya== 0 ) {				
                showError(" jumlah air lainnya masih kosong")
                return false;
            }
            if ( tanah== 0 ) {				
                showError("tanah masih kosong")
                return false;
            }

            if (  sungai== 0 ) {				
                showError("sungai masih kosong")
                return false;
            }
            if ( danau== 0 ) {				
                showError("danau masih kosong")
                return false;
            }
            if ( limbah_septiktenk== 0 ) {				
                showError("limbah septik tank masih kosong")
                return false;
            }
            if (   drainase_beton== 0 ) {				
                showError(" drainase beton masih kosong")
                return false;
            }

            if (  limbah_ipal== 0 ) {				
                showError(" limbah ipal masih kosong")
                return false;
            }
            if (   drainase_alami== 0 ) {				
                showError(" drainase alami masih kosong")
                return false;
            }
            

            if (  limbah_lainnya== 0 ) {				
                showError(" limbah lain masih kosong")
                return false;
            }
            if (  wilayah_tergenang== 0 ) {				
                showError("wilayah tergenang  masih kosong")
                return false;
            }

            if (  bak_sampah== 0 ) {				
                showError(" bak sampah masih kosong")
                return false;
            }
            if (  hidrant_apar== 0 ) {				
                showError(" masih kosong")
                return false;
            }

            if (  tps3== 0 ) {				
                showError("tps 3 masih kosong")
                return false;
            }
            if (  sampah_lain== 0 ) {				
                showError("sampah lain masih kosong")
                return false;
            }
            if (  lampu_jalan== 0 ) {				
                showError(" lampu jalan masih kosong")
                return false;
            }

            

            let formData = new FormData($("#idDataRumah")[0]);


             $.ajax({
               url:  '<?= base_url('rumahKomersil/postRumahKomersil') ?>',
                type: 'POST',
                data: formData,
                processData:false,
                contentType:false,
                dataType:'json',
                beforeSend:function(){
                    $("#btnTambah")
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


                   location.href = '<?=base_url('rumahKomersil')?>';

                }else{

                    Swal.fire({
                        icon:'error',
                        title:'Gagal',
                        text:resp.message
                    });

                    $("#btnTambah").prop('disabled', false)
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

</script>
