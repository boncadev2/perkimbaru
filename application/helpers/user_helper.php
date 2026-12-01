<?php

function get_role_name()
{

    $CI =& get_instance();

    $roleId = $CI->session->userdata('role_id');

    $query = $CI->db->from('roles')
        ->where('id', $roleId)
        ->get()
        ->row();

    return $query ? $query->role_name : '-';

}
