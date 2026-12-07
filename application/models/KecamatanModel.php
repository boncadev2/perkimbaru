<?php
class KecamatanModel extends CI_Model
{
    public function getKecamatan($keyword)
    {
        return $this->db->select('id_kec, nama_kecamatan')
            ->like('nama_kecamatan', is_string($keyword) ? $keyword : '')->get('kecamatan');
    }

    public function getDesa($keyword, $idKec)
    {
        return $this->db->select('id_desa, nama_desa')->where('id_kec', (int)$idKec)
            ->like('nama_desa', is_string($keyword) ? $keyword : '')->get('desa');
    }
}
