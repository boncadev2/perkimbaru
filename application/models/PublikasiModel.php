<?php
class PublikasiModel extends CI_Model {


    function getDataPublikasi()
    {
        $query=$this->db->query('SELECT * FROM publikasi ORDER BY id_publikasi DESC');
        return $query;
    }

    function simpanPublikasi($data)
    {
        $query=$this->db->insert('publikasi', $data);
        return $query;
    }


    function getPublikasiId($id)
    {
        $query=$this->db->query("SELECT * FROM publikasi WHERE id_publikasi= '$id'");
        return $query;
    }

    function updatePublikasiData($data,$id)
    {
        $query = $this->db->update('publikasi', $data, array('id_publikasi'=> $id));
        return $query;
    }

    function hapusPublikasiData($id) {
        $query = $this->db->delete('publikasi', array('id_publikasi'=> $id));
        return $query;
    }
    



}