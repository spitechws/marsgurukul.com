<?php
class CmsModel extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        parent::setTable('cms');
    }

    public function add()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('cms_id');
        $this->form_validation->set_rules('page_title', 'Page Title', "required|valid_unique[cms,page_title,cms_id,$editId]");

        $this->form_validation->set_rules('meta_description', 'Meta Description', 'required');
        $this->form_validation->set_rules('meta_keywords', 'Meta Keywords', 'required');
        $this->form_validation->set_rules('meta_robots', 'Meta Robots', 'required');

        if ($this->form_validation->run())
        {
            $menu = $this->input->post('menu', true);
            $page_title = $this->input->post('page_title', true);
            $page_name = slug($page_title);
            $page_content = $this->input->post('page_content', true);
            $short_content = $this->input->post('short_content', true);
            $meta_keywords = $this->input->post('meta_keywords', true);
            $meta_description = $this->input->post('meta_description', true);
            $meta_robots = $this->input->post('meta_robots', true);
            $image = fileUpload('image', 'content');
            $image = $image['status'] ? $image['file'] : '';

            $aInput = array(
                "image" => $image,
                "page_name" => filterValue($page_name),
                "menu" => filterValue($menu),
                "page_title" => filterValue($page_title),
                "short_content" => filterValue($short_content),
                "page_content" => filterValue($page_content),
                "meta_keywords" => $meta_keywords,
                "meta_description" => $meta_description,
                "meta_robots" => $meta_robots
            );
            $_POST['rowId'] = $editId;
            $lastId = parent::save('cms', $aInput, 'cms_id');
            $response['msg'] = $lastId;
        }
        else
        {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    public function list($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'cms as t1');
        if (isset($_GET['search_key']) && $_GET['search_key'] != '')
        {
            $this->db->like('page_title', $_GET['search_key']);
            $this->db->or_like('page_name', $_GET['search_key']);
        }
        $this->db->where($aWhere);
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3))
        {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("edited_date", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }
}
