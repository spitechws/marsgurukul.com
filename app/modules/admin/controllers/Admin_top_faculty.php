<?php


class Admin_top_faculty extends Admin_Controller
{

    const TITLE = 'Top Faculty';
    const VIEW_FOLDER = 'top_faculty';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(ucwords(str_replace(' ', '_', strtolower(self::TITLE)) . '_model'), 'oMainModel');
        $this->oMainModel->init($this, MODULE_TOP_FACULTY);
    }

    public function index()
    {
        $str_select = 't1.*';
        $data['aGrid'] = $this->oMainModel->list($str_select);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = ['' => self::TITLE];
        loadAdminView(self::VIEW_FOLDER . '/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform']))
        {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0)
            {
                set_message(self::TITLE . ' saved successfully');
                redirect($this->getModuleUrl());
            }
            else
            {
                set_message($response['msg'], 'e');
            }
        }

        $data['aContentInfo'] = $this->oMainModel->details(['id' => $editId]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = [$this->getModuleUrl() => self::TITLE, '' => 'Manage'];
        loadAdminView(self::VIEW_FOLDER . '/form', $data);
    }

    public function delete($id = 0)
    {
        $this->oMainModel->delete(["id" => $id]);
        set_message(self::TITLE . " deleted succesffully");
        redirect($this->getModuleUrl());
    }
}
