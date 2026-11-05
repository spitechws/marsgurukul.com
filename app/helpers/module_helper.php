<?php

defined('BASEPATH') ||  exit('No direct script access allowed');


function superAdminAccess()
{
    if (isSuperadmin()) {
        echo "hide";
    }
}

function messageTemplate($template_id)
{
    return get_row('message_templates', array('template_id' => $template_id));
}

/*
 * @param : $section values are ('header','body','sidebar','footer')
 */

function customHtml($section, $name)
{
    $row = get_row('page_component', array('section' => $section, 'name' => $name));
    if (isset($row->content)) {
        return $row->content;
    }
}

function getSiteThemes()
{
    $aTheme = [];
    $scan = scandir(config_item('site_root') . 'theme/');
    $aExclude = array('.', '..', 'index.html');
    foreach ($scan as $file) {
        if (!in_array($file, $aExclude)) {
            $aTheme[$file] = $file;
        }
    }
    return $aTheme;
}

function mediaScan()
{
    $aData = [];
    $path = config_item('media_path') . DIRECTORY_SEPARATOR;
    $scan = scandir($path);
    $aExclude = array('.', '..', '.feed');
    foreach ($scan as $file) {
        if (!in_array($file, $aExclude)) {
            $dir = $path . DIRECTORY_SEPARATOR . $file;
            if (is_dir($dir)) {
                $temp = new stdClass();
                $temp->folder_name = $file;
                $files2 = scandir($dir);
                $file_count = count($files2) - 3;
                $temp->file_count = $file_count;
                $temp->dir_path = $dir;
                $aData[] = $temp;
            }
        }
    }
    return $aData;
}

function deleteDirectory($directory)
{
    $contents = scandir($directory);
    foreach ($contents as $item) {
        if (!in_array($item, ['.', '..', 'default', 'ckediter'])) {
            $itemPath = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($itemPath)) {
                rmdir($itemPath);
                deleteDirectory($itemPath); // Recursively delete subdirectories.
            } else {
                return unlink($itemPath); // Delete files within the directory.
            }
        }
    }
}

function dbScan()
{
    $aData = [];
    $aDbTables = RESETABLE_TABLES;
    foreach ($aDbTables as $table) {
        $temp = new stdClass();
        $temp->table_name = $table;
        $temp->row_count = get_count($table);
        $aData[] = $temp;
    }
    return $aData;
}

function isSuperadmin()
{
    return $_SESSION['aUser']->role_id == USER_ROLE_SUPERADMIN;
}

function isAdmin()
{
    return $_SESSION['aUser']->role_id == USER_ROLE_ADMIN;
}

function loadAdminView($view_name, $data)
{
    $ci = &get_instance();
    $data['view_name'] = $view_name . ".php";
    $ci->load->view('partials/index', $data);
    hide_message();
}

function loadHomeView($view_name, $data)
{
    $ci = &get_instance();
    $theme = config_item('site_theme');
    if ($theme == "") {
        $theme = "theme1";
    }
    $view_name = '../../theme/' . $theme . "/views/" . $view_name . ".php";
    $ci->load->view($view_name, $data);
    hide_message();
}

function updateConfig($aData)
{
    $ci = &get_instance();
    foreach ($aData as $key => $value) {
        if (trim($value) != '' && $value != 'null') {
            $ci->db->update(tbl_prefix() . 'config', array('value' => $value), array('name' => $key));
        }
    }
}

function suspended()
{
    $ci = &get_instance();
    $data['title'] = "Account Suspended";
    $data['menu'] = "home";
    $ci->load->view('suspended', $data);
}

function pageNotFound($msg = "Page Not Found")
{
    $data['title'] = $msg;
    $data['message'] = $msg;
    $data['menu'] = "home";
    loadHomeView('404', $data);
}

function underconstruction()
{
    $ci = &get_instance();
    $data['title'] = "Under Construction";
    $ci->load->view('under_construction', $data);
}


function getMenu()
{
    $ci = &get_instance();
    $ci->db->select('*');
    $ci->db->from(tbl_prefix() . 'module_group');
    $ci->db->order_by('id', 'asc');
    $results = $ci->db->get()->result();
    foreach ($results as $key => $value) {
        $ci->db->select('t1.*');
        $ci->db->from(tbl_prefix() . 'modules as t1');
        if (isset($_SESSION['aUser']->role_id) && $_SESSION['aUser']->role_id > 2) {
            $ci->db->join(tbl_prefix() . 'user_permission as t2', 't1.id=t2.module_id', 'LEFT');
            $ci->db->where('t2.user_id', $_SESSION['aUser']->user_id);
            $ci->db->where('t2.view_permission', 1);
        }
        $ci->db->where('t1.menu_visible', 1);
        $ci->db->where('t1.group_id', $value->id);
        $ci->db->where('t1.status', '1');
        $ci->db->order_by('t1.sort_order', 'asc');
        $ci->db->order_by('t1.display_name', 'asc');
        $results[$key]->aModules = $ci->db->get()->result();
    }
    return $results;
}

/*
 * How to use
 * 1)  checkPermission(7, 'view', 1);
 *  or
 * 2)if(checkPermission(7, 'view')){
 * do something
 * }
 */

function checkPermission($module_id, $permission, $is_redirect = 0)
{
    $isAllowed = 0;
    if (isset($_SESSION["aUser"]) && !empty($_SESSION["aUser"])) {
        $isAllowed = 1;
    } elseif ($_SESSION["aUser"]->user_id > 1) {
        $row = get_row('user_permission', array('module_id' => $module_id, 'user_id' => $_SESSION["aUser"]->user_id));
        $isAllowed = $row[$permission . '_permission'];
    }
    if ($is_redirect && $isAllowed == 0) {
        if (isset($_SESSION['aUser'])) {
            redirect(base_url() . 'login/logout/');
        } else {
            redirect(base_url());
        }
    } else {
        return $isAllowed;
    }
}

function accessDenied()
{
    redirect(base_url());
}


function configDate($date)
{
    $response = '';
    if ($date != '' && $date != '0000-00-00') {
        $response = date('d/M/Y', strtotime($date));
    }
    return $response;
}

function configDatetime($date)
{
    $response = '';
    if ($date != '' && $date != '0000-00-00') {
        $response =  date('d/M/Y h:i:s a', strtotime($date));
    }
    return $response;
}

function configMoney($amount)
{
    $response = '0';
    if ($amount != '' && $amount > 0) {
        $place = 2;
        if (config_item('decimal_places') > 0) {
            $place = config_item('decimal_places');
        }
        $response = @number_format(
            $amount,
            $place,
            config_item('decimal_seperator'),
            config_item('thousand_seperator')
        ) or die('Decimal Places, Decimal seperator, Thousand seperator is not configured in app settings.');
    }
    $currency = config_item('currency');
    if ($currency == 'Rs.') {
        $currency = '<i class="fa fa-rupee black"></i>';
    }
    if (config_item('currency_placement') == 'before') {
        $response = $currency . ' ' . $response;
    } elseif (config_item('currency_placement') == 'after') {
        $response = $response . ' ' . $currency;
    }
    return $response;
}
