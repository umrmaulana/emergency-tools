<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends MY_Controller
{
    public function index()
    {
        $data = $this->get_header_data('Report');
        $this->load->view('report_view', $data);
    }
}
