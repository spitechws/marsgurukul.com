<?php

class Contact_model extends MY_Model
{


    const CATEGORY_TEACHING_STAFF = 'teaching_staff';
    const CATEGORY_NON_TEACHING_STAFF = 'non_teaching_staff';

    const CATEGORY_LIST = [
        'admission_in_charge' => 'Admission In-charge',
        'hod' => 'FACULTY LIST (H.O.D.)',
        'official_staff' => 'Official Staff',
        self::CATEGORY_TEACHING_STAFF => 'Teaching Staff',
        self::CATEGORY_NON_TEACHING_STAFF => 'Non Teaching Staff',
    ];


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
            if (!empty($_GET['category'])) {
                $this->db->where('category', $_GET['category']);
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
        $response = $this->response;
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('name', 'Name', "required");
        $this->form_validation->set_rules('category', 'Category', "required");
        $this->form_validation->set_rules('department', 'Department', "required");
        $this->form_validation->set_rules('mobile', 'Mobile', "required");
        if ($this->form_validation->run()) {
            $name = $this->input->post('name');
            $category = $this->input->post('category');
            $department = $this->input->post('department');
            $designation = $this->input->post('designation');
            $qualification = $this->input->post('qualification');
            $mobile = $this->input->post('mobile');

            $photo = fileUpload('photo', 'contact');
            $photo = $photo['status'] ? $photo['file'] : '';

            $aInput = array(
                "photo " => $photo,
                "name" => $name,
                "department" => $department,
                "designation" => $designation,
                "qualification" => $qualification,
                "mobile" => $mobile,
                "category" => filterValue($category)
            );
            $_POST['rowId'] = $editId;
            $lastId = $this->save($this->getTable(), $aInput, 'id');
            $response['msg'] = $lastId;
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    public function remove(array $aWhere)
    {
        deleteMedia($this->getTable(), $aWhere, 'photo', 'contact');
        $this->db->delete(tbl_prefix() . $this->getTable(), $aWhere);
        $this->response['msg'] = 'Contact deleted successfully';
        return $this->response;
    }
}
