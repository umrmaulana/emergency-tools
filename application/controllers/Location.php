<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Location extends MY_Controller
{
    public function index()
    {
        $data = $this->get_header_data('Location');
        $this->load->view('location_view', $data);
    }
}
