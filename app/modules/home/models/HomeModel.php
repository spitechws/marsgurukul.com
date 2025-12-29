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

    public function career_apply()
    {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('mobile', 'Mobile Number', 'required');
        
        if ($this->form_validation->run()) {
            $name = $this->input->post('name', true);
            $email = $this->input->post('email', true);
            $mobile = $this->input->post('mobile', true);
            $message = $this->input->post('message', true);
            $career_id = $this->input->post('career_id', true);
            
            // Handle file upload
            $resume = '';
            if (!empty($_FILES['resume']['name'])) {
                $upload = fileUpload('resume', 'job_application');
                if ($upload['status']) {
                    $resume = $upload['file'];
                } else {
                    $this->response['is_error'] = 1;
                    $this->response['msg'] = $upload['file'];
                    return $this->response;
                }
            }
            
            $aInput = array(
                "career_id" => filterValue($career_id) ? filterValue($career_id) : 1,
                "name" => filterValue($name),
                "email" => filterValue($email),
                "mobile" => filterValue($mobile),
                "resume" => $resume,
                "message" => filterValue($message),
                "created_date" => date('Y-m-d H:i:s')
            );
            
            $this->db->insert(tbl_prefix() . 'job_application', $aInput);
            $this->response['is_error'] = 0;
            $this->response['msg'] = 'Application submitted successfully';
        } else {
            $this->response['is_error'] = 1;
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }
}
