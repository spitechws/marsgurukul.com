<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Superadmin_model extends MY_Model
{

    function __construct()
    {
        parent::__construct();
    }

    function factory_reset()
    {
        //-----clean database-----------
        if (!empty($_POST['submitform_db']))
        {
            $aDbTables = RESETABLE_TABLES;
            foreach ($aDbTables as $table)
            {
                $this->db->truncate($table);
            }
            $this->response['status'] = 1;
            $this->response['message'] = "Database cleaned successfully";
        }
        elseif (!empty($_POST['submitform_media']))
        {
            deleteDirectory(config_item('media_path') . DIRECTORY_SEPARATOR);
            $this->response['status'] = 1;
            $this->response['message'] = "Media folder cleaned successfully";
        }
        //set active modules
        $this->db->update(tbl_prefix() . 'modules', ['status' => '0']);
        foreach (MODULES as $module_url)
        {
            $this->db->update(tbl_prefix() . 'modules', ['status' => '1'], ['url' => $module_url]);
        }
        return $this->response;
    }



    /* -----------Language---------------- */

    function get_language_list()
    {
        $this->db->select('t1.*');
        $this->db->from(tbl_prefix() . 'language as t1');
        $this->db->where('status', '1');
        $res = $this->db->get()->result();
        return $res;
    }

    /* ----------------Message Template------------ */

    function get_message_template_details($str_select = '', $aWhere = [])
    {
        if ($str_select == '')
        {
            $str_select = 't1.*';
        }
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'message_templates as t1');
        $this->db->where($aWhere);
        $res = $this->db->get()->row();
        return $res;
    }

    function get_message_template_list($aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'message_templates as t1');
        $this->db->where($aWhere);
        if (isset($_GET['search']))
        {
            if (isset($_GET['from_date']) && $_GET['from_date'] != '')
            {
                $this->db->where('DATE(t1.created_date) >=', date('Y-m-d', strtotime($_GET['from_date'])));
            }
            if (isset($_GET['to_date']) && $_GET['to_date'] != '')
            {
                $this->db->where('DATE(t1.created_date) <=', date('Y-m-d', strtotime($_GET['to_date'])));
            }
            $this->db->like('t1.template', trim($_GET['search_key']));
            $this->db->or_like('t1.subject', trim($_GET['search_key']));
            $this->db->or_like('t1.from_name', trim($_GET['search_key']));
            $this->db->or_like('t1.from_email', trim($_GET['search_key']));
        }
        $offset = 0;
        $limit = config_item('record_limit');
        if ($this->uri->segment(3))
        {
            $offset = $this->uri->segment(3);
        }
        $this->db->order_by("template_id", 'desc');
        $this->db->limit($limit, $offset);
        $res = $this->db->get()->result();
        $res = parent::customPagination($res);
        return $res;
    }

    function message_template_add()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');
        $editId = $this->input->post('template_id');
        $this->form_validation->set_rules('template', 'Template Name', 'required');
        $this->form_validation->set_rules('subject', 'Subject', 'required');
        if ($this->form_validation->run())
        {
            $template = $this->input->post('template', true);
            $subject = $this->input->post('subject', true);
            $type = $this->input->post('type', true);
            $message = $this->input->post('message');
            $aInput = array(
                "template" => filterValue($template),
                "subject" => filterValue($subject),
                "type" => filterValue($type),
                "message" => $message
            );
            $_POST['rowId'] = $editId;
            parent::setTable('message_templates');
            $lastId = parent::save($this->tbl_name, $aInput, 'template_id');
            $response['msg'] = $lastId;
        }
        else
        {
            $response['is_error'] = 1;
            $response['msg'] = validation_errors();
        }
        return $response;
    }

    /* ------------System Settings--------------- */

    function save_settings()
    {
        $response = array('is_error' => '0', 'class' => 'text-success', 'msg' => '');

        $aInput = array(
            'google_map' => $_POST['google_map'],
            "copyright_text" => $_POST['copyright_text'],
            "developed_by" => $_POST['developed_by'],
            "developed_by_url" => $_POST['developed_by_url'],
            "expiry_date" => $_POST['expiry_date'],
            "reg_date" => $_POST['reg_date'],
            "language" => $_POST['language'],
            "is_multilingual" => $_POST['is_multilingual'],
            "site_theme" => $_POST['site_theme'],
            "google_analytics_code" => $_POST['google_analytics_code'],
            "bulk_sms_url" => $_POST['bulk_sms_url'],
            "bulk_sms_sender_id" => $_POST['bulk_sms_sender_id'],
            "bulk_sms_username" => $_POST['bulk_sms_username'],
            "bulk_sms_pass" => $_POST['bulk_sms_pass'],
            "bulk_sms_param1" => $_POST['bulk_sms_param1'],
            "bulk_sms_param2" => $_POST['bulk_sms_param2'],
            "bulk_sms_param3" => $_POST['bulk_sms_param3'],
            "bulk_sms_param4" => $_POST['bulk_sms_param4'],
            "bulk_sms_param_value1" => $_POST['bulk_sms_param_value1'],
            "bulk_sms_param_value2" => $_POST['bulk_sms_param_value2'],
            "bulk_sms_param_value3" => $_POST['bulk_sms_param_value3'],
            "bulk_sms_param_value4" => $_POST['bulk_sms_param_value4'],
            "decimal_seperator" => $_POST['decimal_seperator'],
            "thousand_seperator" => $_POST['thousand_seperator'],
            "currency" => $_POST['currency'],
            "currency_placement" => $_POST['currency_placement'],
            "decimal_places" => $_POST['decimal_places'],
            "version" => $_POST['version'],
            "is_underconstruction" => $_POST['is_underconstruction'],
            "is_suspended" => $_POST['is_suspended']
        );
        foreach ($aInput as $key => $value)
        {
            $this->db->update(tbl_prefix() . 'config', array("value" => $value), array("name" => $key));
        }
        return $response;
    }
}
