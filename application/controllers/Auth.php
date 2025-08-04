<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
    }

    public function login()
    {
        if ($this->input->post()) {
            $login = $this->input->post('login');
            $password = $this->input->post('password');

            $user = $this->User_model->get_user_by_login($login);

            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata([
                    'user_id' => $user->id,
                    'npk' => $user->npk,
                    'username' => $user->username,
                    'level' => $user->level,
                    'logged_in' => TRUE
                ]);
                redirect('dashboard');
            } else {
                $data['error'] = 'Login gagal! NPK/Username atau Password salah.';
                $this->load->view('login_view', $data);
                return;
            }
        }
        $this->load->view('login_view');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}