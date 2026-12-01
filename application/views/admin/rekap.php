<div class="main-panel">
				<div class="content">
					<div class="container-fluid">
						<h4 class="page-title">Rekap Data</h4>
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<div class="card-header">
										<div class="card-title">Pilih Kecamatan / Desa / keluarahan</div>
										<!-- <div class="card-category">Turn standard bootstrap alerts into "growl" like notifications from <a class="link" href="http://bootstrap-notify.remabledesigns.com/">Bootstrap Notify</a></div> -->
									</div>
									<div class="card-body">
										<div class="form">

											<div class="form-group from-show-notify row">
												<div class="col-lg-3 col-md-3 col-sm-12 text-right">
													<label>Kecamatan :</label>
												</div>
												<div class="col-lg-3 col-md-3 col-sm-12">
													<select class="form-control-sm input-fixed kecamatan" id="kecamatan">
														<option></option>
													</select>

												</div>

											</div>

											<div class="form-group from-show-notify row">
												<div class="col-lg-3 col-md-3 col-sm-12 text-right">
													<label>Desa / Kelurahan :</label>
												</div>
												<div class="col-lg-3 col-md-3 col-sm-12">
													<select class="form-control input-fixed desa" id="desa">
														<option ></option>
													</select>
												</div>
											</div>
										</div>
									</div>
									<div class="card-footer">
										<div class="form">
											<div class="form-group from-show-notify row">
												<div class="col-lg-3 col-md-3 col-sm-12">

												</div>
												<div class="col-lg-4 col-md-9 col-sm-12">
													<button id="btnLihat" class="btn btn-success btnLihat">Lihat</button>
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

$(document).ready(()=>{

    $('.kecamatan').select2({
        placeholder: "Pilih Kecamatan",
        ajax: {
            dataType: 'json',
            delay: 250,
            method:'post',
            url: '<?=base_url('Rekap/getKecamatan')?>',
            data: function(params) {
                return {
                    searchTerm: params.term,
                }
            },
            processResults: function(data) {
                console.log("OK")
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

    $('#kecamatan').on('change', function() {
        var id_kec = $('#kecamatan').val();
        $("#desa").empty().trigger('change')
        console.log(id_kec)
        $('.desa').select2({
        placeholder: "Pilih Desa/Kelurahan",
            ajax: {
                dataType: 'json',
                delay: 250,
                method:'post',
                url: '<?=base_url('Rekap/getDesa')?>',
                data: function(params) {
                    return {
                        searchTerm: params.term,
                        idkec: id_kec,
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
        
    })


  

});

  const simpanUser = $('#btnLihat').click( e => {
        var idkec = $('#kecamatan').val();
        var iddesa = $('#desa').val();


            $.ajax({
                url: '<?= base_url('Rekap/getDataRekap') ?>',
                method: 'POST',
                data: {idkec:idkec, iddesa:iddesa},
                dataType: 'JSON',
                beforeSend: () => {
            
                    // $('#btnSimpan').attr('disabled', 'disabled');
                }
            }).done(resp => {
                console.log(resp.data)

                if (resp.success) {
                    window.open('<?=base_url('Rekap/getHalamanRekap')?>/'+idkec, '_blank').focus();
                }


            });
    });


</script>   
