<?php
class rumahKomersilModel extends CI_Model {

    function getDataRumahKomersil($postData)
    {
        $response = array();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
        $searchValue = $postData['search']['value']; // Search value

        ## Search 
        $searchQuery = "";
        if($searchValue != ''){
            $searchQuery = " (nama like '%".$searchValue."%')";


        }


        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('komersil')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $records = $this->db->get('komersil')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*,(tk+paud) as tk_paud');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get('komersil JOIN kecamatan ON(komersil.id_kec=kecamatan.id_kec) JOIN desa ON (komersil.id_desa=desa.id_desa) AND verif=1')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){




            $data[] = array( 

                "nama_perumahan"=>$record->nama_perumahan,
                "alamat"=>$record->alamat,
                "nama_developer"=>$record->nama_develover,
                "tahun_dibangaun"=>$record->tahun_dibangaun,

                "luas_lahan"=>$record->luas_lahan,
                "jumlah_kavling_keseluruhan"=>$record->jumlah_kavling_keseluruhan,
                "jumlah_rumah_keseluruhan"=>$record->jumlah_rumah_keseluruhan,
                "type36"=>$record->type36,
                "type45"=>$record->type45,
                "type54"=>$record->type54,
                "type48"=>$record->type48,
                "type38"=>$record->type38,
                "jumlah_jiwa"=>$record->jumlah_jiwa,
                "ibadah"=>$record->masjid+$record->mushalla+$record->gareja,
                "tk_paud"=>$record->tk_paud,
                "sd"=>$record->sd,
                "smp"=>$record->smp,
                "smu"=>$record->smu,


                "sekolah_lain"=>$record->sekolah_lain,
                "pos_kamling"=>$record->pos_kamling,
                "posyandu"=>$record->posyandu,
                "fasos_lain"=>$record->fasos_lain,
                "taman"=>$record->taman,
                "sanggar"=>$record->sanggar,
                "balai_gedung"=>$record->balai_gedung,
                "lap_olah_raga"=>$record->lap_olah_raga,
                "fasum_lain"=>$record->fasum_lain,
                "toko"=>$record->ruko,
                "ruko"=>$record->ruko,
                "pergudangan"=>$record->pergudangan,
                "sumur_gali"=>$record->sumur_gali,

                "sumur_bor"=>$record->sumur_bor,
                "pdam"=>$record->pdam,
                "airlainya"=>$record->airlainya,
                "limbah_septiktenk"=>$record->limbah_septiktenk,
                "limbah_ipal"=>$record->limbah_ipal,
                "limbah_lainnya"=>$record->limbah_lainnya,
                "bak_sampah"=>$record->bak_sampah,
                "tps3"=>$record->tps3,
                "sampah_lain"=>$record->sampah_lain,
                "aspal"=>$record->aspal,
                "beton"=>$record->beton,
                "paving_blok"=>$record->paving_blok,
                "tanah"=>$record->tanah,
                "drainase_beton"=>$record->drainase_beton,
                "drainase_alami"=>$record->drainase_alami,
                "wilayah_tergenang"=>$record->wilayah_tergenang,
                "wilayah_tergenang"=>$record->wilayah_tergenang,
                "id"=>$record->id

            ); 
        }

        ## Response
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response; 
    }
    function getDataRumahKomersilRekap($postData)
    {
        $response = array();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
        $searchValue = $postData['search']['value']; // Search value

        ## Search 
        $searchQuery = "";
        if($searchValue != ''){
            $searchQuery = " (nama like '%".$searchValue."%')";


        }


        ## Total number of records without filtering
        $this->db->select('count(*) as allcount');
        $records = $this->db->get('komersil')->result();
        $totalRecords = $records[0]->allcount;

        ## Total number of record with filtering
        $this->db->select('count(*) as allcount');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $records = $this->db->get('komersil')->result();
        $totalRecordwithFilter = $records[0]->allcount;

        
        ## Fetch records
        $this->db->select('*');
        if($searchQuery != '')
        $this->db->where($searchQuery);
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->query('
        SELECT kecamatan.nama_kecamatan,desa.nama_desa,GROUP_CONCAT(komersil.dusun) as dusun,(SELECT COUNT(*) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jml_komplek,
        (SELECT SUM(jumlah_rumah_keseluruhan) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jml_rumah,
        (SELECT SUM(sumur_gali+sumur_bor+pdam+airlainya) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as air,
        (SELECT SUM(limbah_septiktenk+limbah_ipal+limbah_lainnya) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as limbah,
        (SELECT SUM(aspal+beton+paving_blok+tanah) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jalin,
        (SELECT SUM(drainase_beton+drainase_alami+wilayah_tergenang) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as dralin,
        (SELECT SUM(bak_sampah+tps3+sampah_lain) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as sampah,
         (SELECT SUM(hidrant_apar) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as hidrant_apar,
         (SELECT SUM(masjid+mushalla+gareja) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as ibadah,
         (SELECT SUM(paud+tk+sd+smu+tpa+mda+smp+sekolah_lain) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as sekolah,
         (SELECT SUM(lap_olah_raga) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as olga,
         (SELECT SUM(posyandu) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as yandu,
                 (SELECT SUM(ruko+toko) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as kmrsl
         FROM komersil, kecamatan, desa  WHERE  komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND verif=1 group by komersil.id_kec,komersil.id_desa')->result();

        $data = array();
        $statusnya;
        foreach($records as $record ){



            $data[] = array( 
                
                "nama_kecamatan"=>$record->nama_kecamatan,
                "nama_desa"=>$record->nama_desa,
                "dusun"=>$record->dusun,
                "jml_komplek"=>$record->jml_komplek,
                "jml_rumah"=>$record->jml_rumah,
                "air"=>$record->air,
                "limbah"=>$record->limbah,
                "jalin"=>$record->jalin,
                "dralin"=>$record->dralin,
                "sampah"=>$record->sampah,
                "hidrant_apar"=>$record->hidrant_apar,
                "sekolah"=>$record->sekolah,
                "ibadah"=>$record->ibadah,
                "olga"=>$record->olga,
                "kmrsl"=>$record->kmrsl,
                "yandu"=>$record->yandu

                

            ); 
        }

        ## Response
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response; 
    }

    

    function getRumahKomersilId($id)
    {
        $query=$this->db->query("SELECT * FROM komersil,user,kecamatan,desa WHERE  user.user_id=komersil.user_id AND user.user_id=komersil.verifikator_id AND kecamatan.id_kec=komersil.id_kec AND desa.id_desa=komersil.id_desa AND id='$id'");
        return $query;
    }
    

    function updateRumahKomersil($data,$id)
    {

        $query = $this->db->update('komersil', $data, array('id'=> $id));
        return $query;
    }

    function idRumahTerkahir() {
        $query = $this->db->query('SELECT id FROM komersil ORDER BY id_rumah DESC LIMIT 1');
        return $query;
    }


    function insertRumahKomersil($data)
    {
        $query = $this->db->insert('komersil', $data);
        return $query;
    }

    function getRumahKomersilEksport()
    {
        $query=$this->db->query("SELECT kecamatan.nama_kecamatan,desa.nama_desa,komersil.dusun,(SELECT COUNT(*) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jml_komplek,
        (SELECT SUM(jumlah_rumah_keseluruhan) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jml_rumah,
        (SELECT SUM(sumur_gali+sumur_bor+pdam+airlainya) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as air,
        (SELECT SUM(limbah_septiktenk+limbah_ipal+limbah_lainnya) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as limbah,
        (SELECT SUM(aspal+beton+paving_blok+tanah) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as jalin,
        (SELECT SUM(drainase_beton+drainase_alami+wilayah_tergenang) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as dralin,
        (SELECT SUM(bak_sampah+tps3+sampah_lain) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as sampah,
         (SELECT SUM(hidrant_apar) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as hidrant_apar,
         (SELECT SUM(masjid+mushalla+gareja) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as ibadah,
         (SELECT SUM(paud+tk+sd+smu+tpa+mda+smp+sekolah_lain) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as sekolah,
          (SELECT SUM(lap_olah_raga) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as olga,
         (SELECT SUM(posyandu) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as yandu,
                 (SELECT SUM(ruko+toko) FROM komersil k WHERE k.id_kec=komersil.id_kec AND k.id_desa=komersil.id_desa ) as kmrsl
        FROM komersil, kecamatan, desa  WHERE  komersil.id_kec=kecamatan.id_kec AND komersil.id_desa=desa.id_desa AND verif=1
        ");
        return $query;
    }

    function getRumahKomersilRincianEksport()
    {
        $query=$this->db->query("SELECT *,(tk+paud) as tk_paud,(masjid+mushalla+gareja) as ibadah FROM komersil JOIN kecamatan ON(komersil.id_kec=kecamatan.id_kec) JOIN desa ON (komersil.id_desa=desa.id_desa) AND verif=1
        ");
        return $query;
    }

}