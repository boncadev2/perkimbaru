<?php
class PerizinanModel extends CI_Model {


    public function getDataPerizinan($limit = null, $offset = null)
    {
        if (!$limit && $offset) {
            $this->db->select("*");
            $this->db->order_by("id_perizinan", "desc");
            $query = $this->db->get('perizinan');
        } else {
            $this->db->select("*");
            $this->db->order_by("id_perizinan", "desc");
            $query =  $this->db->get('perizinan', $limit, $offset);
        }
        return $query;
    }

    function getDataPerizinanCount()
    {
        $query=$this->db->get('perizinan');
        return $query->num_rows();
    }

    function simpanPerizinan($data)
    {
        $query=$this->db->insert('perizinan', $data);
        return $query;
    }


    function getperizinanaid($id)
    {
        $query=$this->db->query("SELECT * FROM perizinan WHERE id_perizinan= '$id'");
        return $query;
    }

    function updatePerizinanData($data,$id)
    {
        $query = $this->db->update('perizinan', $data, array('id_perizinan'=> $id));
        return $query;
    }

    function hapusPerizinanData($id) {
        $query = $this->db->delete('perizinan', array('id_perizinan'=> $id));
        return $query;
    }

    function getdataInformasi()
    {
        $query=$this->db->query("SELECT * FROM gambar_izin");
        return $query;
    }

    function insertGambar($data)
    {
        $query = $this->db->insert('gambar_izin', $data);
        return $query;
    }

    



    //bank data
    function getBankData()
    {
        $query=$this->db->query('SELECT * FROM bank_data ORDER BY id_bank ASC');
        return $query;
    }

    function simpanBankData($data)
    {
        $query=$this->db->insert('bank_data', $data);
        return $query;
    }


    function getBankDataId($id)
    {
        $query=$this->db->query("SELECT * FROM bank_data WHERE id_bank  = '$id'");
        return $query;
    }

    function updateBankData($data,$id)
    {
        $query = $this->db->update('bank_data', $data, array('id_bank'=> $id));
        return $query;
    }

    function hapusBankData($id) {
        $query = $this->db->delete('bank_data', array('id_bank'=> $id));
        return $query;
    }

    



}