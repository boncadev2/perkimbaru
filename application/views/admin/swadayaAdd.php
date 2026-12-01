<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>

<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
				<h5 class="page-title">Tambah Rumah Swadaya (<?=$jenis?>) </h5>
  
				<div class="row">
                <div class="col-12">
       
                        <div class="row">
                        <div class="col-md-12">
							<div class="modern-card">

                                <div class="modern-card-header">
                                   📍 Peta Lokasi
                                </div>

								<div class="card-body">
									<div class="chart-container" style="min-height: 375px">
                                        <div id="map" style="width:100%;height:380px;"></div>
										
									</div>
									<div id="myChartLegend"></div>
								</div>
							</div>
						</div>
                        <div class="col-md-12">
							<div class="modern-card">

    <div class="modern-card-header">
        🏠 Data Rumah 
    </div>

    <div class="modern-card-body">
								<div class="card-body">
                                <form id="idDataRumah">
                                <div class="row register-form">
                                <div class="col-md-6">
                                  
                                        <div class="form-group row">
                                            <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaPemilik" placeholder="Nama Pemilik"  name="idNamaPemilik" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="idNik" placeholder="Nik"  name="idNik">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idAlamat" placeholder="Alamat"  name="idAlamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" >
                                              
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa"  >
                                                <!-- <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option>  -->
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"    class="form-control" id="idRt"  name="idRt" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRw"  name="idRw" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idImb" class="col-sm-4 col-form-label">No IMB/PBG</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idImb"  name="idImb">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idSlf" class="col-sm-4 col-form-label">SLF </label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idSlf"  name="idSlf">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" >
                                                <option value="" disabled selected >- Pilih Jenis Rumah -</option> 
                                                <option value="Tapak">Tapak</option> 
                                                <option value="Panggung">Panggung</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Kontruksi</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi"  >
                                            <option value="" disabled selected >- Pilih Jenis Kontruksi -</option> 
                                                <option value="Non">Non</option> 
                                                <option value="Semi">Semi</option> 
                                                <option value="Permanen">Permanen</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHunian" class="col-sm-4 col-form-label">Jenis Hunian</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idHunian" name="idHunian"  >
                                            <option value="" disabled selected >- Pilih Jenis Hunian -</option> 
                                                <option value="Tunggal">Tunggal</option> 
                                                <option value="Kopel">Kopel</option> 
                                                <option value="Deret">Deret</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-4 col-form-label">Perkiraan Luas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLuas"  name="idLuas" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKondisi" class="col-sm-4 col-form-label">Kondisi Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKondisi" name="idKondisi"  >
                                            <option value="" disabled selected >- Pilih Kondisi Rumah -</option> 
                                                <option value="Baik">Baik</option> 
                                                <option value="Rusak Ringan">Rusak Ringan</option> 
                                                <option value="Rusak">Rusak</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLahan" class="col-sm-4 col-form-label">Letak Lahan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLahan" name="idLahan"  >
                                            <option value="" disabled selected >- Pilih Letak Lahan -</option> 
                                                <option value="Perumahan">Perumahan</option> 
                                                <option value="Permukiman">Permukiman</option> 
                                                <option value="Kawasan Kumuh">Kawasan Kumuh</option> 
                                                <option value="Rawan Bencana">Rawan Bencana</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKepemilikan" class="col-sm-4 col-form-label">Kepemilikan </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKepemilikan" name="idKepemilikan"  >
                                            <option value="" disabled selected >- Pilih Kepemilikan -</option> 
                                                <option value="Sendiri">Sendiri</option> 
                                                <option value="Sewa">Sewa</option> 
                                                <option value="Lain-lain">Lain-lain</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">Jml KK / Jiwa</label>
                                            <div class="col-sm-4">
                                                <input type="number"  class="form-control" id="idJumlahKK"  name="idJumlahKK" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"  class="form-control" id="idJumlahJiwa"  name="idJumlahJiwa" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAirMinum" class="col-sm-4 col-form-label">DTKS</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class=" form-control form-control-sm" id="dtks" name="dtks" >
                                                <option value="" disabled selected>- Pilih DTKS -</option> 
                                                <option value="BPNT">BPNT</option> 
                                                <option value="BST">BST</option> 
                                                <option value="PKH">PKH</option> 
                                                <option value="PBI-JK/KIS">PBI-JK/KIS</option> 
                                                <option value="BLT">BLT</option> 
                                                <option value="YATIM-PIATU">YATIM-PIATU</option> 
                                                <option value="RST">RST</option> 
                                                <option value="SEMBAKO">SEMBAKO</option> 
                                                <option value="PERMAKANAN">PERMAKANAN</option> 
                                                <option value="TIDAK ADA">TIDAK ADA</option> 
                                             
                                            </select>
                                        </div>
                                        </div>
                                       
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">

                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-3 col-form-label">Lat</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="lat"  name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Lng</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control"  id="lng"  name="lng" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAtap" class="col-sm-3 col-form-label">Atap </label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idAtap" name="idAtap" >
                                                <option value="" disabled selected>- Pilih Atap -</option>                             
                                                <option value="Beton" >Beton</option> 
                                                <option value="Genteng" >Genteng</option> 
                                                <option value="Seng">Seng</option> 
                                                <option value="Sirap">Sirap</option> 
                                                <option value="Asbes">Asbes</option> 
                                                <option value="Bambu">Bambu</option> 
                                                <option value="Ijuk">Ijuk</option> 
                                                <option value="Rumbia">Rumbia</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row kondisiAtap">

                                        </div>
                                        <div class="form-group row">
                                            <label for="idLantai" class="col-sm-3 col-form-label">Lantai</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai"  >
                                            <option value="" disabled selected>- Pilih Lantai -</option>   
                                                <option value="Granit" >Granit</option> 
                                                <option value="Keramik">Keramik</option> 
                                                <option value="Ubin">Ubin</option> 
                                                <option value="Beton">Beton</option> 
                                                <option value="Kayu">Kayu</option> 
                                                <option value="Bambu">Bambu</option> 
                                                <option value="Tanah">Tanah</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row kondisiLantai">

                                        </div>
                                        <div class="form-group row">
                                            <label for="idDinding" class="col-sm-3 col-form-label">Dinding</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idDinding" name="idDinding" >
                                            <option value="" disabled selected>- Pilih Dinding -</option>   
                                                <option value="Tembok Bata">Tembok Bata</option> 
                                                <option value="Cor">Cor</option> 
                                                <option value="Sasak">Sasak</option> 
                                                <option value="Papan">Papan</option> 
                                                <option value="Anyaman Bambu">Anyaman Bambu</option> 
                                                <option value="riplek/Sejenisnya">riplek/Sejenisnya</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row kondisiDinding">

                                        </div>

                                      
                                        
                                        <!-- // -->
                                        
                                        <div class="form-group row">
                                      <label for="idSumberDana" class="col-sm-3 col-form-label">Sumber Dana</label>
                                      <div class="col-sm-9">
                                      <select data-width="92%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana" >
                                          <option value=" " disabled selected > -Pilih Sumber Dana</option> 
                                          <option value="APBD Kab">APBD Kab</option> 
                                          <option value="APBD Prov">APBD Prov</option> 
                                          <option value="APBN">APBN</option> 
                                          <!-- <option value="DAK">DAK</option> 
                                          <option value="Loan">Loan</option> 
                                          <option value="CSR">CSR</option>  -->
                                      </select>
                                      </div>
                                  </div>

                                  <div class="form-group row">
                                      <label for="idProgram" class="col-sm-3 col-form-label">Program</label>
                                      <div class="col-sm-9">
                                      <select data-width="92%" class="akses form-control form-control-sm" id="idProgram" name="idProgram"  >
                                      <option value=" " disabled selected > -Pilih Sumber Program</option> 
                                      </select>
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idJenisSwadaya" class="col-sm-3 col-form-label">Jenis Swadaya</label>
                                      <div class="col-sm-9">
                                      <select data-width="92%" class="akses form-control form-control-sm" id="idJenisSwadaya" name="idJenisSwadaya" >
                                          <option value="<?=$jenis?> " selected > <?=$jenis?></option> 
                                      </select>
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="jumlahDana" class="col-sm-3 col-form-label">Jumlah Dana</label>
                                      <div class="col-sm-9">
                                      <input type="text" class="form-control" id="jumlahDana"   name="jumlahDana">
                                      </div>
                                  </div>

                                  <div class="form-group row">
                                      <label for="idTahun" class="col-sm-3 col-form-label">Tahun di Bangun</label>
                                      <div class="col-sm-9">
                                      <input type="text" class="form-control" id="idTahun"   name="idTahun">
                                      </div>
                                  </div>
      
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 1</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                    <input type="file"  name="foto1" id="foto1" class="form-control "accept="image/*"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 2</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  name="foto2" id="foto2" class="form-control "accept="image/*"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 3</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  name="foto3" id="foto3" class="form-control "accept="image/*"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 4</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  name="foto4" id="foto4" class="form-control "accept="image/*"/>
                                                </div>
                                            </div>
                                        </div>
                                       
                                    </div>
                    
                           
                                   
                                </div>
								</div>
                                
							</div>
                            
						</div>

                        <div class="action-area mb-2 mt-2">

                         <div class="action-area">
                            <button
                                type="submit"
                                class="button-edit btn btn-danger"
                                id="btnTambah">
                                <i class="fa fa-save"></i>
                                Simpan
                            </button> 
                        </form> 
                         
                        </div>

                    </div> 
                    </div>
                </div> 
            </div>
        </div>

            </div>
        </div>
    </div>
<script>
    var marker;
    var tanpa_rupiah = document.getElementById('jumlahDana');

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

    $(document).ready(()=>{

        setInterval(function(){
            $("*").each(function() {
                if ($(this).css("zIndex") == 100) {
                    $(this).css("zIndex", "-100");
                }
            })}
        , 10);

        initMap();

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
    
    });

    $("#idTahun").datepicker({ dateFormat: 'yy' });
 
    
    tanpa_rupiah.addEventListener('keyup', function(e)
    {
        tanpa_rupiah.value = formatRupiah(this.value);
    });

    function formatRupiah(angka, prefix)
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
            
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }

 
 $('#idSumberDana').change(function() {
    var sumberdana = $(this).val();
    var program = $('#idProgram');
    var jenisswadaya = $('#idJenisSwadaya');
    // jenisswadaya.empty();
    program.empty();

    if(sumberdana=='APBD Kab') {
        program.append('<option value="" disabled selected> -Pilih Program- </option>');
        $.each(['-'], function(index, value) {
            program.append('<option value="' + value + '">' + value + '</option>');
        });
    } else if (sumberdana=='APBD Prov') {
        program.append('<option value="" disabled selected> -Pilih Program- </option>');
        $.each(['Reguler','Bankeu'], function(index, value) {
            program.append('<option value="' + value + '">' + value + '</option>');
        });
    } else {
        program.append('<option value="" disabled selected> -Pilih Program- </option>');
        $.each(['Reguler','DAK','Loan BSPS','Loan BPPS'], function(index, value) {
            program.append('<option value="' + value + '">' + value + '</option>');
        });
    }
});


 $(document).on("submit","#idDataRumah",function(event){
    event.preventDefault();

    //validasi 
    var idNamaPemilik = $('#idNamaPemilik').val().length;
    var idNik = $('#idNik').val().length;
    var idAlamat = $('#idAlamat').val().length;
    const idKec = $('#idKec').val();	
    const idDesa = $('#idDesa').val();	
    var idRt = $('#idRt').val().length;
    var idRw = $('#idRw').val().length;
    const idJenisRumah = $('#idJenisRumah').val();
    const idKontruksi = $('#idKontruksi').val();
    
    var idLuas = $('#idLuas').val().length;
    const idKondisi = $('#idKondisi').val();
    const idLahan = $('#idLahan').val();
    const idKepemilikan = $('#idKepemilikan').val();
    var idJumlahKK = $('#idJumlahKK').val().length;
    var idJumlahJiwa = $('#idJumlahJiwa').val().length;
    var lat = $('#lat').val().length;
    var lng = $('#lng').val().length;


    const idAtap = $('#idAtap').val();	
    const idLantai = $('#idLantai').val();
    const idDinding = $('#idDinding').val();


    var foto641 = $('#foto1').val().length;
    var foto642 = $('#foto2').val().length;
    var foto643 = $('#foto3').val().length;
    var foto644 = $('#foto4').val().length;

    



    if (idLuas == 0 ) {				
        showError("luas masih kosong")
        return false;
    }
    if (idKondisi == null ) {				
            showError("konsisi masih kosong")
            return false;
    }
    if (idLahan == null ) {				
            showError()
            return false;
    }
    if (idKepemilikan == null ) {				
            showError("lahan masih kosong")
            return false;
    }

    if (idJumlahKK == 0 ) {				
        showError("jumlah kk masih kosong")
        return false;
    }
    if (idJumlahJiwa == 0 ) {				
        showError("jumlah jiwa masih kosong")
        return false;
    }
    if (lat == 0 ) {				
        showError("lat masih kosong")
        return false;
    }
    if (lng == 0 ) {				
        showError("lng masih kosong")
        return false;
    }

    if (idAtap == null ) {				
            showError("atap masih kosong")
            return false;
    }
    if (idLantai == null ) {				
            showError("lantai masih kosong")
            return false;
    }
    if (idDinding == null ) {				
            showError("dinding masih kosong")
            return false;
    }

    if (foto641 == 0 ) {				
            showError("foto 1 masih kosong")
            return false;
    }
    if (foto642 == 0 ) {				
            showError("foto 2 masih kosong")
            return false;
    }
    if (foto643 == 0 ) {				
            showError("foto 3 masih kosong")
            return false;
    }
    if (foto644 == 0 ) {				
            showError("foto 4 masih kosong")
            return false;
    }

    // let data = new FormData($('#idDataRumah')[0])
    // for (let pair of data.entries()) {
    //     console.log(pair[0] + ':', pair[1]);
    // }
    // return
   
    $.ajax({
            url: '<?= base_url('swadaya/postSwadayaPB') ?>',
            type: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            dataType: 'json',

            beforeSend: function () {

                $('#btnTambah')
                    .prop('disabled', true)
                    .html(`
                        <i class="fa fa-spinner fa-spin"></i>
                        Menyimpan...
                    `);

            }

        })
        .done(function(resp){

            if(resp.success){

                Swal.fire({
                    title: 'Berhasil',
                    text: resp.message,
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500
                });

                setTimeout(function(){
                   
                    location.href = '<?=$jenis=='Peningkatan Kualitas'? base_url('swadaya/peningkatanKualitas'): base_url('swadaya/pembangunanBaru')?>';
                },1500);

            }else{

                Swal.fire({
                    icon:'warning',
                    title:'Peringatan',
                    text:resp.message
                });
            }

        })
        .fail(function(xhr, status, error){

            console.log(xhr.responseText);

            Swal.fire({
                icon:'error',
                title:'Terjadi Kesalahan',
                text:'Gagal menyimpan data. Silakan coba lagi.'
            });

        })
        .always(function(){

            $('#btnTambah')
                .prop('disabled', false)
                .html(`
                    <i class="fa fa-save"></i>
                    Simpan 
                `);

        });


});

</script>

