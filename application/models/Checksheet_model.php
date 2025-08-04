<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checksheet_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('c.*, GROUP_CONCAT(DISTINCT e.equipment_type_name ORDER BY e.equipment_type_name SEPARATOR ", ") as equipment_names');
        $this->db->from('TM_checksheet_templates c');
        $this->db->join('TM_equipments e', 'e.equipment_type_code = c.type_code', 'left');
        $this->db->group_by('c.id');
        $this->db->order_by('c.type_code, c.order_number');
        return $this->db->get()->result();
    }

    public function get_by_type_code($type_code)
    {
        $this->db->where('type_code', $type_code);
        $this->db->order_by('order_number');
        return $this->db->get('TM_checksheet_templates')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('TM_checksheet_templates', ['id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('TM_checksheet_templates', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('TM_checksheet_templates', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('TM_checksheet_templates');
    }
}
