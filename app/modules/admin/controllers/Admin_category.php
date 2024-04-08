<?php

class Admin_category extends Admin_Controller
{

    const TITLE = 'Post';
    const VIEW_FOLDER = 'post';

    function __construct()
    {
        parent::__construct();
        $this->load->model('post_model', 'oMainModel');
        $this->oMainModel->init($this, MODULE_POST);
    }

    public function index()
    {
        $str_select = 't1.*';
        $data['aGrid'] = $this->oMainModel->list($str_select);
        $data['aCategory'] = get_rows('category', ['module_id' => MODULES[MODULE_POST]]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = ['' => self::TITLE];
        loadAdminView(self::VIEW_FOLDER . '/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message(self::TITLE . ' saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }

        $data['aContentInfo'] = $this->oMainModel->details(['id' => $editId]);
        $data['aCategory'] = get_rows('category', ['module_id' => MODULES[MODULE_POST]]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = array($this->getModuleUrl() => self::TITLE, '' => 'Manage');
        loadAdminView(self::VIEW_FOLDER . '/form', $data);
    }

    public function delete($id = 0)
    {
        $this->oMainModel->delete(["id" => $id]);
        set_message(self::TITLE . " deleted succesffully");
        redirect($this->getModuleUrl());
    }
}
