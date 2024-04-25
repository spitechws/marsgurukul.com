<?php


class Admin_achievements extends Admin_Controller
{

    const TITLE = 'Achievements';
    const VIEW_FOLDER = 'achievements';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(ucwords(str_replace(' ', '_', strtolower(self::TITLE)) . '_model'), 'oMainModel');
        $this->oMainModel->init($this, MODULE_ACHIEVEMENTS);
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = ucwords(self::TITLE);
        $data['breadcrumb'] = ['' => $data['title']];
        loadAdminView(self::VIEW_FOLDER . '/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message(ucwords(self::TITLE) . ' saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }

        $data['aContentInfo'] = $this->oMainModel->details(['id' => $editId]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = ucwords(self::TITLE);
        $data['breadcrumb'] = [$this->getModuleUrl() => $data['title'], '' => 'Manage'];
        loadAdminView(self::VIEW_FOLDER . '/form', $data);
    }

    public function delete($id = 0)
    {
        $this->oMainModel->delete(["id" => $id]);
        set_message(ucwords(self::TITLE) . " deleted succesffully");
        redirect($this->getModuleUrl());
    }
}
