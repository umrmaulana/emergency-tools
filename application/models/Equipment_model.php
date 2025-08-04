<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Equipment_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('e.*, l.location_name');
        $this->db->from('TM_master_equipment e');
        $this->db->join('TM_locations l', 'l.id = e.location_id', 'left');
        $this->db->order_by('e.equipment_type, e.equipment_code');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('e.*, l.location_name');
        $this->db->from('TM_master_equipment e');
        $this->db->join('TM_locations l', 'l.id = e.location_id', 'left');
        $this->db->where('e.id', $id);
        return $this->db->get()->row();
    }

    public function insert($data)
    {
        // Ensure equipment_type is always uppercase
        if (isset($data['equipment_type'])) {
            $data['equipment_type'] = strtoupper($data['equipment_type']);
        }
        return $this->db->insert('TM_master_equipment', $data);
    }

    public function update($id, $data)
    {
        // Ensure equipment_type is always uppercase
        if (isset($data['equipment_type'])) {
            $data['equipment_type'] = strtoupper($data['equipment_type']);
        }
        $this->db->where('id', $id);
        return $this->db->update('TM_master_equipment', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('TM_master_equipment');
    }

    public function get_locations()
    {
        return $this->db->get('TM_locations')->result();
    }

    public function get_equipment_types()
    {
        // Get from equipments table (new structure)
        $this->load->model('Equipments_model');
        return $this->Equipments_model->get_dropdown_options();
    }

    public function get_equipment_types_with_details()
    {
        // Get detailed equipment types from equipments table
        $this->db->select('*');
        $this->db->from('TM_master_equipment');
        $this->db->where('is_active', 1);
        $this->db->order_by('equipment_type_code');
        return $this->db->get()->result();
    }

    public function get_equipment_names()
    {
        $this->db->select('equipment_type');
        $this->db->distinct();
        $this->db->from('TM_master_equipment');
        $this->db->where('equipment_type IS NOT NULL');
        return $this->db->get()->result();
    }

    public function get_by_equipment_code($equipment_code)
    {
        $this->db->select('e.*, l.location_name');
        $this->db->from('TM_master_equipment e');
        $this->db->join('TM_locations l', 'l.id = e.location_id', 'left');
        $this->db->where('e.equipment_code', $equipment_code);
        return $this->db->get()->row();
    }

    public function get_by_equipment_type($equipment_type)
    {
        $this->db->select('e.*, l.location_name');
        $this->db->from('TM_master_equipment e');
        $this->db->join('TM_locations l', 'l.id = e.location_id', 'left');
        $this->db->where('e.equipment_type', $equipment_type);
        $this->db->where('e.status', 'Active');
        $this->db->order_by('e.equipment_code');
        return $this->db->get()->result();
    }

    public function generate_next_code($equipment_type_code)
    {
        // Get equipment type details from master table
        $this->db->select('id, prefix_code');
        $this->db->from('TM_master_equipment_types');
        $this->db->where('equipment_type_code', strtoupper($equipment_type_code));
        $this->db->where('is_active', 1);
        $master_type = $this->db->get()->row();

        if (!$master_type) {
            return null; // Equipment type not found
        }

        $prefix = $master_type->prefix_code;

        // Get last equipment code with this prefix
        $this->db->select('equipment_code');
        $this->db->from('TM_master_equipment');
        $this->db->where('equipment_type_id', $master_type->id);
        $this->db->where('equipment_code LIKE', $prefix . '%');
        $this->db->order_by('equipment_code', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row();

        if ($result) {
            // Extract number from last code and increment
            $lastCode = $result->equipment_code;
            $number = (int) substr($lastCode, strlen($prefix));
            $newNumber = $number + 1;
            return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        } else {
            // First equipment of this type
            return $prefix . '001';
        }
    }

    public function get_unique_equipment_codes()
    {
        $this->db->select('equipment_type as equipment_type_code, COUNT(*) as total_equipment');
        $this->db->from('TM_master_equipment');
        $this->db->where('status', 'Active');
        $this->db->group_by('equipment_type');
        return $this->db->get()->result();
    }

    public function get_equipment_by_code($equipment_type)
    {
        $this->db->select('e.*, l.location_name');
        $this->db->from('TM_master_equipment e');
        $this->db->join('TM_locations l', 'l.id = e.location_id', 'left');
        $this->db->where('e.equipment_type', $equipment_type);
        $this->db->where('e.status', 'Active');
        $this->db->order_by('e.name');
        return $this->db->get()->result();
    }

    public function get_summary_by_type()
    {
        $this->db->select('equipment_type, status, COUNT(*) as total');
        $this->db->from('TM_master_equipment');
        $this->db->group_by('equipment_type, status');
        $this->db->order_by('equipment_type, status');
        return $this->db->get()->result();
    }

    /**
     * Get inspection data by equipment type for the last 12 months
     * Returns monthly inspection counts for each equipment type
     */
    public function get_monthly_inspection_data()
    {
        $equipment_types = ['APAR', 'HYDRANT', 'TANDU', 'SCBA', 'SLING'];
        $data = [];

        foreach ($equipment_types as $type) {
            $this->db->select("
                YEAR(tr.inspection_date) as year,
                MONTH(tr.inspection_date) as month,
                COUNT(tr.id) as inspection_count
            ");
            $this->db->from('TR_inspections tr');
            $this->db->join('TM_master_equipment te', 'te.equipment_code = tr.equipment_code');
            $this->db->where('te.equipment_type', $type);
            $this->db->where('tr.inspection_date >=', date('Y-m-d', strtotime('-12 months')));
            $this->db->group_by('YEAR(tr.inspection_date), MONTH(tr.inspection_date)');
            $this->db->order_by('year, month');

            $result = $this->db->get()->result();
            $data[$type] = $result;
        }

        return $data;
    }

    /**
     * Get equipment inspection statistics
     */
    public function get_inspection_stats()
    {
        // Get total inspections per equipment type this year
        $this->db->select("
            te.equipment_type,
            COUNT(tr.id) as total_inspections,
            COUNT(CASE WHEN tr.overal_status = 'OK' THEN 1 END) as ok_inspections,
            COUNT(CASE WHEN tr.overal_status = 'NOT OK' THEN 1 END) as not_ok_inspections,
            AVG(CASE WHEN tr.overal_status = 'OK' THEN 1 ELSE 0 END) * 100 as ok_percentage
        ");
        $this->db->from('TR_inspections tr');
        $this->db->join('TM_master_equipment te', 'te.equipment_code = tr.equipment_code');
        $this->db->where('YEAR(tr.inspection_date)', date('Y'));
        $this->db->group_by('te.equipment_type');
        $this->db->order_by('te.equipment_type');

        return $this->db->get()->result();
    }

    /**
     * Get inspection target vs actual data
     */
    public function get_inspection_target_data()
    {
        $equipment_types = ['APAR', 'HYDRANT', 'TANDU', 'SCBA', 'SLING'];
        $data = [];

        foreach ($equipment_types as $type) {
            // Get total equipment count for this type
            $this->db->select('COUNT(*) as total_equipment');
            $this->db->from('TM_master_equipment');
            $this->db->where('equipment_type', $type);
            $total_equipment = $this->db->get()->row()->total_equipment;

            // Calculate monthly target (assuming monthly inspection required)
            $monthly_target = $total_equipment;

            // Get actual inspections this month
            $this->db->select('COUNT(tr.id) as actual_inspections');
            $this->db->from('TR_inspections tr');
            $this->db->join('TM_master_equipment te', 'te.equipment_code = tr.equipment_code');
            $this->db->where('te.equipment_type', $type);
            $this->db->where('YEAR(tr.inspection_date)', date('Y'));
            $this->db->where('MONTH(tr.inspection_date)', date('m'));
            $actual_inspections = $this->db->get()->row()->actual_inspections;

            $data[$type] = [
                'target' => $monthly_target,
                'actual' => $actual_inspections,
                'percentage' => $monthly_target > 0 ? round(($actual_inspections / $monthly_target) * 100, 2) : 0
            ];
        }

        return $data;
    }

    public function generate_qrcode($equipment_code)
    {
        // Generate QR code based on equipment_code
        // For simple implementation, qrcode = equipment_code
        // You can customize this logic for different QR code formats

        if (empty($equipment_code)) {
            return null;
        }

        // Check if QR code already exists to ensure uniqueness
        $this->db->where('qrcode', $equipment_code);
        $existing = $this->db->get('TM_master_equipment')->row();

        if ($existing) {
            // If QR code exists, add suffix
            $suffix = 1;
            do {
                $new_qrcode = $equipment_code . '-' . $suffix;
                $this->db->where('qrcode', $new_qrcode);
                $existing = $this->db->get('TM_master_equipment')->row();
                $suffix++;
            } while ($existing);

            return $new_qrcode;
        }

        return $equipment_code;
    }

    public function validate_qrcode($qrcode, $exclude_id = null)
    {
        $this->db->where('qrcode', $qrcode);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $result = $this->db->get('TM_master_equipment')->row();
        return $result ? false : true; // Return false if QR code exists, true if available
    }

    public function generate_qrcode_image($equipment_code)
    {
        // Create QR code directory if it doesn't exist
        $qrcode_dir = FCPATH . 'assets/qrcodes/';
        if (!is_dir($qrcode_dir)) {
            mkdir($qrcode_dir, 0755, true);
        }

        // Generate QR code filename
        $filename = 'qrcode_' . $equipment_code . '.png';
        $filepath = $qrcode_dir . $filename;

        // Generate QR code image using Chillerlan QR code library
        try {
            // Load the composer autoloader
            require_once FCPATH . 'vendor/autoload.php';

            $options = new chillerlan\QRCode\QROptions([
                'version' => 5,
                'outputType' => chillerlan\QRCode\QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel' => chillerlan\QRCode\QRCode::ECC_L,
                'scale' => 6,
                'imageBase64' => false,
            ]);

            $qrcode = new chillerlan\QRCode\QRCode($options);

            // Generate QR code data - you can include more info like equipment details
            $qr_data = json_encode([
                'equipment_code' => $equipment_code,
                'type' => 'MSU_EQUIPMENT',
                'timestamp' => date('Y-m-d H:i:s')
            ]);

            $qrcode->render($qr_data, $filepath);

        } catch (Exception $e) {
            // Fallback to simple QR code generation if library fails
            $this->create_simple_qrcode_image($equipment_code, $filepath);
        }

        return 'assets/qrcodes/' . $filename;
    }

    private function create_simple_qrcode_image($text, $filepath)
    {
        // Simple QR code-like image generation using GD library
        // This creates a basic grid pattern representing QR code

        $width = 200;
        $height = 200;

        // Create image
        $image = imagecreate($width, $height);

        // Colors
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        // Fill background
        imagefill($image, 0, 0, $white);

        // Generate simple pattern based on text
        $pattern = $this->text_to_qr_pattern($text);

        // Draw QR code-like pattern
        $cell_size = 8;
        $margin = 20;
        $grid_size = 20;

        for ($y = 0; $y < $grid_size; $y++) {
            for ($x = 0; $x < $grid_size; $x++) {
                $index = ($y * $grid_size + $x) % strlen($pattern);
                if ($pattern[$index] == '1') {
                    $px = $margin + $x * $cell_size;
                    $py = $margin + $y * $cell_size;
                    imagefilledrectangle($image, $px, $py, $px + $cell_size - 1, $py + $cell_size - 1, $black);
                }
            }
        }

        // Add text below QR code
        $text_x = ($width - strlen($text) * 6) / 2;
        imagestring($image, 2, $text_x, $height - 15, $text, $black);

        // Save image
        imagepng($image, $filepath);
        imagedestroy($image);
    }

    private function text_to_qr_pattern($text)
    {
        // Generate a pattern based on the text for QR code-like appearance
        $pattern = '';

        foreach (str_split($text) as $char) {
            $ascii = ord($char);
            // Create pattern based on ASCII value
            for ($i = 0; $i < 8; $i++) {
                $pattern .= (($ascii >> $i) & 1) ? '1' : '0';
            }
        }

        // Ensure we have enough pattern
        while (strlen($pattern) < 400) {
            $pattern .= $pattern;
        }

        return substr($pattern, 0, 400);
    }

    public function get_equipment_description($equipment_type_code)
    {
        $equipment_type_lower = strtolower($equipment_type_code);

        $descriptions = [
            'apar' => 'APAR Powder ABC 3KG - Unit',
            'hydrant' => 'Fire Hydrant - Unit',
            'tandu' => 'Tandu Emergency - Unit',
            'scba' => 'Self Contained Breathing Apparatus - Unit',
            'sling' => 'Emergency Sling - Unit'
        ];

        return isset($descriptions[$equipment_type_lower]) ? $descriptions[$equipment_type_lower] : 'Equipment - Unit';
    }

    public function get_chart_data()
    {
        // Get equipment count by type for chart
        $this->db->select('equipment_type, COUNT(*) as total_count');
        $this->db->from('TM_master_equipment');
        $this->db->where('status', 'Active');
        $this->db->group_by('equipment_type');
        $this->db->order_by('equipment_type');

        $result = $this->db->get()->result();

        $chart_data = [
            'labels' => [],
            'data' => [],
            'colors' => ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
        ];

        foreach ($result as $row) {
            $chart_data['labels'][] = $row->equipment_type;
            $chart_data['data'][] = (int) $row->total_count;
        }

        return $chart_data;
    }

    public function get_summary_data()
    {
        // Get summary statistics
        $summary = [];

        // Total equipment
        $this->db->select('COUNT(*) as total');
        $this->db->from('TM_master_equipment');
        $summary['total_equipment'] = $this->db->get()->row()->total;

        // Active equipment
        $this->db->select('COUNT(*) as total');
        $this->db->from('TM_master_equipment');
        $this->db->where('status', 'Active');
        $summary['active_equipment'] = $this->db->get()->row()->total;

        // Equipment by type
        $this->db->select('equipment_type, COUNT(*) as total');
        $this->db->from('TM_master_equipment');
        $this->db->where('status', 'Active');
        $this->db->group_by('equipment_type');
        $summary['by_type'] = $this->db->get()->result();

        // Recent inspections
        $this->db->select('COUNT(*) as total');
        $this->db->from('TR_inspections');
        $this->db->where('inspection_date >=', date('Y-m-01')); // This month
        $summary['monthly_inspections'] = $this->db->get()->row()->total;

        return $summary;
    }

    public function get_qrcode_image_path($equipment_code)
    {
        $filename = 'qrcode_' . $equipment_code . '.png';
        $filepath = FCPATH . 'assets/qrcodes/' . $filename;

        if (file_exists($filepath)) {
            return 'assets/qrcodes/' . $filename;
        }

        return null;
    }
}
