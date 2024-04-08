<?php
class Admin_iqac extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_iqac');
        $this->load->model('Uploads_model', 'oUploadsModel');
        $this->load->model('Iqac_meetings_model', 'oIqacMeetingsModel');
    }

    public function index()
    {
        $allowedActions = ['pdfs', 'meetings'];
        $action = !empty($_GET['action']) && in_array($_GET['action'], $allowedActions) ? $_GET['action'] : 'meetings';
        if (isset($_POST['submitform']))
        {
            if ($action == "pdfs")
            {
                $this->addPDF();
            }
            elseif ($action == "meetings")
            {
                $this->addMeeting();
            }
        }
        $data['action'] = $action;
        $data['aPDF'] = $this->oUploadsModel->list();
        $data['aMeeting'] = $this->oIqacMeetingsModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "IQAC";
        $data['menu'] = 'modules';
        $data['breadcrumb'] = array('' => 'IQAC');
        loadAdminView('iqac/index', $data);
        hide_message();
    }

    private function addPDF()
    {
        $response = $this->oUploadsModel->add(Uploads_model::CATEGORY_IQAC);
        if ($response['is_error'] == 0)
        {
            set_message('PDF saved successfully');
            redirect($this->getModuleUrl());
        }
        else
        {
            set_message($response['msg'], 'e');
        }
    }

    private function addMeeting()
    {
        $response = $this->oIqacMeetingsModel->add();
        if ($response['is_error'] == 0)
        {
            set_message('Meeting saved successfully');
            redirect($this->getModuleUrl() . '?action=meetings');
        }
        else
        {
            set_message($response['msg'], 'e');
        }
    }

    public function delete($choice, $id)
    {
        $redirect_url = '';
        $aWhere = ['id' => $id];
        if ($choice == Uploads_model::CATEGORY_IQAC)
        {
            $response = $this->oUploadsModel->remove($aWhere, Uploads_model::CATEGORY_IQAC);
            $redirect_url = base_url('iqac?action=pdfs');
        }
        elseif ($choice == 'meetings')
        {
            $response = $this->oIqacMeetingsModel->remove($aWhere);
            $redirect_url = base_url('iqac?action=meetings');
        }
        set_message($response['msg']);
        redirect($redirect_url);
    }
}
