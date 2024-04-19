<?php

class Admin_career extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_career');
        $this->load->model('Career_model', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->get_list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Career");
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Career');
        loadAdminView('career/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Career saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $aContentInfo = $this->oMainModel->getRecord('t1.*', array("career_id" => $editId));
        $data['aContentInfo'] = $aContentInfo;

        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Career");
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Career');
        loadAdminView('career/form', $data);
    }
}
