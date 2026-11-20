<?php


class Admin_facilities extends Admin_Controller
{

    const TITLE = 'Campus Review';
    const VIEW_FOLDER = 'facilities';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Facilities_model', 'oMainModel');
        $this->oMainModel->init($this, MODULE_FACILITIES);
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = ucwords(self::TITLE);
        $data['breadcrumb'] = ['' => $data['title']];
        loadAdminView(self::VIEW_FOLDER . '/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {

        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message(ucwords(self::TITLE) . ' saved successfully');
                // Stay on the same record so the Media Gallery becomes usable
                // immediately after creating a new facility.
                $savedId = $editId > 0 ? $editId : (int) $response['msg'];
                if ($savedId > 0) {
                    redirect($this->getModuleUrl() . '/add/' . $savedId);
                }
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }

        $data['aContentInfo'] = $this->oMainModel->details(['id' => $editId]);
        $data['aMediaList'] = $editId ? $this->oMainModel->getMedia($editId) : [];
        // Get parent options (top-level facilities only)
        $data['aParents'] = $this->oMainModel->module(MODULE_FACILITIES)->all(['parent_id' => 0]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = ucwords(self::TITLE);
        $data['breadcrumb'] = [$this->getModuleUrl() => $data['title'], '' => 'Manage'];
        loadAdminView(self::VIEW_FOLDER . '/form', $data);
    }

    public function delete($id = 0)
    {
        $this->oMainModel->delete(["id" => $id]);
        set_message(ucwords(self::TITLE) . " deleted successfully");
        redirect($this->getModuleUrl());
    }

    /**
     * Add media (image or youtube) to a facility
     */
    public function addMedia($facilityId = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mediaType = $this->input->post('media_type');
            $caption = $this->input->post('caption', true);
            $value = '';

            if ($mediaType === 'youtube') {
                $url = $this->input->post('youtube_url', true);
                // Extract video ID from URL
                if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
                    $value = $m[1];
                } else {
                    $value = $url; // assume raw ID
                }
            } else {
                $upload = fileUpload('media_image', 'content');
                $value = $upload['status'] ? $upload['file'] : '';
            }

            if (!empty($value)) {
                $this->oMainModel->addMedia($facilityId, $mediaType, $value, $caption);
                set_message('Media added successfully');
            } else {
                set_message('Failed to add media', 'e');
            }
        }
        redirect($this->getModuleUrl() . '/add/' . $facilityId);
    }

    /**
     * Delete a media item
     */
    public function deleteMedia($mediaId = 0, $facilityId = 0)
    {
        $this->oMainModel->removeMediaItem($mediaId);
        set_message('Media deleted');
        redirect($this->getModuleUrl() . '/add/' . $facilityId);
    }
}
