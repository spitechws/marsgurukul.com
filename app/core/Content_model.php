<?php

class Content_model extends MY_Model implements ModelInterface
{

    public function __construct()
    {
        parent::__construct();
        $this->setTable('content');
    }

    public function module($moduleUrl)
    {
        $this->setModule($moduleUrl);
        return $this;
    }

    public function details(array $aWhere = [])
    {
        $aWhere['module_id'] = $this->getModule()->id;
        return get_row($this->getTable(), $aWhere);
    }

    public function all(array $aWhere = [])
    {
        $aWhere['module_id'] = $this->getModule()->id;
        return get_rows($this->getTable(), $aWhere);
    }

    public function getContents($moduleId, $aWhere = [])
    {
        $str_select = 't1.*';
        $this->db->select($str_select);
        $this->db->from(tbl_prefix() . 'content as t1');
        $this->db->where('module_id', $moduleId);
        $this->db->where($aWhere);
        $this->db->order_by("id", 'desc');
        return $this->db->get()->result();
    }
}
