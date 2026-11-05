<?php

class Facilities_model extends Content_model
{

    public function add()
    {
        $this->form_validation->set_rules('title', 'Title', "required");
        $this->form_validation->set_rules('short_content', 'Short Description', "required");
        if ($this->form_validation->run()) {
            $title = $this->input->post('title');
            $long_content = $this->input->post('long_content');
            $short_content = $this->input->post('short_content');
            $parent_id = (int) $this->input->post('parent_id');
            $sort_order = (int) $this->input->post('sort_order');
            $external_link = trim($this->input->post('external_link', true));

            $image = fileUpload('image');
            $image = $image['status'] ? $image['file'] : '';

            $aInput = array(
                "title " => $title,
                "slug " => slug($title),
                "image" => $image,
                "long_content " => $long_content,
                "short_content " => $short_content,
                "parent_id" => $parent_id,
                "sort_order" => $sort_order,
                "external_link" => $external_link,
            );
            $lastId = $this->saveContent($aInput);
            $this->response['msg'] = $lastId;
            $this->response['is_error'] = 0;
        } else {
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
            $this->db->like('t1.title', $_GET['search_key']);
        }
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("t1.parent_id", 'asc');
        $this->db->order_by("t1.sort_order", 'asc');
        $this->db->order_by("t1.id", 'asc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        return parent::customPagination($res);
    }

    /**
     * Get media items for a facility
     */
    public function getMedia($facilityId)
    {
        $this->db->where('facility_id', (int) $facilityId);
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        return $this->db->get(tbl_prefix() . 'facility_media')->result();
    }

    /**
     * Add a media item (image or youtube)
     */
    public function addMedia($facilityId, $mediaType, $value, $caption = '')
    {
        $aInput = [
            'facility_id' => (int) $facilityId,
            'media_type' => $mediaType,
            'value' => $value,
            'caption' => $caption,
            'sort_order' => (int) $this->input->post('sort_order') ?: 0,
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => isset($_SESSION['adminId']) ? $_SESSION['adminId'] : 1,
        ];
        $this->db->insert(tbl_prefix() . 'facility_media', $aInput);
        return $this->db->insert_id();
    }

    /**
     * Delete a media item from facility_media
     */
    public function removeMediaItem($mediaId)
    {
        $row = get_row('facility_media', ['id' => (int) $mediaId]);
        if ($row && $row->media_type === 'image') {
            $filePath = FCPATH . 'media/content/' . $row->value;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        $this->db->delete(tbl_prefix() . 'facility_media', ['id' => (int) $mediaId]);
        return true;
    }
}
