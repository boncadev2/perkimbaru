<div class="main-panel">
				<div class="content">
					<div class="container-fluid">
						<h5 class="page-title">PERMUKIMAN</h5>
								
								<!--  -->
								<div class="row">
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#306FBB">
												<h4 class="card-title text-right text-white">PERMUKIMAN KUMUH</h4>
												<p class="card-category text-right text-white">Jumlah Kawasan dan lingkungan</p>
												<h4 class="card-title text-right text-white jumlahkawasankumuh" ></h4>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">LUAS KAWASAN KUMUH(Ha)</h4>
												<h4 class="card-title text-right luaskawasankumuh"></h4>
											</div>
	
										</div>
									</div>
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#306FBB">
												<h4 class="card-title text-right text-white">PERMUKIMAN PRIORITAS</h4>
												<h4 class="card-title text-right text-white" >Jumlah SK Kawasan</h4>
												<p class="card-category text-right text-white jumlahskkawasan"></p>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">JUMLAH DESA BER-SK</h4>
												<h4 class="card-title text-right jumlahdesabersk"></h4>
											</div>

										</div>
									</div>
									
								</div>
								<!--  -->
					<!--  -->
								<div class="row">
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#4EAC5B">
												<h4 class="card-title text-right text-white">PISEW</h4>
												<p class="card-category text-right text-white">Jumlah Lokasi</p>
												<h4 class="card-title text-right text-white pisew" ></h4>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">-</h4>
												<h4 class="card-title text-right">&nbsp</h4>
											</div>

										</div>
									</div>
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#4EAC5B">
												<h4 class="card-title text-right text-white">SANITASI / AIR LIMBAH</h4>
												<p class="card-category text-right text-white">Jumlah Lokasi</p>
												<h4 class="card-title text-right text-white jumlahsanitasi" ></h4>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">JUMLAH IPAL KOMUNAL</h4>
												<h4 class="card-title text-right ipalkomunal"></h4>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">JUMLAH SEPTIKTANK INDIVIDUAL</h4>
												<h4 class="card-title text-right septitankindividual"></h4>
											</div>

										</div>
									</div>
									
								</div>
								<!--  -->
					</div>
				</div>


	<script>


$(document).ready(()=>{

	$.ajax({
		url:'<?= base_url('DashboardDetail/getDataDashboardPermukiman') ?>',
		method:'POST',
		// data:
		dataType:'JSON',
		beforeSend: () => {
                // $('#loading').prepend(loading);
            }
	}).done(resp=>{
		var data = resp.data;
            console.log(data+"hehe");
            if (resp.success) {
				$(".jumlahkawasankumuh").html(data.jumlahkawasankumuh);
				$(".luaskawasankumuh").html(data.luaskawasankumuh);
				$(".pisew").html(data.pisew);
				$(".jumlahsanitasi").html(data.jumlahsanitasi);
				$(".septitankindividual").html(data.septitankindividual);
				$(".ipalkomunal").html(data.ipalkomunal);
				$(".jumlahskkawasan").html(data.jumlahskkawasan);
				$(".jumlahdesabersk").html(data.jumlahdesabersk);
				$(".jumlah").html(data.jumlah+" unit");
				$(".rlh").html(data.rlh+" unit");

			}
	
	})

})




</script>

