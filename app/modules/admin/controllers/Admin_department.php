<?php


class Admin_department extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_department');
        $this->load->model('Department_model', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Department";
        $data['breadcrumb'] = array('' => 'Department');
        loadAdminView('department/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Department saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['aDepartment'] = Department_model::DEPARTMENT_LIST;
        $data['aContentInfo'] = get_row('department', array("id" => $editId));
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Department Manage";
        $data['breadcrumb'] = array('admin_department' => 'Department List', "" => "Department Manage");
        loadAdminView('department/form', $data);
    }

    public function delete($delete_id = 0)
    {
        $this->db->delete(tbl_prefix() . 'cms', array('id' => $delete_id));
        set_message('Department deleted successfully');
        redirect($this->getModuleUrl());
    }
}
