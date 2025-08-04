<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipment_model');
    }

    public function index()
    {
        $data = $this->get_header_data('Dashboard');

        // Get equipment summary by type
        $data['equipment_summary'] = $this->Equipment_model->get_summary_by_type();

        // Get monthly inspection data for charts
        $data['monthly_inspection_data'] = $this->Equipment_model->get_monthly_inspection_data();

        // Get inspection statistics
        $data['inspection_stats'] = $this->Equipment_model->get_inspection_stats();

        // Get target vs actual data
        $data['target_data'] = $this->Equipment_model->get_inspection_target_data();

        $this->load->view('dashboard_view', $data);
    }

    /**
     * AJAX endpoint to get chart data
     */
    public function get_chart_data()
    {
        $type = $this->input->get('type');

        if ($type === 'monthly') {
            $data = $this->Equipment_model->get_monthly_inspection_data();
            echo json_encode($data);
        } elseif ($type === 'stats') {
            $data = $this->Equipment_model->get_inspection_stats();
            echo json_encode($data);
        } elseif ($type === 'target') {
            $data = $this->Equipment_model->get_inspection_target_data();
            echo json_encode($data);
        } else {
            echo json_encode(['error' => 'Invalid type']);
        }
    }
}