<?php

class Custom_model extends Content_model
{
    public function add()
    {
        $this->form_validation->set_rules('title', 'Page Section', "required");
        $this->form_validation->set_rules('short_content', 'Component Name', "required");
        $this->form_validation->set_rules('long_content', 'Custom HTML', "required");
        if ($this->form_validation->run()) {
            $title = $this->input->post('title');
            $short_content = $this->input->post('short_content');
            $long_content = $this->input->post('long_content');

            $aInput = array(
                "title " => $title,
                "short_content " => $short_content,
                "long_content " => $long_content,
            );
            $lastId = $this->saveContent($aInput);
            $this->response['msg'] = $lastId;
        } else {
            $this->response['is_error'] = 1;
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }

    public function list($select = '*', $aWhere = [])
    {
        $this->db->select($select);
        $this->db->from(tbl_prefix() . $this->getTable() . ' as t1');
        $this->db->where($aWhere);
        $this->db->where('module_id', $this->getModule()->id);
        if (!empty($_GET['search_key'])) {
            $this->db->like('title', $_GET['search_key']);
        }
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        return parent::customPagination($res);
    }
}
