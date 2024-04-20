<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard_model extends MY_Model
{

    function __construct()
    {
        parent::__construct();
        parent::setTable('user');
    }


    public function profile()
    {
        $editId = $this->input->post('user_id');
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('mobile', 'Mobile', "required|valid_unique_mobile[user,mobile,user_id,$editId]");
        if ($this->form_validation->run()) {
            $name = $this->input->post('name', true);
            $mobile = $this->input->post('mobile', true);
            $aInput = array(
                "name" => filterValue($name),
                "mobile" => filterValue($mobile)
            );
            $_POST['rowId'] = $editId;
            parent::save($this->tbl_name, $aInput, 'user_id', 1);
            $this->response['is_error'] = 0;
        } else {
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }

    public function changePassword()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $_SESSION['aUser']->user_id;
        $this->form_validation->set_rules('password', 'Old Password', 'required');
        $this->form_validation->set_rules('new_password', 'New Password', 'required');
        $this->form_validation->set_rules('re_password', 'Re Password', 'required|matches[new_password]');
        if ($this->form_validation->run()) {
            $password = $this->input->post('password', true);
            $re_password = $this->input->post('re_password', true);
            $row = get_row('user', ["user_id" => $editId, "password" => md5($password)]);
            if (isset($row) && is_object($row) && !empty($row)) {
                $aInput = array(
                    "password" => md5(filterValue($re_password))
                );
                $_POST['rowId'] = $editId;
                parent::save($this->tbl_name, $aInput, 'user_id');
            } else {
                $response['is_error'] = 1;
                $response['msg'] = "Please enter correct old passowrd.";
            }
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    public function saveSettings()
    {
        $site_logo = fileUpload('site_logo', 'site_settings');
        $site_favicon = fileUpload('site_favicon', 'site_settings');
        $aInput = array(
            "site_logo" => $site_logo['file'],
            "site_favicon" => $site_favicon['file'],
            "logo_width" => $_POST['logo_width'],
            "logo_height" => $_POST['logo_height'],
            "site_name" => $_POST['site_name'],
            "site_email" => $_POST['site_email'],
            "site_address" => $_POST['site_address'],
            "site_contact" => $_POST['site_contact'],
            "syllabus_link" => $_POST['syllabus_link'],
            "results_link" => $_POST['results_link'],
            "student_registration_link" => $_POST['student_registration_link'],
            "facebook" => $_POST['facebook'],
            "twitter" => $_POST['twitter'],
            "instagram" => $_POST['instagram'],
            "linkedin" => $_POST['linkedin'],
            "youtube" => $_POST['youtube'],
            'facebook_posts_iframe' => $_POST['facebook_posts_iframe']
        );
        foreach ($aInput as $key => $value) {
            $aWhere = ["name" => $key];
            $row = get_row('config', $aWhere);
            if (empty($row->name)) {
                $data = [
                    "name" => $key,
                    "value" => $value
                ];
                $this->db->insert(tbl_prefix() . 'config', $data);
            } else {
                $this->db->update(tbl_prefix() . 'config', ["value" => $value], $aWhere);
            }
        }
        $this->response['is_error'] = 0;
        return $this->response;
    }
}
