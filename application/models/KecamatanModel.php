<?php
class KecamatanModel extends CI_Model {


    function getKecamatan($keyword)
    {
        $query = $this->db->query("SELECT  id_kec,nama_kecamatan FROM kecamatan WHERE nama_kecamatan LIKE '%$keyword%' ");
        return $query;
    }

    function getDesa($keyword,$idKec)
    {
        $query = $this->db->query("SELECT  id_desa,nama_desa FROM desa WHERE nama_desa LIKE '%$keyword%' AND id_kec='$idKec'");
        return $query;
    }

}