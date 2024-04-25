<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');



function tbl_prefix()
{
    return get_instance()->config->item('tbl_prefix');
}

function db_tables()
{
    $ci = &get_instance();
    $tables = $ci->db->list_tables();
    $data = [];
    foreach ($tables as $table) {
        $data[$table] = $table;
    }
    return $data;
}

function system_log($action)
{
    $ci = &get_instance();
    $aData = array(
        "user_id" => $_SESSION['aUser']->user_id,
        "action" => $action,
        "datetime" => date('Y-m-d H:i:s')
    );
    $ci->db->insert(tbl_prefix() . 'log', $aData);
}

function get_count($tbl_name, $aWhere = [])
{
    $ci = &get_instance();
    $ci->db->select('count(*) as count');
    $ci->db->from(tbl_prefix() . $tbl_name);
    $ci->db->where($aWhere);
    $res = $ci->db->get()->row();
    if (isset($res->count)) {
        return $res->count;
    } else {
        return 0;
    }
    return $res;
}

function get_contents($aWhere = [])
{

    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->from(tbl_prefix() . 'content');
    $ci->db->where($aWhere);
    return $ci->db->get()->result();
}


function categories($categoryMaster)
{
    return get_rows('category', ['category_master' => $categoryMaster]);
}

function category($id)
{
    $row = get_row('category', ['id' => $id]);
    return isset($row->category) ? $row->category : '';
}

function get_row($tbl_name = 'content', $aWhere = [], $select = '*')
{
    $ci = &get_instance();
    $ci->db->select($select);
    $ci->db->from(tbl_prefix() . $tbl_name);
    $ci->db->where($aWhere);
    return $ci->db->get()->row();
}


function slugToId($module_url, $slug)
{
    if (isset(MODULES[$module_url])) {
        $module_id = MODULES[$module_url];
        $row = get_row('content', ['module_id' => $module_id, 'slug' => $slug]);
        return isset($row->id) ? $row->id : 0;
    }
}

function get_rows($tbl_name, $aWhere = [], $str_select = '*')
{
    $ci = &get_instance();
    $ci->db->select($str_select);
    $ci->db->from(tbl_prefix() . $tbl_name);
    $ci->db->where($aWhere);
    return $ci->db->get()->result();
}

function get_sum($tbl_name, $column_name, $aWhere = [])
{
    $ci = &get_instance();
    $ci->db->select("sum($column_name) as total");
    $ci->db->from(tbl_prefix() . $tbl_name);
    $ci->db->where($aWhere);
    $res = $ci->db->get()->row();
    if (isset($res->total)) {
        return $res->total;
    } else {
        return 0;
    }
}
