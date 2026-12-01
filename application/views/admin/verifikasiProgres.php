


    <?php 
    if($this->session->userdata('isLogin') != TRUE ) {  
    redirect('web');
    }
    ?>


		<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Progress Surveyor
                            </h5>
                            <span class="text-muted mb-0 small">
                                Menampilkan progress surveyor berdasarkan tanggal input data
                            </span>

            <div class="card shadow-sm border-0 mt-4 p-4">

                    <!-- FILTER -->
   <div class="filter-card mb-4">
    <div class="row align-items-end">

        <div class="col-md-3">
            <label>Dari Tanggal</label>
            <input
                type="date"
                id="startDate"
                class="form-control"
                value="<?=date('Y-m-d')?>"
            >
        </div>

        <div class="col-md-3">
            <label>Sampai Tanggal</label>
            <input
                type="date"
                id="endDate"
                class="form-control"
                value="<?=date('Y-m-d')?>"
            >
        </div>

        <div class="col-md-2">
            <button
                id="btnFilter"
                class="btn btn-info btn-filter w-100">
                <i class="fa fa-filter mr-1"></i>
                Filter
            </button>
        </div>

    </div>
</div>
          <!-- CARD INFO -->
                    <div class="row mb-4">

                        <div class="col-md-3">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <h3 id="totalSurvey">0</h3>
                                    <small>Total Survey</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <h3 id="totalSurveyor">0</h3>
                                    <small>Jumlah Surveyor</small>
                                </div>
                            </div>
                        </div>

                    </div>
            </div>
                   <div class="card-body ">     
                    <!-- TABLE -->
                    <div class="table-responsive">
                        <table
                            id="tabelrumah"
                            class="table table-bordered table-hover"
                            width="100%">

                            <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Kecamatan</th>
                                <th>Desa/Kelurahan</th>
                                <th>Surveyor</th>
                                <th>Jumlah Survey</th>
                                <th width="120">Aksi</th>
                            </tr>
                            </thead>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>



<script>

$(function(){

    const listData = $('#tabelrumah').DataTable({

        dom:  "<'row mb-3'<'col-md-3'f><'col-md-3 text-right'B>>" +
        "rt",
        processing:true,
        serverSide:true,
        responsive:true,
        paging:false,
        info:false,

        buttons:[
        {
            extend:'excelHtml5',
            title:'Data Surveyor',
            text:'<i class="fa fa-file-excel mr-1"></i> Excel',
            className:'btn btn-warning'
        }
        ],

        ajax:{
            url:'<?=base_url('verifikasi/getProgresSurveyor')?>',
            type:'POST',
            data:function(d){
                d.startDate = $('#startDate').val();
                d.endDate = $('#endDate').val();
            }
        },

        columns:[
            {data:'tglinput'},
            {data:'kategori'},
            {data:'kecamatan'},
            {
                data:'desa',
                render:function(data){

                    let url =
                        '<?=base_url("user/detailDesa/")?>'
                        + data + '/'
                        + $('#startDate').val()
                        + '/'
                        + $('#endDate').val();

                    return `
                        <a href="${url}"
                           class="text-primary">
                            ${data}
                        </a>
                    `;
                }
            },
            {data:'surveyor'},
            {data:'jumlah'},
            {data:'aksi'}
        ],

       

        drawCallback:function(){

            let api = this.api();

            let total =
                api.column(5)
                   .data()
                   .reduce(function(a,b){
                        return parseInt(a||0)
                             + parseInt(b||0);
                   },0);

            $('#totalSurvey').html(total);
            $('#totalSurveyor').html(
                api.rows().count()
            );
        }
    });

    $('#btnFilter').click(function(){
        listData.ajax.reload();
    });

        });
        
    </script>

