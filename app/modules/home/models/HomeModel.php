<?php

class HomeModel extends Content_model
{

    public function __construct()
    {
        parent::__construct();
        parent::setTable('content');
    }

    public function postList($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'content as t1');
        $this->db->where('module_id', MODULES[MODULE_POST]);
        $this->db->where($aWhere);
        $this->db->order_by("id", 'desc');
        return $this->db->get()->result();
    }

    public function postDetails($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'content as t1');
        $this->db->where('module_id', MODULES[MODULE_POST]);
        $this->db->where($aWhere);
        $this->db->order_by("id", 'desc');
        return $this->db->get()->row();
    }


    public function galleryList($aWhere = [])
    {
        $this->db->select('*');
        $this->db->from(tbl_prefix() . 'content as');
        $this->db->where($aWhere);
        $this->db->where('module_id', MODULES[MODULE_GALLERY]);
        $this->db->where('parent_id', 0);
        $this->db->order_by("id", 'desc');
        $res = $this->db->get()->result();
        foreach ($res as $key => $value) {
            $this->db->select('id,image,title');
            $this->db->from(tbl_prefix() . 'content');
            $this->db->where('parent_id', $value->id);
            $this->db->order_by('id', 'desc');
            $res[$key]->aImage = $this->db->get()->result();
        }
        return $res;
    }



    public function saveAdmission()
    {

        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('mobile', 'Mobile Number', 'required');
        $this->form_validation->set_rules('gender', 'Gender', 'required');
        $this->form_validation->set_rules('student_name', 'Student Name', 'required');
        if ($this->form_validation->run()) {
            $name = $this->input->post('name', true);
            $mobile = $this->input->post('mobile', true);
            $email = $this->input->post('email', true);
            $message = $this->input->post('message', true);
            $class = $this->input->post('class', true);
            $gender = $this->input->post('gender', true);
            $student_name = $this->input->post('student_name', true);
            $address = $this->input->post('address', true);
            $aInput = array(
                "class" => filterValue($class),
                "gender" => filterValue($gender),
                "student_name" => filterValue($student_name),
                "address" => filterValue($address),
                "name" => filterValue($name),
                "mobile" => filterValue($mobile),
                "email" => filterValue($email),
                "message" => filterValue($message)
            );
            $this->response['msg'] = parent::save('admission', $aInput);
            $this->response['is_error'] = 0;
        } else {

            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }
}
