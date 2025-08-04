<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Master Equipment Controller
 * Handles equipment management including QR code generation
 */
class Master_equipment extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipment_model');
        $this->load->helper('download');
    }

    public function index()
    {
        $data = $this->get_header_data('Master Equipment');
        $data['equipments'] = $this->Equipment_model->get_all();
        $data['locations'] = $this->Equipment_model->get_locations();
        $data['equipment_types'] = $this->Equipment_model->get_equipment_types();
        $data['equipment_names'] = $this->Equipment_model->get_equipment_names();
        $this->load->view('master_equipment_view', $data);
    }

    public function save()
    {
        $id = $this->input->post('id');
        $equipment_type_code = $this->input->post('equipment_type');

        // Get equipment type ID from equipments table (new structure)
        $this->db->select('id');
        $this->db->from('TM_equipments');
        $this->db->where('equipment_type_code', strtoupper($equipment_type_code));
        $this->db->where('is_active', 1);
        $master_type = $this->db->get()->row();

        if (!$master_type) {
            echo json_encode(['success' => false, 'error' => 'Equipment type tidak ditemukan']);
            return;
        }

        // Generate equipment_code if not provided
        $equipment_code = $this->input->post('equipment_code');
        if (empty($equipment_code)) {
            $equipment_code = $this->Equipment_model->generate_next_code($equipment_type_code);
        }

        // Generate QR code if not provided
        $qrcode = $this->input->post('qrcode');
        if (empty($qrcode) && !empty($equipment_code)) {
            $qrcode = $this->Equipment_model->generate_qrcode($equipment_code);
        }

        $data = [
            'equipment_code' => $equipment_code,
            'equipment_type' => strtoupper($equipment_type_code), // Keep for compatibility
            'equipment_type_id' => $master_type->id, // New foreign key
            'desc' => $this->input->post('desc'),
            'name' => $this->input->post('desc'), // Use desc as name for backward compatibility
            'qrcode' => $qrcode,
            'location_id' => $this->input->post('location_id'),
            'last_check_date' => $this->input->post('last_check_date'),
            'status' => $this->input->post('status') ?: 'Active'
        ];

        if ($id) {
            // Update
            $this->Equipment_model->update($id, $data);
        } else {
            // Insert
            $this->Equipment_model->insert($data);
        }

        redirect('master-equipment');
    }

    public function delete($id)
    {
        $this->Equipment_model->delete($id);
        redirect('master-equipment');
    }

    public function get($id)
    {
        $equipment = $this->Equipment_model->get_by_id($id);
        echo json_encode($equipment);
    }

    public function get_by_code($equipment_type)
    {
        $equipments = $this->Equipment_model->get_equipment_by_code($equipment_type);
        echo json_encode($equipments);
    }

    public function get_by_equipment_type($equipment_type)
    {
        $equipments = $this->Equipment_model->get_by_equipment_type($equipment_type);
        echo json_encode($equipments);
    }

    public function get_by_equipment_code($equipment_code)
    {
        $equipment = $this->Equipment_model->get_by_equipment_code($equipment_code);
        echo json_encode($equipment);
    }

    /**
     * Generate equipment code based on equipment type
     */
    public function generate_code()
    {
        $equipment_type = $this->input->post('equipment_type');
        if ($equipment_type) {
            $code = $this->Equipment_model->generate_next_code($equipment_type);
            $description = $this->Equipment_model->get_equipment_description($equipment_type);
            echo json_encode([
                'success' => true,
                'equipment_code' => $code,
                'description' => $description
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Equipment type is required']);
        }
    }

    /**
     * Generate QR code string and image for equipment
     */
    public function generate_qrcode()
    {
        $equipment_code = $this->input->post('equipment_code');
        if ($equipment_code) {
            // Generate QR code string
            $qrcode = $this->Equipment_model->generate_qrcode($equipment_code);

            // Generate QR code image file
            $qrcode_image_path = $this->Equipment_model->generate_qrcode_image($equipment_code);

            echo json_encode([
                'success' => true,
                'qrcode' => $qrcode,
                'qrcode_image' => base_url($qrcode_image_path)
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Equipment code is required']);
        }
    }

    /**
     * Generate QR code image file only
     */
    public function generate_qrcode_image()
    {
        $equipment_code = $this->input->post('equipment_code');
        if ($equipment_code) {
            $qrcode_image_path = $this->Equipment_model->generate_qrcode_image($equipment_code);

            if ($qrcode_image_path) {
                echo json_encode([
                    'success' => true,
                    'qrcode_image' => base_url($qrcode_image_path),
                    'message' => 'QR code image generated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'Failed to generate QR code image'
                ]);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Equipment code is required']);
        }
    }

    /**
     * Download QR code image file
     */
    public function download_qrcode($equipment_code)
    {
        // Check if QR code image exists
        $qrcode_image_path = $this->Equipment_model->get_qrcode_image_path($equipment_code);

        // Generate if not exists
        if (!$qrcode_image_path) {
            $qrcode_image_path = $this->Equipment_model->generate_qrcode_image($equipment_code);
        }

        if ($qrcode_image_path) {
            $full_path = FCPATH . $qrcode_image_path;

            if (file_exists($full_path)) {
                // Force download
                $this->load->helper('download');
                force_download('qrcode_' . $equipment_code . '.png', file_get_contents($full_path));
            } else {
                show_404();
            }
        } else {
            show_404();
        }
    }

    /**
     * Validate QR code uniqueness
     */
    public function validate_qrcode()
    {
        $qrcode = $this->input->post('qrcode');
        $id = $this->input->post('id'); // For edit mode

        if ($qrcode) {
            $is_valid = $this->Equipment_model->validate_qrcode($qrcode, $id);
            echo json_encode(['valid' => $is_valid]);
        } else {
            echo json_encode(['valid' => false, 'error' => 'QR code is required']);
        }
    }

    /**
     * Get equipment names for dropdown
     */
    public function get_equipment_names()
    {
        $equipment_names = $this->Equipment_model->get_equipment_names();
        echo json_encode($equipment_names);
    }

    /**
     * Get chart data for dashboard
     */
    public function get_chart_data()
    {
        $chart_data = $this->Equipment_model->get_chart_data();
        echo json_encode($chart_data);
    }

    /**
     * Get summary data for dashboard
     */
    public function get_summary_data()
    {
        $summary_data = $this->Equipment_model->get_summary_data();
        echo json_encode($summary_data);
    }

    /**
     * Export equipment data to CSV
     */
    public function export_csv()
    {
        $equipments = $this->Equipment_model->get_all();

        $this->load->helper('download');

        $csv_content = "ID,Equipment Code,Equipment Type,Description,Name,QR Code,Location,Last Check Date,Status\n";

        foreach ($equipments as $equipment) {
            $csv_content .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                $equipment->id,
                $equipment->equipment_code,
                $equipment->equipment_type,
                str_replace('"', '""', $equipment->desc),
                str_replace('"', '""', $equipment->name),
                $equipment->qrcode,
                $equipment->location_name ?? '',
                $equipment->last_check_date ?? '',
                $equipment->status
            );
        }

        force_download('equipment_data_' . date('Y-m-d_H-i-s') . '.csv', $csv_content);
    }

    /**
     * Bulk generate QR codes for all equipment
     */
    public function bulk_generate_qrcodes()
    {
        $equipments = $this->Equipment_model->get_all();
        $generated_count = 0;
        $errors = [];

        foreach ($equipments as $equipment) {
            try {
                $this->Equipment_model->generate_qrcode_image($equipment->equipment_code);
                $generated_count++;
            } catch (Exception $e) {
                $errors[] = "Failed to generate QR code for {$equipment->equipment_code}: " . $e->getMessage();
            }
        }

        echo json_encode([
            'success' => true,
            'generated_count' => $generated_count,
            'total_equipment' => count($equipments),
            'errors' => $errors,
            'message' => "Generated {$generated_count} QR codes successfully"
        ]);
    }
}
