<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post_model extends CI_Model {

    public function get_all()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get('posts')
            ->result();
    }

    public function insert($data)
    {
        return $this->db->insert('posts', $data);
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where('posts', ['id' => $id])
            ->row();
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('posts', $data);
    }

    public function delete($id)
    {
        return $this->db
            ->delete('posts', ['id' => $id]);
    }
}
