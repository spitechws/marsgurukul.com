<?php

class Admin_cms extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        checkAdminLogin();
        parent::setModuleUrl('admin_cms');
        $this->load->model('CmsModel', 'oMainModel');
    }

    public function index()
    {
        $data['aGrid'] = $this->oMainModel->list();
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "CMS";
        $data['breadcrumb'] = array('' => 'CMS');
        loadAdminView('cms/index', $data);
        hide_message();
    }

    public function add($editId = 0)
    {
        if (isset($_POST['submitform']))
        {
            $response = $this->oMainModel->add();
            if ($response['is_error'] == 0)
            {
                set_message('CMS saved successfully');
                redirect($this->getModuleUrl());
            }
            else
            {
                set_message($response['msg'], 'e');
            }
        }
        $data['aContentInfo'] = get_row('cms', array("cms_id" => $editId));
        $data['moduleUrl'] = $this->getModuleUrl();
        $data['title'] = "CMS Manage";
        $data['breadcrumb'] = array('admin_cms' => 'CMS List', "" => "CMS Manage");
        loadAdminView('cms/form', $data);
    }

    public function delete($delete_id = 0)
    {
        $this->deleteMediaByIds(array($delete_id));
        $this->db->delete(tbl_prefix() . 'cms', array('cms_id' => $delete_id));
        set_message('CMS deleted successfully');
        redirect($this->getModuleUrl());
    }

    public function bulk_delete()
    {
        $ids = $this->input->post('ids');
        if (!empty($ids) && is_array($ids))
        {
            $ids = array_map('intval', $ids);
            $ids = array_filter($ids);
            if (!empty($ids))
            {
                $this->deleteMediaByIds($ids);
                $this->db->where_in('cms_id', $ids);
                $this->db->delete(tbl_prefix() . 'cms');
                set_message('Selected CMS pages deleted successfully');
            }
            else
            {
                set_message('No valid records selected', 'e');
            }
        }
        else
        {
            set_message('Please select at least one record to delete', 'e');
        }
        redirect($this->getModuleUrl());
    }

    /**
     * Remove the uploaded image files (media/content/...) for the given cms ids.
     *
     * @param array $ids
     * @return void
     */
    private function deleteMediaByIds($ids)
    {
        if (empty($ids))
        {
            return;
        }
        $this->db->select('image');
        $this->db->from(tbl_prefix() . 'cms');
        $this->db->where_in('cms_id', $ids);
        $rows = $this->db->get()->result();
        foreach ($rows as $row)
        {
            if (!empty($row->image))
            {
                $file_path = config_item('media_path') . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR . $row->image;
                if (is_file($file_path))
                {
                    @unlink($file_path);
                }
            }
        }
    }
}
