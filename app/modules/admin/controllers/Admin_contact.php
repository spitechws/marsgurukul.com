<?php
class Admin_contact extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_contact');
        $this->load->model('Contact_model', 'oMainModel');
        $this->load->model('Department_model');
    }

    public function index()
    {
        $data['aCategory'] = Contact_model::CATEGORY_LIST;
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Contact List";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = ['' => 'Contact List'];
        loadAdminView('contact/index', $data);
        hide_message();
    }

    function add($editId = 0)
    {

        if (isset($_POST['submitform']))
        {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0)
            {
                set_message('contact saved successfully');
                redirect($this->getModuleUrl());
            }
            else
            {
                set_message($response['msg'], 'e');
            }
        }
        $aContentInfo = get_row('contact', array("id" => $editId));
        $data['aContentInfo'] = $aContentInfo;
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Contact List";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('admin_contact' => 'Contact List', '' => 'Manage');
        loadAdminView('contact/form', $data);
    }

    public function delete($id)
    {
        $response = $this->oMainModel->remove(['id' => $id]);
        set_message($response['msg']);
        redirect($this->getModuleUrl());
    }
}
