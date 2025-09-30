<?php
class Murid_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_murid_data()
    {
        $query = $this->db->get('murid');
        return $query->result();
    }

    public function get_murid_by_id($murid_id)
    {
        $query = $this->db->get_where('murid', array('id' => $murid_id));
        return $query->row();
    }

    public function update_murid($murid_id, $data)
    {
        $this->db->where('id', $murid_id);
        $this->db->update('murid', $data);
    }
    public function delete_murid($murid_id)
    {
        $this->db->where('id', $murid_id);
        $this->db->delete('murid');
    }
    public function tambah_murid($data)
    {
        $this->db->insert('murid', $data);
        return $this->db->insert_id(); // Mengembalikan ID murid yang baru ditambahkan
    }
}
