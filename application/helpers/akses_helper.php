<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function roleAkun($userId)
{
    if (!$userId) {
        return [];
    }

    $CI =& get_instance();
    return $CI->db->distinct()->select('r.id, r.role_name')->from('user_roles ur')
        ->join('roles r', 'r.id = ur.role_id')
        ->where('ur.user_id', $userId)->order_by('r.id')->get()->result();
}

function cekAkses($menuId, $field)
{
    if ($field === 'is_delete') {
        $field = 'is_update';
    }
    if (!in_array($field, ['is_view', 'is_create', 'is_update'], true)) {
        return false;
    }

    $CI =& get_instance();
    $userId = $CI->session->userdata('userid');
    if (!$userId || !$CI->session->userdata('isLogin')) {
        return false;
    }

    static $permissions = [];
    if (!isset($permissions[$userId])) {
        $permissions[$userId] = [];
        $rows = $CI->db->select('ma.menu_id, MAX(ma.is_view = 1) AS is_view, MAX(ma.is_create = 1) AS is_create, MAX(ma.is_update = 1) AS is_update', false)
            ->from('user_roles ur')->join('roles r', 'r.id = ur.role_id')
            ->join('menu_access ma', 'ma.role_id = ur.role_id')->join('menus m', 'm.id = ma.menu_id')
            ->join('user u', 'u.user_id = ur.user_id')
            ->where('ur.user_id', $userId)->where('u.is_active', 1)->where('m.is_active', 1)->group_by('ma.menu_id')->get()->result_array();
        foreach ($rows as $row) {
            // Create and Update also allow opening the menu and its forms.
            $row['is_view'] = $row['is_view'] || $row['is_create'] || $row['is_update'];
            $permissions[$userId][(int)$row['menu_id']] = $row;
        }
    }

    foreach ((array)$menuId as $id) {
        if (!empty($permissions[$userId][(int)$id][$field])) {
            return true;
        }
    }
    return false;
}
