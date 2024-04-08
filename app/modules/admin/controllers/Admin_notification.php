<?php


class Admin_notification extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_notification');
        $this->load->model('Notification_model', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->get_list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Notification";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'Notification');
        loadAdminView('notification/index', $data);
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
        $aContentInfo = get_row('notification', array("notification_id" => $editId));
        $data['aContentInfo'] = $aContentInfo;

        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Notification Manage";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('admin_notification' => 'Notification List', "" => "Manage");
        loadAdminView('notification/form', $data);
    }

    public function delete($delete_id = 0)
    {
        $aWhere = array("notification_id" => $delete_id);
        $row = get_row('notification', $aWhere);
        if (isset($row->notification_id)) {
            $file_path = config_item('media_path') . DIRECTORY_SEPARATOR . 'notification/' . $row->attachment;
            @unlink($file_path);
            $this->db->delete(tbl_prefix() . 'notification', $aWhere);
            set_message("Attachment deleted succesffully");
            redirect($this->getModuleUrl());
        }
    }
}
