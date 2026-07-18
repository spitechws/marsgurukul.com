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
        // Handle logo upload
        $site_logo = '';
        if (!empty($_FILES['site_logo']['name'])) {
            $logoUpload = fileUpload('site_logo', 'site_settings');
            if ($logoUpload['status'] && !empty($logoUpload['file']) && $logoUpload['file'] != 'old_site_logo') {
                $site_logo = $logoUpload['file'];
            } else {
                if (!$logoUpload['status']) {
                    $this->response['is_error'] = 1;
                    $this->response['msg'] = $logoUpload['file'];
                    return $this->response;
                }
            }
        }
        
        // If no new logo uploaded, preserve old one
        if (empty($site_logo)) {
            $old_logo = isset($_POST['old_site_logo']) ? $_POST['old_site_logo'] : '';
            if (!empty($old_logo) && $old_logo != 'old_site_logo') {
                $site_logo = $old_logo;
            } else {
                // Get existing logo from database
                $existing = get_row('config', ['name' => 'site_logo']);
                if (!empty($existing->value)) {
                    $site_logo = $existing->value;
                }
            }
        }
        
        // Handle favicon upload
        $site_favicon = '';
        if (!empty($_FILES['site_favicon']['name'])) {
            $faviconUpload = fileUpload('site_favicon', 'site_settings');
            if ($faviconUpload['status'] && !empty($faviconUpload['file']) && $faviconUpload['file'] != 'old_site_favicon') {
                $site_favicon = $faviconUpload['file'];
            } else {
                if (!$faviconUpload['status']) {
                    $this->response['is_error'] = 1;
                    $this->response['msg'] = $faviconUpload['file'];
                    return $this->response;
                }
            }
        }
        
        // If no new favicon uploaded, preserve old one
        if (empty($site_favicon)) {
            $old_favicon = isset($_POST['old_site_favicon']) ? $_POST['old_site_favicon'] : '';
            if (!empty($old_favicon) && $old_favicon != 'old_site_favicon') {
                $site_favicon = $old_favicon;
            } else {
                // Get existing favicon from database
                $existing = get_row('config', ['name' => 'site_favicon']);
                if (!empty($existing->value)) {
                    $site_favicon = $existing->value;
                }
            }
        }
        
        // Handle popup image upload
        $popup_image = '';
        if (!empty($_FILES['popup_image']['name'])) {
            $popupUpload = fileUpload('popup_image', 'site_settings');
            if ($popupUpload['status'] && !empty($popupUpload['file']) && $popupUpload['file'] != 'old_popup_image') {
                $popup_image = $popupUpload['file'];
            } else {
                if (!$popupUpload['status']) {
                    $this->response['is_error'] = 1;
                    $this->response['msg'] = $popupUpload['file'];
                    return $this->response;
                }
            }
        }
        
        // If no new popup image uploaded, preserve old one
        if (empty($popup_image)) {
            $old_popup = isset($_POST['old_popup_image']) ? $_POST['old_popup_image'] : '';
            if (!empty($old_popup) && $old_popup != 'old_popup_image') {
                $popup_image = $old_popup;
            } else {
                $existing = get_row('config', ['name' => 'popup_image']);
                if (!empty($existing->value)) {
                    $popup_image = $existing->value;
                }
            }
        }
        
        $aInput = array(
            "site_logo" => $site_logo,
            "site_favicon" => $site_favicon,
            "popup_image" => $popup_image,
            "logo_width" => isset($_POST['logo_width']) ? $_POST['logo_width'] : '',
            "logo_height" => isset($_POST['logo_height']) ? $_POST['logo_height'] : '',
        );
        $appSetting = [];
        foreach (APP_SETTINGS as $key => $value) {
            $appSetting[$key] = isset($_POST[$key]) ? $_POST[$key] : '';
        }
        $aInput = array_merge($appSetting, $aInput);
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
