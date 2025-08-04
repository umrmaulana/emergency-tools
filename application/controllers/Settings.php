<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends MY_Controller
{
    public function index()
    {
        $data = $this->get_header_data('Settings');
        $this->load->view('settings_view', $data);
    }
}
