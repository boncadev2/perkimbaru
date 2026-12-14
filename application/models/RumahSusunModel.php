<?php
class RumahSusunModel extends CI_Model {

    function getDataRumahSusun($postData)
    {
        $response = array();

        ## Read value
        $draw = (int) ($postData['draw'] ?? 0);
        $start = max(0, (int) ($postData['start'] ?? 0));
        $rowperpage = (int) ($postData['length'] ?? 20);
        $rowperpage = $rowperpage > 0 ? min($rowperpage, 100) : 20;
        $columnIndex = (int) ($postData['order'][0]['column'] ?? 1);
        $columnSortOrder = strtolower($postData['order'][0]['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $searchValue = trim($postData['search']['value'] ?? '');
        $sortableColumns = array('foto1', 'nama_lembaga', 'pengguna', 'alamat', 'jenis_rusun', 'jumlah_lantai', 'jumlah_kamar', 'kapasitas', 'biaya_pembangunan', 'tahun_bangun', 'serah_terima', 'susun.id');
        $columnName = $sortableColumns[$columnIndex] ?? 'nama_lembaga';

        $applyBaseQuery = function () {
            $this->db->from('susun');
            $this->db->join('kecamatan', 'susun.id_kec = kecamatan.id_kec');
            $this->db->join('desa', 'susun.id_desa = desa.id_desa');
            $this->db->where('susun.verif', 1);
        };
        $applySearch = function () use ($searchValue) {
            if ($searchValue === '') {
                return;
            }

            $this->db->group_start()
                ->like('susun.nama_lembaga', $searchValue)
                ->or_like('susun.pengguna', $searchValue)
                ->or_like('susun.alamat', $searchValue)
                ->or_like('susun.jenis_rusun', $searchValue)
                ->or_like('susun.tahun_bangun', $searchValue)
                ->group_end();
        };

        $this->db->select('COUNT(*) AS allcount');
        $applyBaseQuery();
        $totalRecords = (int) $this->db->get()->row()->allcount;

        $this->db->select('COUNT(*) AS allcount');
        $applyBaseQuery();
        $applySearch();
        $totalRecordwithFilter = (int) $this->db->get()->row()->allcount;

        $this->db->select('susun.*');
        $applyBaseQuery();
        $applySearch();
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowperpage, $start);
        $records = $this->db->get()->result();

        $data = array();
        foreach($records as $record ){
            $filename = trim((string) $record->foto1);
            $photoUrl = $filename !== ''
                ? base_url('apigis/images/' . rawurlencode($filename))
                : base_url('assets/img/rumah/noimage.jpeg');

            $data[] = array( 
                "foto1"=>'<img class="rumah-susun-photo" src="'.html_escape($photoUrl).'" width="360" height="240" loading="lazy" alt="Foto rumah susun">',
                "nama_lembaga"=>$record->nama_lembaga,
                "pengguna"=>$record->pengguna,
                "alamat"=>$record->alamat,
                "jenis_rusun"=>$record->jenis_rusun,
                "jumlah_lantai"=>$record->jumlah_lantai,
                "jumlah_kamar"=>$record->jumlah_kamar,
                "kapasitas"=>$record->kapasitas,
                "biaya_pembangunan"=>number_format($record->biaya_pembangunan,0, ',', '.'),
                "tahun_bangun"=>$record->tahun_bangun,
                "serah_terima"=>$record->serah_terima,
                "id" =>$record->id
            ); 
        }

        ## Response
        $response = array(
            "draw" => $draw,
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response; 
    }

    
    function getRumahSusunId($id)
    {
        $query=$this->db->query("SELECT *,(SELECT username FROM user u WHEre u.user_id=susun.user_id) as surveyor FROM susun,kecamatan,desa WHERE kecamatan.id_kec=susun.id_kec AND desa.id_desa=susun.id_desa AND id='$id'");
        return $query;
    }
    

    function updateRumahSusun($data,$id)
    {

        $query = $this->db->update('susun', $data, array('id'=> $id));
        return $query;
    }


    
    function idRumahTerkahir() {
        $query = $this->db->query('SELECT id FROM susun ORDER BY id_rumah DESC LIMIT 1');
        return $query;
    }


    function insertRumahSusun($data)
    {
        $query = $this->db->insert('susun', $data);
        return $query;
    }

    function getRumaSusunExport()
    {
        $query=$this->db->query("SELECT * FROM susun JOIN kecamatan ON(susun.id_kec=kecamatan.id_kec) JOIN desa ON (susun.id_desa=desa.id_desa) AND verif=1");
        return $query;
    }

    

}
