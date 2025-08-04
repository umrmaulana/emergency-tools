<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Location_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->get('TM_locations')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('TM_locations', ['id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('TM_locations', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('TM_locations', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('TM_locations');
    }
}
