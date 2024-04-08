<?php
class Gallery_model extends Content_model
{
    public function add()
    {
        $this->form_validation->set_rules('title', 'Gallery Title', "required");
        $this->form_validation->set_rules('short_content', 'Category', "required");
        if ($this->form_validation->run()) {
            $title = $this->input->post('title');
            $category = $this->input->post('short_content');
            $description = $this->input->post('long_content');

            $aInput = array(
                "title " => $title,
                "short_content " => $category,
                'long_content' => $description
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
        $this->db->where('parent_id', 0);
        if (!empty($_GET['search_key'])) {
            $this->db->like('title', $_GET['search_key']);
        }
        $this->db->order_by("id", 'desc');
        $res = $this->db->get()->result();
        foreach ($res as $key => $value) {
            $this->db->select('id,image,title');
            $this->db->from(tbl_prefix() . $this->getTable());
            $this->db->where('parent_id', $value->id);
            $this->db->order_by('id', 'desc');
            $res[$key]->aImage = $this->db->get()->result();
        }
        return $res;
    }

    public function addImage()
    {
        $this->form_validation->set_rules('title', 'Title', "required");
        if ($this->form_validation->run()) {
            $parent_id = $this->input->post('parent_id');
            $title = $this->input->post('title');
            $image = fileUpload('image');

            if ($image[STATUS]) {
                $aInput = array(
                    "parent_id " => $parent_id,
                    "title " => $title,
                    "image " => $image['file'],
                );
                $this->response['msg'] = $this->saveContent($aInput);
            } else {
                $this->response['is_error'] = 1;
                $this->response['msg'] = $image['file'];
            }
        } else {
            $this->response['is_error'] = 1;
            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }
}
