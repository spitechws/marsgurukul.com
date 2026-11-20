<?php

class Admin_activities extends Admin_Controller
{

    const TITLE = 'Activities';
    const VIEW_FOLDER = 'activities';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Activities_model', 'oMainModel');
        $this->oMainModel->init($this, MODULE_ACTIVITIES);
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

        $data['aContentInfo'] = $aContentInfo;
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

    public function addMedia($activityId = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mediaType = $this->input->post('media_type', true);
            $caption = $this->input->post('caption', true);

            if ($mediaType === 'image') {
                $upload = fileUpload('media_file', 'content');
                if (!$upload['status']) {
                    set_message($upload['file'], 'e');
                    redirect($this->getModuleUrl() . '/add/' . $activityId);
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
                $this->oMainModel->addMedia($activityId, $mediaType, $value, $caption);
                set_message('Media added');
            }
        }
        redirect($this->getModuleUrl() . '/add/' . $activityId);
    }

    public function deleteMedia($mediaId = 0, $activityId = 0)
    {
        if ($mediaId > 0) {
            $this->oMainModel->removeMediaItem($mediaId);
            set_message('Media removed');
        }
        redirect($this->getModuleUrl() . '/add/' . $activityId);
    }
}
