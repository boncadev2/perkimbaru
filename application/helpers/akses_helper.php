<?php

function cekAkses($menuId, $field)
{
    $CI =& get_instance();

    $roleId = $CI->session->userdata('role_id');

    return $CI->db
        ->where('role_id', $roleId)
        ->where('menu_id', $menuId)
        ->where($field, 1)
        ->count_all_results('menu_access') > 0;

        
        
}
