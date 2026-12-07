<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function render_public_housing_summary($title, $table, array $filters)
{
    $CI =& get_instance();
    $rows = $CI->db->select('k.nama_kecamatan, d.nama_desa, COUNT(*) AS jumlah')
        ->from($table . ' r')
        ->join('kecamatan k', 'r.id_kec = k.id_kec')
        ->join('desa d', 'r.id_desa = d.id_desa')
        ->where(['r.verif' => 1] + $filters)
        ->group_by(['k.id_kec', 'd.id_desa', 'k.nama_kecamatan', 'd.nama_desa'])
        ->order_by('k.nama_kecamatan')->order_by('d.nama_desa')->get()->result();
    $data = ['title' => $title, 'rows' => $rows, 'user' => []];

    $CI->load->view('_partials/header');
    $CI->load->view('_partials/navbar', $data);
    $CI->load->view('_partials/sidebar', $data);
    $CI->load->view('web/rekap_per_wilayah', $data);
    $CI->load->view('_partials/footer');
}
