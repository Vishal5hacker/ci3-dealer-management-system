<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Form_validation extends CI_Form_validation
{

    public function alpha_spaces($str)
    {
        if (preg_match('/^[a-zA-Z\s]+$/', $str)) {
            return TRUE;
        } else {
            $this->set_message('alpha_spaces', 'The {field} may only contain letters and spaces.');
            return FALSE;
        }
    }
}
