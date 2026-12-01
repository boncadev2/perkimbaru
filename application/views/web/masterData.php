<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Keep the public and authenticated master-data screens visually consistent.
$this->load->view('admin/masterdata', isset($summary) ? ['summary' => $summary] : []);
