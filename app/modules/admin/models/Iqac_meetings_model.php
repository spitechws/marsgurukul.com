<?php

class Iqac_meetings_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        parent::setTable('iqac_meetings');
    }

    public function list($aWhere = [])
    {
        return get_rows($this->tbl_name, $aWhere);
    }

    public function add()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('composition', 'IQAC Composition', "required");
        $this->form_validation->set_rules('no_of_meeting', 'No of Meetings', "required");
        if ($this->form_validation->run())
        {
            $composition = $this->input->post('composition');
            $no_of_meeting = $this->input->post('no_of_meeting');


            $aInput = array(
                "composition" => $composition,
                "no_of_meeting" => filterValue($no_of_meeting),
            );
            $_POST['rowId'] = $editId;
            $lastId = parent::save('iqac_meetings', $aInput, 'id');
            $response['msg'] = $lastId;
        }
        else
        {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    public function remove(array $aWhere)
    {
        $this->db->delete(tbl_prefix() . $this->tbl_name, $aWhere);
        $this->response['msg'] = 'Meeting deleted successfully';
        return $this->response;
    }
}
