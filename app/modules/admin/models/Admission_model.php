<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admission_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        parent::setTable('admission');
    }

    public function get_list($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'admission as t1');
        $this->db->where($aWhere);
        if (isset($_GET['search_key']) && $_GET['search_key'] != '') {
            $this->db->like('name', $_GET['search_key']);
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
}
