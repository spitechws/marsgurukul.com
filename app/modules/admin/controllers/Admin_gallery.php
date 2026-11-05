<?php

class Admin_gallery extends Admin_Controller
{

    const TITLE = 'Gallery';
    const VIEW_FOLDER = 'gallery';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(self::TITLE . '_model', 'oMainModel');
        $this->oMainModel->init($this, MODULE_GALLERY);
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = ['' => self::TITLE];
        loadAdminView(self::VIEW_FOLDER . '/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0) {
                set_message('Gallery saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = $this->oMainModel->details(['id' => $editId]);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = self::TITLE;
        $data['breadcrumb'] = [$this->getModuleUrl() => self::TITLE, '' => 'Manage'];
        loadAdminView(self::VIEW_FOLDER . '/form', $data);
    }

    public function add_image($gallery_id = 0)
    {
        $aContentInfo = get_row('content', array("id" => $gallery_id));
        if (!isset($aContentInfo->id)) {
            set_message('Selected gallery does not exist.', 'e');
            redirect($this->getModuleUrl());
        }
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->addImage();
            if (!$response[IS_ERROR]) {
                set_message('Gallery image saved successfully');
                redirect($this->getModuleUrl());
            } else {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = $aContentInfo;
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Add Image : " . $aContentInfo->title;
        $data['breadcrumb'] = [$this->getModuleUrl() => self::TITLE, '' => 'Add Images to Gallery'];
        loadAdminView(self::VIEW_FOLDER . '/image-form', $data);
    }
    
    public function category_images($category_id = 0)
    {
        $aCategoryInfo = get_row('content', array("id" => $category_id, "parent_id" => 0));
        if (!isset($aCategoryInfo->id)) {
            set_message('Selected category does not exist.', 'e');
            redirect($this->getModuleUrl());
        }
        
        // Handle multiple image upload
        if (isset($_POST['submit_multiple'])) {
            $response = $this->oMainModel->addMultipleImages();
            if ($response['is_error'] == 0) {
                set_message($response['msg']);
                redirect($this->getModuleUrl() . 'category_images/' . $category_id);
            } else {
                set_message($response['msg'], 'e');
            }
        }
        
        // Handle single image upload
        if (isset($_POST['submitform'])) {
            $response = $this->oMainModel->addImage();
            if ($response['is_error'] == 0) {
                set_message('Image saved successfully');
                redirect($this->getModuleUrl() . 'category_images/' . $category_id);
            } else {
                set_message($response['msg'], 'e');
            }
        }
        
        $data['aCategoryInfo'] = $aCategoryInfo;
        $data['aImages'] = $this->oMainModel->getCategoryImages($category_id);
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "Manage Images : " . $aCategoryInfo->title;
        $data['breadcrumb'] = [
            $this->getModuleUrl() => self::TITLE, 
            '' => 'Manage Images'
        ];
        loadAdminView(self::VIEW_FOLDER . '/category-images', $data);
    }

    public function delete($delete_id = 0)
    {
        $row = get_row('content', ['id' => $delete_id]);
        if (isset($row->id)) {
            $aGalleryImages = get_rows('content', ['parent_id' => $delete_id]);
            foreach ($aGalleryImages as $row) {
                if (!empty($row->image)) {
                    $path = config_item('media_path') . DIRECTORY_SEPARATOR . 'content/' . $row->image;
                    @unlink($path);
                }
            }
            $this->oMainModel->delete(['parent_id' => $delete_id]);
            $this->oMainModel->delete(['id' => $delete_id]);
        }
        set_message('Gallery deleted successfully');
        redirect($this->getModuleUrl());
    }

    //------------Ajax Methods----------

    public function delete_img()
    {
        $aWhere = ['id' => $_POST['rowId']];
        $row = get_row('content', $aWhere);
        if (!empty($row->image)) {
            $path = config_item('media_path') . DIRECTORY_SEPARATOR . 'content/' . $row->image;
            @unlink($path);
            $this->oMainModel->delete($aWhere);
        }
    }

    /**
     * Ajax: shift a gallery category one slot up or down.
     * Returns is_error=0 only when a row actually moved, so the UI can tell the
     * difference between "already first/last" and a real failure.
     */
    public function change_order()
    {
        $response = [IS_ERROR => 1, 'msg' => 'Nothing moved'];
        $id = (int) $this->input->post('rowId');
        $direction = $this->input->post('direction') === 'up' ? 'up' : 'down';
        if ($id > 0 && $this->oMainModel->moveOrder($id, $direction)) {
            $response[IS_ERROR] = 0;
            $response['msg'] = 'Order updated';
        }
        echo json_encode($response);
    }
}
