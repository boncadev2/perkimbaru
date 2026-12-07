<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'smtp';
$config['smtp_host'] = getenv('PERKIM_SMTP_HOST') ?: '';
$config['smtp_port'] = (int)(getenv('PERKIM_SMTP_PORT') ?: 587);
$config['smtp_user'] = getenv('PERKIM_SMTP_USER') ?: '';
$config['smtp_pass'] = getenv('PERKIM_SMTP_PASS') ?: '';
$config['smtp_crypto'] = getenv('PERKIM_SMTP_CRYPTO') ?: 'tls';
$config['mailtype'] = 'html';
$config['charset'] = 'utf-8';
$config['crlf'] = "\r\n";
$config['newline'] = "\r\n";
