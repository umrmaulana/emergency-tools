<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Equipments Controller (formerly Master Equipment Types)
 * Handles management of equipment type master data
 */
class Equipments extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipments_model');
        $this->load->helper('download');
        $this->load->database();
    }

    public function index()
    {
        $data = $this->get_header_data('Equipments');
        $data['equipment_types'] = $this->Equipments_model->get_all();
        $this->load->view('equipments_view', $data);
    }

    public function save()
    {
        $id = $this->input->post('id');
        $equipment_type_code = strtoupper($this->input->post('equipment_type_code'));

        $data = [
            'equipment_type_code' => $equipment_type_code,
            'equipment_type_name' => $this->input->post('equipment_type_name'),
            'description' => $this->input->post('description'),
            'prefix_code' => $this->input->post('prefix_code') ?: $equipment_type_code,
            'is_active' => $this->input->post('is_active') ?: 1
        ];

        if ($id) {
            // Update
            $this->Equipments_model->update($id, $data);
        } else {
            // Insert - check for duplicates
            if ($this->Equipments_model->check_duplicate($equipment_type_code)) {
                $this->session->set_flashdata('error', 'Equipment type code sudah ada!');
                redirect('equipments');
                return;
            }
            $this->Equipments_model->insert($data);
        }

        $this->session->set_flashdata('success', 'Equipment type berhasil disimpan!');
        redirect('equipments');
    }

    public function get($id)
    {
        $equipment_type = $this->Equipments_model->get_by_id($id);
        if ($equipment_type) {
            header('Content-Type: application/json');
            echo json_encode($equipment_type);
        } else {
            show_404();
        }
    }

    public function delete($id)
    {
        // Check if equipment type is being used
        $this->db->where('equipment_type_id', $id);
        $usage_count = $this->db->count_all_results('TM_master_equipment');

        if ($usage_count > 0) {
            $this->session->set_flashdata('error', 'Equipment type tidak dapat dihapus karena masih digunakan oleh ' . $usage_count . ' master equipment!');
        } else {
            if ($this->Equipments_model->delete($id)) {
                $this->session->set_flashdata('success', 'Equipment type berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus equipment type!');
            }
        }
        redirect('equipments');
    }
}
