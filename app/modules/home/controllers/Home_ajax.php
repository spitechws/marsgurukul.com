<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Home_ajax extends Admin_Controller
{

    function __construct()
    {
        parent::__construct();
        parent::setModuleUrl('home_ajax');
        $this->load->model('HomeModel', 'oMainModel');
        $this->load->model('admin/Common_model');
    }

    function save_enquiry()
    {
        $response = $this->oMainModel->save_enquiry();
        if ($response['is_error'] == 0)
        {
            $response['msg'] = 'Thank You for contacting us. We will assist you shortly';
        }
        $response['csrf_token_name'] = $this->security->get_csrf_token_name();
        $response['csrf_hash'] = $this->security->get_csrf_hash();
        echo json_encode($response);
    }

    function save_subscriber()
    {
        $response = $this->oMainModel->save_subscriber();
        if ($response['is_error'] == 0)
        {
            $response['msg'] = 'Thank You for contacting us. We will assist you shortly';
        }
        $response['csrf_token_name'] = $this->security->get_csrf_token_name();
        $response['csrf_hash'] = $this->security->get_csrf_hash();
        echo json_encode($response);
    }

    function save_feedback()
    {
        $response = $this->oMainModel->save_feedback();
        if ($response['is_error'] == 0)
        {
            $response['msg'] = 'Thank You for your feedback, we will get back to you soon..';
        }
        $response['csrf_token_name'] = $this->security->get_csrf_token_name();
        $response['csrf_hash'] = $this->security->get_csrf_hash();
        echo json_encode($response);
    }

    function job_apply()
    {
        $response = $this->oMainModel->job_apply();
        if ($response['is_error'] == 0)
        {
            $response['msg'] = 'You have successfully applied for this job. Our HR team will send you updates on your registered email id.';
        }
        $response['csrf_token_name'] = $this->security->get_csrf_token_name();
        $response['csrf_hash'] = $this->security->get_csrf_hash();
        echo json_encode($response);
    }

    function career_apply()
    {
        $response = $this->oMainModel->career_apply();
        if ($response['is_error'] == 0)
        {
            $response['message'] = 'You have successfully applied. Our HR team will contact you soon.';
        }
        $response['csrf_token_name'] = $this->security->get_csrf_token_name();
        $response['csrf_hash'] = $this->security->get_csrf_hash();
        echo json_encode($response);
    }

   
}
