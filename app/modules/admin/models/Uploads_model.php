<?php

class Uploads_model extends MY_Model
{


    public function __construct()
    {
        parent::__construct();
        parent::setTable('uploads');
    }


    public function list($aWhere = [])
    {
        return get_rows($this->tbl_name, $aWhere);
    }

    public function uploadMultiple($module)
    {
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('title', 'Title', "required");
        $this->form_validation->set_rules('category', 'Category', "required");
        if ($this->form_validation->run()) {
            $title = $this->input->post('title');
            $category = $this->input->post('category');
            $class = $this->input->post('class'); // Get class from form
            $pdf_file = fileUpload('file_name');
            if ($pdf_file['status']) {
                $aInput = array(
                    "module" => $module,
                    "file_name" => $pdf_file['file'],
                    "title" => filterValue($title),
                    "category" => filterValue($category),
                    "class" => filterValue($class) // Save class
                );
                $_POST['rowId'] = $editId;
                $lastId = parent::save($this->getTable(), $aInput, 'id');
                $this->response['msg'] = $lastId;
                $this->response['is_error'] = 0;
            } else {
                $this->response['msg'] = $pdf_file['file'];
            }
        } else {
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }

    public function uploadSingle()
    {
        $prospectus = fileUpload('prospectus', 'site_settings');
        $fees_structure = fileUpload('fees_structure', 'site_settings');
        $mess_fees = fileUpload('mess_fees', 'site_settings');
        $academic_calendar = fileUpload('academic_calendar', 'site_settings');
        $cbsc_mandatory_disclosure = fileUpload('cbsc_mandatory_disclosure', 'site_settings');
        $aInput = array(
            "mess_fees" => $mess_fees['file'],
            "prospectus" => $prospectus['file'],
            "fees_structure" => $fees_structure['file'],
            "academic_calendar" => $academic_calendar['file'],
            "cbsc_mandatory_disclosure" => $cbsc_mandatory_disclosure['file'],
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

    public function remove(array $aWhere, $media_dir)
    {
        deleteMedia($this->getTable(), $aWhere, 'file_name', $media_dir);
        $this->db->delete(tbl_prefix() . $this->getTable(), $aWhere);
        $this->response['msg'] = 'PDF deleted successfully';
        return $this->response;
    }
}
