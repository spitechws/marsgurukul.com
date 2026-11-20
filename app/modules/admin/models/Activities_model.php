<?php

class Activities_model extends Content_model
{

    public function add()
    {
        $this->form_validation->set_rules('title', 'Title', "required");
        $this->form_validation->set_rules('short_content', 'Short Description', "required");
        if ($this->form_validation->run()) {
            $title = $this->input->post('title');
            $long_content = $this->input->post('long_content');
            $short_content = $this->input->post('short_content');
            $sort_order = (int) $this->input->post('sort_order');

            $image = fileUpload('image');
            $image = $image['status'] ? $image['file'] : '';

            $aInput = array(
                "title " => $title,
                "slug " => slug($title),
                "image" => $image,
                "long_content " => $long_content,
                "short_content " => $short_content,
                "sort_order" => $sort_order,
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
        $this->db->order_by("t1.sort_order", 'asc');
        $this->db->order_by("t1.id", 'asc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        return parent::customPagination($res);
    }

    /**
     * Get media items for an activity (reuses facility_media table)
     */
    public function getMedia($activityId)
    {
        $this->db->where('facility_id', (int) $activityId);
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        return $this->db->get(tbl_prefix() . 'facility_media')->result();
    }

    public function addMedia($activityId, $mediaType, $value, $caption = '')
    {
        $data = [
            'facility_id' => (int) $activityId,
            'media_type' => $mediaType,
            'value' => $value,
            'caption' => $caption,
            'sort_order' => 0,
            'created_date' => date('Y-m-d H:i:s'),
            'created_by' => isset($_SESSION['aUser']->user_id) ? $_SESSION['aUser']->user_id : 1,
        ];
        $this->db->insert(tbl_prefix() . 'facility_media', $data);
        return $this->db->insert_id();
    }

    public function removeMediaItem($mediaId)
    {
        $this->db->delete(tbl_prefix() . 'facility_media', ['id' => (int) $mediaId]);
        return true;
    }

    /**
     * Delete an activity record along with its media rows and uploaded image
     * files (both the cover image and any facility_media attachments).
     *
     * @param  int $id
     * @return bool
     */
    public function deleteContent($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }
        $table    = tbl_prefix() . $this->getTable();
        $media    = tbl_prefix() . 'facility_media';
        $moduleId = $this->getModule()->id;
        $imgDir   = config_item('media_path') . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR;

        // Collect the record id + any child ids (defensive; activities are flat today)
        $ids = [$id];
        $this->db->select('id');
        $this->db->where('parent_id', $id);
        $this->db->where('module_id', $moduleId);
        foreach ($this->db->get($table)->result() as $child) {
            $ids[] = (int) $child->id;
        }

        // Remove media image files, then media rows
        $this->db->where_in('facility_id', $ids);
        $this->db->where('media_type', 'image');
        $aMedia = $this->db->get($media)->result();
        foreach ($aMedia as $m) {
            if (!empty($m->value) && is_file($imgDir . $m->value)) {
                @unlink($imgDir . $m->value);
            }
        }
        $this->db->where_in('facility_id', $ids);
        $this->db->delete($media);

        // Remove cover image files of the records
        $this->db->select('image');
        $this->db->where_in('id', $ids);
        foreach ($this->db->get($table)->result() as $row) {
            if (!empty($row->image) && is_file($imgDir . $row->image)) {
                @unlink($imgDir . $row->image);
            }
        }

        // Delete the content rows (record + children)
        $this->db->where_in('id', $ids);
        $this->db->delete($table);
        return true;
    }
}
