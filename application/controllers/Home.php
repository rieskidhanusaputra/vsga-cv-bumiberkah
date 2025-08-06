<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller
{
    public function index()
    {
        $data['title'] = 'Home';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('home/index');
        $this->load->view('template/footer');
    }

    public function profile()
    {
        $data['title'] = 'Profile';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('home/profile');
        $this->load->view('template/footer');
    }

    public function visimisi()
    {
        $data['title'] = 'Visi dan Misi';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('home/visimisi');
        $this->load->view('template/footer');
    }

    public function produk()
    {
        $data['title'] = 'Produk Kami';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('home/produk');
        $this->load->view('template/footer');
    }

    public function kontak()
    {
        $data['title'] = 'Kontak';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('home/kontak');
        $this->load->view('template/footer');
    }

    public function tentang()
    {
        $data['title'] = 'About Us';
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/navbar');
        $this->load->view('home/tentang');
        $this->load->view('template/footer');
    }
}