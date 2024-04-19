<?php
defined('BASEPATH') || exit('No direct script access allowed');

abstract class Admin_Controller extends Base_Controller
{

    public $moduleUrl = '';
    public $moduleId = '0';
    public $data = [];
    public function __construct()
    {
        parent::__construct();

        if (session_status() == PHP_SESSION_NONE)
        {
            session_start();
        }
        checkAdminLogin();
    }

    public function setModuleUrl($moduleUrl)
    {
        $this->moduleUrl = base_url($moduleUrl) . '/';
    }

    public function getModuleUrl($query = '')
    {
        return $query ? $this->moduleUrl . $query : $this->moduleUrl;
    }
}
