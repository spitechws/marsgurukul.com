<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Current_openings_model extends MY_Model
{

    function __construct()
    {
        parent::__construct();
        parent::setTable('current_openings');
    }

    function add()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('post_name', 'Post Name', "required");
        $this->form_validation->set_rules('number_of_posts', 'Number of Posts', "required|numeric");
        
        if ($this->form_validation->run()) {
            $post_name = $this->input->post('post_name', true);
            $number_of_posts = $this->input->post('number_of_posts', true);
            $status = $this->input->post('status', true);
            $sequence_no = $this->input->post('sequence_no', true);

            $aInput = array(
                "post_name" => filterValue($post_name),
                "number_of_posts" => filterValue($number_of_posts),
                "status" => filterValue($status) ? filterValue($status) : 1,
                "sequence_no" => filterValue($sequence_no) ? filterValue($sequence_no) : 1
            );
            $_POST['rowId'] = $editId;
            $lastId = parent::save($this->tbl_name, $aInput, 'id');
            $response['msg'] = $lastId;
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    function get_list($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'current_openings as t1');
        $this->db->where($aWhere);
        if (isset($_GET['search_key']) && $_GET['search_key'] != '') {
            $this->db->like('post_name', $_GET['search_key']);
        }
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("sequence_no", 'asc');
        $this->db->order_by("id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }

    public function remove(array $aWhere, $media_dir = '')
    {
        $this->db->delete(tbl_prefix() . $this->getTable(), $aWhere);
        $this->response['msg'] = 'Current Opening deleted successfully';
        return $this->response;
    }
}

