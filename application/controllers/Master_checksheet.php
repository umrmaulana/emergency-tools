<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_checksheet extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Checksheet_model');
        $this->load->model('Equipment_model');
    }

    public function index()
    {
        $data = $this->get_header_data('Master Checksheet');
        $data['checksheets'] = $this->Checksheet_model->get_all();
        $data['equipment_codes'] = $this->Equipment_model->get_unique_equipment_codes();
        $data['equipment_types'] = $this->Equipment_model->get_equipment_types();
        $this->load->view('master_checksheet_view', $data);
    }

    public function save()
    {
        $id = $this->input->post('id');
        $data = [
            'type_code' => $this->input->post('type_code'),
            'order_number' => $this->input->post('order_number'),
            'item_name' => $this->input->post('item_name'),
            'standar_condition' => $this->input->post('standar_condition'),
            'standar_picture_url' => $this->input->post('standar_picture_url')
        ];

        if ($id) {
            // Update
            $this->Checksheet_model->update($id, $data);
        } else {
            // Insert
            $this->Checksheet_model->insert($data);
        }

        redirect('master-checksheet');
    }

    public function delete($id)
    {
        $this->Checksheet_model->delete($id);
        redirect('master-checksheet');
    }

    public function get($id)
    {
        $checksheet = $this->Checksheet_model->get_by_id($id);
        header('Content-Type: application/json');
        echo json_encode($checksheet);
    }

    public function get_equipment_by_code($equipment_type)
    {
        $equipments = $this->Equipment_model->get_equipment_by_code($equipment_type);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'equipments' => $equipments
        ]);
    }
}
