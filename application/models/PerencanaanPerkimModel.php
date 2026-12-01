<?php
class perencanaanPerkimModel extends CI_Model {


    function getDataPerencanaan()
    {
        $query=$this->db->query('SELECT pp.*,(SELECT GROUP_CONCAT(nama_berkas) FROM lampiran_perencanaan lp WHERE lp.id_perencanaan=pp.id_perencanaan) AS lampiranall FROM perencanaan_perkim pp');
        return $query;
    }

    function simpanPerencanaan($data)
    {
        $query=$this->db->insert('perencanaan_perkim', $data);
        return $query;
    }

    function getIdPerencanaan()
    {
        $query = $this->db->query('SELECT id_perencanaan FROM perencanaan_perkim ORDER BY id_perencanaan DESC LIMIT 1');
        return $query;
    }

    function simpanPerencanaanberkas($data2)
    {
        $query=$this->db->insert('lampiran_perencanaan', $data2);
        return $query;
    }
    


    function getDataPerencanaanId($id)
    {
        $query=$this->db->query("SELECT * FROM perencanaan_perkim WHERE id_perencanaan= '$id'");
        return $query;
    }

    function getpolygon($id)
    {
        $query=$this->db->query("SELECT * FROM perencanaan_perkim WHERE id_perencanaan='$id'");
        return $query;
    }

    
    
    function getDataPerencanaanJenis($jenis)
    {
        $query=$this->db->query("SELECT pp.*,(SELECT GROUP_CONCAT(nama_berkas) FROM lampiran_perencanaan lp WHERE lp.id_perencanaan=pp.id_perencanaan) AS lampiranall FROM perencanaan_perkim pp WHERE pp.jenis_dokumen= '$jenis'");
        return $query;
    }
    
    function updatephotoperencanaan($datafoto,$idnnya)
    {

        $query = $this->db->update('perencanaan_perkim', $datafoto, array('id_perencanaan'=> $idnnya));
        return $query;
    }


    function getPerencanaanLampiran($id)
    {

        $query=$this->db->query("SELECT * FROM lampiran_perencanaan WHERE id_perencanaan= '$id'");
        return $query;
    }


    
    function updatePerencanaan($data,$id)
    {
        $query = $this->db->update('perencanaan_perkim', $data, array('id_perencanaan'=> $id));
        return $query;
    }


    function hapusLampiran($id) {
        $query = $this->db->delete('lampiran_perencanaan', array('id'=> $id));
        return $query;
    }


    function hapusData($id) {
        $query = $this->db->delete('perencanaan_perkim', array('id_perencanaan'=> $id));
        return $query;
    }





}