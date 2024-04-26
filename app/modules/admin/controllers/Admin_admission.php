<?php

class Admin_admission extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_admission');
        $this->load->model('Admission_model', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->get_list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = 'Admission';
        $data['menu'] = 'modules';
        $data['breadcrumb'] = ['' => 'Admission'];
        loadAdminView('admission/index', $data);
        hide_message();
    }

    public function view($editId = 0)
    {
        $aContentInfo = get_row('admission', ["id" => $editId]);
        $data['aContentInfo'] = $aContentInfo;

        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = 'Admission';
        $data['menu'] = 'modules';
        $data['breadcrumb'] = ['admin_admission' => 'Admission', '' => 'View'];
        loadAdminView('admission/view', $data);
    }
}
