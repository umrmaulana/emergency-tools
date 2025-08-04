<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Equipments Model (formerly Master Equipment Types Model)
 * Handles database operations for equipment type master data
 */
class Equipments_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('*');
        $this->db->from('TM_equipments');
        $this->db->order_by('equipment_type_code', 'ASC');
        return $this->db->get()->result();
    }

    public function get_active_types()
    {
        $this->db->select('*');
        $this->db->from('TM_equipments');
        $this->db->where('is_active', 1);
        $this->db->order_by('equipment_type_code', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('TM_equipments')->row();
    }

    public function get_by_code($equipment_type_code)
    {
        $this->db->where('equipment_type_code', strtoupper($equipment_type_code));
        return $this->db->get('TM_equipments')->row();
    }

    public function insert($data)
    {
        // Ensure equipment_type_code is always uppercase
        if (isset($data['equipment_type_code'])) {
            $data['equipment_type_code'] = strtoupper($data['equipment_type_code']);
        }
        return $this->db->insert('TM_equipments', $data);
    }

    public function update($id, $data)
    {
        // Ensure equipment_type_code is always uppercase
        if (isset($data['equipment_type_code'])) {
            $data['equipment_type_code'] = strtoupper($data['equipment_type_code']);
        }
        $this->db->where('id', $id);
        return $this->db->update('TM_equipments', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('TM_equipments');
    }

    public function check_duplicate($equipment_type_code, $exclude_id = null)
    {
        $this->db->where('equipment_type_code', strtoupper($equipment_type_code));
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('TM_equipments');
        return $query->num_rows() > 0;
    }

    public function toggle_status($id, $status)
    {
        $this->db->where('id', $id);
        return $this->db->update('TM_equipments', ['is_active' => $status]);
    }

    /**
     * Get equipment types for dropdown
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
     * Get equipment types as key-value pairs (code => name)
     */
    public function get_types_array()
    {
        $this->db->select('equipment_type_code, equipment_type_name');
        $this->db->from('TM_equipments');
        $this->db->where('is_active', 1);
        $this->db->order_by('equipment_type_code', 'ASC');

        $result = $this->db->get()->result();
        $types = [];
        foreach ($result as $row) {
            $types[$row->equipment_type_code] = $row->equipment_type_name;
        }
        return $types;
    }

    /**
     * Get summary statistics
     */
    public function get_summary_stats()
    {
        $stats = [];

        // Total equipment types
        $this->db->from('TM_equipments');
        $stats['total_types'] = $this->db->count_all_results();

        // Active equipment types
        $this->db->from('TM_equipments');
        $this->db->where('is_active', 1);
        $stats['active_types'] = $this->db->count_all_results();

        // Equipment types with items
        $this->db->select('COUNT(DISTINCT e.id) as types_with_items');
        $this->db->from('TM_equipments e');
        $this->db->join('TM_master_equipment me', 'e.id = me.equipment_type_id', 'inner');
        $this->db->where('e.is_active', 1);
        $result = $this->db->get()->row();
        $stats['types_with_items'] = $result ? $result->types_with_items : 0;

        return $stats;
    }

    /**
     * Get equipment type usage count
     */
    public function get_usage_count($id)
    {
        $this->db->from('TM_master_equipment');
        $this->db->where('equipment_type_id', $id);
        return $this->db->count_all_results();
    }

    /**
     * Get equipment types with usage statistics
     */
    public function get_types_with_usage()
    {
        $this->db->select('e.*, COUNT(me.id) as usage_count');
        $this->db->from('TM_equipments e');
        $this->db->join('TM_master_equipment me', 'e.id = me.equipment_type_id', 'left');
        $this->db->group_by('e.id');
        $this->db->order_by('e.equipment_type_code', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get next sequence number for equipment type
     */
    public function get_next_sequence($equipment_type_code)
    {
        $this->db->select('COUNT(*) as count');
        $this->db->from('TM_master_equipment');
        $this->db->where('equipment_type', strtoupper($equipment_type_code));
        $result = $this->db->get()->row();
        return $result ? $result->count + 1 : 1;
    }

    /**
     * Check if equipment type code can be safely changed
     */
    public function can_change_code($id, $new_code)
    {
        // Check if new code already exists (excluding current record)
        if ($this->check_duplicate($new_code, $id)) {
            return false;
        }

        // Check if this type is being used by master equipment
        $usage_count = $this->get_usage_count($id);
        if ($usage_count > 0) {
            return false; // Cannot change code if in use
        }

        return true;
    }
}
