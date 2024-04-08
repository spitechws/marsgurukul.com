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



    public function saveEnquiry()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('mobile', 'Mobile Number', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required');
        if ($this->form_validation->run()) {
            $name = $this->input->post('name', true);
            $mobile = $this->input->post('mobile', true);
            $email = $this->input->post('email', true);
            $message = $this->input->post('message', true);
            $aInput = array(
                "name" => filterValue($name),
                "mobile" => filterValue($mobile),
                "email" => filterValue($email),
                "message" => filterValue($message),
                'created_date' => date('Y-m-d H:i:s')
            );
            $this->db->insert(tbl_prefix() . 'enquiry', $aInput);
            $response['msg'] = $this->db->insert_id();
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }
}
