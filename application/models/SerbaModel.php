<?php
class SerbaModel extends CI_Model {




    public function getDataPokja($limit = null, $offset = null)
    {
        if (!$limit && $offset) {
            $this->db->select("serba.*,(SELECT GROUP_CONCAT(gambar) FROM gambar_serba WHERE gambar_serba.id_serba=serba.id_serba ) as gambar ");
            $this->db->order_by("id_serba", "desc");
            $query = $this->db->get('serba');
        } else {
            $this->db->select("serba.*,(SELECT GROUP_CONCAT(gambar) FROM gambar_serba WHERE gambar_serba.id_serba=serba.id_serba ) as gambar ");
            $this->db->order_by("id_serba", "desc");
            $query =  $this->db->get('serba', $limit, $offset);
        }
        return $query;
    }

    function getDataPokjaCount()
    {
        $query=$this->db->get('serba');
        return $query->num_rows();
    }

    function simpanPokja($data)
    {
        $query=$this->db->insert('serba', $data);
        return $query;
    }


    function cariIdPokja()
    {
        $query=$this->db->query("SELECT * FROM serba order by id_serba DESC LIMIT 1");
        return $query;
    }

    
    function insertGambar($data)
    {
        $query=$this->db->insert('gambar_serba', $data);
        return $query;
    }

    function serbaEdit($id)
    {
        $query=$this->db->query("SELECT * FROM serba WHERE id_serba='$id'");
        return $query;
    }

    function updatePokja($data,$id)
    {
        $query = $this->db->update('serba', $data, array('id_serba'=> $id));
        return $query;
    }

    
    function hapusData($id) {
        $query = $this->db->delete('serba', array('id_serba'=> $id));
        return $query;
    }
    



}