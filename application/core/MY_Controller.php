<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{

    public $artikel_list = [];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Artikel_model');

        // Ambil data artikel dan simpan ke properti
        $this->artikel_list = $this->Artikel_model->get_all_artikel();

        // Share ke semua view
        $this->load->vars(['artikel_list' => $this->artikel_list]);
    }
}
