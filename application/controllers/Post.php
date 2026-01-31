<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
        $this->load->model('Post_model');
    }

    public function index()
    {
        $data['posts'] = $this->Post_model->get_all();
        $this->load->view('post/index', $data);
    }

    public function create()
    {
        if ($this->input->post()) {
            $data = [
                'title'   => $this->input->post('title'),
                'content' => $this->input->post('content')
            ];
            $this->Post_model->insert($data);
            redirect('post');
        }
        $this->load->view('post/create');
    }

    public function edit($id)
    {
        $data['post'] = $this->Post_model->get_by_id($id);

        if ($this->input->post()) {
            $update = [
                'title'   => $this->input->post('title'),
                'content' => $this->input->post('content')
            ];
            $this->Post_model->update($id, $update);
            redirect('post');
        }

        $this->load->view('post/edit', $data);
    }

    public function delete($id)
    {
        $this->Post_model->delete($id);
        redirect('post');
    }
}
