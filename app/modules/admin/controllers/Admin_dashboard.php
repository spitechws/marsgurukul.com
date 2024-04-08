<?php

class Admin_dashboard extends Admin_Controller
{

    function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_dashboard');
        $this->load->model('Dashboard_model', 'oMainModel');
    }

    public function index()
    {
        $data['title'] = "Dashboard";
        $data['breadcrumb'] = ['' => 'Dashboard'];
        loadAdminView('dashboard/index', $data);
        hide_message();
    }

    //--------OTHER METHODS-------------
    public function profile()
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->profile();
            if ($response['is_error'] == 0) {
                set_message('Profile saved successfully');
                redirect($this->getModuleUrl() . 'profile/');
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $editId = $_SESSION['aUser']->user_id;
        $data['aContentInfo'] = $this->oMainModel->getRecord('*', ["user_id" => $editId]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Profile";
        $data['breadcrumb'] = ['' => 'Profile'];
        loadAdminView('dashboard/profile', $data);
        hide_message();
    }


    public function change_password()
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->changePassword();
            if ($response['is_error'] == 0) {
                set_message('Password Changed successfully');
                redirect($this->getModuleUrl() . 'change_password/');
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Password";
        $data['breadcrumb'] = ['' => 'Change Password'];
        loadAdminView('dashboard/change-password', $data);
        hide_message();
    }

    public function app_settings()
    {
        if (isset($_POST['submitform'])) {
            $reesponse = $this->oMainModel->saveSettings();
            if ($reesponse['is_error'] == 0) {
                set_message('Details saved successfully');
            } else {
                set_message($reesponse['msg'], 'e');
            }
            redirect($this->getModuleUrl() . 'app_settings');
        }
        $data['aContentInfo'] = (object) get_config();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Site Settings";
        $data['breadcrumb'] = ['' => 'Site Settings'];
        loadAdminView('dashboard/app-settings', $data);
        hide_message();
    }
}
