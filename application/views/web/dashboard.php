<?php
$dashboardRequireLogin = false;
$dashboardDataUrl = base_url('web/getDataDashboard');
$dashboardUserName = $this->session->userdata('username') ?: 'Pengunjung';

include APPPATH . 'views/admin/dashboard.php';
