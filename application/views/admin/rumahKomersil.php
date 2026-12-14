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

    /* Hero: kartu judul halaman, bahasa yang sama dengan halaman Detail */
    .komersil-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 16px;
        padding: 20px 24px;
        border: 1px solid #e5e7eb;
        border-top: 4px solid #ea580c;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
    }
    .komersil-hero-eyebrow { display: block; margin-bottom: 4px; color: #c2410c; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .komersil-hero-title { display: flex; align-items: center; gap: 14px; }
    .komersil-hero-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 10px; color: #c2410c; background: #ffedd5; font-size: 24px; }
    .komersil-hero h1 { margin: 0; color: #111827; font-size: 20px; font-weight: 800; }
    .komersil-hero p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
    .komersil-hero-meta { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .komersil-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #fff; font-size: 12px; font-weight: 700; }
    .komersil-chip .la { color: #c2410c; font-size: 14px; }

    /* Panel tabel */
    .komersil-panel { overflow: hidden; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
    .komersil-panel-header { padding: 16px 20px; border-bottom: 1px solid #ffedd5; background: #fff7ed; }
    .komersil-panel-header strong { display: block; color: #111827; font-size: 15px; font-weight: 800; }
    .komersil-panel-header span { display: block; margin-top: 2px; color: #64748b; font-size: 12px; }
    .komersil-table-toolbar { display: flex; align-items: center; justify-content: flex-end; gap: 14px; padding: 14px 20px; flex-wrap: wrap; }
    .komersil-page .dt-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
    .komersil-page .dt-button { display: inline-flex; align-items: center; gap: 7px; height: 38px; margin: 0 !important; padding: 0 14px !important; border: 1px solid transparent !important; border-radius: 8px !important; box-shadow: none !important; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .komersil-page .button-tambah { color: #fff !important; background: #c2410c !important; }
    .komersil-page .button-tambah:hover { background: #9a3412 !important; }
    .komersil-page .button-cetak { color: #334155 !important; background: #f8fafc !important; border-color: #cbd5e1 !important; }
    .komersil-page .button-cetak:hover { background: #f1f5f9 !important; }
    .komersil-page .button-export { color: #fff !important; background: #555151 !important; }
    .komersil-page .button-export:hover { background: #0f766e !important; }
    .komersil-page .dataTables_filter { float: none !important; margin: 0 !important; }
    .komersil-page .dataTables_filter label { display: inline-flex; align-items: center; margin: 0; color: #475569; font-size: 13px; font-weight: 700; }
    .komersil-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; background: #fff; }
    .komersil-page .dataTables_filter input:focus { border-color: #ea580c !important; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15); outline: none; }

    /* Tabel: baris datar, angka rata kanan, kolom pertama menempel saat scroll */
    .komersil-table-wrap { overflow-x: auto; padding: 0 20px 8px; }
    .komersil-page #tabelrumahkomersil { min-width: 2100px; margin: 0 !important; border: 0; border-collapse: separate; border-spacing: 0; color: #334155; font-size: 12.5px; font-variant-numeric: tabular-nums; }
    .komersil-page #tabelrumahkomersil thead th { padding: 10px; border: 0 !important; color: #fff; background: #9a3412; font-size: 11px; font-weight: 700; text-align: left; vertical-align: middle; white-space: nowrap; }
    .komersil-page #tabelrumahkomersil thead tr:first-child th { padding: 9px 10px; background: #c2410c; font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; text-align: center; }
    .komersil-page #tabelrumahkomersil thead tr:first-child th + th { border-left: 1px solid rgba(255, 255, 255, .18); }
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(n+4) { text-align: right; }
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(5),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(6),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(7),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(8),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(13),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(14),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(23),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(28),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(31),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(35),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(38),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(41),
    .komersil-page #tabelrumahkomersil thead tr:last-child th:nth-child(45) { border-left: 1px solid rgba(255, 255, 255, .16); }
    .komersil-page #tabelrumahkomersil thead th:first-child,
    .komersil-page #tabelrumahkomersil tbody td:first-child { position: sticky; left: 0; z-index: 2; }
    .komersil-page #tabelrumahkomersil thead th:first-child { z-index: 3; border-right: 1px solid rgba(255, 255, 255, .18); }
    .komersil-page #tabelrumahkomersil tbody tr { cursor: pointer; background: #fff; transition: background-color .15s ease; }
    .komersil-page #tabelrumahkomersil tbody tr:nth-child(even) { background: #f8fafc; }
    .komersil-page #tabelrumahkomersil tbody tr:hover { background: #fff7ed; }
    .komersil-page #tabelrumahkomersil tbody td { padding: 11px 10px; border: 0 !important; border-bottom: 1px solid #eef2f7 !important; vertical-align: middle; white-space: nowrap; }
    .komersil-page #tabelrumahkomersil tbody td:nth-child(n+4) { text-align: right; }
    .komersil-page #tabelrumahkomersil tbody td:nth-child(5),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(6),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(7),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(8),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(13),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(14),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(23),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(28),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(31),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(35),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(38),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(41),
    .komersil-page #tabelrumahkomersil tbody td:nth-child(45) { border-left: 1px solid #f1f5f9; }
    .komersil-page #tabelrumahkomersil tbody td:first-child { color: #162033; font-weight: 800; background: #fff; border-right: 1px solid #e7edf3; }
    .komersil-page #tabelrumahkomersil tbody tr:nth-child(even) td:first-child { background: #f8fafc; }
    .komersil-page #tabelrumahkomersil tbody tr:hover td:first-child { background: #fff7ed; }

    /* Footer tabel */
    .komersil-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px 16px; padding: 10px 20px 14px; border-top: 1px solid #eef2f7; flex-wrap: wrap; }
    .komersil-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 700; }
    .komersil-page .dataTables_length select { padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 8px; }
    .komersil-page .dataTables_paginate { float: none !important; margin-left: auto; }
    .komersil-page .dataTables_paginate .paginate_button { min-width: 28px; height: 28px; margin: 0 2px !important; padding: 0 8px !important; border: 1px solid #e2e8f0 !important; border-radius: 6px !important; color: #334155 !important; background: #fff !important; font-size: 12px; line-height: 26px; text-align: center; box-shadow: none !important; }
    .komersil-page .dataTables_paginate .paginate_button:hover { background: #f8fafc !important; }
    .komersil-page .dataTables_paginate .paginate_button.current { border-color: #c2410c !important; color: #fff !important; background: #c2410c !important; }
    .komersil-page .dataTables_paginate .paginate_button.disabled { color: #94a3b8 !important; }
    /* Mode Bootstrap: DataTables merender pagination sebagai ul.pagination > li.page-item > a.page-link.
       li hanya pembungkus — hilangkan border dan bayangannya, tombol yang terlihat adalah .page-link. */
    .komersil-page .dataTables_paginate .pagination { display: flex; gap: 4px; margin: 0; padding: 0; list-style: none; }
    .komersil-page .dataTables_paginate .paginate_button.page-item { min-width: 0; height: auto; margin: 0 !important; padding: 0 !important; border: 0 !important; border-radius: 0 !important; background: transparent !important; font-size: inherit; line-height: inherit; box-shadow: none !important; }
    .komersil-page .dataTables_paginate .page-item .page-link { display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; margin: 0 !important; padding: 0 8px; border: 1px solid #e2e8f0 !important; border-radius: 6px !important; color: #334155 !important; background: #fff !important; font-size: 12px; line-height: 1; text-decoration: none; box-shadow: none !important; }
    .komersil-page .dataTables_paginate .page-item .page-link:hover { background: #f8fafc !important; }
    .komersil-page .dataTables_paginate .page-item .page-link:focus { outline: none; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15) !important; }
    .komersil-page .dataTables_paginate .page-item.active .page-link { border-color: #c2410c !important; color: #fff !important; background: #c2410c !important; }
    .komersil-page .dataTables_paginate .page-item.disabled .page-link { color: #94a3b8 !important; background: #fff !important; }

    @media (max-width: 768px) {
        .komersil-hero, .komersil-panel-header, .komersil-table-toolbar, .komersil-table-footer { align-items: stretch; flex-direction: column; }
        .komersil-hero { padding: 20px; }
        .komersil-hero-meta { justify-content: flex-start; }
        .komersil-page .dataTables_filter label { display: flex; width: 100%; }
        .komersil-page .dataTables_filter input { flex: 1; width: auto; min-width: 0; margin: 0 0 0 8px !important; }
        .komersil-table-wrap { padding-right: 12px; padding-left: 12px; }
    }
    .komersil-table-wrap .dataTables_scrollHead thead th,
    .komersil-table-wrap #tabelrumahkomersil thead th,
    .dataTables_scrollHead thead th,
    #tabelrumahkomersil thead th {
        white-space: normal !important;
        word-break: break-word;
        vertical-align: middle !important;
        text-align: center;
        line-height: 1.25;
        padding: 8px 6px !important;
        border: 1px solid rgba(255, 255, 255, 0.5) !important;
    }
    #tabelrumahkomersil thead tr:nth-child(2) th,
    #tabelrumahkomersil tbody td {
        min-width: 85px;
    }
    #tabelrumahkomersil thead tr:nth-child(2) th:nth-child(1),
    #tabelrumahkomersil tbody td:nth-child(1) {
        min-width: 180px;
    }
    #tabelrumahkomersil thead tr:nth-child(2) th:nth-child(2),
    #tabelrumahkomersil tbody td:nth-child(2) {
        min-width: 200px;
    }
    #tabelrumahkomersil thead tr:nth-child(2) th:nth-child(3),
    #tabelrumahkomersil tbody td:nth-child(3) {
        min-width: 170px;
    }
    .dataTables_scrollBody #tabelrumahkomersil thead th {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        border-top: 0 !important;
        border-bottom: 0 !important;
        height: 0 !important;
        line-height: 0 !important;
        overflow: hidden !important;
    }
</style>

<div class="main-panel">
    <div class="content komersil-page">
        <div class="container-fluid">
            <section class="komersil-hero">
                <div class="komersil-hero-title">
                    <span class="komersil-hero-icon"><i class="la la-building"></i></span>
                    <div>
                        <span class="komersil-hero-eyebrow">Inventarisasi PSU &middot; Kabupaten Kampar</span>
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
                    <div class="komersil-search"></div>
                    <div class="komersil-actions"></div>
                </div>
                <div class="komersil-table-wrap">
                    <table id="tabelrumahkomersil" class="table table-bordered mt-4 dt-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th colspan="4" class="text-center">Data Umum</th>
                                <th rowspan="2">Luas Lahan</th>
                                <th rowspan="2">Jumlah Kapling</th>
                                <th rowspan="2">Jumlah Keseluruhan Rumah</th>
                                <th colspan="5" class="text-center">Topologi</th>
                                <th rowspan="2">Jumlah KK</th>
                                <th colspan="9" class="text-center">Fasilitas Sosial</th>
                                <th colspan="5" class="text-center">Fasilitas Umum</th>
                                <th colspan="3" class="text-center">Komersial</th>
                                <th colspan="4" class="text-center">Air Bersih</th>
                                <th colspan="3" class="text-center">Air Limbah</th>
                                <th colspan="3" class="text-center">Persampahan</th>
                                <th colspan="4" class="text-center">Jalan Lingkungan</th>
                                <th colspan="3" class="text-center">Drainase</th>
                                <th rowspan="2">id</th>
                            </tr>
                            <tr>
                                <th>Nama Kawasan Perumahan</th>
                                <th>Alamat</th>
                                <th>Nama Developer</th>
                                <th>Tahun Awal Pembangunan</th>
                                <th>Type 36</th>
                                <th>Type 45</th>
                                <th>Type 54</th>
                                <th>Type 48</th>
                                <th>Type 38</th>
                                <th>Ibadah</th>
                                <th>TK/Paud</th>
                                <th>SD</th>
                                <th>SMP</th>
                                <th>SMA/K</th>
                                <th>Lainnya</th>
                                <th>Pos Kamling</th>
                                <th>Posyandu</th>
                                <th>Lainnya</th>
                                <th>Tanaman/RTH</th>
                                <th>Sanggar</th>
                                <th>Balai Pertemuan</th>
                                <th>Lap Olahraga</th>
                                <th>Lainnya</th>
                                <th>Ruko</th>
                                <th>Toko</th>
                                <th>Pergudangan</th>
                                <th>Sumur Gali</th>
                                <th>Sumur Bor</th>
                                <th>PDAM</th>
                                <th>Lainnya</th>
                                <th>Tangki Septik Individu</th>
                                <th>Ipal</th>
                                <th>Lainnya</th>
                                <th>Bak Sampah</th>
                                <th>TPS3R</th>
                                <th>Lainnya</th>
                                <th>Aspal</th>
                                <th>Beton</th>
                                <th>paving Block</th>
                                <th>Tanah</th>
                                <th>Beton</th>
                                <th>Alami</th>
                                <th>Genangan</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="komersil-table-footer"></div>
            </section>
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
            text: '<i class="fa fa-database"></i> Tambah',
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
            { data: 'ruko' },
            { data: 'toko' },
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
