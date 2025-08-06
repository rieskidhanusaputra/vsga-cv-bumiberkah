<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Artikel_model');
        $this->load->model('User_model');
    }

    public function index()
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['artikel'] = $this->Artikel_model->get_artikel_by_id($id);
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header', $data); // <-- penting
        $this->load->view('template/navbar', $data);
        $this->load->view('menu/index', $data);
        $this->load->view('template/footer');
    }

    public function detail($id)
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['artikel'] = $this->Artikel_model->get_artikel_by_id($id);
        $this->load->view('template/header');
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('menu/detail', $data);
        $this->load->view('template/footer');
    }


    public function event()
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['title'] = 'Event';

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('menu/event');
        $this->load->view('template/footer');
    }

    public function galeri()
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['title'] = 'Galeri Foto';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('menu/galeri');
        $this->load->view('template/footer');
    }

    public function klien()
    {
        $data['artikel_list'] = $this->Artikel_model->get_all_artikel();
        $data['title'] = 'Klien Kami';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('menu/klien');
        $this->load->view('template/footer');
    }
}
