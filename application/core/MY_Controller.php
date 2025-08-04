<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    protected function get_header_data($title = 'Dashboard')
    {
        return [
            'username' => $this->session->userdata('username'),
            'profile_photo' => base_url('assets/img/default-profile.png'),
            'level' => $this->session->userdata('level'),
            'title' => $title
        ];
    }
}
