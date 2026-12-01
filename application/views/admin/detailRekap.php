
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Sistem Informasi GIS PERKIM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>
</head>

<body>

    <div id="page-wrapper" >
                <div class="container-fluid">
                    <div class="row">                        
                        <div class="col-lg-12">
                            <h3 class="page-header" style="margin-bottom:0;text-transform: none;"><strong>Rekapitulasi Data Kecamatan (Aur Birugo Tigo Baleh)</strong></h3>
                        </div>               
                    </div>
                   <!-- /.row -->
<div class="row" style="font-size: 12px">
    <div class="col-lg-12">
                    <div class="text-right" style="padding:10px;">
<input type="button" onclick="tableToExcel('tablerekap', 'W3C Example Table')" value="Export to Excel">
                </div>
        <div class="panel panel-primary">
            <div class="panel-body">
                <div class="table-responsive"> 
<div class="se-pre-con"></div>
<body>
<table class="table table-striped table-bordered table-hover " id="tablerekap" cellspacing="0" width="100%" >
    <thead>
        <tr class="bg-default" style="background-color: #C1C1C1;">
            <th colspan="15">DATA REKAPITULASI #1 <br><small>Data Umum Rumah</small></th>
        </tr>
    </thead>
    <thead>
        <tr>
            <th style="vertical-align: inherit" rowspan="2" class="text-center">NO</th>
            <th style="vertical-align: inherit" rowspan="2" class="text-center">KELURAHAN</th>
            <th style="vertical-align: inherit" colspan="3" class="text-center">JUMLAH</th>
            <th style="vertical-align: inherit" colspan="2" class="text-center">KELAYAKAN</th>
            <th style="vertical-align: inherit" colspan="2" class="text-center">BACKLOG</th>
            <th style="vertical-align: inherit" colspan="2" class="text-center">ASPEK KESELAMATAN</th>
            <th style="vertical-align: inherit" colspan="2" class="text-center">ASPEK KESEHATAN</th>
            <th style="vertical-align: inherit" colspan="2" class="text-center">ASPEK KOMPONEN BAHAN BANGUNAN</th>
        </tr>
        <tr>
            <th style="vertical-align: inherit" class="text-center">Rumah</th>
            <th style="vertical-align: inherit" class="text-center">KK</th>
            <th style="vertical-align: inherit" class="text-center">Penduduk</th>
            <th style="vertical-align: inherit" class="text-center">RLH</th>
            <th style="vertical-align: inherit" class="text-center">RTLH</th>
            <th style="vertical-align: inherit" class="text-center">Iya</th>
            <th style="vertical-align: inherit" class="text-center">Tidak</th>
            <th style="vertical-align: inherit" class="text-center">Prioritas</th>
            <th style="vertical-align: inherit" class="text-center">Tidak Prioritas</th>
            <th style="vertical-align: inherit" class="text-center">Prioritas</th>
            <th style="vertical-align: inherit" class="text-center">Tidak Prioritas</th>
            <th style="vertical-align: inherit" class="text-center">Prioritas</th>
            <th style="vertical-align: inherit" class="text-center">Tidak Prioritas</th>
        </tr>
    </thead>
    <tbody>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Belakang Balok</td>
                <td style="vertical-align: inherit" class="text-right">461</td>
                <td style="vertical-align: inherit" class="text-right">516</td>
                <td style="vertical-align: inherit" class="text-right">1.345</td>
                <td style="vertical-align: inherit" class="text-right">406</td>
                <td style="vertical-align: inherit" class="text-right">55</td>
                <td style="vertical-align: inherit" class="text-right">47</td>
                <td style="vertical-align: inherit" class="text-right">414</td>

                <td style="vertical-align: inherit" class="text-right">50</td>
                <td style="vertical-align: inherit" class="text-right">411</td>
                <td style="vertical-align: inherit" class="text-right">24</td>
                <td style="vertical-align: inherit" class="text-right">437</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">460</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Pakan Kurai</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">6</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">1</td>

                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Birugo</td>
                <td style="vertical-align: inherit" class="text-right">1.166</td>
                <td style="vertical-align: inherit" class="text-right">1.294</td>
                <td style="vertical-align: inherit" class="text-right">2.984</td>
                <td style="vertical-align: inherit" class="text-right">924</td>
                <td style="vertical-align: inherit" class="text-right">242</td>
                <td style="vertical-align: inherit" class="text-right">109</td>
                <td style="vertical-align: inherit" class="text-right">1.057</td>

                <td style="vertical-align: inherit" class="text-right">205</td>
                <td style="vertical-align: inherit" class="text-right">961</td>
                <td style="vertical-align: inherit" class="text-right">96</td>
                <td style="vertical-align: inherit" class="text-right">1.070</td>
                <td style="vertical-align: inherit" class="text-right">8</td>
                <td style="vertical-align: inherit" class="text-right">1.158</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Aur Kuning</td>
                <td style="vertical-align: inherit" class="text-right">1.694</td>
                <td style="vertical-align: inherit" class="text-right">1.860</td>
                <td style="vertical-align: inherit" class="text-right">4.315</td>
                <td style="vertical-align: inherit" class="text-right">1.512</td>
                <td style="vertical-align: inherit" class="text-right">182</td>
                <td style="vertical-align: inherit" class="text-right">137</td>
                <td style="vertical-align: inherit" class="text-right">1.557</td>

                <td style="vertical-align: inherit" class="text-right">154</td>
                <td style="vertical-align: inherit" class="text-right">1.540</td>
                <td style="vertical-align: inherit" class="text-right">60</td>
                <td style="vertical-align: inherit" class="text-right">1.634</td>
                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">1.694</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Sapiran</td>
                <td style="vertical-align: inherit" class="text-right">535</td>
                <td style="vertical-align: inherit" class="text-right">556</td>
                <td style="vertical-align: inherit" class="text-right">1.384</td>
                <td style="vertical-align: inherit" class="text-right">386</td>
                <td style="vertical-align: inherit" class="text-right">149</td>
                <td style="vertical-align: inherit" class="text-right">17</td>
                <td style="vertical-align: inherit" class="text-right">518</td>

                <td style="vertical-align: inherit" class="text-right">126</td>
                <td style="vertical-align: inherit" class="text-right">409</td>
                <td style="vertical-align: inherit" class="text-right">83</td>
                <td style="vertical-align: inherit" class="text-right">452</td>
                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">535</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Kubu Tanjung</td>
                <td style="vertical-align: inherit" class="text-right">408</td>
                <td style="vertical-align: inherit" class="text-right">471</td>
                <td style="vertical-align: inherit" class="text-right">1.301</td>
                <td style="vertical-align: inherit" class="text-right">369</td>
                <td style="vertical-align: inherit" class="text-right">39</td>
                <td style="vertical-align: inherit" class="text-right">55</td>
                <td style="vertical-align: inherit" class="text-right">353</td>

                <td style="vertical-align: inherit" class="text-right">39</td>
                <td style="vertical-align: inherit" class="text-right">369</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">407</td>
                <td style="vertical-align: inherit" class="text-right">2</td>
                <td style="vertical-align: inherit" class="text-right">406</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Pakan Labuah</td>
                <td style="vertical-align: inherit" class="text-right">758</td>
                <td style="vertical-align: inherit" class="text-right">853</td>
                <td style="vertical-align: inherit" class="text-right">1.423</td>
                <td style="vertical-align: inherit" class="text-right">653</td>
                <td style="vertical-align: inherit" class="text-right">105</td>
                <td style="vertical-align: inherit" class="text-right">74</td>
                <td style="vertical-align: inherit" class="text-right">684</td>

                <td style="vertical-align: inherit" class="text-right">94</td>
                <td style="vertical-align: inherit" class="text-right">664</td>
                <td style="vertical-align: inherit" class="text-right">33</td>
                <td style="vertical-align: inherit" class="text-right">725</td>
                <td style="vertical-align: inherit" class="text-right">0</td>
                <td style="vertical-align: inherit" class="text-right">758</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Ladang Cakiah</td>
                <td style="vertical-align: inherit" class="text-right">475</td>
                <td style="vertical-align: inherit" class="text-right">582</td>
                <td style="vertical-align: inherit" class="text-right">1.621</td>
                <td style="vertical-align: inherit" class="text-right">440</td>
                <td style="vertical-align: inherit" class="text-right">35</td>
                <td style="vertical-align: inherit" class="text-right">85</td>
                <td style="vertical-align: inherit" class="text-right">390</td>

                <td style="vertical-align: inherit" class="text-right">32</td>
                <td style="vertical-align: inherit" class="text-right">443</td>
                <td style="vertical-align: inherit" class="text-right">6</td>
                <td style="vertical-align: inherit" class="text-right">469</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">474</td>
            </tr>
                                                            <tr>
                <td style="vertical-align: inherit" class="text-center">1</td>
                <td style="vertical-align: inherit">Parit Antang</td>
                <td style="vertical-align: inherit" class="text-right">356</td>
                <td style="vertical-align: inherit" class="text-right">410</td>
                <td style="vertical-align: inherit" class="text-right">1.137</td>
                <td style="vertical-align: inherit" class="text-right">327</td>
                <td style="vertical-align: inherit" class="text-right">29</td>
                <td style="vertical-align: inherit" class="text-right">45</td>
                <td style="vertical-align: inherit" class="text-right">311</td>

                <td style="vertical-align: inherit" class="text-right">23</td>
                <td style="vertical-align: inherit" class="text-right">333</td>
                <td style="vertical-align: inherit" class="text-right">7</td>
                <td style="vertical-align: inherit" class="text-right">349</td>
                <td style="vertical-align: inherit" class="text-right">1</td>
                <td style="vertical-align: inherit" class="text-right">355</td>
            </tr>
                                                    </tbody>
    <tfoot>
        <tr>
            <th style="vertical-align: inherit" class="text-center" colspan="2">JUMLAH</th>
            <th style="vertical-align: inherit" class="text-right">5.856</th>
            <th style="vertical-align: inherit" class="text-right">6.545</th>
            <th style="vertical-align: inherit" class="text-right">15.522</th>
            <th style="vertical-align: inherit" class="text-right">5.019</th>
            <th style="vertical-align: inherit" class="text-right">837</th>
            <th style="vertical-align: inherit" class="text-right">569</th>
            <th style="vertical-align: inherit" class="text-right">5.287</th>

            <th style="vertical-align: inherit" class="text-right">724</th>
            <th style="vertical-align: inherit" class="text-right">5.132</th>
            <th style="vertical-align: inherit" class="text-right">310</th>
            <th style="vertical-align: inherit" class="text-right">5.546</th>
            <th style="vertical-align: inherit" class="text-right">13</th>
            <th style="vertical-align: inherit" class="text-right">5.843</th>
        </tr>
    </tfoot>
</table>                                  
</div>
                                </div>
                            </div>
                        </div>
                    </div>

</body>


       
<script type="text/javascript">
var tableToExcel = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--><meta http-equiv="content-type" content="text/plain; charset=UTF-8"/></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    window.location.href = uri + base64(format(template, ctx))
  }
})()
</script>

</html>