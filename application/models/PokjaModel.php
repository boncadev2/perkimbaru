<?php
class PokjaModel extends CI_Model {




    public function getDataPokja($limit = null, $offset = null)
    {
        if (!$limit && $offset) {
            $this->db->select("pokja.*,(SELECT GROUP_CONCAT(gambar) FROM gambar_pokja WHERE gambar_pokja.id_pokja=pokja.id_pokja ) as gambar ");
            $this->db->order_by("id_pokja", "desc");
            $query = $this->db->get('pokja');
        } else {
            $this->db->select("pokja.*,(SELECT GROUP_CONCAT(gambar) FROM gambar_pokja WHERE gambar_pokja.id_pokja=pokja.id_pokja ) as gambar ");
            $this->db->order_by("id_pokja", "desc");
            $query =  $this->db->get('pokja', $limit, $offset);
        }
        return $query;
    }

    function getDataPokjaCount()
    {
        $query=$this->db->get('pokja');
        return $query->num_rows();
    }

    function simpanPokja($data)
    {
        $query=$this->db->insert('pokja', $data);
        return $query;
    }


    function cariIdPokja()
    {
        $query=$this->db->query("SELECT * FROM pokja order by id_pokja DESC LIMIT 1");
        return $query;
    }

    
    function insertGambar($data)
    {
        $query=$this->db->insert('gambar_pokja', $data);
        return $query;
    }

    function pokjaEdit($id)
    {
        $query=$this->db->query("SELECT * FROM pokja WHERE id_pokja='$id'");
        return $query;
    }

    function updatePokja($data,$id)
    {
        $query = $this->db->update('pokja', $data, array('id_pokja'=> $id));
        return $query;
    }

    
    function hapusData($id) {
        $query = $this->db->delete('pokja', array('id_pokja'=> $id));
        return $query;
    }
    



}