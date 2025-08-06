<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        $this->load->model('Artikel_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function dashboard()
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['artikel'] = $this->Artikel_model->get_all_artikel();
        $data['title'] = 'Dashboard Admin';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('template/footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'judul' => $this->input->post('judul'),
                'isi' => $this->input->post('isi'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Artikel_model->insert($data);
            redirect('admin/dashboard');
        }

        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['artikel'] = $this->Artikel_model->get_all_artikel();
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('admin/tambah', $data);
        $this->load->view('template/footer');
    }

    public function edit($id)
    {
        $data['artikel'] = $this->Artikel_model->get_artikel_by_id($id);

        if (!$data['artikel']) {
            show_404();
        }

        if ($this->input->post()) {
            $update = [
                'judul' => $this->input->post('judul'),
                'isi' => $this->input->post('isi')
            ];
            $this->Artikel_model->update($id, $update);
            redirect('admin/dashboard');
        }

        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('admin/edit', $data);
        $this->load->view('template/footer');
    }

    public function delete($id)
    {
        $this->Artikel_model->delete($id);
        redirect('admin/dashboard');
    }
}
