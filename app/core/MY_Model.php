<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MY_Model extends CI_Model
{
    protected $printQry = false;
    protected $response = ['is_error' => '0', 'msg' => ''];
    public $tbl_name = '';
    public $aJoin = []; // array("sTableName","sCondition","sType");
    protected $module;

    public function __construct()
    {
        parent::__construct();
    }

    // set module
    public function init($controllerObject, $moduleUrl)
    {
        $this->setModule($moduleUrl);
        $controllerObject->setModuleUrl($moduleUrl);
    }


    public function setJoin($aJoinArray)
    {
        $this->aJoin = $aJoinArray;
    }

    public  function setTable($tbl_name)
    {
        $this->tbl_name = $tbl_name;
    }

    public  function getTable()
    {
        return $this->tbl_name;
    }

    public function execute($qry)
    {
        $this->db->trans_start();
        $response = $this->db->query($qry);
        $this->db->trans_complete();
        return $response;
    }



    public function deleteMedia($tbl_name, $img_field_name, $aWhere)
    {
        $this->db->trans_start();
        $this->setTable($tbl_name);
        $aMedia = $this->getRecord($img_field_name, $aWhere);
        $this->db->trans_complete();
        if ($this->printQry) {
            debug($this->db->last_query());
        }
        if (isset($aMedia->$img_field_name) && $aMedia->$img_field_name != "") {
            remove_media($aMedia->$img_field_name);
        }
    }

    public function getRecord($str_select = '*', $aWhere = [])
    {
        $this->db->trans_start();

        if ($str_select != '') {
            $this->db->select($str_select);
        } else {
            $this->db->select('t1.*');
        }
        $this->db->from(tbl_prefix() . $this->tbl_name . ' as t1');
        if (isset($this->aJoin) && is_array($this->aJoin) && !empty($this->aJoin)) {
            foreach ($this->aJoin as $value) {
                $this->db->join(tbl_prefix() . $value['0'], $value['1'], $value['2']);
            }
        }
        if (is_array($aWhere)) {
            $this->db->where($aWhere);
        }
        $response = $this->db->get()->row();
        $this->db->trans_complete();
        if ($this->printQry) {
            debug($this->db->last_query());
        }
        return $response;
    }

    public function getRecords($str_select = '*', $aWhere = [], $aFilter = [])
    {
        $this->db->trans_start();
        if ($str_select != '') {
            $this->db->select($str_select);
        } else {
            $this->db->select('t1.*');
        }
        $this->db->from(tbl_prefix() . $this->tbl_name . ' as t1');
        if (isset($this->aJoin) && is_array($this->aJoin) && !empty($this->aJoin)) {
            foreach ($this->aJoin as $value) {
                $this->db->join(tbl_prefix() . $value['0'], $value['1'], $value['2']);
            }
        }
        if (is_array($aWhere)) {
            $this->db->where($aWhere);
        }
        if (isset($aFilter['sort']) && isset($aFilter['order'])) {
            $this->db->order_by($aFilter['sort'], $aFilter['order']);
        }

        if (isset($aFilter['limit']) && isset($aFilter['offset'])) {
            if ($aFilter['offset'] > 0) {
                $aFilter['offset'] = ($aFilter['offset'] - 1) * $aFilter['limit'];
            }
            $this->db->limit($aFilter['limit'], $aFilter['offset']);
        }

        $response = $this->db->get()->result();
        $this->db->trans_complete();
        if ($this->printQry) {
            debug($this->db->last_query());
        }
        return $response;
    }


    /*
      pagination with query;
     */

    protected function customPagination($res)
    {
        $response = new StdClass();
        $response->rows = $res;
        $response->pages = $this->getPagination();
        return $response;
    }

    protected function getPagination()
    {

        $module_url = $this->moduleUrl . 'index/';
        $tbl_name = $this->tbl_name;

        $limit = config_item('recrod_limit');

        $num_results = $this->db->count_all_results(tbl_prefix() . $tbl_name);

        $config = [];
        $config['base_url'] = $module_url;
        $config['total_rows'] = $num_results;
        $config['per_page'] = $limit;
        //which uri segment indicates pagination number
        $config['uri_segment'] = 3;
        $config['use_page_numbers'] = true;
        //max links on a page will be shown
        $config['num_links'] = 5;
        //various pagination configuration
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = false;
        $config['last_link'] = false;
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';
        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="prev">';
        $config['prev_tag_close'] = '</li>';
        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="active"><a href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $pagination = $this->pagination->create_links();
        $pagination = '<div class="row">
	<div class="col-md-12 text-right">' . $pagination . '</div></div>';
        return $pagination;
    }


    public function save($tbl_name = '', $aData, $pk = "id")
    {
        $response = '';
        $this->db->trans_start();
        if (isset($_POST['rowId']) && $_POST['rowId'] > 0) {
            $aData['edited_date'] = date('Y-m-d H:i:s');
            $aData['edited_by'] = $_SESSION['aUser']->user_id;
            $this->db->update(tbl_prefix() . $tbl_name, $aData, array($pk => $_POST['rowId']));
            if ($this->printQry) {
                debug($this->db->last_query());
            }
            $response = $_POST['rowId'];
        } else {
            //-----insert record------
            $aData['created_date'] = date('Y-m-d H:i:s');
            $aData['edited_date'] = date('Y-m-d H:i:s');
            $aData['created_by'] = $_SESSION['aUser']->user_id;
            $this->db->insert(tbl_prefix() . $tbl_name, $aData);
            $response = $this->db->insert_id();
            if ($this->printQry) {
                debug($this->db->last_query());
            }
        }
        $this->db->trans_complete();
        return $response;
    }

    /**
     *
     * @function name : update_sequence
     * @description : Updates the sequence number of record having id table_record_id
     * @param : tbl_name : Table Name
     * @param : where_condition :Array of where condition
     * @return : none
     * @author : S.P.Soni
     * */
    public function update_sequence($tbl_name, $id)
    {
        $next_sequence_no = 1;
        $this->db->trans_start();
        $this->db->select_max('sequence_no');
        $this->db->from(tbl_prefix() . $tbl_name);
        $res = $this->db->get()->row();
        if (isset($res->sequence_no) && $res->sequence_no > 0) {
            $next_sequence_no = $res->sequence_no + 1;
        }
        $this->db->update(tbl_prefix() . $tbl_name, array("sequence_no" => $next_sequence_no), ['id' => $id]);
        $this->db->trans_complete();
    }


    /****************************
     *  Content Concept start here
     *********************************/


    protected function getSQL()
    {
        $this->printQry = true;
    }

    public function setModule($moduleUrl)
    {
        $module = get_row('modules', ['url' => $moduleUrl]);
        if (empty($module->id)) {
            $html = '<p>Module url "' . $moduleUrl . '" is not registered in modules table, so please register it</p>';
            $html .= '<a href="' . base_url('superadmin/modules/') . '">Add Module</a>';
            debug($html);
        }
        $this->module = $module;
    }

    protected function getModule()
    {
        return $this->module;
    }

    protected function saveContent($aData)
    {
        $response = '';
        $aData['module_id'] = $this->getModule()->id;
        $aData['edited_date'] = date('Y-m-d H:i:s');

        $this->db->trans_start();
        if (!empty($_POST['id']) && $_POST['id'] > 0) {
            $aData['edited_by'] = $_SESSION['aUser']->user_id;
            $this->db->update(tbl_prefix() . $this->getTable(), $aData, array('id' => $_POST['id']));

            $response = $_POST['id'];
        } else {
            //-----insert record------
            $aData['created_date'] = date('Y-m-d H:i:s');
            $aData['created_by'] = $_SESSION['aUser']->user_id;
            $this->db->insert(tbl_prefix() . $this->getTable(), $aData);
            $response = $this->db->insert_id();
        }
        if ($this->printQry) {
            debug($this->db->last_query());
        }
        $this->db->trans_complete();
        return $response;
    }


    /**
     * delete
     *
     * @param  array $aWhere
     * @return void
     */
    public function delete(array $aWhere)
    {
        $this->db->trans_start();
        deleteMedia($this->getTable(), $aWhere, 'image', DEFAULT_MEDIA_DIR);
        $response = $this->db->delete(tbl_prefix() . $this->getTable(), $aWhere);
        $this->db->trans_complete();
        if ($this->printQry) {
            debug($this->db->last_query());
        }
        return $response;
    }
}
