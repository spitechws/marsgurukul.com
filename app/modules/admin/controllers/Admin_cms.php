<?php

class Admin_cms extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_cms');
        $this->load->model('CmsModel', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "CMS";
        $data['breadcrumb'] = array('' => 'CMS');
        loadAdminView('cms/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {
        if (isset($_POST['submitform']))
        {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0)
            {
                set_message('CMS saved successfully');
                redirect($this->getModuleUrl());
            }
            else
            {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = get_row('cms', array("cms_id" => $editId));
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "CMS Manage";
        $data['breadcrumb'] = array('admin_cms' => 'CMS List', "" => "CMS Manage");
        loadAdminView('cms/form', $data);
    }

    public function delete($delete_id = 0)
    {
        $this->db->delete(tbl_prefix() . 'cms', array('cms_id' => $delete_id));
        set_message('CMS deleted successfully');
        redirect($this->getModuleUrl());
    }
}
