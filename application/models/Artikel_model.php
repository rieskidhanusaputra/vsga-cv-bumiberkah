<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Artikel_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_artikel()
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('artikels')->result_array(); // gunakan tabel 'artikels'
    }

    public function get_artikel_by_id($id)
    {
        return $this->db->get_where('artikels', ['id' => $id])->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('artikels', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('artikels', $data, ['id' => $id]);
    }


    public function delete($id)
    {
        return $this->db->delete('artikels', ['id' => $id]);
    }
}
