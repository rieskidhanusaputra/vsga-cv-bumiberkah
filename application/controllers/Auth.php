<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Artikel_model');
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    public function login()
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['title'] = 'Login';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('menu/login');
        $this->load->view('template/footer');
    }

    public function login_action()
    {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->login($username, $password);
            if ($user) {
                $this->session->set_userdata([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'name' => $user['name']
                ]);
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'username atau password salah!');
                redirect('auth/login');
            }
        }
    }

    public function register()
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['title'] = 'Register';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('menu/register');
        $this->load->view('template/footer');
    }

    public function register_action()
    {
        $this->load->library('form_validation');

        // Aturan validasi
        $this->form_validation->set_rules('name', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('user/register');
        } else {
            $data = [
                'name'       => $this->input->post('name', TRUE),
                'username'   => $this->input->post('username', TRUE),
                'password'   => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->insert('users', $data);

            $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login.');
            redirect('auth/login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('home');
    }
}
