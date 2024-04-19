<?php

class Admin_job_application extends Admin_Controller
{

    public  function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_job_application');
        $this->load->model('Career_model', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->application_list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Job Application";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Job Application');
        loadAdminView('career/job-application-index', $data);
        hide_message();
    }

    public function view($editId = 0)
    {
        $aContentInfo = $this->oMainModel->application_details(array("t1.application_id" => $editId));
        $data['aContentInfo'] = $aContentInfo;
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Job Application";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('admin_job_application' => 'Job Application',);
        loadAdminView('career/job-application-view', $data);
    }
}
