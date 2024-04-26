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
        $data['cms'] = $cms;
        $data['menu'] = $cms->menu;
        $data['aLinks'] = $this->oMainModel->module(MODULE_LINKS)->all();
        $data['aFacilities'] = $this->oMainModel->module(MODULE_FACILITIES)->all();
        $data['aGalleryMenu'] = $this->oMainModel->module(MODULE_GALLERY)->all(['parent_id' => 0]);
        return $data;
    }
}
