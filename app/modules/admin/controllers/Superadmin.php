<?php
class Superadmin extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('superadmin');
        $this->load->model('Superadmin_model', 'oMainModel');
        $this->load->model('Modules_model');
    }


    /* -------------General Settings-------------- */

    public function index()
    {
        if (isset($_POST['submitform'])) {
            $reesponse = $this->oMainModel->saveSettings();
            if ($reesponse['is_error'] == 0) {
                set_message('App settings saved successfully');
            } else {
                set_message($reesponse['msg'], 'e');
            }
            redirect($this->getModuleUrl());
        }
        $data['aContentInfo'] = (object) get_config();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Application Settings");
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('' => 'System Settings');
        loadAdminView('superadmin/system-settings', $data);
        hide_message();
    }

    //-----factory reset-----------

    public function factory_reset()
    {
        if (isset($_POST) && !empty($_POST)) {
            $reesponse = $this->oMainModel->factoryReset();
            if ($reesponse['status'] == 1) {
                set_message($reesponse['message']);
            } else {
                set_message($reesponse['message'], 'e');
            }
            redirect($this->getModuleUrl() . 'factory_reset/');
        }
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Factory Reset";
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('superadmin' => 'System Settings', '' => 'Factory Reset');
        loadAdminView('superadmin/factory_reset', $data);
        hide_message();
    }

    /* -------------Modules-------------- */

    public function modules()
    {
        //update modules.php constants
        $this->Modules_model->updateModules();
        $data['aGrid'] = $this->Modules_model->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Modules");
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('' => 'Modules');
        loadAdminView('superadmin/modules-index', $data);
        hide_message();
    }

    public function modules_add($edit_id = 0)
    {
        if (isset($_POST['submitform'])) {
            $response = $this->Modules_model->add();
            if ($response['is_error'] == 0) {
                set_message('Modules saved successfully');
                redirect($this->getModuleUrl() . 'modules/');
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = $this->Modules_model->details('', array('t1.id' => $edit_id));
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Modules");
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('superadmin/modules/' => 'Modules', '' => 'Manage');
        loadAdminView('superadmin/modules-form', $data);
        hide_message();
    }

    public function modules_file_generate($id = 0)
    {
        $row = get_row('modules', ['id' => $id]);
        if (!empty($row->title)) {
            $this->Modules_model->createModuleFiles($row->title);
        }
        set_message('Modules files generated successfully');
        redirect($this->getModuleUrl() . 'modules/');
    }

    public function module_delete($id)
    {
        $this->db->delete(tbl_prefix() . 'modules', ['id' => $id]);
        set_message('Modules deleted successfully');
        redirect($this->getModuleUrl() . 'modules/');
    }


    /* -------------Message Template-------------- */

    public  function message_template()
    {
        $data['aGrid'] = $this->oMainModel->get_message_template_list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Message Templates");
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('' => 'Message Templates');
        loadAdminView('superadmin/message-template-index', $data);
        hide_message();
    }

    public function message_template_add($edit_id = 0)
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->messageTemplateAdd();
            if ($response['is_error'] == 0) {
                set_message('Message Template saved successfully');
                redirect($this->getModuleUrl() . 'message_template/');
            } else {
                set_message($response['msg'], 'e');
            }
        }

        $data['aContentInfo'] = $this->oMainModel->get_message_template_details('', ['t1.template_id' => $edit_id]);

        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = lang("Message Templates");
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('superadmin/message_template/' => 'Message Templates', '' => 'Manage');
        loadAdminView('superadmin/message-template-form', $data);
        hide_message();
    }

    public function category()
    {
        $data['moduleUrl'] = base_url('superadmin/category');
        $data['title'] = 'Category';
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('' => 'Category');
        loadAdminView('superadmin/category-index', $data);
        hide_message();
    }

    public function category_add($edit_id = 0)
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->categoryAdd();
            if ($response['is_error'] == 0) {
                set_message('Category saved successfully');
                redirect($this->getModuleUrl() . 'category/');
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = get_row('category',['id' => $edit_id]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = 'Category';
        $data['menu'] = 'config';
        $data['breadcrumb'] = array('superadmin/category/' => 'Category', '' => 'Manage');
        loadAdminView('superadmin/category-form', $data);
        hide_message();
    }
}
