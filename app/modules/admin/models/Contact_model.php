<?php

class Contact_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        parent::setTable('contact');
    }


    public function list($str_select = '*', $aWhere = [])
    {
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . $this->getTable() . ' as t1');
        $this->db->where($aWhere);
        if (isset($_GET['search'])) {
            if (!empty($_GET['search_key'])) {
                $this->db->like('name', $_GET['search_key']);
                $this->db->or_like('mobile', $_GET['search_key']);
            }
            if (!empty($_GET['designation'])) {
                $this->db->where('designation', $_GET['designation']);
            }
            if (!empty($_GET['department'])) {
                $this->db->where('department', $_GET['department']);
            }
        }
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }

    public function add()
    {
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('name', 'Name', "required");
        $this->form_validation->set_rules('designation', 'Designation', "required");
        if ($this->form_validation->run()) {
            $name = $this->input->post('name');
            $designation = $this->input->post('designation');
            $department = $this->input->post('department');
            $title = $this->input->post('title');
            $qualification = $this->input->post('qualification');
            $mobile = $this->input->post('mobile');
            $message = $this->input->post('message');
            $subject = $this->input->post('subject');
            $staff_section = $this->input->post('staff_section');

            $photo = fileUpload('photo', 'contact');
            $photo = $photo['status'] ? $photo['file'] : '';

            $aInput = array(
                "photo " => $photo,
                "name" => $name,
                "department" => $department,
                "title" => $title,
                "message" => $message,
                "qualification" => $qualification,
                "mobile" => $mobile,
                "designation" => filterValue($designation),
                "subject" => $subject,
                "staff_section" => $staff_section,
            );
            $_POST['rowId'] = $editId;
            $lastId = $this->save($this->getTable(), $aInput, 'id');
            $thisresponse['msg'] = $lastId;
            $this->response['is_error'] = 0;
        } else {
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }

    public function remove(array $aWhere)
    {
        deleteMedia($this->getTable(), $aWhere, 'photo', 'contact');
        $this->db->delete(tbl_prefix() . $this->getTable(), $aWhere);
        $this->response['msg'] = 'Contact deleted successfully';
        return $this->response;
    }
}
