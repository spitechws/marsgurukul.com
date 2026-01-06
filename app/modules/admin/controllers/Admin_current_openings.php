<?php

class Admin_current_openings extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_current_openings');
        $this->load->model('Current_openings_model', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->get_list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Current Openings";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Current Openings');
        loadAdminView('current-openings/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Current Opening saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $aContentInfo = get_row('current_openings', ["id" => $editId]);
        $data['aContentInfo'] = $aContentInfo;
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Current Openings";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('admin_current_openings' => 'Current Openings');
        loadAdminView('current-openings/form', $data);
    }

    public function delete($id)
    {
        $this->oMainModel->remove(['id' => $id]);
        set_message('Current Opening deleted successfully');
        redirect($this->getModuleUrl());
    }
}

