<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Master Equipment Types Controller
 * Handles management of equipment type master data
 */
class Master_equipment_types extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Master_equipment_types_model');
        $this->load->helper('download');
    }

    public function index()
    {
        $data = $this->get_header_data('Master Equipment Types');
        $data['equipment_types'] = $this->Master_equipment_types_model->get_all();
        $this->load->view('master_equipment_types_view', $data);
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
            $this->Master_equipment_types_model->update($id, $data);
        } else {
            // Insert - check for duplicates
            if ($this->Master_equipment_types_model->check_duplicate($equipment_type_code)) {
                $this->session->set_flashdata('error', 'Equipment type code sudah ada!');
                redirect('master-equipment-types');
                return;
            }
            $this->Master_equipment_types_model->insert($data);
        }

        $this->session->set_flashdata('success', 'Equipment type berhasil disimpan!');
        redirect('master-equipment-types');
    }

    public function delete($id)
    {
        // Check if equipment type is being used
        if ($this->Master_equipment_types_model->is_being_used($id)) {
            $this->session->set_flashdata('error', 'Equipment type tidak dapat dihapus karena sedang digunakan!');
        } else {
            $this->Master_equipment_types_model->delete($id);
            $this->session->set_flashdata('success', 'Equipment type berhasil dihapus!');
        }
        redirect('master-equipment-types');
    }

    public function get($id)
    {
        $equipment_type = $this->Master_equipment_types_model->get_by_id($id);
        echo json_encode($equipment_type);
    }

    public function toggle_status($id)
    {
        $current_status = $this->Master_equipment_types_model->get_status($id);
        $new_status = $current_status ? 0 : 1;

        $this->Master_equipment_types_model->update($id, ['is_active' => $new_status]);

        $status_text = $new_status ? 'diaktifkan' : 'dinonaktifkan';
        $this->session->set_flashdata('success', "Equipment type berhasil {$status_text}!");
        redirect('master-equipment-types');
    }

    /**
     * API endpoints for equipment management
     */
    public function get_active_types()
    {
        $types = $this->Master_equipment_types_model->get_active_types();
        echo json_encode($types);
    }

    public function get_prefix($equipment_type_code)
    {
        $prefix = $this->Master_equipment_types_model->get_prefix_by_code($equipment_type_code);
        echo json_encode(['prefix' => $prefix]);
    }

    public function export_csv()
    {
        $equipment_types = $this->Master_equipment_types_model->get_all();

        $this->load->helper('download');

        $csv_content = "ID,Equipment Type Code,Equipment Type Name,Description,Prefix Code,Status,Created At\n";

        foreach ($equipment_types as $type) {
            $csv_content .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s\n",
                $type->id,
                $type->equipment_type_code,
                str_replace('"', '""', $type->equipment_type_name),
                str_replace('"', '""', $type->description),
                $type->prefix_code,
                $type->is_active ? 'Active' : 'Inactive',
                $type->created_at
            );
        }

        force_download('master_equipment_types_' . date('Y-m-d_H-i-s') . '.csv', $csv_content);
    }
}
