<?php

class Admin extends Base_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel', 'oMainModel');
    }

    public function auth()
    {
        $spitechApi = new SpiTechApi();
        $response = $spitechApi->getAuth('spitechtesting@gmail.com', 'Meta@190712');
        debug($response);
    }

    public function index()
    {
        if (isset($_SESSION['aUser']) && $_SESSION['aUser']->user_id > 0) {
            redirect(base_url() . 'admin_dashboard/');
        }
        if (isset($_POST['submitform'])) {
            $lastId = $this->oMainModel->login();
            if (is_object($lastId) && !empty($lastId)) {
                $_SESSION['aUser'] = $lastId;
                updateConfig(array('language' => $language));
                redirect(base_url() . 'admin_dashboard/');
            } elseif ($lastId == "Invalid") {
                set_message('Invalid login details', 'e');
                redirect(admin_url());
            } elseif ($lastId == "Inactive") {
                set_message(lang('Your account is not active. Please contact administrator'), 'e');
                redirect(admin_url());
            } else {
                set_message($lastId, 'e');
                redirect(admin_url());
            }
        }
        $data['title'] = lang("Log in");
        $this->load->view('login/login', $data);
        hide_message();
    }

    public  function logout()
    {
        session_destroy();
        header('location:' . admin_url());
    }

    public function forgot_password()
    {
        if (isset($_SESSION['aUser']) && $_SESSION['aUser']->user_id > 0) {
            redirect(base_url() . 'admin_dashboard/');
        }
        if (isset($_POST['submitform'])) {
            $lastId = $this->oMainModel->forgot_password();
            if ($lastId > 0) {
                set_message("Your new password is sent to your email id");
                redirect(admin_url());
            } else {
                set_message($lastId, 'e');
            }
        }
        $data['title'] = lang('Password Reset');
        $this->load->view('login/forgot-password', $data);
        hide_message();
    }
}
