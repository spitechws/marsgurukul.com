<?php

class Admin extends Base_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel', 'oMainModel');
    }

    public function index()
    {
        if (isset($_SESSION['aUser']) && $_SESSION['aUser']->user_id > 0) {
            redirect(base_url('admin_dashboard'));
        }
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->login();
            if ($response['is_error']) {
                set_message($response['msg'], 'e');
            } else {
                $_SESSION['aUser'] = $response['msg'];
                redirect(base_url('admin_dashboard'));
            }
        }
        $data['title'] = lang("Log in");
        $this->load->view('login/login', $data);
        hide_message();
    }

    public  function logout()
    {
        session_destroy();
        header('location:' . adminURL());
    }

    public function forgot_password()
    {
        if (isset($_SESSION['aUser']) && $_SESSION['aUser']->user_id > 0) {
            redirect(base_url('admin_dashboard'));
        }
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->forgotPassword();
            if ($response['is_error']) {
                set_message($response['msg'], 'e');
            } else {
                set_message($response['msg']);
            }
        }
        $data['title'] = lang('Password Reset');
        $this->load->view('login/forgot-password', $data);
        hide_message();
    }
}
