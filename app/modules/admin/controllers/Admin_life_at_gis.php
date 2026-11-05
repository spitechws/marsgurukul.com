<?php

class Admin_life_at_gis extends Admin_Controller
{

    const TITLE = 'Life at GIS';
    const VIEW_FOLDER = 'life_at_gis';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Life_at_gis_model', 'oMainModel');
        $this->oMainModel->init($this, MODULE_LIFE_AT_GIS);
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = ['' => $data['title']];
        loadAdminView(self::VIEW_FOLDER . '/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Record saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }

        $aContentInfo = new stdClass();
        if ($editId > 0) {
            $aContentInfo = $this->oMainModel->details(['id' => $editId]);
        }

        // Get parent options (top-level items only)
        $this->db->where('module_id', MODULES[MODULE_LIFE_AT_GIS]);
        $this->db->where('parent_id', 0);
        $this->db->order_by('sort_order', 'ASC');
        $aParents = $this->db->get(tbl_prefix() . 'content')->result();

        $data['aContentInfo'] = $aContentInfo;
        $data['aParents'] = $aParents;
        $data['aMediaList'] = $editId > 0 ? $this->oMainModel->getMedia($editId) : [];
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = [$this->getModuleUrl() => self::TITLE, '' => ($editId > 0 ? 'Edit' : 'Add')];
        loadAdminView(self::VIEW_FOLDER . '/form', $data);
        hide_message();
    }

    public function delete($id = 0)
    {
        if ($id > 0) {
            $this->oMainModel->deleteContent($id);
            set_message('Record deleted');
        }
        redirect($this->getModuleUrl());
    }

    public function addMedia($itemId = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mediaType = $this->input->post('media_type', true);
            $caption = $this->input->post('caption', true);

            if ($mediaType === 'image') {
                $upload = fileUpload('media_file', 'content');
                if (!$upload['status']) {
                    set_message($upload['file'], 'e');
                    redirect($this->getModuleUrl() . '/add/' . $itemId);
                    return;
                }
                $value = $upload['file'];
            } elseif ($mediaType === 'youtube') {
                $url = $this->input->post('media_url', true);
                if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
                    $value = $m[1];
                } else {
                    $value = $url;
                }
            } else {
                $value = '';
            }

            if (!empty($value)) {
                $this->oMainModel->addMedia($itemId, $mediaType, $value, $caption);
                set_message('Media added');
            }
        }
        redirect($this->getModuleUrl() . '/add/' . $itemId);
    }

    public function deleteMedia($mediaId = 0, $itemId = 0)
    {
        if ($mediaId > 0) {
            $this->oMainModel->removeMediaItem($mediaId);
            set_message('Media removed');
        }
        redirect($this->getModuleUrl() . '/add/' . $itemId);
    }
}
