<?php

class Admin_user extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_user');
        $this->load->model('UserModel', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->userList();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "User";
        $data['menu'] = 'config';
        $data['breadcrumb'] = ['' => 'Users'];
        loadAdminView('user/index', $data);
        hide_message();
    }

    public function role()
    {
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Role";
        $data['menu'] = 'config';
        $data['breadcrumb'] = ['admin_user' => 'Users',''=>'Role'];
        loadAdminView('user/role', $data);
        hide_message();
    }

    public function permission($user_id = 0)
    {
        $this->oMainModel->insert_permission($user_id);
        if ($this->input->post('submit')) {
            $user_id = $this->input->post('user_id');
            $this->oMainModel->set_user_permission($user_id);
            set_message('User permission saved successfully');
            redirect($this->getModuleUrl());
        }

        
        $data['aContentInfo'] = get_row('user', array("user_id" => $user_id));
        $data['aUserMenu'] = $this->oMainModel->get_permissions($user_id);
        $data['user_id'] = $user_id;
        if (empty($data['aContentInfo'])) {
            redirect($this->getModuleUrl());
        }
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "User";
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('' => 'Permissions');
        loadAdminView('user/permission', $data);
        hide_message();
    }

    public function add($editId = 0)
    {
       
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('User saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = get_row('user', array("user_id" => $editId));
        $this->oMainModel->setTable('user_role');
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "User";
        $data['menu'] = 'admin';
        $data['breadcrumb'] = array('' => 'Users');
        loadAdminView('user/form', $data);
    }

    public function delete()
    {
        if (isset($_POST['rowId'])) {
            $this->oMainModel->delete('user', array("domain_id" => $_POST['rowId']));
        }
    }

    public function export()
    {
        $aResult = $this->oMainModel->export();
        export_domain($aResult, 'User List', 'User List');
    }

    //------------Ajax Methods----------
    public function getList()
    {
        $aResult = $this->oMainModel->getList();
        echo json_encode($aResult);
    }

    public function ajaxAdd()
    {
        if (isset($_POST['submitform'])) {
            $lastId = $this->oMainModel->add();
            if ($lastId > 0) {
                set_message('User details saved successfully');
            }
            echo $lastId;
        }
    }

    public function ajaxProfile()
    {
        if (isset($_POST['submitform'])) {
            $lastId = $this->oMainModel->profile();
            if ($lastId > 0) {
                set_message('Profile saved successfully');
            }
            echo $lastId;
        }
    }

    public function ajaxChangePass()
    {
        if (isset($_POST['submitform'])) {
            $lastId = $this->oMainModel->changePass();
            if ($lastId > 0) {
                set_message('Password changed successfully');
            }
            echo $lastId;
        }
    }
}
