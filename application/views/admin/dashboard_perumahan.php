<script src="https://maps.google.com/maps/api/js?key=AIzaSyBNU9R4FrEkrR1RfeGZ3tHHMA36ABYyVTI"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<style>
a:hover {
  text-decoration: none; /* hilang saat hover */
}
</style>
<div class="main-panel">
				<div class="content">
					<div class="container-fluid">
						<h5 class="page-title">Perumahan</h5>
								<div class="row">
									<div class="col-md-4">
										<div class="card" style="  background-color:#E6E6E6">
										    <a href="<?=$this->session->userdata('isLogin') == TRUE ? base_url('rumahUmum'):'#'?>">
											<div class="card-header" style="  background-color:#306FBB">
												<h4 class="card-title text-right text-white">RUMAH UMUM</h4>
												<p class="card-category text-right text-white">Jumlah Rumah Se Kampar</p>
												<h4 class="card-title text-right text-white umum" ></h4>
											</div>
											</a>
											<a href="#">
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">RUMAH LAYAK HUNI</h4>
												<h4 class="card-title text-right rlh"></h4>
											</div>
											</a>
											<a href="<?=$this->session->userdata('isLogin') == TRUE ? base_url('swadaya/rtlh'):'#'?>">
											<div class="card-header mt-2" style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">RUMAH TIDAK LAYAK HUNI</h4>
												<h4 class="card-title text-right rtlh"></h4>
											</div>
											</a>
										</div>
									</div>
									<div class="col-md-8">
										<div class="card">
											<div class="card-header">
												<h4 class="card-title">Grafik Perumahan</h4>
												<p class="card-category">
												</p>
											</div>
											<div class="card-body">
												<figure class="highcharts-figure">
												<div id="container" style="width:100%;height:310px;"></div>
												</figure>
											</div>
										</div>
									</div>
								</div>

								<!--  -->
								<div class="row">
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#4EAC5B">
												<h4 class="card-title text-right text-white">RUMAH TRADISIONAL</h4>
												<p class="card-category text-right text-white">Jumlah Rumah</p>
												<h4 class="card-title text-right text-white tradisional" ></h4>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">RUMAH LONTIOK</h4>
												<h4 class="card-title text-right lontiok"></h4>
											</div>
											<div class="card-header mt-2" style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">RUMAH PABUNG LIMO/LIME</h4>
												<h4 class="card-title text-right pabung"></h4>
											</div>
										</div>
									</div>
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#4EAC5B">
												<h4 class="card-title text-right text-white">RUMAH KOMERSIL / SUBSIDI</h4>
												<h4 class="card-title text-right text-white" >&nbsp</h4>
												<p class="card-category text-right text-white">&nbsp</p>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">JUMLAH KOMPLEK PERUMAHAN</h4>
												<h4 class="card-title text-right komersil"></h4>
											</div>
											<div class="card-header mt-2" style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">JUMLAH RUMAH DALAM KOMPLEK PERUMAHAN</h4>
												<h4 class="card-title text-right komersilkeseluruhan"></h4>
											</div>
										</div>
									</div>
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#4EAC5B">
												<h4 class="card-title text-right text-white">RUMAH TERDAMPAK BENCANA</h4>
												
												<h4 class="card-title text-right text-white rutena" ></h4>
												<p class="card-category text-right text-white">&nbsp</p>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">JUMLAH RUTENA</h4>
												<h4 class="card-title text-right rutena"></h4>
											</div>
											<div class="card-header mt-2" style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">JUMLAH RUTENA DITANGANI</h4>
												<h4 class="card-title text-right rutenaterlayani"></h4>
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
												<h4 class="card-title text-right text-white">RUMAH SWADAYA</h4>
												<p class="card-category text-right text-white">Jumlah Rumah Terbangun</p>
												<h4 class="card-title text-right text-white swadaya" ></h4>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">PEMBANGUNAN BARU</h4>
												<h4 class="card-title text-right swadayabaru"></h4>
											</div>
											<div class="card-header mt-2" style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">PENINGKATAN KUALITAS</h4>
												<h4 class="card-title text-right swadayatingkat"></h4>
											</div>
										</div>
									</div>
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#4EAC5B">
												<h4 class="card-title text-right text-white">RUMAH SUSUN</h4>
												<p class="card-category text-right text-white">Jumlah</p>
												<h4 class="card-title text-right text-white rusun" ></h4>
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">PEMBANGUNAN BARU</h4>
												<h4 class="card-title text-right rusun"></h4>
											</div>

										</div>
									</div>
									<div class="col-md-4">
									<div class="card" style="  background-color:#E6E6E6">
											<div class="card-header" style="  background-color:#4EAC5B">
												<h4 class="card-title text-right text-white">RUMAH KHUSUS</h4>
												<p class="card-category text-right text-white">Jumlah</p>
												<h4 class="card-title text-right text-white rusus" ></h4>
												
											</div>
											<div class="card-header mt-2 " style="  background-color:#F2F2F2">
												<h4 class="card-title text-right">PEMBANGUNAN BARU</h4>
												<h4 class="card-title text-right rusus"></h4>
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
		url:'<?= base_url('DashboardDetail/getDataDashboardPerumahan') ?>',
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
				$(".umum").html(data.umum+" unit");
				$(".rusun").html(data.rusun+" unit");
				$(".rusus").html(data.khusus+" unit");
				$(".tradisional").html(data.tradisional+" unit");
				$(".lontiok").html(data.lontiok+" unit");
				$(".pabung").html(data.pabung+" unit");
				$(".jumlah").html(data.jumlah+" unit");
				
				//lainya
				$(".rlh").html(data.rlh+" unit");
				$(".rtlh").html(data.rlth+" unit");
				$(".kk").html(data.kk+" KK");
				$(".komersil").html(data.komersil+" unit");
				$(".komersilkeseluruhan").html(data.komersilkeseluruhan+" unit");
				$(".rutena").html(data.rutena+" unit");
				$(".rutenaterlayani").html(data.rutenaterlayani+" unit");

				$(".swadaya").html(data.swadaya+" unit");
				$(".swadayabaru").html(data.swadayabaru+" unit");
				$(".swadayatingkat").html(data.swadayatingkat+" unit");

				

				

			}
			isiChart(data);
	})

})

function isiChart(data) {

	var datanya=data
	console.log("hoiii"+datanya.umum)
	Highcharts.chart('container', {
    chart: {
        type: 'pie'
    },
    title: {
        text: ''
    },
    tooltip: {
        valueSuffix: ' rumah'
    },
    subtitle: {
        text:
        ''
    },
    plotOptions: {
        series: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: [{
                enabled: true,
                distance: 20
            }, {
                enabled: true,
                distance: -40,
                format: '{point.percentage:.1f}%',
                style: {
                    fontSize: '1.2em',
                    textOutline: 'none',
                    opacity: 0.7
                },
                filter: {
                    operator: '>',
                    property: 'percentage',
                    value: 10
                }
            }]
        }
    },
    series: [
        {
            name: 'Jumlah',
            colorByPoint: true,
            data: [
                {
                    name: 'Rumah Umum',
					sliced: true,
                    selected: true,
                    y: parseInt(datanya.umum)
                },
                {
                    name: 'Rumah Rusun',

                    y: parseInt(datanya.rusun)
                },
                {
                    name: 'Rumah Khusus',
                    y: parseInt(datanya.khusus)
                },
                {
                    name: 'Rumah Tradisional',
                    y: parseInt(datanya.tradisional)
                }
            ]
        }
    ]
});	
}


</script>
