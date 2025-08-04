<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Master Equipment Types Model
 * Handles database operations for equipment type master data
 */
class Master_equipment_types_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('*');
        $this->db->from('TM_master_equipment_types');
        $this->db->order_by('equipment_type_code', 'ASC');
        return $this->db->get()->result();
    }

    public function get_active_types()
    {
        $this->db->select('*');
        $this->db->from('TM_master_equipment_types');
        $this->db->where('is_active', 1);
        $this->db->order_by('equipment_type_code', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('TM_master_equipment_types')->row();
    }

    public function get_by_code($equipment_type_code)
    {
        $this->db->where('equipment_type_code', $equipment_type_code);
        $this->db->where('is_active', 1);
        return $this->db->get('TM_master_equipment_types')->row();
    }

    public function insert($data)
    {
        return $this->db->insert('TM_master_equipment_types', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('TM_master_equipment_types', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('TM_master_equipment_types');
    }

    public function check_duplicate($equipment_type_code, $exclude_id = null)
    {
        $this->db->where('equipment_type_code', $equipment_type_code);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $result = $this->db->get('TM_master_equipment_types')->row();
        return $result ? true : false;
    }

    public function is_being_used($id)
    {
        // Check if this equipment type is being used in TM_equipments
        $this->db->where('equipment_type_id', $id);
        $count = $this->db->count_all_results('TM_equipments');
        return $count > 0;
    }

    public function get_status($id)
    {
        $this->db->select('is_active');
        $this->db->where('id', $id);
        $result = $this->db->get('TM_master_equipment_types')->row();
        return $result ? $result->is_active : 0;
    }

    public function get_prefix_by_code($equipment_type_code)
    {
        $this->db->select('prefix_code');
        $this->db->where('equipment_type_code', $equipment_type_code);
        $this->db->where('is_active', 1);
        $result = $this->db->get('TM_master_equipment_types')->row();
        return $result ? $result->prefix_code : null;
    }

    /**
     * Get equipment types for dropdown options
     */
    public function get_dropdown_options()
    {
        $types = $this->get_active_types();
        $options = [];
        foreach ($types as $type) {
            $options[$type->equipment_type_code] = $type->equipment_type_name;
        }
        return $options;
    }

    /**
     * Get summary statistics
     */
    public function get_summary_stats()
    {
        $stats = [];

        // Total equipment types
        $this->db->select('COUNT(*) as total');
        $stats['total_types'] = $this->db->get('TM_master_equipment_types')->row()->total;

        // Active equipment types
        $this->db->select('COUNT(*) as total');
        $this->db->where('is_active', 1);
        $stats['active_types'] = $this->db->get('TM_master_equipment_types')->row()->total;

        // Equipment count per type
        $this->db->select('met.equipment_type_code, met.equipment_type_name, COUNT(e.id) as equipment_count');
        $this->db->from('TM_master_equipment_types met');
        $this->db->join('TM_equipments e', 'met.id = e.equipment_type_id', 'left');
        $this->db->where('met.is_active', 1);
        $this->db->group_by('met.id, met.equipment_type_code, met.equipment_type_name');
        $this->db->order_by('met.equipment_type_code');
        $stats['equipment_per_type'] = $this->db->get()->result();

        return $stats;
    }

    /**
     * Get next available number for equipment code generation
     */
    public function get_next_equipment_number($equipment_type_id)
    {
        $this->db->select('equipment_code');
        $this->db->from('TM_equipments');
        $this->db->where('equipment_type_id', $equipment_type_id);
        $this->db->order_by('equipment_code', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row();

        if ($result) {
            // Get prefix for this type
            $type = $this->get_by_id($equipment_type_id);
            if ($type) {
                $prefix = $type->prefix_code;
                $number = (int) substr($result->equipment_code, strlen($prefix));
                return $number + 1;
            }
        }

        return 1; // First equipment of this type
    }

    /**
     * Generate equipment code based on type
     */
    public function generate_equipment_code($equipment_type_id)
    {
        $type = $this->get_by_id($equipment_type_id);
        if (!$type) {
            return null;
        }

        $number = $this->get_next_equipment_number($equipment_type_id);
        return $type->prefix_code . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
