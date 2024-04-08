<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Department_model extends MY_Model
{

    const DEPARTMENT_LIST = [
        'english' => 'English',
        'geography' => 'Geography',
        'hindi' => 'Hindi',
        'history' => 'History',
        'sociology' => 'Sociology',
        'political-science' => 'Political Science',
        'bed' => 'B.Ed',
        'mandatory-disclosures' => 'Mandatory Disclosures',
        'computer-science' => 'Computer Science',
        'commerce' => 'Commerce',
        'master-of-social-work' => 'Master of Social Work',
        'yoga' => 'Yoga',
        'science' => 'Science',
        'physics' => 'Physics',
        'chemistry' => 'Chemistry',
        'microbiology' => 'Microbiology',
        'zoology' => 'Zoology',
        'botany' => 'Botany',
        'biotechnology' => 'Biotechnology',
        'mathematics' => 'Mathematics',
        'other' => 'Other',
    ];

    function __construct()
    {
        parent::__construct();
        parent::setTable('department');
    }

    function add()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('name', 'Page Name', 'required');
        $this->form_validation->set_rules('vision', 'Vision', 'required');
        $this->form_validation->set_rules('facilities', 'Facilities', 'required');
        if ($this->form_validation->run())
        {
            $name = $this->input->post('name', true);
            $vision = $this->input->post('vision', true);
            $facilities = $this->input->post('facilities', true);
            $courses = $this->input->post('courses', true);
            $aInput = array(
                "courses" => $courses,
                "name" => filterValue($name),
                "vision" => filterValue($vision),
                "facilities" => filterValue($facilities),
            );
            $_POST['rowId'] = $editId;
            $lastId = parent::save($this->getTable(), $aInput, 'id');
            $response['msg'] = $lastId;
        }
        else
        {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    function list($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . $this->getTable() . ' as t1');
        if (isset($_GET['search_key']) && $_GET['search_key'] != '')
        {
            $this->db->like('name', $_GET['search_key']);
        }
        $this->db->where($aWhere);
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3))
        {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }
}
