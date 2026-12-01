<script src="http://maps.googleapis.com/maps/api/js"></script>  
<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h6 class="page-title">Pemetaan</h4>
				<div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body xl">

                        <div id="map" style="width:100%;height:400px;"></div>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
					</div>
				</div>

<script>

    function initMap(datarumah,datawilayah) {
      //rumah
        var map = new google.maps.Map(document.getElementById('map'), {
          zoom: 10,
          center: new google.maps.LatLng(0.34175354960496535, 101.02739911929599),
          mapTypeId: google.maps.MapTypeId.satellite
        });
        
        var infowindow = new google.maps.InfoWindow();
    
        var marker, i;
        
        for (i = 0; i < datarumah.length; i++) {  
          marker = new google.maps.Marker({
            position: new google.maps.LatLng(datarumah[i].lat, datarumah[i].long),
            map: map
          });
          
          google.maps.event.addListener(marker, 'click', (function(marker, i) {
            return function() {
              content = "<div style='float:left'><img src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3a/Cat03.jpg/600px-Cat03.jpg '  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>"+data[i].nama+"</b><br/>"+data[i].alamat+"<br/> "+data[i].kelurahan+","+data[i].kecamatan+"</div>"
              infowindow.setContent(content);
              infowindow.open(map, marker);
            }
          })(marker, i));
        }

        //wilayah

        // var polygon_coords_str = datawilayah[0].polygon;;
        // polygon_coords_str = polygon_coords_str.substring(1, polygon_coords_str.length - 1);
        // polygon_coords_str = polygon_coords_str.split("),(");
        // // console.log(polygon_coords_str);
        // var polygon_coords = [];
        // for (var i = 0; i < polygon_coords_str.length; i++) {
        //     polygon_coords.push({
        //     lat: parseFloat(polygon_coords_str[i].split(',')[0]),
        //     lng: parseFloat(polygon_coords_str[i].split(',')[1])
        //     })
        // }
        // console.log("polygon_coords.length=" + polygon_coords.length);
        // for (var i = 0; i < polygon_coords.length; i++) {
        //     console.log(polygon_coords[i]);
        // }
        // const coords = new google.maps.Polygon({
        //     paths: polygon_coords,
        //     strokeColor: "#FF0000",
        //     strokeOpacity: 0.8,
        //     strokeWeight: 2,
        //     fillColor: "#FF0000",
        //     fillOpacity: 0.35,
        //     editable: true
        // });
        // var bounds = new google.maps.LatLngBounds();
        // for (var i = 0; i < coords.getPath().getLength(); i++)
        //     bounds.extend(coords.getPath().getAt(i));
        // map.fitBounds(bounds);
        // coords.setMap(map);
    
            
    }

    $(document).ready(()=>{
        
        $.ajax({
            url: '<?= base_url('pemetaan/getRumahAll') ?>',
            method: 'POST',
            dataType: 'JSON',
            beforeSend: () => {
                // $('#loading').prepend(loading);
            }
        }).done(resp => {
            
            var datarumah = resp.datarumah;
            var datawilayah = resp.datawilayah;
            if (resp.success) {
                console.log(datarumah);
                console.log(datawilayah);
                initMap(datarumah,datawilayah);
            } else {
               
            }
        });

    });
</script>   
