<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function get_role_name()
{
    $CI =& get_instance();
    $roles = roleAkun($CI->session->userdata('userid'));
    return $roles ? implode(', ', array_column($roles, 'role_name')) : '-';
}
