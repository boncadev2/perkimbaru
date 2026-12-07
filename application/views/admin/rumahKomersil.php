<?php
$detailWilayah = isset($detailWilayah) ? $detailWilayah : null;
$filterKec = isset($filterKec) ? $filterKec : '';
$filterDesa = isset($filterDesa) ? $filterDesa : '';
$pageTitle = $detailWilayah
    ? 'Rincian Perumahan Komersil Desa ' . $detailWilayah->nama_desa
    : 'Rincian Data Perumahan di Kabupaten Kampar';
$pageDescription = $detailWilayah
    ? $detailWilayah->nama_desa . ', Kecamatan ' . $detailWilayah->nama_kecamatan
    : 'Statistik data perumahan berdasarkan wilayah';
?>


<style>
    .komersil-page { color: #18212f; background: #f8fafc; }
    .komersil-page .container-fluid { padding: 0; }
    .komersil-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 22px 24px;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
    }
    .komersil-hero-title { display: flex; align-items: center; gap: 14px; }
    .komersil-hero-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 8px; color: #9a3412; background: #fff7ed; font-size: 24px; }
    .komersil-hero h1 { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
    .komersil-hero p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
    .komersil-hero-meta { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .komersil-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #f8fafc; font-size: 12px; font-weight: 700; }
    .komersil-panel { overflow: hidden; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .komersil-panel-header { padding: 16px 20px; border-bottom: 1px solid #edf2f7; background: #fbfcfe; }
    .komersil-panel-header strong { display: block; color: #111827; font-size: 15px; }
    .komersil-panel-header span { display: block; margin-top: 2px; color: #64748b; font-size: 12px; }
    .komersil-table-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 16px 20px 8px; flex-wrap: wrap; }
    .komersil-page .dt-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
    .komersil-page .dt-button { margin: 0 !important; padding: 9px 13px !important; border: 1px solid transparent !important; border-radius: 8px !important; box-shadow: none !important; font-weight: 800; }
    .komersil-page .button-tambah { color: #fff !important; background: #c2410c !important; }
    .komersil-page .button-cetak { color: #334155 !important; background: #f8fafc !important; border-color: #cbd5e1 !important; }
    .komersil-page .button-export { color: #fff !important; background: #12816f !important; }
    .komersil-page .dataTables_filter { float: none !important; margin: 0 !important; }
    .komersil-page .dataTables_filter label { margin: 0; color: #475569; font-size: 13px; font-weight: 700; }
    .komersil-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; background: #fff; }
    .komersil-table-wrap { overflow-x: auto; padding: 0 20px 8px; }
    .komersil-page #tabelrumahkomersil { min-width: 2100px; margin: 0 !important; border: 0; color: #334155; font-size: 12px; table-layout: auto; }
    .komersil-page #tabelrumahkomersil thead th,
    .komersil-page #tabelrumahkomersil thead td { padding: 12px 10px; border: 0 !important; color: #fff; background: #9a3412; font-size: 11px; font-weight: 700; text-align: center; vertical-align: middle; white-space: nowrap; }
    .komersil-page #tabelrumahkomersil thead tr:first-child th,
    .komersil-page #tabelrumahkomersil thead tr:first-child td { background: #c2410c; font-size: 10px; letter-spacing: .04em; text-transform: uppercase; }
    .komersil-page #tabelrumahkomersil tbody tr { cursor: pointer; background: #fff; box-shadow: 0 2px 10px rgba(15, 23, 42, .05); transition: background-color .15s ease; }
    .komersil-page #tabelrumahkomersil tbody tr:hover { background: #fff7ed; }
    .komersil-page #tabelrumahkomersil tbody td { padding: 12px 10px; border-top: 1px solid #e7edf3; border-bottom: 1px solid #e7edf3; vertical-align: middle; white-space: nowrap; }
    .komersil-page #tabelrumahkomersil tbody td:first-child { border-left: 1px solid #e7edf3; border-radius: 8px 0 0 8px; color: #162033; font-weight: 800; }
    .komersil-page #tabelrumahkomersil tbody td:last-child { border-right: 1px solid #e7edf3; border-radius: 0 8px 8px 0; }
    .komersil-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 8px 20px 18px; flex-wrap: wrap; }
    .komersil-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 700; }
    .komersil-page .dataTables_length select { padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 8px; }
    .komersil-page .dataTables_paginate { float: none !important; }
    .komersil-page .dataTables_paginate .paginate_button { margin: 0 2px !important; border: 1px solid #e2e8f0 !important; border-radius: 8px !important; color: #334155 !important; }
    .komersil-page .dataTables_paginate .paginate_button.current { border-color: #c2410c !important; color: #fff !important; background: #c2410c !important; }
    @media (max-width: 768px) {
        .komersil-hero, .komersil-panel-header, .komersil-table-toolbar, .komersil-table-footer { align-items: stretch; flex-direction: column; }
        .komersil-hero-meta { justify-content: flex-start; }
        .komersil-page .dataTables_filter input { width: 100%; margin: 8px 0 0 !important; }
        .komersil-table-wrap { padding-right: 12px; padding-left: 12px; }
    }
</style>

<div class="main-panel">
    <div class="content komersil-page">
        <div class="container-fluid">
            <section class="komersil-hero">
                <div class="komersil-hero-title">
                    <span class="komersil-hero-icon"><i class="la la-building"></i></span>
                    <div>
                        <h1><?=html_escape($detailWilayah ? 'Perumahan Komersil Desa ' . $detailWilayah->nama_desa : 'Rumah Komersil')?></h1>
                        <p><?=html_escape($pageDescription)?></p>
                    </div>
                </div>
                <div class="komersil-hero-meta">
                    <span class="komersil-chip"><i class="la la-check-circle"></i> Data terverifikasi</span>
                    <span class="komersil-chip"><i class="la la-mouse-pointer"></i> Klik baris untuk detail</span>
                </div>
            </section>

            <section class="komersil-panel">
                <div class="komersil-panel-header">
                    <strong>Daftar Perumahan</strong>
                    <span>Pencarian dan paginasi diproses langsung dari server.</span>
                </div>
                <div class="komersil-table-toolbar">
                    <div class="komersil-actions"></div>
                    <div class="komersil-search"></div>
                </div>
                <div class="komersil-table-wrap">
                            <table id="tabelrumahkomersil" class="table table-bordered  mt-4 dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <td colspan="4" style="color:white; font-size:10pt;"  class="text-center">Data Umum</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;">Luas Lahan</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;">Jumlah Kapling</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;"> Jumlah Keseluruhan Rumah</th>
                                    <td colspan="5" style="color:white; font-size:10pt;" class="text-center" >Topologi</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;">Jumlah KK</th>
                                    <td colspan="9" style="color:white; font-size:10pt;" class="text-center" >Fasilitas Sosial</th>
                                    <td colspan="5" style="color:white; font-size:10pt;" class="text-center" >Fasilitas Umum</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Komersial</th>
                                    <td colspan="4" style="color:white; font-size:10pt;" class="text-center" > Air Bersih</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Air LImbah</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Persampahan</th>
                                    <td colspan="4" style="color:white; font-size:10pt;" class="text-center" > Jalan LIngkungan</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Drainase</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;">id</td>
                                </tr>
                                <tr bgcolor="#4BACC6">
                                    <td style="color:white; font-size:10pt;">Nama Kawasan Perumahan</td>
                                    <td style="color:white; font-size:10pt;">Alamat</td>
                                    <td style="color:white; font-size:10pt;">Nama Developer</td>
                                    <td style="color:white; font-size:10pt;">Tahun Awal Pembangunan</td>
                                    <td style="color:white; font-size:10pt;">Type 36</td>
                                    <td style="color:white; font-size:10pt;">Type 45</td>
                                    <td style="color:white; font-size:10pt;">Type 54</td>
                                    <td style="color:white; font-size:10pt;">Type 48</td>
                                    <td style="color:white; font-size:10pt;">Type 38</td>

                                    <td style="color:white; font-size:10pt;">Ibadah</td>
                                    <td style="color:white; font-size:10pt;">TK/Paud</td>
                                    <td style="color:white; font-size:10pt;">SD</td>
                                    <td style="color:white; font-size:10pt;">SMP</td>
                                    <td style="color:white; font-size:10pt;">SMA/K</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>
                                    <td style="color:white; font-size:10pt;">Pos Kamling</td>
                                    <td style="color:white; font-size:10pt;">Posyandu</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Tanaman/RTH</td>
                                    <td style="color:white; font-size:10pt;">Sanggar</td>
                                    <td style="color:white; font-size:10pt;">Balai Pertemuan</td>
                                    <td style="color:white; font-size:10pt;">Lap Olahraga</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>


                                    <td style="color:white; font-size:10pt;">Ruko</td>
                                    <td style="color:white; font-size:10pt;">Toko</td>
                                    <td style="color:white; font-size:10pt;">Pergudangan</td>

                                   
                                    <td style="color:white; font-size:10pt;">Sumur Gali</td>
                                    <td style="color:white; font-size:10pt;">Sumur Bor</td>
                                    <td style="color:white; font-size:10pt;">PDAM</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Tangki Setik Individu</td>
                                    <td style="color:white; font-size:10pt;">Ipal</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Bak Sampah</td>
                                    <td style="color:white; font-size:10pt;">TPS3R</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Aspal</td>
                                    <td style="color:white; font-size:10pt;">Beton</td>
                                    <td style="color:white; font-size:10pt;">paving Block</td>
                                    <td style="color:white; font-size:10pt;">Tanah</td>

                                    <td style="color:white; font-size:10pt;">Beton</td>
                                    <td style="color:white; font-size:10pt;">Alami</td>
                                    <td style="color:white; font-size:10pt;">Genangan</td>
                                   
                                </tr>

                            </table>
                </div>
                <div class="komersil-table-footer"></div>
            </div>
        </div>


<script>


$(document).ready(()=>{
    
    let map;
    var litlang;
    var lat;
    var long;

    // DataTables aligns grouped headers reliably when header cells use TH elements.
    $('#tabelrumahkomersil thead td').each(function () {
        const th = document.createElement('th');
        Array.from(this.attributes).forEach(function (attribute) {
            th.setAttribute(attribute.name, attribute.value);
        });
        th.innerHTML = this.innerHTML;
        this.replaceWith(th);
    });

	//Datatable user
    const listData = $('#tabelrumahkomersil').DataTable({
        dom: 'Bfrtip',
       buttons: [

           <?php if (cekAkses(15, 'is_create')) : ?>
			{
            text: '<i class="fa fa-database"></i> Tambah Data',
            className: 'button-tambah btn  btn-sm ',
                action: function ( e, dt, node, config ) {
                   
                }

                
            },
               <?php endif; ?>
               <?php if($this->session->userdata('isLogin') == TRUE ): ?>
            {
                     text:'<i class="fa fa-print"></i> Cetak',
                    className: 'button-cetak btn btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             },
            {
                   text: '<i class="fa fa-file-export"></i> Export',
                    className: 'button-export btn-sm ',
                    action: function (e, dt, node, conf) {
                      
                    }
             }
            <?php endif; ?>
           

        ],

        "columnDefs": [
                        { "width": "12%", "targets": 47 },
                        { 'visible': false, 'targets': [47] }
                    ],
        "info":     false,
        "responsive": false,
        "scrollX": false,
        "autoWidth": true,
        "pageLength": 10,
        "lengthChange": true,
        "language": {
            "search": "Cari",
            "lengthMenu": "Tampilkan _MENU_ data",
            "processing": "Memuat data...",
            "zeroRecords": "Data perumahan tidak ditemukan",
            "emptyTable": "Belum ada data perumahan komersil",
            "paginate": { "previous": "<i class='la la-angle-left'></i>", "next": "<i class='la la-angle-right'></i>" }
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
        'url':'<?=base_url('RumahKomersil/getDataRumahKomersil')?>',
        'data': function (d) {
            d.filter_kec = <?=json_encode((string)$filterKec)?>;
            d.filter_desa = <?=json_encode((string)$filterDesa)?>;
        }
        },
        'columns': [
		
            { data: 'nama_perumahan'},
            { data: 'alamat' },
            { data: 'nama_develover' },
            { data: 'tahun_dibangaun' },

            { data: 'luas_lahan'},
            { data: 'jumlah_kavling_keseluruhan' },
            { data: 'jumlah_rumah_keseluruhan' },
            { data: 'type36' },
            { data: 'type45' },
            { data: 'type54'},
            { data: 'type48' },
            { data: 'type38' },
            { data: 'jumlah_jiwa' },
            { data: 'ibadah'},
            { data: 'tk_paud' },
            { data: 'sd' },
            { data: 'smp' },
            { data: 'smu'},
            { data: 'sekolah_lain' },
            { data: 'pos_kamling' },
            { data: 'posyandu' },
            { data: 'fasos_lain'},
            { data: 'taman' },
            { data: 'sanggar' },
            { data: 'balai_gedung' },
            { data: 'lap_olah_raga'},
            { data: 'fasum_lain' },
            { data: 'toko' },
            { data: 'ruko' },
            { data: 'pergudangan'},
            { data: 'sumur_gali' },
            { data: 'sumur_bor' },
            { data: 'pdam' },
            { data: 'airlainya'},
            { data: 'limbah_septiktenk' },
            { data: 'limbah_ipal' },
            { data: 'limbah_lainnya' },
            { data: 'bak_sampah'},
            { data: 'tps3' },
            { data: 'sampah_lain' },
            { data: 'aspal' },
            { data: 'beton'},
            { data: 'paving_blok' },
            { data: 'tanah' },
            { data: 'drainase_beton' },
            { data: 'drainase_alami' },
            { data: 'wilayah_tergenang' },
            { data: 'id' }
        
        ],
        initComplete: function () {
            const wrapper = $('#tabelrumahkomersil_wrapper');
            wrapper.find('.dt-buttons').appendTo('.komersil-actions');
            wrapper.find('.dataTables_filter').appendTo('.komersil-search');
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.komersil-table-footer');
        }
    });


    <?php if (cekAkses(15, 'is_view')): ?>
    $('#tabelrumahkomersil  tbody').on( 'click', 'tr', function () {
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('rumahKomersil/getrumahkomersilid/')?>'+id;
    } );
    <?php endif; ?>

    $(document).on("click",".button-tambah",function(){
            window.location.href = '<?=base_url('rumahKomersil/addrumahkomersil/')?>';
    });

    $(document).on("click",".button-cetak",function(){
    
    <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
        window.location.href = '<?=base_url('rumahKomersil/cetakKomersilPDF/')?>';
        <?php } else { ?>
    
    <?php }?>


    });

    $(document).on("click",".button-export",function(){
    
    <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
        window.location.href = '<?=base_url('rumahKomersil/exportExcelKomersilRincian/')?>';
        <?php } else { ?>
    
    <?php }?>


    });

    

        
});

</script>
