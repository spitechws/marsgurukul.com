<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Superadmin_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function factoryReset()
    {
        //-----clean database-----------
        if (!empty($_POST['submitform_db'])) {
            $aDbTables = RESETABLE_TABLES;
            foreach ($aDbTables as $table) {
                $this->db->truncate($table);
            }
            $this->response['status'] = 1;
            $this->response['message'] = "Database cleaned successfully";
        } elseif (!empty($_POST['submitform_media'])) {
            deleteDirectory(config_item('media_path') . DIRECTORY_SEPARATOR);
            $this->response['status'] = 1;
            $this->response['message'] = "Media folder cleaned successfully";
        }
        //set active modules
        $this->db->update(tbl_prefix() . 'modules', ['status' => '0']);
        foreach (MODULES as $module_url) {
            $this->db->update(tbl_prefix() . 'modules', ['status' => '1'], ['url' => $module_url]);
        }
        return $this->response;
    }


    /* ----------------Message Template------------ */

    public function get_message_template_details($str_select = '', $aWhere = [])
    {
        if ($str_select == '') {
            $str_select = 't1.*';
        }
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'message_templates as t1');
        $this->db->where($aWhere);
        $res = $this->db->get()->row();
        return $res;
    }

    public function get_message_template_list($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'message_templates as t1');
        $this->db->where($aWhere);
        if (isset($_GET['search'])) {
            if (isset($_GET['from_date']) && $_GET['from_date'] != '') {
                $this->db->where('DATE(t1.created_date) >=', date('Y-m-d', strtotime($_GET['from_date'])));
            }
            if (isset($_GET['to_date']) && $_GET['to_date'] != '') {
                $this->db->where('DATE(t1.created_date) <=', date('Y-m-d', strtotime($_GET['to_date'])));
            }
            $this->db->like('t1.template', trim($_GET['search_key']));
            $this->db->or_like('t1.subject', trim($_GET['search_key']));
            $this->db->or_like('t1.from_name', trim($_GET['search_key']));
            $this->db->or_like('t1.from_email', trim($_GET['search_key']));
        }
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3)) {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("template_id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }

    public function messageTemplateAdd()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('template_id');
        $this->form_validation->set_rules('template', 'Template Name', 'required');
        $this->form_validation->set_rules('subject', 'Subject', 'required');
        if ($this->form_validation->run()) {
            $template = $this->input->post('template', true);
            $subject = $this->input->post('subject', true);
            $type = $this->input->post('type', true);
            $message = $this->input->post('message');
            $aInput = [
                "template" => filterValue($template),
                "subject" => filterValue($subject),
                "type" => filterValue($type),
                "message" => $message
            ];
            $_POST['rowId'] = $editId;
            parent::setTable('message_templates');
            $lastId = parent::save($this->tbl_name, $aInput, 'template_id');
            $response['msg'] = $lastId;
        } else {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    /* ------------System Settings--------------- */

    public function saveSettings()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');

        $aInput = array(
            'google_map' => $_POST['google_map'],
            "copyright_text" => $_POST['copyright_text'],
            "site_theme" => $_POST['site_theme'],
            "google_analytics_code" => $_POST['google_analytics_code'],
        );
        foreach ($aInput as $key => $value) {
            $this->db->update(tbl_prefix() . 'config', ["value" => $value], ["name" => $key]);
        }
        return $response;
    }

    public function categoryAdd()
    {
        $editId = $this->input->post('id');
        $this->form_validation->set_rules('category', 'Category', 'required');
        $this->form_validation->set_rules('category_master', 'Category Master', 'required');
        if ($this->form_validation->run()) {
            $category = $this->input->post('category', true);
            $category_master = $this->input->post('category_master', true);
            $aInput = [
                "category" => filterValue($category),
                "category_master" => filterValue($category_master),
            ];
            $_POST['rowId'] = $editId;
            $lastId = parent::save('category', $aInput);
            $this->response['is_error'] = 0;
            $this->response['msg'] = $lastId;
        } else {

            $this->response['msg'] = validation_errors();
        }
        return $this->response;
    }
}
