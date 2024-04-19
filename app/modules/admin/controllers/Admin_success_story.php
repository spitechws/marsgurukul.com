<?php

class Admin_success_story extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Success_story_model', 'oMainModel');
        $this->oMainModel->init($this, MODULE_SUCCESS_STORY);
    }

    public function index()
    {
        $str_select = 't1.*';
        $data['aGrid'] = $this->oMainModel->list($str_select);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = 'Success Story';
        $data['menu'] = 'modules';
        $data['breadcrumb'] = ['' => 'Success Story'];
        loadAdminView('success_story/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Awards saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }

        $data['aContentInfo'] = $this->oMainModel->details(['id' => $editId]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = 'Success Story';
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Success Story');
        loadAdminView('success_story/form', $data);
    }

    public function delete($delete_id = 0)
    {
        $this->oMainModel->delete(["id" => $delete_id]);
        set_message("Awards deleted succesffully");
        redirect($this->getModuleUrl());
    }
}
