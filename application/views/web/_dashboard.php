<script src="https://maps.google.com/maps/api/js?key=AIzaSyBNU9R4FrEkrR1RfeGZ3tHHMA36ABYyVTI"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<style>

	.highcharts-figure,
	.highcharts-data-table table {
		min-width: 320px;
		max-width: 800px;
		margin: 1em auto;
	}

	.card-stats {
		/* <img src="" style="width:100px; border: 2px solid black;border-radius: 50%;"> */
		background-image: url("<?=base_url('assets/img/yayat.jpg')?>");
		background-color: #cccccc;
		border: 2px;
		background-size: 100%;
		background-repeat: no-repeat;
	}

	.highcharts-data-table table {
		font-family: Verdana, sans-serif;
		border-collapse: collapse;
		border: 1px solid #ebebeb;
		margin: 10px auto;
		text-align: center;
		width: 100%;
		max-width: 500px;
	}

	.highcharts-data-table caption {
		padding: 1em 0;
		font-size: 1.2em;
		color: #555;
	}

	.highcharts-data-table th {
		font-weight: 600;
		padding: 0.5em;
	}

	.highcharts-data-table td,
	.highcharts-data-table th,
	.highcharts-data-table caption {
		padding: 0.5em;
	}

	.highcharts-data-table thead tr,
	.highcharts-data-table tr:nth-child(even) {
		background: #f8f8f8;
	}

	.highcharts-data-table tr:hover {
		background: #f1f7ff;
	}

	input[type="number"] {
		min-width: 50px;
	}
	.card {
		border-radius: 2%;
	}
	
	


</style>


			<div class="main-panel" style="background-image: url('<?=base_url('assets/img/bgrahman.jpeg')?>');background-size: 100% 100%; background-repeat: no-repeat;mix-blend-mode: multiply;">
				<div class="content" >
				    
				    <!--<img src="<?=base_url('assets/img/home.png')?>" alt="Forest" width="170" height="100">-->
					<div class="container-fluid">
						<h4 class="page-title text-white">Dashboard</h4>
						<div class="row">
							<div class="col-md-4">
								<a href="<?=base_url('dashboardDetail/perumahan')?>" class='non-underline-link'>
								<div class="card card-stats card-warning " style=" border-radius: 20px; overflow: hidden; background-color:#F7CF47">
									<div class="card-body ">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-home"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category"></p>
													<h4 class="card-title text-uppercase">Perumahan</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
								</a>
							</div>
							<div class="col-md-4">
							<a href="<?=base_url('dashboardDetail/permukiman')?>" class='non-underline-link'>
								<div class="card card-stats card-success" style=" border-radius: 20px; overflow: hidden;background-color:#F7CF47">
									<div class="card-body ">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-home"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category "></p>
													<h4 class="card-title text-uppercase">Permukiman</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
								</a>
							</div>
							<div class="col-md-4">
							<a href="<?=base_url('PerencanaanPerkim')?>" class='non-underline-link'>
								<div class="card card-stats card-danger" style=" border-radius: 20px; overflow: hidden;background-color:#F7CF47" >
									<div class="card-body">
									<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-commenting-o"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category "></p>
													<h4 class="card-title text-uppercase">Perencanaan</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
								</a>
							</div>
							<div class="col-md-4">
							<a href="<?=base_url('Perizinan')?>" class='non-underline-link'>
								<div class="card card-stats card-primary" style=" border-radius: 20px; overflow: hidden;background-color:#F7CF47">
									<div class="card-body ">
									<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-legal"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category "></p>
													<h4 class="card-title text-uppercase">Perizinan Perumahan</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
								</a>
							</div>
							<div class="col-md-4">
							<a href="<?=base_url('Pokja')?>" class='non-underline-link'>
							<div class="card card-stats card-primary" style=" border-radius: 20px; overflow: hidden;background-color:#F7CF47">
									<div class="card-body ">
									<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-film"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category "></p>
													<h4 class="card-title text-uppercase">Pokja PKP</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
								</a>
							</div>
							<div class="col-md-4">
							    	<a href="<?=base_url('Publikasi')?>" class='non-underline-link'>
							<div class="card card-stats card-primary" style=" border-radius: 20px; overflow: hidden; background-color:#F7CF47">
									<div class="card-body ">
									<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-film"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category "></p>
													<h4 class="card-title text-uppercase">PUBLIKASI</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
								</a>
							</div>
							<div class="col-md-4">
							    	<a href="<?=base_url('BankData')?>" class='non-underline-link'>
							<div class="card card-stats card-primary" style=" border-radius: 20px; overflow: hidden; background-color:#F7CF47">
									<div class="card-body ">
									<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-server"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category "></p>
													<h4 class="card-title text-uppercase">BANK DATA</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
								</a>
							</div>
							<div class="col-md-4">
							    <a href="<?=base_url('SerbaSerbi')?>" class='non-underline-link'>
							<div class="card card-stats card-primary" style=" border-radius: 20px; overflow: hidden; background-color:#F7CF47">
									<div class="card-body ">
									<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<i class="la la-delicious"></i>
												</div>
											</div>
											<div class="col-9 d-flex align-items-center">
												<div class="numbers">
													<p class="card-category "></p>
													<h4 class="card-title text-uppercase">SERBA SERBI</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							</a>
						</div>


						<!--<div class="row">			-->
						<!--	<div class="col-md-12">-->
						<!--		<div class="card">-->
						<!--		<div class="card card-stats">-->
						<!--			<div class="card-body ">-->
						<!--				<div class="row">-->
						<!--					<div class="col-1">-->
						<!--						<div class="icon-big text-center icon-warning">-->
						<!--							<i class="la la-home text-warning"></i>-->
						<!--						</div>-->
						<!--					</div>-->
						<!--					<div class="col-9 d-flex align-items-center">-->
						<!--						<div class="numbers">-->
						<!--							<p class="card-category">TOTAL RUMAH</p>-->
						<!--							<h4 class="card-title jumlah"></h4>-->
						<!--						</div>-->
						<!--					</div>-->
						<!--				</div>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--			<div class="card-body">-->
						<!--			<figure class="highcharts-figure">-->
						<!--				<div id="container" style="width:100%;height:310px;"></div>-->

						<!--			</figure>-->
						<!--			</div>-->
						<!--		</div>-->
						<!--	</div>-->
						<!--</div>-->
						<!-- <div class="row">			
							<div class="col-md-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Kabupaten Kampar</h4>

									</div>
									<div class="card-body">
										<div class="mapcontainer">
										<div id="map" style="width:100%;height:450px;"></div>
										</div>
									</div>
								</div>
							</div>
						</div> -->


					</div>
				</div>
							</div>
				</div>

<script>


$(document).ready(()=>{

	$.ajax({
		url:'<?= base_url('dashboard/getDataDashboard') ?>',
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
				$(".jumlah").html(data.jumlah+" unit");
				
				//lainya
				$(".rlh").html(data.rlh+" unit");
				$(".rtlh").html(data.rtlh+" unit");
				$(".kk").html(data.kk+" KK");
				$(".komersil").html(data.komersil+" unit");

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