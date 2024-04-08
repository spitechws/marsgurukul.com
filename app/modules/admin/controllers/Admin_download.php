<?php


class Admin_download extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_download');
        $this->load->model('Download_model', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->get_list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Download";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Download');
        loadAdminView('download/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Attachment saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $aContentInfo = get_row('download', array("download_id" => $editId));
        $data['aContentInfo'] = $aContentInfo;

        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Download Manage";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('admin_download' => 'Download List', "" => "Manage");
        loadAdminView('download/form', $data);
    }

    public function delete($delete_id = 0)
    {
        $aWhere = array("download_id" => $delete_id);
        $row = get_row('download', $aWhere);
        if (isset($row->download_id)) {
            $file_path = config_item('media_path') . DIRECTORY_SEPARATOR . 'download/' . $row->attachment;
            @unlink($file_path);
            $this->db->delete(tbl_prefix() . 'download', $aWhere);
            set_message("Attachment deleted succesffully");
            redirect($this->getModuleUrl());
        }
    }
}
