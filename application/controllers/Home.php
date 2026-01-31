<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Post_model');
    }

    public function index()
    {
        $data['posts'] = $this->Post_model->get_all();
        $this->load->view('home/index', $data);
    }

    public function detail($id)
    {
        $data['post'] = $this->Post_model->get_by_id($id);
        $this->load->view('home/detail', $data);
    }
}
