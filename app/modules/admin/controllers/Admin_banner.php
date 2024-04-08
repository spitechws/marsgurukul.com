<?php

class Admin_banner extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_banner');
        $this->load->model('Banner_model', 'oMainModel');
    }

    public function index()
    {
        $str_select = 't1.*';
        $data['aGrid'] = $this->oMainModel->get_list($str_select);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Banner");
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Banner');
        loadAdminView('banner/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Banner saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $aContentInfo = get_row('banner', array("banner_id" => $editId));
        $data['aContentInfo'] = $aContentInfo;

        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Banner");
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Banner');
        loadAdminView('banner/form', $data);
    }

    public function delete($delete_id = 0)
    {
        $aWhere = array("banner_id" => $delete_id);
        $row = get_row('banner', $aWhere);
        if (isset($row->banner_id)) {
            $file_path = config_item('media_path') . DIRECTORY_SEPARATOR . 'banner/' . $row->image;
            @unlink($file_path);
            $this->db->delete(tbl_prefix() . 'banner', $aWhere);
            set_message("Banner deleted succesffully");
            redirect($this->getModuleUrl());
        }
    }
}
