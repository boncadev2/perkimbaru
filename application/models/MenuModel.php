<?php

class menuModel extends CI_Model
{

    private function getParentMenus($parentId, &$parents = [])
    {
        if (!$parentId || $parentId == 0) {
            return;
        }

        $menu = $this->db
            ->where('id', $parentId)
            ->where('is_active', 1)
            ->get('menus')
            ->row();

        if ($menu) {

            // Hindari duplicate parent
            if (!isset($parents[$menu->id])) {
                $parents[$menu->id] = $menu;
            }

            // Ambil parent di atasnya lagi
            if ($menu->parent_id != 0) {
                $this->getParentMenus($menu->parent_id, $parents);
            }
        }
    }

    public function getMenuByUser($user_id)
    {
        // Menu yang dimiliki role user
        $menus = $this->db
            ->distinct()
            ->select('m.*')
            ->from('menus m')
            ->join('menu_access ma', 'ma.menu_id = m.id')
            ->join('user_roles ur', 'ur.role_id = ma.role_id')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('ur.user_id', $user_id)
            ->where('m.is_active', 1)
            ->group_start()
                ->where('ma.is_view', 1)
                ->or_where('ma.is_create', 1)
                ->or_where('ma.is_update', 1)
            ->group_end()
            ->order_by('m.parent_id', 'ASC')
            ->order_by('m.urutan', 'ASC')
            ->get()
            ->result();

        // Cari parent-parent menu
        $parents = [];

        foreach ($menus as $menu) {
            if ($menu->parent_id != 0) {
                $this->getParentMenus($menu->parent_id, $parents);
            }
        }

        // Gabungkan menu user + parent
        $allMenus = array_merge($menus, array_values($parents));

        // Hilangkan duplicate berdasarkan id
        $uniqueMenus = [];

        foreach ($allMenus as $menu) {
            $uniqueMenus[$menu->id] = $menu;
        }

        $allMenus = array_values($uniqueMenus);

        // Urutkan kembali
        usort($allMenus, function ($a, $b) {

            if ($a->parent_id == $b->parent_id) {
                return $a->urutan <=> $b->urutan;
            }

            return $a->parent_id <=> $b->parent_id;
        });

        return $allMenus;
    }

    public function getMenuByRole($role_id)
    {
        return $this->db
            ->select('
                r.id,
                r.role_name,
                GROUP_CONCAT(m.id ORDER BY m.id SEPARATOR ", ") AS id_menus
            ')
            ->from('roles r')
            ->join('menu_access ma', 'ma.role_id = r.id', 'left')
            ->join('menus m', 'm.id = ma.menu_id', 'left')
            ->where('r.id', $role_id)
            ->group_by('r.id, r.role_name')
            ->get()
            ->row_array();
    }

        public function updateMenuAccess()
    {
        $roleId = $this->input->post('role_id');
        $menuIds = $this->input->post('menu_id');

        foreach ($menuIds as $menuId) {

            $data = [
                'is_view'   => isset($_POST['is_view'][$menuId]) ? 1 : 0,
                'is_create' => isset($_POST['is_create'][$menuId]) ? 1 : 0,
                'is_update' => isset($_POST['is_update'][$menuId]) ? 1 : 0,
            ];

            $this->db
                ->where('role_id', $roleId)
                ->where('menu_id', $menuId)
                ->update('menu_access', $data);
        }

        echo json_encode([
            'success' => true
        ]);
    }
}
