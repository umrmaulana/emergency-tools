<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_management extends MY_Controller
{
    public function index()
    {
        $this->load->model('User_model');
        $data = $this->get_header_data('User Management');
        $data['users'] = $this->User_model->get_all();
        $this->load->view('user_management_view', $data);
    }

    public function save_user()
    {
        $this->load->model('User_model');
        $id = $this->input->post('id');
        $data = [
            'npk' => $this->input->post('npk'),
            'username' => $this->input->post('username'),
            'level' => $this->input->post('level'),
        ];
        $password = $this->input->post('password');
        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        if ($id) {
            // update
            $this->User_model->update($id, $data);
        } else {
            // insert
            if (!$password) {
                // password wajib saat tambah user
                redirect('user_management');
            }
            $this->User_model->insert($data);
        }
        redirect('user_management');
    }

    public function delete_user($id)
    {
        $this->load->model('User_model');
        $this->User_model->delete($id);
        redirect('user_management');
    }
}
