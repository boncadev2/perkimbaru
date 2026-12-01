<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol']  = 'smtp';
$config['smtp_host'] = 'smtp.gmail.com';
$config['smtp_port'] = 587;
$config['smtp_user'] = 'bonca.dev2@gmail.com';
$config['smtp_pass'] = ''; // Ganti dengan app password
// $config['smtp_pass'] = 'jqno xvsw mmnb liva'; // Ganti dengan app password
$config['mailtype']  = 'html';
$config['charset']   = 'utf-8';
$config['smtp_crypto'] = 'tls'; // atau ssl untuk port 465
$config['newline'] = "\r\n";
