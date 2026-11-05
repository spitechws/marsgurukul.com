<?php
defined('BASEPATH') || exit('No direct script access allowed');

abstract class Base_Controller extends CI_Controller
{

    public $pronero;
    public function __construct()
    {
        parent::__construct();
        $this->pronero = new SPS\Pronero('65f88ed144037d6ab8d455abab0786d1');
    }

    public  function media_download($folder = "")
    {
        if (!empty($_GET['file_name'])) {
            $file_name = $_GET['file_name'];
            $this->load->helper('download');
            $path = config_item('media_path') . DIRECTORY_SEPARATOR;
            if (!empty($folder)) {
                $path .= $folder . '/' . $file_name;
            } else {
                $path .= $file_name;
            }
            if (file_exists($path)) {
                force_download($path, null);
            } else {
                debug($file_name . ' not found');
            }
        }
    }


    protected function loadCommonData($page_name)
    {
        $cms = get_row('cms', array('page_name' => $page_name));
        if (empty($cms)) {
            $cms = new stdClass();
            $cms->page_name = $page_name;
            $cms->page_title = ucwords(str_replace('-', ' ', $page_name));
            $cms->menu = '';
            $cms->page_content = '';
            $cms->short_content = '';
            $cms->meta_keywords = '';
            $cms->meta_description = '';
            $cms->meta_robots = 'index,follow';
        }
        $data['cms'] = $cms;
        $data['menu'] = $cms->menu;
        // Load facilities as nested tree (parent → children) for Campus Review menu
        $this->db->where('module_id', MODULES[MODULE_FACILITIES]);
        $this->db->order_by('parent_id', 'ASC');
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        $aAllFacilities = $this->db->get(tbl_prefix() . 'content')->result();
        $aFacilityTree = [];
        $aChildren = [];
        foreach ($aAllFacilities as $f) {
            if (empty($f->parent_id) || $f->parent_id == 0) {
                $aFacilityTree[$f->id] = $f;
            } else {
                $aChildren[$f->parent_id][] = $f;
            }
        }
        foreach ($aFacilityTree as $id => $parent) {
            $aFacilityTree[$id]->children = isset($aChildren[$id]) ? $aChildren[$id] : [];
        }
        $data['aFacilities'] = array_values($aFacilityTree);

        // Load activities for the Activities menu
        $this->db->where('module_id', MODULES[MODULE_ACTIVITIES]);
        $this->db->where('status', 1);
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        $data['aActivities'] = $this->db->get(tbl_prefix() . 'content')->result();

        // Load Life at GIS as nested tree (parent → children) for menu
        $this->db->where('module_id', MODULES[MODULE_LIFE_AT_GIS]);
        $this->db->where('status', 1);
        $this->db->order_by('parent_id', 'ASC');
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        $aAllLife = $this->db->get(tbl_prefix() . 'content')->result();
        $aLifeTree = [];
        $aLifeChildren = [];
        foreach ($aAllLife as $item) {
            if (empty($item->parent_id) || $item->parent_id == 0) {
                $aLifeTree[$item->id] = $item;
            } else {
                $aLifeChildren[$item->parent_id][] = $item;
            }
        }
        foreach ($aLifeTree as $id => $parent) {
            $aLifeTree[$id]->children = isset($aLifeChildren[$id]) ? $aLifeChildren[$id] : [];
        }
        $data['aLifeAtGis'] = array_values($aLifeTree);

        // Load active blog categories for the Blogs menu
        $this->db->where('module_id', MODULES[MODULE_BLOGS]);
        $this->db->where('parent_id', 0);
        $this->db->where('status', 1);
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        $data['aBlogs'] = $this->db->get(tbl_prefix() . 'content')->result();

        return $data;
    }
}
