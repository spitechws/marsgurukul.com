<?php
class Admin_uploads extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_uploads');
        $this->load->model('Uploads_model', 'oMainModel');
    }

    public function index()
    {
        $allowedActions = [
            'cbse_mandatory' => 'multiple',
            'examination' => 'multiple',
            'assignment' => 'multiple',
            'class_time_table' => 'multiple',
            'academic_calendar' => 'multiple',
            'general' => 'single',
        ];

        $action = !empty($_GET['action']) && array_key_exists($_GET['action'], $allowedActions) ? $_GET['action'] : 'general';
        if (isset($_POST['submitform'])) {
            if ($allowedActions[$action] == 'multiple') {
                $response = $this->oMainModel->uploadMultiple($action);
            } else {
                $response = $this->oMainModel->uploadSingle();
            }
            if ($response['is_error'] == 0) {
                set_message('PDF saved successfully');
                redirect($this->getModuleUrl() . '?action=' . $action);
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = (object) get_config();
        $data['view'] = $allowedActions[$action];
        $data['action'] = $action;
        $data['aCategory'] = pdfCategory($action);
        $data['aPDF'] = $this->oMainModel->list(['module' => $action]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Upload PDFs (" . ucwords(str_replace('_', ' ', $action)) . ")";
        $data['breadcrumb'] = ['' => 'Upload PDFs'];
        loadAdminView('uploads/index', $data);
        hide_message();
    }

    public function delete($module, $id)
    {
        $response = $this->oMainModel->remove(['id' => $id], $module);
        set_message($response['msg']);
        redirect($this->getModuleUrl('?action=' . $module));
    }
}
