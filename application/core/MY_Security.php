<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Security extends CI_Security
{
    public function csrf_verify()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $field = $this->get_csrf_token_name();
            $header = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (!isset($_POST[$field]) && is_string($header) && preg_match('/^[a-f0-9]{32}$/D', $header)) {
                $_POST[$field] = $header;
            }
        }
        return parent::csrf_verify();
    }
}
