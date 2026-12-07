<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MenuAccess
{
    public function authorize()
    {
        $CI =& get_instance();
        $controller = strtolower($CI->router->fetch_class());
        $method = strtolower($CI->router->fetch_method());

        if (in_array($controller, ['faq', 'privacy', 'login', 'kecamatan'], true)
            || ($controller === 'web' && in_array($method, ['index', 'getdatadashboard'], true))) {
            return;
        }
        $CI->config->load('menu_routes');
        $publicRoutes = $CI->config->item('public_menu_routes') ?? [];
        if (!$CI->session->userdata('isLogin')
            && in_array($method, $publicRoutes[$controller] ?? [], true)
            && in_array($CI->input->method(true), ['GET', 'HEAD', 'POST'], true)) {
            return;
        }

        $userId = $CI->session->userdata('userid');
        if (!$CI->session->userdata('isLogin') || !$userId
            || !$CI->db->where('user_id', $userId)->where('is_active', 1)->count_all_results('user')) {
            if ($CI->input->is_ajax_request()) {
                show_error('Silakan masuk terlebih dahulu.', 401);
            }
            redirect('login');
            return;
        }
        if ($controller === 'user' && $method === 'getprofil') {
            return;
        }

        $routes = $CI->config->item('menu_routes');
        foreach ($routes[$controller] ?? [] as $group) {
            $menu = array_shift($group);
            foreach ($group as $action => $methods) {
                if (!in_array($method, explode(' ', strtolower($methods)), true)) {
                    continue;
                }
                $this->requireAccess($CI, $controller, $method, $menu, $action);
                return;
            }
        }

        show_404();
    }

    private function requireAccess($CI, $controller, $method, $menu, $action)
    {
        if (in_array($action, ['create', 'update', 'record', 'upload'], true)
            && $CI->input->method(true) !== 'POST') {
            $CI->output->set_header('Allow: POST');
            show_error('Permintaan perubahan harus menggunakan POST.', 405);
        }

        $menu = $this->resolveMenu($CI, $controller, $method, $menu);
        if ($action === 'upload') {
            $allowed = cekAkses($menu, 'is_create') || cekAkses($menu, 'is_update');
        } elseif ($action === 'record') {
            $allowed = cekAkses($menu, 'is_view');
        } else {
            $allowed = cekAkses($menu, 'is_' . str_replace('_form', '', $action));
        }

        if (!$allowed) {
            show_error('Anda tidak memiliki hak akses untuk menu atau tindakan ini.', 403);
        }
    }

    private function resolveMenu($CI, $controller, $method, $menu)
    {
        if ($controller === 'swadaya' && in_array($method, ['postswadayapb', 'updaterumahpembangunanbaru'], true)) {
            $jenis = $CI->input->post('idJenisSwadaya');
            if ($method === 'updaterumahpembangunanbaru') {
                $id = $CI->input->post('idData');
                $row = is_scalar($id) ? $CI->db->select('jenis')->where('id_detail', $id)->get('swadaya')->row() : null;
                $jenis = $row->jenis ?? null;
            }

            $menus = [
                'pembangunan baru' => 20,
                'peningkatan kualitas' => 21
            ];
            return is_string($jenis) ? ($menus[strtolower(trim($jenis))] ?? []) : [];
        }
        if ($controller === 'rumahtradisional') {
            if ($method === 'cetaktradisionalpdf') {
                $variant = strtolower((string)$CI->uri->rsegment(3));
                return ['all' => 10, 'lontiok' => 11, 'pabung' => [12, 16]][$variant] ?? [];
            }
            if (in_array($method, ['getrumahlontiokid', 'getrumahpabungid', 'cetak', 'updaterumahtradisional'], true)) {
                $id = $method === 'updaterumahtradisional' ? $CI->input->post('idData') : $CI->uri->rsegment(3);
                $row = $this->findRecord($CI, 'tradisional', 'id', $id);
                $typeMenu = $this->traditionalMenu($row->jenis);
                if ($method === 'updaterumahtradisional') {
                    $target = $this->traditionalMenu($CI->input->post('idJenisRumah'));
                    if (!cekAkses($target, 'is_update')) {
                        show_error('Anda tidak memiliki izin ubah untuk jenis rumah tujuan.', 403);
                    }
                    return $typeMenu;
                }
                // The overall traditional housing recap legitimately links to individual records.
                return array_merge([10], (array)$typeMenu);
            }
            if ($method === 'postrumahtradisional') {
                return $this->traditionalMenu($CI->input->post('idJenisRumah'));
            }
        }
        if ($controller === 'rumahterdampakbencana'
            && in_array($method, ['getrumahterdampakbencanaid', 'cetakpdf', 'updateterdampakbencana'], true)) {
            $id = $method === 'updateterdampakbencana' ? $CI->input->post('idData') : $CI->uri->rsegment(3);
            $row = $this->findRecord($CI, 'rumah_bencana', $method === 'cetakpdf' ? 'id_rumah' : 'id_bencana', $id);
            return $row->status_pelayanan === 'Terlayani' ? 28 : 27;
        }
        return $menu;
    }
    private function traditionalMenu($jenis)
    {
        switch (strtolower(is_string($jenis) ? trim($jenis) : '')) {
            case 'lontiok':
                return 11;
            case 'pabung 5':
                return [12, 16];
            case '':
                return [];
            default:
                return 10;
        }
    }

    private function findRecord($CI, $table, $key, $id)
    {
        $row = is_scalar($id) && ctype_digit((string)$id)
            ? $CI->db->where($key, $id)->get($table)->row() : null;
        if (!$row) {
            show_404();
        }
        return $row;
    }

}
